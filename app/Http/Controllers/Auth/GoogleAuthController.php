<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                // If user exists, link their Google ID and ensure email is verified
                $user->update(['google_id' => $googleUser->id]);
                if (!$user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                }
                Auth::login($user);
            } else {
                // If brand new user, create their account
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => Hash::make(Str::random(24)), // Generate a secure random password
                    'email_verified_at' => now(), // Google emails are pre-verified!
                ]);
                Auth::login($user);
            }

            return redirect()->intended('dashboard');
            
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google authentication failed. Please try again.');
        }
    }
}