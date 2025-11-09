<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    public function index()
    {
        return view('search');
    }

    public function search(Request $request)
{
    $query = $request->get('query');
    $type = $request->get('type');
    
    if ($type == 'class') {
        $url = 'https://www.dnd5eapi.co/api/features';
    } elseif ($type == 'monster') {
        $url = 'https://www.dnd5eapi.co/api/monsters';
    } elseif ($type == 'equipment') {
        $url = 'https://www.dnd5eapi.co/api/equipment';
    } elseif ($type == 'magic-items') {
        $url = 'https://www.dnd5eapi.co/api/magic-items';
    } else {
        $url = 'https://www.dnd5eapi.co/api/spells';
    }

    $response = Http::get($url);
    $results = collect($response->json()['results']);
    if (trim($query) === '') {
        $results = $results->values();
    } else {
        $results = $results->filter(function ($item) use ($query) {
            return str_contains(strtolower($item['name']), strtolower($query));
        })->values();
    }

    return response()->json($results);
}

    public function details(Request $request)
    {
        $url = 'https://www.dnd5eapi.co' . $request->get('url');
        $response = Http::get($url);

        return response()->json($response->json());
    }
}
