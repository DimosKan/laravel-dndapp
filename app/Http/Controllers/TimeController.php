<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Time;

class TimeController extends Controller
{
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'birthdaytime' => 'required|date_format:Y-m-d\TH:i',
        ]);
        
        $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i', $validatedData['birthdaytime']);
        
        $campaignId = $id;
        $time = Time::where("campaign_id", $campaignId)->first();

        if (!$time) {
            return response()->json(['error' => 'Time record not found'], 404);
        }

        // Update the time record
        $time->year = $dateTime->format('Y');
        $time->month = $dateTime->format('m');
        $time->day = $dateTime->format('d');
        $time->hour = $dateTime->format('H');
        $time->minute = $dateTime->format('i');
        // $time->second = $dateTime->format('s'); // Uncomment if seconds are needed

        $time->save();

        // Return a success message
        return response()->json(['message' => 'Time updated successfully'], 200);
    }

    public function getTime($id)
    {
        $time = Time::where("campaign_id", $id)->first();

        if (!$time) {
            return response()->json(['error' => 'Time record not found'], 404);
        }

        // Format time according to datetime-local format
        $formattedTime = sprintf('%04d-%02d-%02dT%02d:%02d', $time->year, $time->month, $time->day, $time->hour, $time->minute);

        // Return formatted time
        return response()->json(['time' => $formattedTime], 200);
    }
}
