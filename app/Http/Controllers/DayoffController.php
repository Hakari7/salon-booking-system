<?php

namespace App\Http\Controllers;

use App\Models\Dayoff;
use DB;
use App\Models\Employee;
use Illuminate\Http\Request;

class DayoffController extends Controller
{
    public function dayoff(){
        $employees = Employee::select()->get();
        $dayoffs = Dayoff::select('dayoffs.*', 'employees.employee_id','employee_name')->leftJoin('employees','dayoffs.employee_id','employees.employee_id')->get();
        return view('admin.daysoffcreate',compact('employees','dayoffs'));
    }

    public function storeDayOff(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,employee_id',
        'date' => 'required|date|after_or_equal:today',
        'recurring' => 'required|in:0,1',
    ]);

    Dayoff::create([
        'employee_id' => $request->employee_id,
        'date' => $request->date,
        'recurring' => $request->recurring,
        'description' => $request->description,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Day off registered successfully!');
}

public function dayoffdelete($id){
         Dayoff::where('dayoff_id',$id)->delete();
        return redirect()->back()->with('success', 'Dayoff deleted!');
}

public function dayoffedit($id){
    $employees = Employee::select()->get();
    $dayoffs = Dayoff::select('dayoffs.*')->where('dayoff_id', $id)->first();
        return view('admin.daysoffedit', compact('dayoffs','employees'));
}

public function dayoffupdate(Request $request){
    $request->validate([
        'employee_id' => 'required|exists:employees,employee_id',
        'date' => 'required|date|after_or_equal:today',
        'recurring' => 'required|in:0,1',
    ]);

    Dayoff::where('dayoff_id',$request->dayoff_id)->update([
        'employee_id' => $request->employee_id,
        'date' => $request->date,
        'recurring' => $request->recurring,
        'description' => $request->description,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return to_route('admin.employee.dayoff');
}
}
