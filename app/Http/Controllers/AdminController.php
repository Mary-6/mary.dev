<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Projects' => Project::count(),
                'Experience entries' => Experience::count(),
                'Skills' => Skill::count(),
                'Education entries' => Education::count(),
                'Services' => Service::count(),
                'Activities' => Activity::count(),
                'Unread messages' => ContactMessage::where('is_read', false)->count(),
            ],
        ]);
    }

    public function editProfile()
    {
        return view('admin.profile', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max:80'],
            'full_name' => ['required', 'string', 'max:160'],
            'headline' => ['required', 'string', 'max:190'],
            'location' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'github' => ['nullable', 'url', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_intro' => ['required', 'string', 'max:1000'],
            'about' => ['required', 'string', 'max:8000'],
            'availability' => ['nullable', 'boolean'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cv_file' => ['nullable', 'mimes:pdf', 'max:10240'],
            'current_password' => ['required_with:new_password', 'nullable', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:10', 'confirmed'],
        ]);

        foreach (['brand', 'full_name', 'headline', 'location', 'email', 'phone', 'whatsapp', 'linkedin', 'github', 'hero_title', 'hero_intro', 'about'] as $key) {
            Setting::put($key, $data[$key] ?? '');
        }
        Setting::put('availability', $request->boolean('availability') ? '1' : '0');

        if ($request->hasFile('profile_photo')) {
            Setting::put('profile_photo', $request->file('profile_photo')->store('profile', 'public'));
        }
        if ($request->hasFile('cv_file')) {
            Setting::put('cv_path', $request->file('cv_file')->store('cv', 'public'));
        }
        if (! empty($data['new_password'])) {
            Auth::user()->update(['password' => Hash::make($data['new_password'])]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function messages()
    {
        return view('admin.messages', ['messages' => ContactMessage::latest()->paginate(20)]);
    }

    public function markMessageRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }
}
