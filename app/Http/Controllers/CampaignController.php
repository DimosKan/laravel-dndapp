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
        try {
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
    
            return redirect('/mysessionlist')->with('success', 'Campaign created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An error occurred while creating the campaign. Please try again.']);
        }
    }
    

public function sessionLoader(Request $request){
    $campaignId = request()->route('id');
    $userId = Auth::id();
    $userCampaigns = UserCampaign::where('userId',$userId)->where('campaignId' , $campaignId)->get();
    if (!$userCampaigns){
        return response()->json(['message' => 'You are not part of this campaign.']);
    }
    return view('mainpage');
}

public function show()
{
        $userId = Auth::id();

        $userCampaigns = UserCampaign::where('userId', $userId)->with('campaign')->get();

        $campaigns = [];
        
        foreach ($userCampaigns as $userCampaign) {
            $campaign = $userCampaign->campaign;
            $campaigns[] = [
                'id'=> $campaign->id,
                'CampaignName' => $campaign->CampaignName,
                'CampaignOwner' => $campaign->CampaignOwner,
            ];
        }
        return response()->json(['campaigns' => $campaigns]);
}

public function delete($id)
{
    $user = Auth::user();
    $campaign = Campaign::findOrFail($id);

    if ($campaign->owner_id == $user->id) {
        UserCampaign::where('campaign_id', $campaign->id)->delete();
        $campaign->delete();

        return response()->json(['message' => 'Campaign and associated entries deleted.']);
    } else {
        UserCampaign::where('userId', $user->id)
                    ->where('campaignId', $campaign->id)
                    ->delete();

        return response()->json(['message' => 'Your entry for this campaign deleted.']);
    }
}

public function leaveCampaign($id)
{
    $user = Auth::user();
    $campaign = Campaign::findOrFail($id);

    UserCampaign::where('userId', $user->id)
                ->where('campaignId', $campaign->id)
                ->delete();

    return response()->json(['message' => 'You have left this campaign.']);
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
        'campaignId' => 'required|exists:campaigns,id'
    ]);
    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()->first()], 422);
    }

    $receiver = User::where('email', $request->email)->first();

    if (!$receiver) {
        return response()->json(['error' => 'User with this email does not exist.'], 404);
    }

    $sender = Auth::user();

    if ($receiver->id == $sender->id) {
        return response()->json(['error' => 'You cannot invite yourself.'], 422);
    }

    $campaign = Campaign::find($request->campaignId);
    if ($campaign->owner_id != $sender->id) {
        return response()->json(['error' => 'You can only invite users to campaigns you own.'], 403);
    }

    $existingInvitation = Invitation::where('senderId', $sender->id)
    ->where('receiverId', $receiver->id)
    ->where('campaignId', $campaign->id)
    ->first();

    if ($existingInvitation) {
    return response()->json(['error' => 'User is already invited to this campaign.'], 422);
    }

    $invitation = Invitation::create([
        'senderId' => $sender->id,
        'receiverId' => $receiver->id,
        'campaignId' => $request->campaignId,
    ]);

    return response()->json(['message' => 'User invited.']);
}

    public function checkInvitations()
    {
        $user = Auth::user();
        $invitations = $user->receivedInvitations()->with('campaign')->get();

        return response()->json(['invitations' => $invitations]);
    }

    public function respondInvitation(Request $request, $id)
    {
        $invitation = Invitation::findOrFail($id);
        $userId = Auth::id();

        if ($request->action === 'join') {
            UserCampaign::create([
                'userId' => $userId,
                'campaignId' => $invitation->campaignId,
            ]);
        }

        $invitation->delete();

        return response()->json(['message' => 'Invitation response recorded.']);
    }

    public function getMembers($id)
    {
        $threshold = Carbon::now()->subMinutes(1); 
        $members = UserCampaign::where('campaignId', $id)
                                ->with('user')
                                ->get()
                                ->map(function ($member) use ($threshold) {
                                    $member->is_online = $member->last_active >= $threshold;
                                    return $member;
                                });

        return response()->json($members);
    }

        public function trackUser(Request $request, $id)
        {
            $userId = Auth::id();

            UserCampaign::updateOrCreate(
                ['userId' => $userId, 'campaignId' => $id],
                ['last_active' => Carbon::now()]
            );

            return response()->json(['status' => 'success']);
        }

        public function promoteMember(Request $request, $campaignId, $userId)
        {
            $userCampaign = UserCampaign::where('campaignId', $campaignId)
                                        ->where('userId', $userId)
                                        ->first();
    
            if ($userCampaign) {
                $userCampaign->isMod = 1;
                $userCampaign->save();
            }
    
            return response()->json(['status' => 'success']);
        }
    
        public function demoteMember(Request $request, $campaignId, $userId)
        {
            $userCampaign = UserCampaign::where('campaignId', $campaignId)
                                        ->where('userId', $userId)
                                        ->first();
    
            if ($userCampaign) {
                $userCampaign->isMod = 0;
                $userCampaign->save();
            }
    
            return response()->json(['status' => 'success']);
        }

        public function checkOwnership(Request $request, $campaignId, $userId)
        {
            $currentUserId = Auth::id();
    
            $isOwner = Campaign::where('id', $campaignId)
                        ->where('owner_id', $currentUserId)
                        ->exists();
    
            if ($isOwner && $currentUserId != $userId) {
                return response()->json(['isOwner' => true]);
            }
    
            return response()->json(['isOwner' => false]);
        }

        public function campaignName(Request $request){
            $campaign = Campaign::findOrFail($campaignId);
            return view('mainpage', ['campaign' => $campaign]);
        }

}

