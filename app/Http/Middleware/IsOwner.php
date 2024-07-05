<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign; 

class IsOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): response
    {
            $userId = Auth::id();
            $campaignId = $request->route('id');
    
            $count = Campaign::where('id', $campaignId)
            ->where('owner_id', $userId)
            ->count();
    
            // App::bind('isOwner',function() use ($count){
            //     return $count;
            // });
            if ($count != 1 ){
                throw new \Exception;
            }
    
        return $next($request);
    }
}
