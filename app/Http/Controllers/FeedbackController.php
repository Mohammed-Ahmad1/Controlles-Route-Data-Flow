<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public static $feedbacks = [];
  
    public function index()
    {
        return view('feedback.index', [
            'feedbacks' => self::$feedbacks
        ]);
    }

    public function create()
    {
         return view('feedback.create');
    }

    public function store(Request $request)
    {
         self::$feedbacks[] = $request->only('name', 'message');
        return redirect()->route('feedback.index');
    }

    public function show(string $id)
    {
        // empty
    }

 
    public function edit(string $id)
    {
        // empty
    }

   
    public function update(Request $request, string $id)
    {
        // empty
    }

    public function destroy(string $id)
    {
        // empty
    }
}
