<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Campaign;
use App\Models\UserCampaign;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/mysessionlist');
        }
    
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }
    
    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/mysessionlist');
    }

    public function logout(Request $request)
    {
        auth()->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function isOwner(Request $request){
        $userId = Auth::id();
        $campaignId = $request->route('id');

        $count = Campaign::where('id', $campaignId)
        ->where('owner_id', $userId)
        ->count();

        // App::bind('isOwner',function() use ($count){
        //     return $count;
        // });
        return $count;
    }

    public function isMod(Request $request){

        $userId = Auth::id();
        $campaignId = $request->route('id');
    
        $userCampaign = UserCampaign::where('campaignId', $campaignId)
                                    ->where('userId', $userId)
                                    ->first(['isMod']);
    
        if (!$userCampaign) {
            throw new \Exception("User is not associated with this campaign or campaign does not exist.");
        }
        
        return $userCampaign['isMod'];
    }
}
