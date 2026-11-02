<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private array $allowedSettings = [
        'store_name',
        'store_email',
        'store_phone',
        'store_address',
        'instagram_url',
        'whatsapp_number',
        'shipping_cost',
        'free_shipping_threshold',
        'currency',
        'about_artist',
    ];

    public function index()
    {
        $settings = Setting::whereIn('key', $this->allowedSettings)
            ->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:150',
            'store_email' => 'nullable|email|max:255',
            'store_phone' => 'nullable|string|max:30',
            'store_address' => 'nullable|string|max:500',
            'instagram_url' => 'nullable|url|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'shipping_cost' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'about_artist' => 'nullable|string|max:5000',
        ]);

        foreach ($this->allowedSettings as $key) {
            if (array_key_exists($key, $validated)) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $validated[$key],
                        'type' => in_array($key, [
                            'shipping_cost',
                            'free_shipping_threshold',
                        ]) ? 'number' : 'text',
                    ]
                );
            }
        }

        return back()->with('success', 'Store settings saved successfully.');
    }
}