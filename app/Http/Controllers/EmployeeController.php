<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Dayoff;
use App\Models\Booking;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{

    public function employeelist()
    {
        $employees = Employee::select('employees.*', 'users.*')
            ->leftjoin('users', 'users.user_id', 'employees.user_id')->get();
        return view('admin.employeecreate', compact('employees'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);
        $transformdate = $this->transformtime($request->days);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile' => 'img/profile/default-avatar-profile-picture-male-icon.png',
            'role' => 'admin',
        ]);

        $data = [
            'user_id' => $user->user_id,
            'employee_name' => $request->name,
            'position' => $request->position,
            'image' => 'img/profile/default-avatar-profile-picture-male-icon.png',
            'note' => $request->note,
            'duration' => $request->duration,
            'breaktime' => $request->breaktime,
            'days' => $transformdate,
        ];

        Employee::create($data);
        return to_route('admin.employee.employeelist');
    }

    public function transformtime($data)
    {
        $result = [];

        // In transformtime()
        foreach ($data as $day => $slots) {
            $dayKey = strtolower($day);
            foreach ($slots as $slot) {
                $result[$dayKey][] = $slot['start'] . '-' . $slot['end'];
            }
        }

        return $result;
    }

    //Slot Generate

    public static function generate(array $days, int $duration, int $breakTime, string $day): array
    {
        $slots = [];

        if (!isset($days[$day])) {
            return [];
        }

        foreach ($days[$day] as $range) {

            if (!str_contains($range, '-')) continue;

            [$start, $end] = explode('-', $range);


            $current = Carbon::parse($start);
            $endTime = Carbon::parse($end);

            while ($current->copy()->addMinutes($duration)->lte($endTime)) {
                $slotStart = $current->format('H:i');
                $slotEnd   = $current->copy()->addMinutes($duration)->format('H:i');

                $slots[] = $slotStart . '-' . $slotEnd;

                $current->addMinutes($duration + $breakTime);
            }
        }

        return $slots;
    }

    public function getSlots(Request $request, Employee $employee)
    {
        $date = $request->date;

        // 1. Check if this date is in the DayOffs table for this specific employee
        $isDayOff = Dayoff::where('employee_id', $employee->employee_id)
            ->where(function ($query) use ($date) {
                $query->where('date', $date)
                    ->orWhere(function ($q) use ($date) {
                        $q->where('recurring', 1)
                            ->whereRaw('DAY(date) = ?', [Carbon::parse($date)->day])
                            ->whereRaw('MONTH(date) = ?', [Carbon::parse($date)->month]);
                    });
            })
            ->exists();


        if ($isDayOff) {
            return response()->json([]);
        }

       //if not
        $day = strtolower(Carbon::parse($date)->format('l'));
        $workingHours = $employee->days;

        if (empty($workingHours[$day])) {
            return response()->json([]);
        }


        $allSlots = self::generate(
            $workingHours,
            (int) $employee->duration,
            (int) $employee->breaktime,
            $day
        );

        // existing bookings
        $bookedSlots = Booking::where('employee_id', $employee->employee_id)
            ->where('booking_date', $date)
            ->pluck('time')
            ->toArray();

        // 5. Filter out the booked slots
        $availableSlots = array_values(array_diff($allSlots, $bookedSlots));

        return response()->json($availableSlots);
    }
    public function edit($id)
    {
        $employees = Employee::with('user')
            ->where('employee_id', $id)
            ->firstOrFail();

        $workingHours = [];

        foreach ($employees->days ?? [] as $day => $slots) {
            foreach ($slots as $slot) {
                [$start, $end] = explode('-', $slot);

                $workingHours[$day][] = [
                    'start' => $start,
                    'end'   => $end,
                ];
            }
        }

        return view('admin.employeeedit', compact('employees', 'workingHours'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'email' => 'required',
            'duration' => 'required',
            'breaktime' => 'required',

        ]);

        $transformdate = $this->transformtime($request->days);

        User::where('user_id', $request->user_id)->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        Employee::where('employee_id', $request->employee_id)->update([
            'employee_name' => $request->name,
            'position'      => $request->position,
            'note'          => $request->note,
            'duration'      => $request->duration,
            'breaktime'     => $request->breaktime,
            'days'          => $transformdate,
        ]);

        return to_route('admin.employee.employeelist');
    }

    public function delete($id)
    {
        User::where('user_id', $id)->delete();
        Employee::where('user_id', $id)->delete();
        return redirect()->back()->with('success', 'Customer deleted!');
    }
}
