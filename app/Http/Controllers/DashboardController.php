<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function superadmindashboard()
{
    $start = now()->startOfYear();
    $end   = now()->endOfYear();

    //total bookings
    $totalBookings = Booking::whereBetween('booking_date', [$start, $end])->count();

    //revenue
    $totalRevenue = Booking::whereBetween('booking_date', [$start, $end])
        ->where('status', 'confirmed')
        ->sum('amount');

    //total employee
    $totalEmployees = Employee::count();

    //popular service
    $popularService = Booking::select('services.service_name', DB::raw('COUNT(*) as total'))
        ->join('services', 'bookings.service_id', '=', 'services.service_id')
        ->whereBetween('booking_date', [$start, $end])
        ->groupBy('services.service_name')
        ->orderByDesc('total')
        ->first();

    //status
    $bookingStatus = Booking::select('status', DB::raw('COUNT(*) as total'))
        ->whereBetween('booking_date', [$start, $end])
        ->groupBy('status')
        ->get();

    //top employee
    $topEmployee = Booking::select('employees.employee_name', DB::raw('COUNT(*) as total'))
        ->join('employees', 'bookings.employee_id', '=', 'employees.employee_id')
        ->whereBetween('booking_date', [$start, $end])
        ->groupBy('employees.employee_name')
        ->orderByDesc('total')
        ->first();

    return view('admin.superadmindashboard', compact(
        'totalBookings',
        'totalRevenue',
        'totalEmployees',
        'popularService',
        'bookingStatus',
        'topEmployee'
    ));
}
}
