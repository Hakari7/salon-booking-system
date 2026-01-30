<?php

namespace App\Http\Controllers;

use App\Mail\BookingStatusChanged;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Category;
use App\Models\Employee;
use App\Mail\SendTestEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    //user booking
    public function userBooking()
    {
        $employees = Employee::select()->get();
        $categories = Category::select()->get();
        $services = Service::select()->get();
        return view('user.booking', compact('employees', 'categories', 'services'));
    }
    // admin booking list
    public function adminBooking()
    {
        $employees = Employee::select()->get();
        $categories = Category::select()->get();
        $services = Service::select()->get();
        return view('admin.bookingcreate', compact('employees', 'categories', 'services'));
    }

    // user booking create
    public function userBookingCreate(Request $request)
    {
        $request->validate([
            'service_id'  => 'required|exists:services,service_id',
            'employee_id' => 'required|exists:employees,employee_id',
            'date'        => 'required|date',
            'slot'        => 'required|string',
            'name'        => 'required|string|min:3|max:25',
            'email'       => 'required|email',
            'phone'       => 'required|digits_between:7,15',
            'note'        => 'nullable|string|max:225',
        ]);

        $service = Service::find($request->service_id);

        $bookingData = [
            'user_id'      => Auth::user()->user_id,
            'booking_date' => $request->date,
            'service_id'   => $service->service_id,
            'employee_id'  => $request->employee_id,
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'people'       => $request->people ?? 1,
            'note'         => $request->note,
            'amount'       => $service->price,
            'time'         => $request->slot,
        ];

        Booking::create($bookingData);

        // Send email
        Mail::to([$request->email, 'kyikyikhine2004@gmail.com'])
            ->send(new SendTestEmail($bookingData));

        return redirect()->route('user.appointmentlist')->with('success', 'Booking confirmed successfully!');
    }

    //admin booking create
    public function adminBookingCreate(Request $request)
    {
        $request->validate([
            'service'  => 'required',
            'employee' => 'required',
            'date'     => 'required',
            'slot'     => 'required',
            'name'     => 'required',
            'email'    => 'required',
            'phone'    => 'required',

        ]);

        $data = json_decode($request->service, true);
        $serviceid = $data['id'];
        $price      = $data['price'];

        $bookingData = [
            'booking_date' => $request->date,
            'service_id'   => $serviceid,
            'employee_id'  => $request->employee,
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'people'       => $request->people ?? 1,
            'note'         => $request->note,
            'amount'       => $price,
            'time' => $request->slot,
        ];

        Booking::create($bookingData);
        return back()->with('success', 'Booking confirmed successfully!');;;
    }

    // user booking list
    public function appointmentlist()
    {
        $bookings = Booking::select('bookings.*', 'services.*', 'employees.*')->leftjoin('services', 'bookings.service_id', 'services.service_id')->leftjoin('employees', 'bookings.employee_id', 'employees.employee_id')->where('bookings.user_id', Auth::user()->user_id)
            ->orderBy('bookings.created_at', 'desc')->get();

        return view('user.bookinglist', compact('bookings'));
    }

    // Admin Side

    //admin booking list

    public function adminbookinglist()
    {
        $employee = Employee::where('user_id', Auth::user()->user_id)->first();

        if (!$employee) {
            $bookings = collect();
            return view('admin.bookingmanage', compact('bookings'));
        }

        $search = request('search');

        $bookings = Booking::select(
            'bookings.*',
            'services.service_name',
            'employees.employee_name',
            'employees.employee_id'
        )
            ->leftJoin('services', 'bookings.service_id', '=', 'services.service_id')
            ->leftJoin('employees', 'bookings.employee_id', '=', 'employees.employee_id')
            ->where('bookings.employee_id', $employee->employee_id)
            ->where('bookings.status', '!=', 'pending')
            ->when($search, function ($query, $search) {
                $searchTerm = '%' . $search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('bookings.name', 'like', $searchTerm)
                        ->orWhere('bookings.booking_date', 'like', $searchTerm)
                        ->orWhere('employees.employee_name', 'like', $searchTerm)
                        ->orWhere('services.service_name', 'like', $searchTerm);
                });
            })
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('admin.adminbookingmanage', compact('bookings'));
    }

    // super admin booking list
    public function superadminbookinglist()
    {
        $status = request('status', 'pending');
        $search = request('search');

        $bookings = Booking::select(
            'bookings.*',
            'services.service_name',
            'employees.employee_name'
        )
            ->leftJoin('services', 'bookings.service_id', '=', 'services.service_id')
            ->leftJoin('employees', 'bookings.employee_id', '=', 'employees.employee_id')

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('bookings.name', 'like', "%{$search}%")
                        ->orWhere('employees.employee_name', 'like', "%{$search}%")
                        ->orWhere('bookings.booking_date', 'like', "%{$search}%");
                });
            })

            ->when($status != 'all', function ($query) use ($status) {
                $query->where('bookings.status', $status);
            })

            ->orderByDesc('booking_date')
            ->get();

        return view('admin.superadminbookingmanage', compact('bookings'));
    }




    // admin booking detail get
    public function bookingcheck($id)
    {
        $bookings = Booking::select(
            'bookings.*',
            'services.service_name',
            'employees.employee_name'
        )
            ->leftJoin('services', 'bookings.service_id', '=', 'services.service_id')
            ->leftJoin('employees', 'bookings.employee_id', '=', 'employees.employee_id')
            ->where('booking_id', $id)
            ->first();

        $services = Service::select()->get();

        return view('admin.bookingcheck', compact('bookings', 'services'));
    }

    // superadmin booking detail get
    public function superadminbookingcheck($id)
    {
        $bookings = Booking::select(
            'bookings.*',
            'services.service_name',
            'employees.employee_name'
        )
            ->leftJoin('services', 'bookings.service_id', '=', 'services.service_id')
            ->leftJoin('employees', 'bookings.employee_id', '=', 'employees.employee_id')
            ->where('booking_id', $id)
            ->first();

        $services = Service::select()->get();

        return view('admin.superadminbookingcheck', compact('bookings', 'services'));
    }

    // admin booking update
    public function bookingupdate(Request $request)
    {
        $updateData = [

            'service_id' => $request->service,
        ];

        Booking::where('booking_id', $request->booking_id)->update($updateData);
        return to_route('admin.booking.bookinglist');
    }

    //super admin booking update
    public function superadminbookingupdate(Request $request)
    {
        $updateData = [
            'status' => $request->status,
            'service_id' => $request->service,
            'status_note' => $request->status_note,
        ];
        Booking::where('booking_id', $request->booking_id)->update($updateData);
        $booking = Booking::with('service', 'employee')->findOrFail($request->booking_id);

        if ($request->status === 'confirmed') {
            Mail::to($booking->email)->send(new BookingStatusChanged($booking));
            Mail::to('kyikyikhine2004@gmail.com')->send(new BookingStatusChanged($booking));
        }
        return to_route('superadmin.booking.bookinglist')->with('success', 'Update Success!');
    }

    //user booking cancel
    public function appointmentcancel($id)
    {
        $booking = Booking::where('booking_id', $id)->firstOrFail();
        $timeParts = explode('-', $booking->time);
        $startTime = trim($timeParts[0]);

        $appointmentTime = Carbon::parse($booking->booking_date . ' ' . $startTime);

        if ($appointmentTime->diffInHours(now(), false) > -24) {

            return back()->with('error', 'Cancellations must be made during 24 hours');
        }

        $booking->update(['status' => 'canceled']);
        return back()->with('success', 'Booking canceled successfully.');
    }

    //superadmin booking delete
    public function bookingdelete($id)
    {
        Booking::where('booking_id', $id)->delete();
        return redirect()->back()->with('success', 'Booking deleted!');
    }

    //report filter


    private function getDateRange(Request $request)
    {
        $filter = $request->filter ?? null;

        if ($request->start && $request->end) {
            $start = Carbon::parse($request->start)->startOfDay();
            $end = Carbon::parse($request->end)->endOfDay();
        } elseif ($filter == 'daily') {
            $start = Carbon::today();
            $end = Carbon::today();
        } elseif ($filter == 'weekly') {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
        } elseif ($filter == 'monthly') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        } else {
            $start = Carbon::today();
            $end = Carbon::today();
        }

        return [$start, $end];
    }



    public function bookingreport(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);

        $rows = Booking::selectRaw('
        employee_id,
        COUNT(*) as total,
        SUM(status = "confirmed") as confirmed,
        SUM(status = "canceled") as cancelled,
        SUM(status = "rejected") as rejected

    ')
            ->whereBetween('booking_date', [$start, $end])
            ->groupBy('employee_id')
            ->with('employee')
            ->get();

        return view('admin.superadminbookingreport', compact('rows', 'start', 'end'));
    }

    public function revenue(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);

        $employees = Booking::selectRaw('
            employee_id,
            COUNT(*) as total_bookings,
            SUM(amount) as total_revenue
        ')
            ->whereBetween('booking_date', [$start, $end])
            ->groupBy('employee_id')
            ->with('employee')
            ->get();

        return view('admin.superadminrevenue', compact('employees', 'start', 'end'));
    }


    public function dayoffreport(Request $request)
    {
        $year = $request->year ?? Carbon::now()->year;

        $employees = Employee::withCount([
            'dayoffs as dayoff_total' => function ($query) use ($year) {
                $query->whereYear('date', $year);
            }
        ])->get();

        return view('admin.superadmindayoff', compact('employees', 'year'));
    }

    public function servicereport(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);

        $services = Booking::select(
            'services.service_name',
            'categories.category_name',
            DB::raw('COUNT(bookings.booking_id) as total')
        )
            ->join('services', 'bookings.service_id', '=', 'services.service_id')
            ->leftJoin('categories', 'services.category_id', 'categories.category_id')
            ->whereBetween('bookings.booking_date', [$start, $end])
            ->groupBy('categories.category_name', 'services.service_name')
            ->orderByDesc('total')
            ->get();

        return view('admin.superadminservicereport', compact('services', 'start', 'end'));
    }
}
