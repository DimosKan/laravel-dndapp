<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Initiatechars;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;

class CharacterController extends Controller
{
    public function index()
    {
        $campaignId = \App::make('campaignId');
        return view('mainpage', compact('campaignId'));
    }

    public function getCharacters()
    {
        $campaignId = \App::make('campaignId');
        $initiaterecords = Initiatechars::where('sessionid', $campaignId)->orderBy('initiateroll', 'desc')->get();
        return response()->json($initiaterecords);
    }

    public function addCharacter(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $initchar = new Initiatechars;
        $initchar->sessionid = $campaignId;
        $initchar->nickname = $request->input('name');
        $initchar->hp = $request->input('hp');
        $initchar->initiateroll = $request->input('init');
        $initchar->coords = '1,1';
        $initchar->save();

        return response()->json($initchar);
    }

    public function removeCharacter($slug , $characterId)
    {
        
        $campaignId = \App::make('campaignId');
        $record = Initiatechars::where('sessionid', $campaignId)->findOrFail($characterId);
        $record->delete();
        return response()->json(['success' => true]);
    }

    public function resetTable()
    {
        $campaignId = \App::make('campaignId');
        Initiatechars::where('sessionid', $campaignId)->delete();
        return response()->json(['success' => true]);
    }

    public function updateHP(Request $request , $campaignIdCiphered , $characterId)
    {
        $campaignId = \App::make('campaignId');
        $record = Initiatechars::where('sessionid', operator: $campaignId)->findOrFail($characterId);
        $record->hp = $request->input('hp');
        $record->save();

        return response()->json(['success' => true]);
    }


    public function updateRoundCounter(Request $request){
        $request->validate([
            'newIndex' => 'nullable|integer',
            'newRound' => 'nullable|integer'
        ]);
        try {
            \DB::transaction(function () use ($request) {
                $campaignId = \App::make('campaignId');
                Campaign::where('id', $campaignId)->update([
                    'inittableindex' => $request->input('newIndex'),
                    'inittableround' => $request->input('newRound'),
                ]);
            });
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update campaign data.'], 500);
        }
    }

    public function getRoundCounter(){
        $campaignId = \App::make('campaignId');

        $initTableIndex = Campaign::where('id', $campaignId)->value('inittableindex');
        $initTableRound = Campaign::where('id', $campaignId)->value('inittableround');
        
        return response()->json([
            'inittableindex' => $initTableIndex,
            'inittableround' => $initTableRound
        ]);
    }
}
