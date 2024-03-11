<?php


// app/Http/Controllers/TimeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Time;

class TimeController extends Controller
{
    public function index()
    {
        $time = Time::firstOrCreate([
            'id' => 1,
            'year' => 2024,
            'month' => 2,
            'day' => 28,
            'hour' => 12,
            'minute' => 0,
            'second' => 0
        ]);

        return view('time', compact('time'));
    }

    public function update(Request $request)
    {
        $time = Time::findOrFail(1);
        $time->update($request->all());
        //return view('your.blade.view', compact('time'));
        return back()->with('success', 'Time updated successfully.');
    }
}
