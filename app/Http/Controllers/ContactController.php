<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contactcsrf');
    }

    public function store(Request $request)
    {
        $name = $request->name;
        $email = $request->email;
        $message = $request->message;

        return "Name: $name, Email: $email, Message: $message";
    }
    // public static $messages = [];

    // public function store(Request $request)
    // {
    //     $data = [
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'message' => $request->message,
    //     ];
    //     self::$messages[] = $data;
    //     return redirect()->route('contact.result');
    // }
}
