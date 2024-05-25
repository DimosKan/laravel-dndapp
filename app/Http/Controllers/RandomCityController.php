<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomCityController extends Controller
{
    public function generate(Request $request)
    {
        $type = $request->input('type');
        $location = $request->input('location');
        $apiKey = env('OPENAI_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => "gpt-3.5-turbo",
            'messages' => [
                ["role" => "system", "content" => "You are a Dungeons and Dragons helper, a trusty dm guide"],
                ["role" => "user", "content" => "Give me a nice detailed description of a $type $location . Name it yourself, I want you to give some special characteristics or impressive structures, consider Transportation Breakpoint, Access Chokepoint, Primary Industries, City Defenses (if it has), crime rate, Centers of Worship (small/large shrine, small temple/church, large temple/ church (describe it)). Economic situation. Main sights etc. Don't use markdown also don't give anything not necessery such as 'welcome to bla bla city' just infos and live descriptions"]
            ],
            'max_tokens' => 1000,
            'temperature' => 0.8,
            'top_p' => 1,
            'n' => 1,
        ]);        
        if ($response->successful()) {
            $responseData = $response->json();
            $name = $responseData['choices'][0]['message']['content'];
        
            return response()->json(['name' => $name]);
        } else {
            return response()->json(['error' => 'Failed to generate name'], 500);
        }
    }
}
