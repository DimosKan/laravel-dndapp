<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
use App\Models\UserCampaign; 

class IsOwnerOrMod
{
    public function handle($request, Closure $next)
    {
        $userId = Auth::id();
        $campaignId = \App::make('campaignId');
        
        $isOwner = Campaign::where('id', $campaignId)
                           ->where('owner_id', $userId)
                           ->exists();
        $isMod = UserCampaign::where('campaignId', $campaignId)
                             ->where('userId', $userId)
                             ->where('isMod', 1)
                             ->exists();

        if ($isOwner || $isMod) {
            return $next($request);
        } else {
            throw new \Exception("Not Authorized");
        }

    }
}
