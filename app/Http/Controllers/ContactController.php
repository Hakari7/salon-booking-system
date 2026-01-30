<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function contactlist()
    {
        $contacts = Contact::select('contacts.*', 'users.name as user_name','users.email', 'users.nickname')->leftjoin('users', 'contacts.user_id', 'users.user_id')->get();
        return view('admin.contact', compact('contacts'));
    }

    public function delete($id)
    {
        Contact::where('contact_id', $id)->delete();
        return redirect()->back()->with('success', 'Contact deleted!');
    }

    public function contactcreate(Request $request)
{
    $request->validate([
        'name'    => 'required|max:255',
        'email'   => 'required|email',
        'phone'   => 'required',
        'subject' => 'required',
        'message' => 'required',
    ]);

    $data = [
        'user_id' => Auth::user()->user_id,
        'phone'   => $request->phone,
        'email'   => $request->email,
        'subject' => $request->subject,
        'message' => $request->message
    ];

    Contact::create($data);

    return redirect()->route('user#home')->with('success', 'Thank you for contacting us!');
}
}
