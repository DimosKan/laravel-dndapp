<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DiceRollerController extends Controller
{
    public function index()
    {
        session(['result' => $totalResult]);
        
        return redirect()->route('mainpage');
    }

    public function roll(Request $request)
{
    $dice = $request->input('dice');
    $quantities = $request->input('quantity');
    $totalResult = 0;
    $results = []; 
    
    foreach ($dice as $key => $die) {
        $quantity = $quantities[$key];
        $result = 0;
    
        for ($i = 0; $i < $quantity; $i++) {
            $roll = rand(1, $die);
            $result += $roll;
            $results[] = $roll;
        }
    
        $totalResult += $result;
    }

    // Update session with necessary data
    Session::put('result', $totalResult);
    Session::put('dice_results', $results);
    
    // Return JSON response with necessary data
    return response()->json([
        'result' => $totalResult,
    ]);
}
    
    
}

