<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'whatsapp' => 'nullable|string|max:50',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'dark_color' => 'nullable|string|max:20',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'hero_badge' => 'nullable|string|max:255',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
            'guarantee_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'guarantee_title' => 'nullable|string|max:255',
            'guarantee_text' => 'nullable|string|max:1000',
        ]);

        $imageFields = ['logo', 'footer_logo', 'hero_image', 'guarantee_image'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $old = Setting::get($field);
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                $validated[$field] = $request->file($field)->store('settings', 'public');
            }
        }

        foreach ($validated as $key => $value) {
            if (in_array($key, $imageFields) && !$request->hasFile($key)) {
                continue;
            }
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Paramètres mis à jour avec succès.');
    }
}
