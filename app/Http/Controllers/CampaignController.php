<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\User;
use App\Models\UserCampaign;
use App\Models\Time;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Invitation;
use Illuminate\Support\Facades\Validator;

class CampaignController extends Controller
{
    public function create(Request $request)
    {

        DB::transaction(function () use ($request) {
            $campaign = Campaign::create([
                'CampaignName' => $request->CampaignName,
                'CampaignOwner' => $request->user()->name,
                'owner_id' => $request->user()->id,
            ]);

                $now = Carbon::now();
                $time = Time::create([
                    'year' => $now->year,
                    'month' => $now->month,
                    'day' => $now->day,
                    'hour' => $now->hour,
                    'minute' => $now->minute,
                    'second' => $now->second,
                    'date' => $now->toDateString(),
                ]);
    
            $campaign->time()->save($time);
            $request->user()->campaigns()->attach($campaign->id);
        });
    
        return redirect()->back()->with('success', 'Campaign created successfully.');
}

public function show()
{
        $userId = Auth::id();

        $userCampaigns = UserCampaign::where('userId', $userId)->with('campaign')->get();

        $campaigns = [];
        
        foreach ($userCampaigns as $userCampaign) {
            $campaign = $userCampaign->campaign;
            $campaigns[] = [
                'CampaignName' => $campaign->CampaignName,
                'CampaignOwner' => $campaign->CampaignOwner,
            ];
        }
        info($campaign);
        return response()->json(['campaigns' => $campaigns]);
}

public function index()
{
    $user = Auth::user();
    $campaigns = $user->campaigns()->with('owner')->get();
    return view('campaigns', compact('campaigns'));
}

public function sendInvitation(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()->first()], 422);
    }

    $receiver = User::where('email', $request->email)->first();

    if (!$receiver) {
        return response()->json(['error' => 'User with this email does not exist.'], 404);
    }

    $sender = Auth::user();
    $campaignId = 1; // Replace with your actual logic to get campaignId

    $invitation = Invitation::create([
        'senderId' => $sender->id,
        'receiverId' => $receiver->id,
        'campaignId' => $campaignId,
    ]);

    return response()->json(['message' => 'User invited.']);
}

public function checkInvitations()
{
    $user = Auth::user();
    $invitations = $user->receivedInvitations()->with('campaign')->get();

    return response()->json(['invitations' => $invitations]);
}
}
