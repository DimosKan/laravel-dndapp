<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Initiatechars;

class CoordsManager extends Controller
{

    public function update(Request $request, $id){
        $newcoords = $request->input('newcoords');
        $record = Initiatechars::findOrFail($id);
        $record->coords = $newcoords;
        $record->save();
    }

    public function get(Request $request){
        $campaignId = request()->route('id');
        $initiaterecords = Initiatechars::where('sessionid', $campaignId)->orderBy('initiateroll','desc')->get();
        return response()->json($initiaterecords);
    }
}
