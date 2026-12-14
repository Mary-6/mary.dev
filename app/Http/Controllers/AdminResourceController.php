<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;

class AdminResourceController extends Controller
{
    private function resources(): array
    {
        return [
            'projects' => [
                'label' => 'Projects', 'model' => Project::class,
                'columns' => ['title', 'category', 'visible'],
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'category' => ['label' => 'Category', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:190']],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'contribution' => ['label' => 'My contribution', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'technologies' => ['label' => 'Technologies used', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']],
                    'live_url' => ['label' => 'Live website link', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
                    'github_url' => ['label' => 'GitHub repository link', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
                    'screenshot' => ['label' => 'Project screenshot', 'type' => 'file', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']],
                    'visible' => ['label' => 'Visible on portfolio', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'experiences' => [
                'label' => 'Professional Experience', 'model' => Experience::class,
                'columns' => ['title', 'organization', 'period'],
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'organization' => ['label' => 'Organization', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:190']],
                    'period' => ['label' => 'Dates / period', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
                    'responsibilities' => ['label' => 'Responsibilities (one per line)', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'skills' => [
                'label' => 'Skills', 'model' => Skill::class,
                'columns' => ['category', 'name'],
                'fields' => [
                    'category' => ['label' => 'Skill category', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'name' => ['label' => 'Skill', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'education' => [
                'label' => 'Education', 'model' => Education::class,
                'columns' => ['title', 'institution', 'period'],
                'fields' => [
                    'title' => ['label' => 'Qualification', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'institution' => ['label' => 'Institution', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:190']],
                    'period' => ['label' => 'Dates / period', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
                    'details' => ['label' => 'Details', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'services' => [
                'label' => 'Services', 'model' => Service::class,
                'columns' => ['category', 'title'],
                'fields' => [
                    'category' => ['label' => 'Service category', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'title' => ['label' => 'Service', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'description' => ['label' => 'Short description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:3000']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'activities' => [
                'label' => 'Achievements & Volunteer Experience', 'model' => Activity::class,
                'columns' => ['type', 'title', 'period'],
                'fields' => [
                    'type' => ['label' => 'Type', 'type' => 'select', 'options' => ['achievement' => 'Achievement', 'volunteer' => 'Volunteer experience'], 'rules' => ['required', 'in:achievement,volunteer']],
                    'title' => ['label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:190']],
                    'period' => ['label' => 'Dates / period', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
                    'description' => ['label' => 'Description / responsibilities', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
        ];
    }

    private function config(string $resource): array
    {
        return $this->resources()[$resource] ?? abort(404);
    }

    public function index(string $resource)
    {
        $config = $this->config($resource);
        $items = $config['model']::orderBy('sort_order')->orderBy('id')->paginate(20);

        return view('admin.resource-index', compact('resource', 'config', 'items'));
    }

    public function create(string $resource)
    {
        $config = $this->config($resource);
        $item = new $config['model'];

        return view('admin.resource-form', compact('resource', 'config', 'item'));
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = new $config['model'];
        $this->save($request, $config, $model);

        return redirect()->route('admin.resource.index', $resource)->with('success', $config['label'].' item created.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        return view('admin.resource-form', compact('resource', 'config', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);
        $this->save($request, $config, $item);

        return redirect()->route('admin.resource.index', $resource)->with('success', $config['label'].' item updated.');
    }

    public function destroy(string $resource, int $id)
    {
        $config = $this->config($resource);
        $config['model']::findOrFail($id)->delete();

        return back()->with('success', $config['label'].' item deleted.');
    }

    private function save(Request $request, array $config, $item): void
    {
        $rules = [];
        foreach ($config['fields'] as $name => $field) {
            $rules[$name] = $field['rules'];
        }
        $data = $request->validate($rules);

        foreach ($config['fields'] as $name => $field) {
            if ($field['type'] === 'file') {
                if ($request->hasFile($name)) {
                    $data['screenshot_path'] = $request->file($name)->store('projects', 'public');
                }
                unset($data[$name]);
            } elseif ($field['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($field['type'] === 'number') {
                $data[$name] = $data[$name] ?? 0;
            }
        }

        $item->fill($data)->save();
    }
}
