<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserCampaign;

class IsCampaignMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $campaignId = \App::make('campaignId');
        $userId = Auth::id();

        $isMember = UserCampaign::where('campaignId', $campaignId)
                                ->where('userId', $userId)
                                ->exists();

        if (!$isMember) {
            throw new \Exception("Not Authorized");
        }

        return $next($request);
    }
}
