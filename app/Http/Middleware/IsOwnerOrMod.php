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
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $userId = Auth::id();
        $campaignId = $request->route('id');

        $isOwner = Campaign::where('id', $campaignId)
                           ->where('owner_id', $userId)
                           ->exists();
                           //info($isOwner);
                           info($campaignId);
                           info($userId);
        $isMod = UserCampaign::where('campaignId', $campaignId)
                             ->where('userId', $userId)
                             ->where('isMod', 1)
                             ->exists();
                             //info($isMod);
                             info($campaignId);
                             info($userId);
        if ($isOwner || $isMod) {
            return $next($request);
        }

        throw new \Exception("Not Authorized");
    }
}
