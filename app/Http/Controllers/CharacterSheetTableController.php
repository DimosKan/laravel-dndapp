<?php

namespace App\Http\Controllers;

use App\Models\CharacterSheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class CharacterSheetTableController extends Controller
{

    public function viewCharacterSheetTable(){
        return view('charactersheettable');
    }

    public function getCharacterSheetPage(){
        return view('charactersheet');
    }

    public function getCharacterSheetsAsDM(){
        $campaignId = \App::make('campaignId');
        $rowOutput = CharacterSheet::where('campaignId',$campaignId);
        return $rowOutput;
    }

    public function getCharacterSheet(Request $request){
        $campaignId = \App::make("campaignId");
        $userId = Auth::id();

        $characterSheetId = $request->input("characterSheetId");

        $sheetRow = CharacterSheet::where('userId', $userId)
            ->where('id', $characterSheetId)
            ->where('campaignId', $campaignId)
            ->select('jsondirectory')
            ->first();
        return $sheetRow;
    }

    public function createCharacterSheet(Request $request){
        $campaignId = \App::make("campaignId");
        $userId = Auth::id();
        $username = $request->user()["name"];
        $title = $request->input('Title')??'placeholder';
    
        $newCharacterSheet = CharacterSheet::create([
            'campaignId' => $campaignId,
            'userId' => $userId,
            'Title' => $title,
            'username' => $username,
            'jsondirectory' => '{}',
        ]);
    
        return response()->json($newCharacterSheet->id);
    }
    

    public function updateCharacterSheet(Request $request){
        $newjson = $request->input("jsonstructure");
        $campaignId = \App::make("campaignId");
        $userId = Auth::id();
        $characterSheetId = $request->input("characterSheetId");
        $check = CharacterSheet::where('userId',$userId)->where('id',$characterSheetId)->where('campaignId', $campaignId)->update(['jsondirectory'=> $newjson]);
        return $check;
    }

    public function deleteCharacterSheet(Request $request){
        $campaignId = \App::make("campaignId");
        $userId = Auth::id();
        $characterSheetId = $request->input("characterSheetId");
        $sheetRow = CharacterSheet::where('userId',$userId)->where('id',$characterSheetId)->where('campaignId', $campaignId)->delete();
        return $sheetRow;

    }

    public function loadCharacterSheets(Request $request){
        $campaignId = \App::make("campaignId");
        $userId = Auth::id();
        $rowResult = CharacterSheet::where('userId',$userId)->where('campaignId', $campaignId)->get();
        return $rowResult;
    }
}
