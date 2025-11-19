<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;


class SettingsController extends Controller
{
    public function index()
    {
        $setting = Settings::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|string|email|max:255',
            'store_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $setting = Settings::first();

        if (!$setting) {
            $setting = Settings::create([
                'store_name' => $request->store_name,
                'store_email' => $request->store_email,
                'store_phone' => $request->store_phone,
                'store_address' => $request->store_address,
                'logo' => null, // keyin logo qo'shamiz
            ]);
        }

        // Logo ishlov berish
        $logoName = $setting->logo ?? null;
        if ($request->hasFile('logo')) {
            $logoName = time().'_'.$request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('uploads/images'), $logoName);
        }

        // Yozuvni update qilish
        $setting->update([
            'store_name' => $request->store_name,
            'store_email' => $request->store_email,
            'store_phone' => $request->store_phone,
            'store_address' => $request->store_address,
            'logo' => $logoName,
        ]);

        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');

    }
}
