<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customerlist(){
        $users = User::where('role','user')->paginate(10);
        return view('admin.customer',compact('users'));
    }

    public function create(Request $request){
        $this->validatefunction($request);
         $customer = User::where('email', $request->email)
        ->orWhere('phone', $request->phone)
        ->first();

        if(!$customer){

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,

        ];
        User::create($data);
        }
        else{
            if (!$customer->phone && $request->phone) {
            $customer->phone = $request->phone;
        }
        if (!$customer->email && $request->email) {
            $customer->email = $request->email;
        }
        $customer->save();
        }

        return redirect()->route('admin.customer.customerlist');
    }

    function validatefunction($request)
    {
        $request->validate(
            [
                'name' => 'required',
                'phone' => 'required|unique:users,phone',
                'email' => 'unique:users,email',

            ]
        );
    }

    public function edit($id){
        $customers = User::select('users.*')->where('user_id', $id)->first();

        return view('admin.customeredit', compact('customers'));
    }

    public function update(Request $request){
        $validateData = $request->validate(
            [
                'name' => 'required',
                'phone' => 'required',
            ]
        );

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,

        ];


        User::where('user_id', $request->user_id)->update($data);

        return to_route('admin.customer.customerlist')->with('success', 'User updated successfully');
    }

    public function delete($id){
        User::where('user_id',$id)->delete();
        return redirect()->back()->with('success', 'Customer deleted!');
    }







}
