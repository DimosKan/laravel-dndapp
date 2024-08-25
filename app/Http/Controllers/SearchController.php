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
    
    // Determine the API URL based on the type
    if ($type == 'class') {
        $url = 'https://www.dnd5eapi.co/api/features';
    } elseif ($type == 'monster') {
        $url = 'https://www.dnd5eapi.co/api/monsters';
    } else {
        $url = 'https://www.dnd5eapi.co/api/spells';
    }

    $response = Http::get($url);
    $results = collect($response->json()['results']);

    // If the query is a space, return all results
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
