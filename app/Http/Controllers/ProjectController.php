<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectLabel;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $workspace = $this->workspace();
        $filters = $this->filters($request);

        $projects = Project::query()
            ->with('creator:id,name')
            ->withCount([
                'labels as labels_count' => function ($query) {
                    $query->whereNull('parent_id');
                },
                'labels as public_labels_count' => function ($query) {
                    $query->whereNotNull('parent_id')->where('visibility', 'public');
                },
                'labels as hidden_labels_count' => function ($query) {
                    $query->whereNotNull('parent_id')->where('visibility', 'hidden');
                },
            ])
            ->where('workspace_id', $workspace->id);

        if ($filters['search'] !== '') {
            $like = '%' . $this->escapeLike($filters['search']) . '%';
            $projects->where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhereHas('labels', function ($labels) use ($like) {
                        $labels->where('label', 'like', $like)
                            ->orWhere('data', 'like', $like);
                    });
            });
        }

        if ($filters['visibility'] !== '') {
            $visibility = $filters['visibility'];
            $projects->whereHas('labels', function ($labels) use ($visibility) {
                $labels->whereNotNull('parent_id')->where('visibility', $visibility);
            });
        }

        if ($filters['sort'] === 'oldest') {
            $projects->oldest();
        } elseif ($filters['sort'] === 'name_asc') {
            $projects->orderBy('name');
        } elseif ($filters['sort'] === 'name_desc') {
            $projects->orderByDesc('name');
        } else {
            $projects->latest();
        }

        $projects = $projects->paginate(12)->withQueryString();

        return view('workspaces.v1.Projects.v1.index', compact('projects', 'filters', 'workspace'));
    }

    public function create()
    {
        return view('workspaces.v1.Projects.v1.create');
    }

    public function store(Request $request)
    {
        $workspace = $this->workspace();
        $validated = $this->validateProject($request, $workspace->id);

        $icon = $this->storeIcon($request->file('icon'));

        try {
            $project = DB::transaction(function () use ($workspace, $validated, $icon) {
                $project = Project::create([
                    'workspace_id' => $workspace->id,
                    'user_id' => auth()->id(),
                    'name' => $validated['name'],
                    'icon' => $icon,
                ]);

                $this->syncLabels($project, $validated['labels']);

                return $project;
            });
        } catch (\Throwable $exception) {
            Project::deleteStoredIcon($icon);
            throw $exception;
        }

        ActivityLogger::store([
            'model' => 'Project',
            'log_title' => 'Project Created',
            'function' => 'createProject',
            'user_log' => 'You created project ' . $project->name . '.',
            'owner_log' => auth()->user()->name . ' created project ' . $project->name . '.',
            'general_log' => 'User ID (' . auth()->id() . ') created project ID (' . $project->id . ') in workspace ID (' . $workspace->id . ').',
            'log_icon' => 'ri-folder-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return redirect()
            ->route('projects.index')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Project created',
                'message' => $project->name . ' was saved.',
            ]);
    }

    public function show($id)
    {
        $project = $this->projectForWorkspace($id);

        return view('workspaces.v1.Projects.v1.show', compact('project'));
    }

    public function updateLabelVisibility(Request $request, $id, $label)
    {
        $project = $this->projectForWorkspace($id);
        $validated = $request->validate([
            'visibility' => ['required', 'in:public,hidden'],
        ]);

        $projectLabel = $project->labels()->whereNotNull('parent_id')->where('id', $label)->firstOrFail();
        $projectLabel->update([
            'visibility' => $validated['visibility'],
        ]);

        $state = $validated['visibility'] === 'public' ? 'public' : 'hidden';

        ActivityLogger::store([
            'model' => 'Project',
            'log_title' => 'Label Visibility Updated',
            'function' => 'updateLabelVisibility',
            'user_log' => 'You marked ' . $projectLabel->label . ' as ' . $state . ' on ' . $project->name . '.',
            'owner_log' => auth()->user()->name . ' marked ' . $projectLabel->label . ' as ' . $state . ' on ' . $project->name . '.',
            'general_log' => 'User ID (' . auth()->id() . ') set project label ID (' . $projectLabel->id . ') to ' . $state . '.',
            'log_icon' => 'ri-eye-line',
            'log_style' => [
                'color' => $state === 'public' ? '#198754' : '#6c757d',
                'backgroundColor' => $state === 'public' ? '#d1e7dd' : '#e2e3e5',
            ],
        ]);

        $payload = [
            'visibility' => $state,
            'public_count' => $project->labels()->whereNotNull('parent_id')->where('visibility', 'public')->count(),
            'hidden_count' => $project->labels()->whereNotNull('parent_id')->where('visibility', 'hidden')->count(),
            'message' => Str::limit($projectLabel->data ?: $projectLabel->label, 80) . ' is now ' . $state . '.',
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('toast', [
                'type' => 'success',
                'title' => 'Label updated',
                'message' => $payload['message'],
            ]);
    }

    public function edit($id)
    {
        $project = $this->projectForWorkspace($id);

        return view('workspaces.v1.Projects.v1.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $workspace = $this->workspace();
        $project = $this->projectForWorkspace($id);
        $validated = $this->validateProject($request, $workspace->id, $project->id);

        $newIcon = null;
        $previousIcon = $project->icon;
        if ($request->hasFile('icon')) {
            $newIcon = $this->storeIcon($request->file('icon'));
        }

        try {
            DB::transaction(function () use ($project, $validated, $newIcon) {
                $project->update([
                    'name' => $validated['name'],
                    'icon' => $newIcon ?: $project->icon,
                ]);

                $this->syncLabels($project, $validated['labels']);
            });
        } catch (\Throwable $exception) {
            Project::deleteStoredIcon($newIcon);
            throw $exception;
        }

        if ($newIcon) {
            Project::deleteStoredIcon($previousIcon);
        }

        ActivityLogger::store([
            'model' => 'Project',
            'log_title' => 'Project Updated',
            'function' => 'updateProject',
            'user_log' => 'You updated project ' . $project->name . '.',
            'owner_log' => auth()->user()->name . ' updated project ' . $project->name . '.',
            'general_log' => 'User ID (' . auth()->id() . ') updated project ID (' . $project->id . ').',
            'log_icon' => 'ri-edit-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('toast', [
                'type' => 'success',
                'title' => 'Project updated',
                'message' => $project->name . ' was saved.',
            ]);
    }

    public function destroy($id)
    {
        $project = $this->projectForWorkspace($id);
        $name = $project->name;
        $projectId = $project->id;

        DB::transaction(function () use ($project) {
            $project->delete();
        });

        ActivityLogger::store([
            'model' => 'Project',
            'log_title' => 'Project Deleted',
            'function' => 'deleteProject',
            'user_log' => 'You deleted project ' . $name . '.',
            'owner_log' => auth()->user()->name . ' deleted project ' . $name . '.',
            'general_log' => 'User ID (' . auth()->id() . ') deleted project ID (' . $projectId . ').',
            'log_icon' => 'ri-delete-bin-line',
            'log_style' => [
                'color' => '#dc3545',
                'backgroundColor' => '#f8d7da',
            ],
        ]);

        return redirect()
            ->route('projects.index')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Project deleted',
                'message' => $name . ' was deleted.',
            ]);
    }

    private function workspace()
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        return $workspace;
    }

    private function projectForWorkspace($id): Project
    {
        return Project::with(['labels', 'creator:id,name'])
            ->where('workspace_id', $this->workspace()->id)
            ->findOrFail($id);
    }

    private function filters(Request $request): array
    {
        $visibility = $request->input('visibility');
        $sort = $request->input('sort');

        return [
            'search' => trim((string) $request->input('search', '')),
            'visibility' => in_array($visibility, ['public', 'hidden'], true) ? $visibility : '',
            'sort' => in_array($sort, ['newest', 'oldest', 'name_asc', 'name_desc'], true) ? $sort : 'newest',
        ];
    }

    private function validateProject(Request $request, int $workspaceId, ?int $ignoreId = null): array
    {
        $iconRules = [
            $ignoreId ? 'nullable' : 'required',
            'file',
            'mimes:png,jpg,jpeg,webp,gif,svg',
            'max:512',
            function ($attribute, $value, $fail) {
                if (strtolower($value->getClientOriginalExtension()) === 'svg') {
                    return;
                }

                $size = @getimagesize($value->getRealPath());
                if ($size === false) {
                    $fail('The project icon must be a valid image.');
                    return;
                }

                if ($size[0] > 512 || $size[1] > 512) {
                    $fail('The project icon must be 512×512 pixels or smaller.');
                }
            },
        ];

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('projects', 'name')
                    ->where(fn ($query) => $query->where('workspace_id', $workspaceId))
                    ->ignore($ignoreId),
            ],
            'icon' => $iconRules,
            'labels' => ['required', 'array', 'min:1'],
            'labels.*.id' => ['nullable', 'integer'],
            'labels.*.label' => ['required', 'string', 'max:255'],
            'labels.*.children' => ['nullable', 'array'],
            'labels.*.children.*.id' => ['nullable', 'integer'],
            'labels.*.children.*.visibility' => ['required', 'in:public,hidden'],
            'labels.*.children.*.data' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Project name is required.',
            'name.unique' => 'A project with this name already exists in this workspace.',
            'icon.required' => 'Project icon is required.',
            'icon.mimes' => 'Icon must be a PNG, JPG, WEBP, GIF, or SVG file.',
            'icon.max' => 'Icon must be 512 KB or smaller.',
            'labels.required' => 'Add at least one label.',
            'labels.min' => 'Add at least one label.',
            'labels.*.label.required' => 'Each parent label needs a name. Remove the empty one or type a name.',
            'labels.*.children.*.data.required' => 'Each label inside a parent needs text. Remove the empty one or type something.',
            'labels.*.children.*.visibility.required' => 'Choose public or hidden for each label.',
            'labels.*.children.*.visibility.in' => 'Visibility must be public or hidden.',
        ]);

        $validated['labels'] = array_values($validated['labels']);
        foreach ($validated['labels'] as $index => $row) {
            $validated['labels'][$index]['children'] = array_values($row['children'] ?? []);
        }

        return $validated;
    }

    private function syncLabels(Project $project, array $labels): void
    {
        $keptParentIds = [];
        $keptChildIds = [];

        foreach ($labels as $index => $row) {
            $parentPayload = [
                'parent_id' => null,
                'label' => $row['label'],
                'data' => '',
                'visibility' => 'public',
                'sort_order' => $index,
            ];

            $parentId = isset($row['id']) ? (int) $row['id'] : 0;
            $parent = $parentId > 0
                ? $project->labels()->whereNull('parent_id')->where('id', $parentId)->first()
                : null;

            if ($parent) {
                $parent->update($parentPayload);
            } else {
                $parent = $project->labels()->create($parentPayload);
            }

            $keptParentIds[] = $parent->id;

            foreach ($row['children'] as $childIndex => $childRow) {
                $text = ProjectLabel::plainText($childRow['data']);
                $childPayload = [
                    'parent_id' => $parent->id,
                    'label' => Str::limit($text, 255, ''),
                    'data' => $text,
                    'visibility' => $childRow['visibility'],
                    'sort_order' => $childIndex,
                ];

                $childId = isset($childRow['id']) ? (int) $childRow['id'] : 0;
                $child = $childId > 0
                    ? $project->labels()->whereNotNull('parent_id')->where('id', $childId)->first()
                    : null;

                if ($child) {
                    $child->update($childPayload);
                } else {
                    $child = $project->labels()->create($childPayload);
                }

                $keptChildIds[] = $child->id;
            }
        }

        $childDelete = $project->labels()->whereNotNull('parent_id');
        if ($keptChildIds) {
            $childDelete->whereNotIn('id', $keptChildIds);
        }
        $childDelete->delete();

        $parentDelete = $project->labels()->whereNull('parent_id');
        if ($keptParentIds) {
            $parentDelete->whereNotIn('id', $keptParentIds);
        }
        $parentDelete->delete();
    }

    private function storeIcon($file): string
    {
        $directory = public_path('web/uploads/project_icons');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'project_' . time() . '_' . Str::lower(Str::random(8)) . '.' . $extension;
        $file->move($directory, $filename);

        return 'web/uploads/project_icons/' . $filename;
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
