<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Initiatechars;

class CoordsManager extends Controller
{

    public function update(Request $request){
        $pawnId = $request->route('pawnId');
        $newcoords = $request->input('newcoords');
        $record = Initiatechars::findOrFail($pawnId);
        $record->coords = $newcoords;
        $record->save();
    }

    public function get(Request $request){
        $campaignId = request()->route('campaignId');
        $initiaterecords = Initiatechars::where('sessionid', $campaignId)->orderBy('initiateroll','desc')->get();
        return response()->json($initiaterecords);
    }
}
