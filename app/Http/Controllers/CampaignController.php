<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\campaign;
use App\Models\user;
use App\Models\usercampaign;

class CampaignController extends Controller
{
    public function create(Request $request)
    {

        $request->validate([
            'CampaignName' => 'required|string|max:255',
        ]);

        Campaign::create([
            'CampaignName' => $request->CampaignName,
            'CampaignOwner' => $request->user()->name,
        ]);
        // Redirect back with success message or wherever you want
        return redirect()->back()->with('success', 'Campaign created successfully.');
    }
}
