<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangeProfileController extends Controller
{
    public function edit()
    {
        return view('admin.changeprofile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $user = Auth::user();

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->hasFile('image')) {
            if ($user->profile && file_exists(public_path($user->profile))) {
                unlink(public_path($user->profile));
            }

            $file = uniqid() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img/profile/'), $file);

            $imagePath = 'img/profile/' . $file;

            // update user image
            $data['profile'] = $imagePath;
            Employee::where('user_id', $user->user_id)
                ->update(['image' => $imagePath]);
        }

        User::where('user_id', $user->user_id)->update($data);
        return back()->with('success', 'Profile updated successfully');
    }

    public function password()
    {
        return view('admin.changepassword');
    }

    public function changepassword(Request $request)
    {
        $request->validate([
            'oldpsw' => 'required|string',
            'newpsw' => 'required|string|min:6|same:confirmpsw',
            'confirmpsw' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->oldpsw, $user->password)) {
            return back()->withErrors([
                'oldpsw' => 'The current password you entered is incorrect.',
            ]);
        }

        User::where('user_id', $user->user_id)->update([
            'password' => Hash::make($request->newpsw),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
