<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');

        return view('home', [
            'settings' => $settings,
            'projects' => Project::where('visible', true)->orderBy('sort_order')->get(),
            'experiences' => Experience::orderBy('sort_order')->get(),
            'skills' => Skill::orderBy('sort_order')->get()->groupBy('category'),
            'education' => Education::orderBy('sort_order')->get(),
            'services' => Service::orderBy('sort_order')->get()->groupBy('category'),
            'volunteers' => Activity::where('type', 'volunteer')->orderBy('sort_order')->get(),
            'achievements' => Activity::where('type', 'achievement')->orderBy('sort_order')->get(),
        ]);
    }

    public function showProject(Project $project)
    {
        abort_unless($project->visible, 404);

        return view('project-show', [
            'project' => $project,
            'settings' => Setting::pluck('value', 'key'),
        ]);
    }

    public function downloadCv()
    {
        $path = Setting::getValue('cv_path');
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, 'MANYI-JI-BIH-FRU-CV.pdf');
    }
}
