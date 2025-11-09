<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CampaignEvent;

class EventController extends Controller
{
    public function getRandomEvent(){
        $campaignId = \App::make('campaignId');
        $event = CampaignEvent::where('campaignId', $campaignId)
        ->inRandomOrder() 
        ->value('EventDescription');

        if (is_null($event)) {
            $event = "You have not added any event for your campaign.";
            return $event;
        }
    
        return response()->json(['event'=>$event]);
    }

    public function insertEvent(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $validatedData = $request->validate([
            'EventDescription' => 'required|string|max:255',
            'IsHidden' => 'required|boolean'
        ]);
    
        $isHidden = $validatedData['IsHidden'] ? 1 : 0;
    
        $event = CampaignEvent::create([
            'EventDescription' => $validatedData['EventDescription'],
            'campaignId' => $campaignId,
            'IsHidden' => $isHidden,
        ]);
    
        return response()->json(['message' => 'Event added successfully!', 'event' => $event], 201);
    }
    
    

    public function updateEvent(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $validatedData = $request->validate([
            'id' => 'required|exists:campaignEvents,id',
            'IsHidden' => 'required|boolean',
        ]);
    
        $event = CampaignEvent::where('id', $validatedData['id'])
            ->where('campaignId', $campaignId)
            ->first();
        if (!$event) {
            return response()->json(['message' => 'Event not found for this campaign.'], 404);
        }

        $event->update([
            'IsHidden' => $validatedData['IsHidden'] ? 1 : 0,
        ]);
    
        return response()->json(['message' => 'Event updated successfully!', 'event' => $event], 200);
    }


    public function deleteEvent(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $validatedData = $request->validate([
            'id' => 'required|exists:campaignEvents,id', 
        ]);

        $event = CampaignEvent::where('id', $validatedData['id'])
            ->where('campaignId', $campaignId)
            ->first();

        if (!$event) {
            return response()->json(['message' => 'Event not found for this campaign.'], 404);
        }

        $event->delete();

        return response()->json(['message' => 'Event deleted successfully!'], 200);
    }

    public function getEventTable()
    {
        $campaignId = \App::make('campaignId');
        $events = CampaignEvent::where('campaignId', $campaignId)->get();

        if ($events->isEmpty()) {
            return response()->json(['message' => 'No events found for this campaign.'], 404);
        }
    
        return response()->json(['events' => $events], 200);
    }
    


}
