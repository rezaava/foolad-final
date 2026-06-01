<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            'message'    => 'required|string',
        ]);

        Contact::create($request->only('first_name', 'last_name', 'phone', 'message'));

        return redirect()->back()->with('success', 'پیام شما با موفقیت ارسال شد.');
    }
}
