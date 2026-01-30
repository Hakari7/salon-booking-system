<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index()
    {
        return view('admin.dashboard');
    }

    public function superadmindashboard(){

        return view('admin.superadmindashboard');
    }

    public function superadmintimetable(){
        $allemployee = Employee::select()->get();
        return view('admin.superadmintimetables',compact('allemployee'));
    }

    //getEvents for admin
    public function getEvents(Request $request)
{
    $employee = Employee::where('user_id', Auth::user()->user_id)->first();

    if (!$employee) {
        return response()->json([]);
    }


    $startDate = date('Y-m-d', strtotime($request->query('start')));
    $endDate   = date('Y-m-d', strtotime($request->query('end')));

    $bookings = Booking::where('employee_id', $employee->employee_id)
        ->whereBetween('booking_date', [$startDate, $endDate])
        ->get();

    return $bookings->map(function ($booking) {
        [$start, $end] = array_pad(explode('-', $booking->time), 2, null);

        return [
            'id'    => $booking->id,
            'title' => $booking->name,
            'start' => $booking->booking_date . 'T' . date('H:i:s', strtotime($start)),
            'end'   => $booking->booking_date . 'T' . date('H:i:s', strtotime($end ?? $start)),
        ];
    });
}

//get event for superadmin
public function superadmingetEvents(Request $request)
{
    $employee_id = $request->query('employee_id');

    if (!$employee_id) {
        return response()->json([]);
    }

    $startDate = date('Y-m-d', strtotime($request->query('start')));
    $endDate   = date('Y-m-d', strtotime($request->query('end')));

    $bookings = Booking::where('employee_id', $employee_id)
        ->whereBetween('booking_date', [$startDate, $endDate])
        ->get();

    return $bookings->map(function ($booking) {
        [$start, $end] = array_pad(explode('-', $booking->time), 2, null);

        return [
            'id'    => $booking->id,
            'title' => $booking->name,
            'start' => $booking->booking_date . 'T' . date('H:i:s', strtotime($start)),
            'end'   => $booking->booking_date . 'T' . date('H:i:s', strtotime($end ?? $start)),
        ];
    });
}

}
