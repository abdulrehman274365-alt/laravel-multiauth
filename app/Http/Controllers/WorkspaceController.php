<?php

namespace App\Http\Controllers;
use App\Models\Workspace;
use App\Models\UsersRoles;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    function index()
    {
        return view("workspaces.v1.index");
    }

    public function profile()
    {
        $current = session()->get('workspace');
        $company = Workspace::with(['users' => function ($query) {
            $query->orderBy('users.name');
        }])->findOrFail(optional($current)->id);

        $roleOrder = ['owner' => 0, 'hr' => 1, 'accountant' => 2, 'inventory_manager' => 3];
        $members = $company->users->sortBy(function ($user) use ($roleOrder) {
            return sprintf('%d-%s', $roleOrder[$user->pivot->role] ?? 9, strtolower($user->name));
        })->values();

        $owners = $members->filter(function ($user) {
            return $user->pivot->role === 'owner';
        })->values();

        $roles = [
            'owner' => 'Owner',
            'hr' => 'HR',
            'accountant' => 'Accountant',
            'inventory_manager' => 'Inventory manager',
        ];

        return view('workspaces.v1.profile', [
            'company' => $company,
            'members' => $members,
            'owners' => $owners,
            'roles' => $roles,
            'roleCounts' => [
                'owner' => $members->where('pivot.role', 'owner')->count(),
                'hr' => $members->where('pivot.role', 'hr')->count(),
                'accountant' => $members->where('pivot.role', 'accountant')->count(),
                'inventory_manager' => $members->where('pivot.role', 'inventory_manager')->count(),
            ],
        ]);
    }

    public function getWorkspace()
    {
        $user = auth()->user();

        $workspaces = $user->workspaces()->get();

        if ($workspaces->count() > 0) {
            return response()->json([
                "success" => true,
                "data" => $workspaces
            ]);
        } else {
            return response()->json([
                "success" => false,
                "message" => "No workspaces found"
            ]);
        }
    }


    public function workspaceSelected(Request $request)
    {
        $workspace = Workspace::find($request->workspace_id);

        if ($workspace) {
            session()->put('workspace', $workspace);

            // Get intended URL or fallback
            $redirectUrl = session()->pull('url.intended', route('dashboard'));

            return response()->json([
                "success" => true,
                "redirect" => $redirectUrl
            ]);
        }

        return response()->json([
            "success" => false,
        ]);
    }

    public function createWorkspace(Request $request)
    {
        $workspace = Workspace::create([
            "name" => $request->name,
            "icon" => $request->icon,
            "user_id" => auth()->user()->id,
            "email" => $request->email,
            "website" => $request->website,
            "phone" => $request->phone,
            "country" => $request->country,
            "city" => $request->city,
            "address" => $request->address,
            "style" => [
                "color" => $request->color,
                "backgroundColor" => $request->backgroundColor,
            ],
        ]);
        UsersRoles::create([
            "workspace_id" => $workspace->id,
            "user_id" => auth()->user()->id,
            "role_updated_by" => auth()->user()->id,
            "role" => 'owner',
        ]);

        $user = auth()->user();
        $user->update([
            'employe_number' => 'EMP-' . auth()->user()->id,
        ]);

        ActivityLogger::store([
            'model' => 'Workspace',
            'log_title' => 'Workspace Created',
            'function' => 'createWorkspace',
            'user_log' => 'You created a new workspace: ' . $workspace->name,
            'owner_log' => auth()->user()->name . ' created a new workspace ID (' . $workspace->id . ').',
            'general_log' => 'User ID (' . auth()->user()->id . ') created a new workspace ID (' . $workspace->id . ').',
            'log_icon' => 'ri-building-2-line',
            'log_style' => [
                'color' => '#0dcaf0',
                'backgroundColor' => '#cff4fc',
            ],
        ]);

        return response()->json([
            "success" => true,
        ]);
    }

    public function updateWorkspace(Request $request)
    {
        $current = session()->get('workspace');
        $workspace = Workspace::find(optional($current)->id);

        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'No workspace is selected.',
            ], 422);
        }

        if (auth()->user()->role($workspace->id) !== 'owner') {
            return response()->json([
                'success' => false,
                'message' => 'Only the workspace owner can update this workspace.',
            ], 403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:30',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string',
            'icon' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
            'backgroundColor' => 'nullable|string|max:20',
        ]);

        $workspace->update([
            'name' => $data['name'],
            'icon' => $data['icon'],
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'phone' => $data['phone'],
            'country' => $data['country'],
            'city' => $data['city'],
            'address' => $data['address'],
            'style' => [
                'color' => $data['color'] ?? null,
                'backgroundColor' => $data['backgroundColor'] ?? null,
            ],
        ]);

        session()->put('workspace', $workspace->fresh());

        ActivityLogger::store([
            'model' => 'Workspace',
            'log_title' => 'Workspace Updated',
            'function' => 'updateWorkspace',
            'user_log' => 'You updated the workspace ' . $workspace->name . ' (' . $workspace->country . ', ' . $workspace->city . ').',
            'owner_log' => auth()->user()->name . ' updated workspace ' . $workspace->name . ' (' . $workspace->country . ', ' . $workspace->city . ').',
            'general_log' => 'User ID (' . auth()->user()->id . ') updated workspace ID (' . $workspace->id . '). Country: ' . $workspace->country . '. City: ' . $workspace->city . '.',
            'log_icon' => 'ri-building-2-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Workspace updated.',
        ]);
    }
}
