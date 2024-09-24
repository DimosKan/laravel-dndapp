<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\Helper;

class DecryptCampaignId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $campaignId = request()->route('campaignId');

        //info($campaignId.'   ' .$request->fullUrl());
        
        
        if($campaignId == 0){
            return $next($request);
        } else { 
            $decryptedCampaignId = Helper::decipher($campaignId);

            \App::bind('campaignId', function () use ($decryptedCampaignId) {
                return $decryptedCampaignId;
            });


            return $next($request);
            
        }
    }
}
