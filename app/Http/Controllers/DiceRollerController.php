<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiceRollerController extends Controller
{
    public function index()
    {
        return view('mainpage');
    }

    public function roll(Request $request)
    {
        $dice = $request->input('dice');
        $quantities = $request->input('quantity');
        $totalResult = 0;
    
        foreach ($dice as $key => $die) {
            $quantity = $quantities[$key];
            $result = 0;
    
            for ($i = 0; $i < $quantity; $i++) {
                $result += rand(1, $die);
            }
    
            $totalResult += $result;
        }
    
        return view('mainpage', ['result' => $totalResult]);
    }
    
    
}
