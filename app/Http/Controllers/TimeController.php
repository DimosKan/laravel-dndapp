<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\Time;

class TimeController extends Controller
{
    public function update(Request $request)
{
    $validatedData = $request->validate([
        'year' => 'required|integer',
        'month' => 'required|integer',
        'day' => 'required|integer',
        'hour' => 'required|integer',
        'minute' => 'required|integer',
        'second' => 'required|integer',
    ]);

    // Fetch the existing time record by its ID
    $time = Time::find(2); // Assuming the ID is 2, change it according to your database structure

    if (!$time) {
        return response()->json(['error' => 'Time record not found'], 404);
    }

    // Update the time record with the validated data
    $time->fill($validatedData);
    $time->save();

    return response()->json(['message' => 'Time updated successfully'], 200);
}

}


