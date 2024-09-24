<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DiceRollerController extends Controller
{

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
    
    return response()->json([
        'result' => $totalResult,
    ]);
}
    
    
}

