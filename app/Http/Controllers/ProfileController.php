<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Account deleted successfully. You can come back at any time!');
    }

    /**
     * Update the user's default shipping address.
     */
    public function updateAddress(Request $request)
    {
        $request->validate([
            'delivery_type' => 'required|in:door,pickup',
        ]);

        $user = $request->user();

        if ($request->delivery_type === 'door') {
            $request->validate([
                'door_phone' => 'required|string|max:20',
                'door_county' => 'required|string|max:100',
                'door_constituency' => 'required|string|max:100',
                'door_ward' => 'required|string|max:100',
                'door_street' => 'required|string|max:255',
                'door_house' => 'required|string|max:255',
            ]);
            
            $user->phone = $request->door_phone;
            $user->city = ucfirst($request->door_county);
            $user->address = $request->door_house . ', ' . $request->door_street . ', ' . 
                             ucfirst($request->door_ward) . ', ' . ucfirst($request->door_constituency) . ', ' . 
                             ucfirst($request->door_county);
                             
        } else {
            $request->validate([
                'pickup_phone' => 'required|string|max:20',
                'pick_county' => 'required|string|max:100',
                'station_id' => 'required|string|max:255',
            ]);
            
            $user->phone = $request->pickup_phone;
            $user->city = ucfirst($request->pick_county);
            $user->address = 'Pickup Station: ' . $request->station_id;
        }

        $user->save();

        // Redirects strictly back to the dashboard top view (no anchor tags)
        return back()->with('success', 'Default shipping address updated successfully!');
    }
}