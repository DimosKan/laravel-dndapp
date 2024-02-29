<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(Request $request)
    {
        $characters = $request->session()->get('characters', []);
        usort($characters, function ($a, $b) {
            return $a['init'] <=> $b['init'];
        });

        return view('mainpage', compact('characters'));
    }

    public function addCharacter(Request $request)
    {
        $characters = $request->session()->get('characters', []);
        $characters[] = [
            'id' => uniqid(),
            'name' => $request->input('name'),
            'hp' => $request->input('hp'),
            'init' => $request->input('init'),
        ];

        $request->session()->put('characters', $characters);

        return redirect()->route('mainpage');
    }

    public function removeCharacter(Request $request, $id)
    {
        $characters = $request->session()->get('characters', []);
        $characters = array_filter($characters, function ($character) use ($id) {
            return $character['id'] != $id;
        });

        $request->session()->put('characters', $characters);

        return response()->json(['success' => true]);
    }

    public function resetTable(Request $request)
    {
        $request->session()->forget('characters');

        return response()->json(['success' => true]);
    }

    public function updateHP(Request $request, $id)
    {
        $characters = $request->session()->get('characters', []);
        foreach ($characters as &$character) {
            if ($character['id'] === $id) {
                $character['hp'] = $request->input('hp');
                break;
            }
        }
        $request->session()->put('characters', $characters);
        return response()->json(['success' => true]);
    }
}
