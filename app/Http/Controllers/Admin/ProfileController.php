<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Profile::firstOrCreate([], ['full_name' => 'Gempur Budi Anarki']);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'short_bio' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'github_secondary_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'cv_url' => 'nullable|string|max:255',
            'available_status' => 'nullable|string|max:50',
            'avatar' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'hero_image' => 'nullable|image|mimes:jpeg,png,webp|max:4096',
            'education' => 'nullable|array',
            'organizations' => 'nullable|array',
        ]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) Storage::disk('public')->delete($profile->avatar);
            $validated['avatar'] = $request->file('avatar')->store('uploads', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image) Storage::disk('public')->delete($profile->hero_image);
            $validated['hero_image'] = $request->file('hero_image')->store('uploads', 'public');
        }

        // Memproses data organisasi agar data bertipe boolean dan icon terisi dengan benar
        $orgs = [];
        if ($request->has('organizations')) {
            foreach ($request->input('organizations', []) as $org) {
                if (empty($org['role']) || empty($org['org'])) continue;
                $orgs[] = [
                    'role' => $org['role'],
                    'org' => $org['org'],
                    'icon' => $org['icon'] ?? '📌',
                    'highlight' => filter_var($org['highlight'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ];
            }
        }
        $validated['organizations'] = $orgs;

        // Memproses data pendidikan agar terstruktur
        $edus = [];
        if ($request->has('education')) {
            foreach ($request->input('education', []) as $edu) {
                if (empty($edu['school']) || empty($edu['level'])) continue;
                $edus[] = [
                    'school' => $edu['school'],
                    'level' => $edu['level'],
                    'year' => $edu['year'] ?? '—',
                    'icon' => $edu['icon'] ?? '📚',
                ];
            }
        }
        $validated['education'] = $edus;

        $profile->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
