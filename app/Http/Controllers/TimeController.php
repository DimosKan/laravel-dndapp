<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Time;

class TimeController extends Controller
{
    public function update(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $validatedData = $request->validate([
            'birthdaytime' => 'required|date_format:Y-m-d\TH:i',
        ]);
        $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i', $validatedData['birthdaytime']);
        $time = Time::where("campaign_id", $campaignId)->first();
    
        if (!$time) {
            return response()->json(['error' => 'Time record not found'], 404);
        }
    
        $time->year = $dateTime->format('Y');
        $time->month = $dateTime->format('m');
        $time->day = $dateTime->format('d');
        $time->hour = $dateTime->format('H');
        $time->minute = $dateTime->format('i');
    
            $days = $dateTime->diff(new \DateTime('0000-01-01'))->days;
            $isExtreme = false;
    
            if ($days % 3 == 0) {
                $isExtreme = rand(1, 100) <= 25;
            }
            $time->weather = $isExtreme ? 'EXTREME' : 'NORMAL';
    
        $time->save();
    
        return response()->json([
            'message' => 'Time updated successfully',
            'weather' => $time->weather
        ], 200);
    }
    
    public function getTime()
    {
        $campaignId = \App::make('campaignId');
        $time = Time::where("campaign_id", $campaignId)->first();
    
        if (!$time) {
            return response()->json(['error' => 'Time record not found'], 404);
        }
    
        $formattedTime = sprintf('%04d-%02d-%02dT%02d:%02d', $time->year, $time->month, $time->day, $time->hour, $time->minute);
    
        if (!$time->weather) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i', $formattedTime);
            $days = $date->diff(new \DateTime('0000-01-01'))->days;
    
            $isExtreme = false;
    
            if ($days % 4 == 0) {
                $isExtreme = rand(1, 100) <= 25;
            }
    
            $time->weather = $isExtreme ? 'EXTREME' : 'NORMAL';

            $time->save();
        }
    
        return response()->json([
            'time' => $formattedTime,
            'weather' => $time->weather
        ], 200);
    }
    

}
