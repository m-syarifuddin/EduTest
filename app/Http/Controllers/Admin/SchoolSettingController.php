<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolSettingController extends Controller
{
    public function edit()
    {
        $settings = SchoolSetting::firstOrNew(
            [],
            ['school_name' => 'EduTest']
        );

        return inertia('Admin/Settings/Edit', [
            'settings' => $settings,
            'logoUrl' => $settings->logo_path
                ? Storage::disk('public')->url($settings->logo_path)
                : null,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|max:2048',
            'remove_logo' => 'nullable|boolean',
        ]);

        $settings = SchoolSetting::firstOrNew([], ['school_name' => 'EduTest']);
        $oldLogoPath = $settings->logo_path;
        $logoPath = $oldLogoPath;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('school', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $logoPath = null;
        }

        $settings->fill([
            'school_name' => $validated['school_name'],
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'logo_path' => $logoPath,
        ]);
        $settings->save();

        if ($oldLogoPath && $logoPath !== $oldLogoPath) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()->route('admin.settings.edit');
    }
}
