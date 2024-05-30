<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Initiatechars;
use App\Events\InitiateTableRowAdded;
class CharacterController extends Controller
{
    public function index(Request $request)
    {

        $initiaterecords = Initiatechars::where('sessionid', 1)->orderBy('initiateroll','desc')->get();
        if ($request->ajax()) {
            return response()->json($initiaterecords);
        } else {
            return view('mainpage', compact('initiaterecords'));
        }
    }

    public function addCharacter(Request $request)
    {
        if (is_null($request->input('init')) || is_null($request->input('hp'))){
            return redirect()->back()->with('error','Not a number');
        }

        $initchar = new Initiatechars;
        $initchar->sessionid = 1;
        $initchar->nickname = $request->input('name');
        $initchar->hp = $request -> input('hp') ; 
        $initchar->initiateroll = $request->input('init');
        $initchar->coords = '1,1';
        $initchar->save();
        InitiateTableRowAdded::dispatch($initchar);
        // event(new InitiateTableRowAdded(
            
        // ));
        return response()->json($initchar);
    }

    public function removeCharacter(Request $request, $id)
    {
        $record = Initiatechars::findOrFail($id);
        $record->delete();
    }

    public function resetTable(Request $request)
    {
        Initiatechars::where('sessionid', 1)->delete();
    }

    public function updateHP(Request $request, $id)
    {
        if (is_null($request->input('hp'))){
            return redirect()->back()->with('error','Not a number');
        }
        $record = Initiatechars::findOrFail($id);
        $newHP = $request->input('hp');
        $record->hp = $newHP;
        $record->save();
        
        return response()->json(['success' => true]);
        
    }
}
