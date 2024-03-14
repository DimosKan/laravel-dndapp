<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class NameGeneratorController extends Controller
{
    public function generate(Request $request)
    {
        try {
            $race = $request->input('race');
            $apiKey = env('OPENAI_API_KEY');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->post('https://api.openai.com/v1/engines/text-davinci-002/completions', [
                'prompt' => "Generate a single name and last name for a $race character.",
                'max_tokens' => 50, // Adjust as needed
                'temperature' => 0.5, // Adjust as needed
                'top_p' => 1,
                'n' => 1,
                'stop' => ['\n']
            ]);

            if ($response->successful()) {
                $name = $response->json('choices.0.text');
                return response()->json(['name' => $name]);
            } else {
                return response()->json(['error' => 'Failed to generate name'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}


