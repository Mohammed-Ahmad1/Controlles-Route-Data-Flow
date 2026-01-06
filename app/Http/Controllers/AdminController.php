<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $title = "Admin Dashboard";
        $userCount = 120;
        $latestUsers = ['Ali', 'Sara', 'Omar'];

        //  compact()
        return view('dashboard', compact('title', 'userCount', 'latestUsers'));

        //  with()
        // return view('dashboard')
        //       ->with('title', $title)
        //       ->with('userCount', $userCount)
        //       ->with('latestUsers', $latestUsers);

        //  Array syntax
        // return view('dashboard', [
        //     'title' => $title,
        //     'userCount' => $userCount,
        //     'latestUsers' => $latestUsers
        // ]);
    }
}
