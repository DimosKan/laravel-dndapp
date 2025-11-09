<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\DiceRoll;

class DiceRollerController extends Controller
{
    public function getRollLog(Request $request)
    {
        $campaignId = \App::make('campaignId');
        $diceRollLogs = DiceRoll::where('campaignId', $campaignId)
        ->orderBy('id', 'desc')
        ->paginate(5);
        return response()->json($diceRollLogs);
    }


    public function roll(Request $request)
    {
        $userId = Auth::id();
        $username = $request->user()["name"];
        $campaignId = \App::make('campaignId');
        
        $dice = $request->input('dice');
        $quantities = $request->input('quantity');
        
        $totalResult = 0;
        $results = []; 
        
        $formattedDiceInfo = [];
        
        foreach ($dice as $key => $die) {
            $quantity = $quantities[$key];
            $result = 0;
        
            for ($i = 0; $i < $quantity; $i++) {
                $roll = rand(1, $die);
                $result += $roll;
                $results[] = $roll;
            }
        
            $totalResult += $result;
            
            $formattedDiceInfo[] = "{$quantity}xD{$die}";
        }
        
        $diceInfoString = implode(', ', $formattedDiceInfo);

        DiceRoll::create([
            'campaignId' => $campaignId,
            'userId' => $userId,
            'username' => $username,
            'dicetype' => $diceInfoString,
            'dicenum' => count($dice),
            'result' => $totalResult,
        ]);

        return response()->json([
            'result' => $totalResult,
            'diceInfo' => $diceInfoString
        ]);
    }
}


