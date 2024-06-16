<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sortableSession;
class SortableController extends Controller
{
    public function get(Request $request)
    {
        
        $result = sortableSession::where('sessionid', 1)
                   ->orderBy('sortablestring', 'asc')
                   ->first();
        $result = $result->sortablestring;
        return response()->json(['sortableData' => $result]);
    }

    public function store(Request $request)
    {
        // Validate the request data, assuming sortabledata is required
        $validatedData = $request->validate([
            'sortabledata' => 'required|string',
        ]);

        // Check if a record with sessionid 1 exists
        $sortableSession = sortableSession::where('sessionid', 1)->first();

        // If a record with sessionid 1 exists, update it; otherwise, create a new one
        if ($sortableSession) {
            $sortableSession->update(['sortabledata' => $validatedData['sortabledata']]);
        } else {
            sortableSession::create([
                'sessionid' => 1,
                'sortabledata' => $validatedData['sortabledata']
            ]);
        }

        return response()->json(['message' => 'Sortable data saved successfully']);
    }
}
