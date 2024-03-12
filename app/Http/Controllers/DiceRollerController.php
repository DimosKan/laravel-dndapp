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
        $characters = $request->session()->get('characters', []);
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
        Session::put('result', $totalResult);
        return view('mainpage', compact('characters', 'result'));
    }
    
    
}

