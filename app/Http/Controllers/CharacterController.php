<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Initiatechars;
use Illuminate\Support\Facades\Auth;

class CharacterController extends Controller
{
    public function index($campaignId)
    {
        return view('mainpage', compact('campaignId'));
    }

    public function getCharacters($campaignId)
    {
        $initiaterecords = Initiatechars::where('sessionid', $campaignId)->orderBy('initiateroll', 'desc')->get();
        return response()->json($initiaterecords);
    }

    public function addCharacter(Request $request, $campaignId)
    {
        $initchar = new Initiatechars;
        $initchar->sessionid = $campaignId;
        $initchar->nickname = $request->input('name');
        $initchar->hp = $request->input('hp');
        $initchar->initiateroll = $request->input('init');
        $initchar->coords = '1,1';
        $initchar->save();

        return response()->json($initchar);
    }

    public function removeCharacter($campaignId, $characterId)
    {
        $record = Initiatechars::where('sessionid', $campaignId)->findOrFail($characterId);
        $record->delete();
        return response()->json(['success' => true]);
    }

    public function resetTable($campaignId)
    {
        Initiatechars::where('sessionid', $campaignId)->delete();
        return response()->json(['success' => true]);
    }

    public function updateHP(Request $request, $campaignId, $characterId)
    {
        $record = Initiatechars::where('sessionid', $campaignId)->findOrFail($characterId);
        $record->hp = $request->input('hp');
        $record->save();

        return response()->json(['success' => true]);
    }
}
