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

        $time->year = $dateTime->format('Y');
        $time->month = $dateTime->format('m');
        $time->day = $dateTime->format('d');
        $time->hour = $dateTime->format('H');
        $time->minute = $dateTime->format('i');
        // Add this if your Time model also has a seconds field.
        // $time->second = $dateTime->format('s');

        $time->save();

        return response()->json(['message' => 'Time updated successfully'], 200);
    }
}
