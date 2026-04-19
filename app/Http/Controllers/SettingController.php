<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache; // <-- 1. Added the Cache tool here

class SettingController extends Controller
{
    private function checkAdmin()
    {
        if (Auth::user()->email !== 'seremalahodariadmin@gmail.com') {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Helper to get settings as key=>value array
     */
    private function getSettings()
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    /**
     * Helper to update multiple settings
     */
    private function updateSettings(array $data)
    {
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? ''] // Handle null values safely
            );
        }
    }

    // --- GENERAL SETTINGS ---

    public function indexGeneral()
    {
        $this->checkAdmin();
        $settings = $this->getSettings();
        $activeTab = 'general';
        return view('admin.settings.general', compact('settings', 'activeTab'));
    }

    public function updateGeneral(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'store_name' => 'required|string|max:255',
            'support_email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'currency' => 'required|string|max:10',
        ]);

        $this->updateSettings($data);

        // 2. Clear the memorized currency so the website updates instantly!
        Cache::forget('system_currency');

        return back()->with('success', 'General settings updated successfully!');
    }

    // --- SHIPPING SETTINGS ---

    public function indexShipping()
    {
        $this->checkAdmin();
        $settings = $this->getSettings();
        $activeTab = 'shipping';
        return view('admin.settings.shipping', compact('settings', 'activeTab'));
    }

    public function updateShipping(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'free_delivery_threshold' => 'nullable|numeric|min:0',
            'pickup_enabled' => 'required|in:yes,no',
            'delivery_zones' => 'nullable|string',
        ]);

        $this->updateSettings($data);

        return back()->with('success', 'Shipping settings updated successfully!');
    }
}