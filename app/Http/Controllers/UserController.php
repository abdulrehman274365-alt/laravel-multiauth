<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Workspace;
use App\Models\DashboardSetting;
use App\Models\DashboardTodo;
use App\Models\DashboardNote;
use App\Models\BoardArea;
use App\Models\Tickets;
use App\Models\Sprint;
use App\Models\Announcement;
use App\Models\UsersRoles;
use App\Models\WorkspaceInvite;
use App\Models\Plans;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\ActivityLogger;



class UserController extends Controller
{
    public function index()
    {
        $settings = DashboardSetting::where('user_id', auth()->user()->id)->first();
        if (!$settings) {
            DashboardSetting::create([
                'user_id' => auth()->user()->id,
            ]);
        }

        $workspace = session()->get('workspace');
        $areaIds = BoardArea::where('workspace_id', $workspace->id)->pluck('id');
        $ticketQuery = Tickets::query()->whereIn('board_area_id', $areaIds);

        $latestTickets = (clone $ticketQuery)
            ->with('boardArea')
            ->latest()
            ->limit(8)
            ->get();

        $currentSprint = Sprint::current($workspace->id);
        $stats = [
            'open' => (clone $ticketQuery)->whereHas('boardArea', function ($query) {
                $query->where('done_stage', 0);
            })->count(),
            'assigned' => (clone $ticketQuery)->where('assigned_to', auth()->id())->count(),
            'areas' => $areaIds->count(),
            'sprint' => $currentSprint
                ? Tickets::where('sprint_id', $currentSprint->id)->whereIn('board_area_id', $areaIds)->count()
                : 0,
        ];

        $todos = DashboardTodo::where('user_id', auth()->id())
            ->where('workspace_id', $workspace->id)
            ->latest()
            ->get();

        $notes = DashboardNote::where('user_id', auth()->id())
            ->where('workspace_id', $workspace->id)
            ->latest()
            ->get();

        $announcements = Announcement::query()
            ->with('user:id,name,profile_image')
            ->where('is_active', true)
            ->where(function ($query) use ($workspace) {
                $query->whereNull('workspace_id')
                    ->orWhere('workspace_id', $workspace->id);
            })
            ->latest()
            ->limit(12)
            ->get();

        $canManageAnnouncements = in_array(auth()->user()->role($workspace->id), ['owner', 'hr'], true);

        return view('user.v1.dashboard', compact('latestTickets', 'currentSprint', 'stats', 'todos', 'notes', 'announcements', 'canManageAnnouncements', 'workspace'));
    }

    public function storeAnnouncement(Request $request)
    {
        $workspace = session()->get('workspace');
        $data = $request->validate([
            'type' => 'required|in:announcement,ad',
            'title' => 'required|string|max:120',
            'body' => 'nullable|string|max:500',
            'link' => 'nullable|url|max:255',
        ]);

        $announcement = Announcement::create([
            'user_id' => auth()->id(),
            'workspace_id' => $workspace->id,
            'type' => $data['type'],
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'link' => $data['link'] ?: null,
            'is_active' => true,
        ]);

        $kind = $announcement->type === 'ad' ? 'ad' : 'announcement';
        ActivityLogger::store([
            'model' => 'Announcement',
            'log_title' => 'Announcement Created',
            'function' => 'storeAnnouncement',
            'user_log' => 'You posted a ' . $kind . ': ' . $announcement->title . '.',
            'owner_log' => auth()->user()->name . ' posted a ' . $kind . ': ' . $announcement->title . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') posted announcement ID (' . $announcement->id . ').',
            'log_icon' => 'ri-broadcast-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#cfe2ff',
            ],
        ]);

        $announcement->load('user:id,name,profile_image');

        return response()->json([
            'announcement' => $announcement,
            'author' => $this->announcementAuthor($announcement->user),
        ]);
    }

    public function destroyAnnouncement($id)
    {
        $workspace = session()->get('workspace');
        $announcement = Announcement::where('workspace_id', $workspace->id)->findOrFail($id);
        $title = $announcement->title;
        $announcement->delete();

        ActivityLogger::store([
            'model' => 'Announcement',
            'log_title' => 'Announcement Removed',
            'function' => 'destroyAnnouncement',
            'user_log' => 'You removed the announcement: ' . $title . '.',
            'owner_log' => auth()->user()->name . ' removed the announcement: ' . $title . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') removed announcement ID (' . $id . ').',
            'log_icon' => 'ri-broadcast-line',
            'log_style' => [
                'color' => '#dc3545',
                'backgroundColor' => '#f8d7da',
            ],
        ]);

        return response()->json(['status' => true]);
    }

    public function storeTodo(Request $request)
    {
        $workspace = session()->get('workspace');
        $data = $request->validate([
            'title' => 'required|string|max:120',
        ]);

        $todo = DashboardTodo::create([
            'user_id' => auth()->id(),
            'workspace_id' => $workspace->id,
            'title' => $data['title'],
            'is_done' => false,
        ]);

        return response()->json(['todo' => $todo]);
    }

    public function toggleTodo($id)
    {
        $todo = $this->ownedTodo($id);
        $todo->update(['is_done' => !$todo->is_done]);

        return response()->json(['todo' => $todo]);
    }

    public function destroyTodo($id)
    {
        $this->ownedTodo($id)->delete();

        return response()->json(['status' => true]);
    }

    public function storeNote(Request $request)
    {
        $workspace = session()->get('workspace');
        $data = $request->validate([
            'body' => 'required|string|max:400',
            'color' => 'required|in:yellow,green,blue,pink',
        ]);

        $note = DashboardNote::create([
            'user_id' => auth()->id(),
            'workspace_id' => $workspace->id,
            'body' => $data['body'],
            'color' => $data['color'],
        ]);

        return response()->json(['note' => $note]);
    }

    public function destroyNote($id)
    {
        $workspace = session()->get('workspace');
        $note = DashboardNote::where('user_id', auth()->id())
            ->where('workspace_id', $workspace->id)
            ->findOrFail($id);
        $note->delete();

        return response()->json(['status' => true]);
    }

    private function announcementAuthor($user)
    {
        $name = $user->name ?? 'Unknown';
        $image = $user->profile_image ?? null;
        $hasPhoto = $image && $image !== 'default.svg';
        $parts = preg_split('/\s+/', trim($name));
        $initials = count($parts) > 1
            ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
            : strtoupper(substr($name, 0, 2));
        $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];

        return [
            'name' => $name,
            'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
            'initials' => $initials ?: '?',
            'color' => $colors[abs(crc32($name)) % count($colors)],
        ];
    }

    private function ownedTodo($id)
    {
        $workspace = session()->get('workspace');

        return DashboardTodo::where('user_id', auth()->id())
            ->where('workspace_id', $workspace->id)
            ->findOrFail($id);
    }

    public function LockScreen(Request $request)
    {
        $returnTo = $this->lockReturnUrl($request->input('return_to'))
            ?: $this->lockReturnUrl(url()->previous());

        if ($returnTo && !session()->has('last_route')) {
            session()->put('last_route', $returnTo);
        }

        session()->put('isLocked', true);

        if ($request->expectsJson()) {
            return response()->json(['locked' => true]);
        }

        return view('user.v1.lock');
    }

    private function lockReturnUrl($candidate): ?string
    {
        if (!is_string($candidate)) {
            return null;
        }

        $candidate = trim($candidate);
        if ($candidate === '') {
            return null;
        }

        $base = rtrim(url('/'), '/');
        $lock = route('user.lock');
        if ($candidate === $lock || str_starts_with($candidate, $lock . '?')) {
            return null;
        }

        if ($candidate !== $base && !str_starts_with($candidate, $base . '/')) {
            return null;
        }

        return $candidate;
    }

    public function unLockScreen(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'password' => 'required'
        ]);
        $pin = (string) $request->password;
        $pinMatches = $user->is_registered
            && $user->use_pin_password
            && $user->pin_password
            && preg_match('/^\d{4,6}$/', $pin)
            && Hash::check($pin, $user->pin_password);

        if (!Hash::check($request->password, $user->password) && !$pinMatches) {
            return redirect()->route('user.lock')->withErrors([
                'password' => 'Incorrect password.'
            ]);
        }
        session()->forget('isLocked');
        $lastUrl = session()->pull('last_route', route('dashboard'));
        return redirect()->to($lastUrl);
    }


    public function profileView()
    {
        return view('user.v1.profile');
    }

    public function planView()
    {
        $user = auth()->user();
        abort_unless($user->user_type === 'owner', 403);

        $plan = $user->plan_id ? Plans::find($user->plan_id) : null;
        $plans = Plans::orderBy('price')->orderBy('id')->get();
        $workspaces = Workspace::with('users')
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $employees = collect();
        foreach ($workspaces as $workspace) {
            foreach ($workspace->users as $member) {
                if ((int) $member->id === (int) $user->id) {
                    continue;
                }
                $employees->push([
                    'user' => $member,
                    'workspace' => $workspace,
                    'role' => $member->pivot->role,
                ]);
            }
        }

        $features = $this->planFeatureLines($plan);

        return view('user.v1.plan', compact('plan', 'plans', 'workspaces', 'employees', 'features'));
    }

    private function planFeatureLines($plan)
    {
        if (!$plan) {
            return [];
        }
        $lines = preg_split('/\r\n|\r|\n/', trim((string) $plan->instructions));

        return array_values(array_filter(array_map(function ($line) {
            return trim(ltrim(trim($line), "-•*"));
        }, $lines ?: [])));
    }

    public function userUpdateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'id_card' => 'nullable|string|max:255|unique:users,id_card,' . $user->id,
        ], [
            'id_card.unique' => 'This ID card number is already in use.',
        ]);

        $user->update([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'id_card' => $request->id_card,
            'country' => $request->country,
            'city' => $request->city,
            'address' => $request->address,
        ]);

        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Profile Updated',
            'function' => 'userProfileUpdate',
            'user_log' => 'You, updated your profile.',
            'owner_log' => auth()->user()->name . ' updated profile general information.',
            'general_log' => 'User ID (' . auth()->user()->id . ') updated the general information.',
            'log_icon' => 'ri-user-settings-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);

        return response()->json([
            'success' => true,
            'toast' => [
                'type' => 'success',
                'title' => 'Profile Updated',
                'message' => 'Your profile information has been updated successfully.'
            ]
        ]);
    }

    public function uploadProfileImage(Request $request)
    {
        $user = Auth::user();
        $image = $request->file('profile_image');
        $filename = $user->name . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        $path = public_path('web/uploads/profile_image/');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        if ($user->profile_image && $user->profile_image !== 'default.svg') {
            if (File::exists($path . $user->profile_image)) {
                File::delete($path . $user->profile_image);
            }
        }

        $image->move($path, $filename);

        $user->profile_image = $filename;
        $user->save();
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Profile Image Uploaded',
            'function' => 'UploadProfileImage',
            'user_log' => 'Profile image updated.',
            'owner_log' => auth()->user()->name . ' updated profile image.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) updated the profile image.',
            'log_icon' => 'ri-camera-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);
        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Profile Updated',
                'message' => 'Profile image uploaded successfully!',
            ]
        ]);
    }

    public function defaultProfileImage()
    {
        $user = Auth::user();
        $path = public_path('web/uploads/profile_image/');

        if ($user->profile_image && $user->profile_image !== 'default.svg') {
            if (File::exists($path . $user->profile_image)) {
                File::delete($path . $user->profile_image);
            }
        }

        $user->profile_image = 'default.svg';
        $user->save();
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Profile Image Removed',
            'function' => 'defaultProfileImage',
            'user_log' => 'Profile image removed.',
            'owner_log' => auth()->user()->name . ' removed profile image.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) removed the profile image.',
            'log_icon' => 'ri-camera-off-line',
            'log_style' => [
                'color' => '#856404',
                'backgroundColor' => '#fff3cd',
            ],
        ]);
        return back()->with([
            'toast' => [
                'type' => 'info',
                'title' => 'Image Removed',
                'message' => 'Profile image removed!',
            ]
        ]);
    }

    public function uploadBgImage(Request $request)
    {
        $user = Auth::user();
        $image = $request->file('bg_image');
        $filename = $user->name . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        $path = public_path('web/uploads/bg_images/');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        if ($user->bg_image && $user->bg_image !== 'default.png') {
            if (File::exists($path . $user->bg_image)) {
                File::delete($path . $user->bg_image);
            }
        }

        $image->move($path, $filename);

        $user->bg_image = $filename;
        $user->bg_color = null;
        $user->save();
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Lock Screen Background Uploaded',
            'function' => 'UploadBgImage',
            'user_log' => 'Lock screen background updated.',
            'owner_log' => auth()->user()->name . ' updated lock screen background.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) updated the lock screen background.',
            'log_icon' => 'ri-image-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);
        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Background Updated',
                'message' => 'Lock screen background uploaded successfully!',
            ]
        ]);
    }

    public function defaultBgImage()
    {
        $user = Auth::user();
        $path = public_path('web/uploads/bg_images/');

        if ($user->bg_image && $user->bg_image !== 'default.png') {
            if (File::exists($path . $user->bg_image)) {
                File::delete($path . $user->bg_image);
            }
        }

        $user->bg_image = 'default.png';
        $user->bg_color = null;
        $user->save();
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Lock Screen Background Removed',
            'function' => 'defaultBgImage',
            'user_log' => 'Lock screen background removed.',
            'owner_log' => auth()->user()->name . ' removed lock screen background.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) removed the lock screen background.',
            'log_icon' => 'ri-image-line',
            'log_style' => [
                'color' => '#856404',
                'backgroundColor' => '#fff3cd',
            ],
        ]);
        return back()->with([
            'toast' => [
                'type' => 'info',
                'title' => 'Background Removed',
                'message' => 'Lock screen background removed!',
            ]
        ]);
    }

    public function updateBgColor(Request $request)
    {
        $user = Auth::user();

        if ($request->boolean('use_image')) {
            $user->bg_color = null;
            $user->save();
            ActivityLogger::store([
                'model' => 'User',
                'log_title' => 'Lock Screen Background Image',
                'function' => 'updateBgColor',
                'user_log' => 'Lock screen is using the background image.',
                'owner_log' => auth()->user()->name . ' set the lock screen to use an image.',
                'general_log' => 'User ID ( ' . auth()->user()->id . ' ) set the lock screen to use an image.',
                'log_icon' => 'ri-image-line',
                'log_style' => [
                    'color' => '#0d6efd',
                    'backgroundColor' => '#e7f1ff',
                ],
            ]);
            return back()->with([
                'toast' => [
                    'type' => 'success',
                    'title' => 'Background Updated',
                    'message' => 'Lock screen is using your image.',
                ]
            ]);
        }

        $request->validate([
            'bg_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $user->bg_color = strtolower($request->input('bg_color'));
        $user->save();
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Lock Screen Solid Color',
            'function' => 'updateBgColor',
            'user_log' => 'Lock screen background set to a solid color.',
            'owner_log' => auth()->user()->name . ' set a solid lock screen color.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) set a solid lock screen color.',
            'log_icon' => 'ri-palette-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);
        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Background Updated',
                'message' => 'Lock screen is using a solid color.',
            ]
        ]);
    }

    public function userActivityLogs(Request $request)
    {
        $filters = ActivityLog::modelFilters();
        $perPageOptions = ActivityLog::perPageOptions();

        if (!$request->ajax()) {
            $invites = $this->pendingInvitesFor(auth()->user());
            $seesTeamActivity = $this->ownedWorkspaceIds(auth()->user())->isNotEmpty();

            return view('user.v1.logs', compact('filters', 'perPageOptions', 'invites', 'seesTeamActivity'));
        }

        $perPage = (int) $request->input('per_page', $perPageOptions[0]);
        if (!in_array($perPage, $perPageOptions, true)) {
            $perPage = $perPageOptions[0];
        }

        $viewerId = (int) auth()->id();
        $query = $this->activityLogsForViewer(auth()->user())->orderByDesc('created_at');

        $model = $request->input('model');
        if (is_string($model) && array_key_exists($model, $filters)) {
            $query->where('model', $model);
        }

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $query->where(function ($builder) use ($like) {
                $builder->where('log_title', 'like', $like)
                    ->orWhere('user_log', 'like', $like)
                    ->orWhere('owner_log', 'like', $like);
            });
        }

        $logs = $query->paginate($perPage);

        return response()->json([
            'data' => $logs->getCollection()->map(function ($log) use ($filters, $viewerId) {
                $style = is_array($log->log_style) ? $log->log_style : [];
                $author = $log->user
                    ? $this->announcementAuthor($log->user)
                    : ['name' => 'Unknown', 'photo' => null, 'initials' => '?', 'color' => '#6b7280'];

                return [
                    'log_title' => $log->log_title,
                    'user_log' => $this->activityMessage($log, $viewerId),
                    'owner_log' => $log->owner_log,
                    'general_log' => $log->general_log,
                    'log_icon' => $log->log_icon,
                    'model' => $filters[$log->model] ?? $log->model,
                    'workspace' => $log->workspace->name ?? null,
                    'action' => $log->function,
                    'color' => $style['color'] ?? '#6b7280',
                    'background' => $style['backgroundColor'] ?? '#f3f4f6',
                    'time' => $log->created_at?->diffForHumans(),
                    'created_at' => $log->created_at?->format('M j, Y g:i A'),
                    'user' => $author,
                ];
            })->values(),
            'current_page' => $logs->currentPage(),
            'last_page' => $logs->lastPage(),
            'per_page' => $logs->perPage(),
            'total' => $logs->total(),
            'from' => $logs->firstItem(),
            'to' => $logs->lastItem(),
        ]);
    }

    public function getLatestLogs()
    {
        $viewer = auth()->user();
        $viewerId = (int) $viewer->id;
        $seesTeamActivity = $this->ownedWorkspaceIds($viewer)->isNotEmpty();

        $logs = $this->activityLogsForViewer($viewer)
            ->orderByDesc('created_at')
            ->take($seesTeamActivity ? 8 : 4)
            ->get()
            ->map(function ($log) use ($viewerId) {
                return [
                    'log_title' => $log->log_title,
                    'user_log' => $this->activityMessage($log, $viewerId),
                    'log_icon' => $log->log_icon,
                    'log_style' => $log->log_style,
                    'created_at' => $log->created_at,
                    'workspace_name' => $log->workspace->name ?? null,
                ];
            })
            ->values();

        $invites = $this->pendingInvitesFor(auth()->user())->map(function (WorkspaceInvite $invite) {
            return [
                'id' => $invite->id,
                'workspace' => $invite->workspace->name ?? 'Workspace',
                'inviter' => $invite->inviter->name ?? 'A workspace owner',
                'role' => WorkspaceInvite::roleLabel($invite->role),
                'created_at' => optional($invite->created_at)->toIso8601String(),
                'accept_url' => route('workspace.invites.accept', $invite),
                'ignore_url' => route('workspace.invites.ignore', $invite),
            ];
        })->values();

        return response()->json([
            'success' => $logs->isNotEmpty() || $invites->isNotEmpty(),
            'logs' => $logs,
            'invites' => $invites,
        ]);
    }
    public function userNightModeSetting(Request $request)
    {
        $user = auth()->user();

        if ($user->dashboardSettings) {
            $nightMode = filter_var($request->night_mode, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;

            $user->dashboardSettings->update([
                'night_mode' => $nightMode
            ]);

            return response()->json([
                'success' => true,
                'night_mode' => $user->dashboardSettings->night_mode
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Dashboard settings not found'
        ], 404);

    }

    public function userLeftSideBarSetting(Request $request)
    {
        $user = auth()->user();

        if ($user->dashboardSettings) {
            $left_side_bar_collpsed = filter_var($request->left_side_bar_collpsed, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;

            $user->dashboardSettings->update([
                'left_side_bar_collpsed' => $left_side_bar_collpsed
            ]);

            return response()->json([
                'success' => true,
                'left_side_bar_collpsed' => $user->dashboardSettings->left_side_bar_collpsed
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Dashboard settings not found'
        ], 404);
    }

    public function userChangePassword(Request $request)
    {
        $old_password = $request->old_password;

        if (!Hash::check($old_password, auth()->user()->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Old password is incorrect',
            ]);
        }

        $user = auth()->user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Password Changed',
            'function' => 'userChangePassword',
            'user_log' => 'You, changed your password.',
            'owner_log' => auth()->user()->name . ' change password.',
            'general_log' => 'User ID (' . auth()->user()->id . ') change password.',
            'log_icon' => 'ri-key-2-line',
            'log_style' => [
                'color' => '#fd7e14',
                'backgroundColor' => '#fdedd5ff'
            ],
        ]);

        return response()->json([
            'success' => true,
            'toast' => [
                'type' => 'info',
                'title' => 'Password Changed',
                'message' => 'Your password changed successfully.'
            ]
        ]);

    }

    public function userSetupPin(Request $request)
    {
        $user = auth()->user();

        if (!$user->is_registered) {
            return response()->json([
                'success' => false,
                'message' => 'Only a registered account can set a PIN.',
            ], 403);
        }

        $request->merge([
            'pin' => $request->filled('pin') ? $request->input('pin') : null,
            'pin_confirmation' => $request->filled('pin_confirmation') ? $request->input('pin_confirmation') : null,
        ]);

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'pin' => ['nullable', 'regex:/^\d{4,6}$/'],
            'pin_confirmation' => ['nullable', 'same:pin'],
            'use_pin_password' => ['nullable', 'boolean'],
        ], [
            'pin.regex' => 'PIN must be 4 to 6 digits.',
            'pin_confirmation.same' => 'PIN confirmation does not match.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ]);
        }

        $pin = trim((string) ($validated['pin'] ?? ''));
        if ($pin !== '') {
            $user->pin_password = Hash::make($pin);
        }

        $usePin = $request->boolean('use_pin_password');
        if ($usePin && !$user->pin_password) {
            return response()->json([
                'success' => false,
                'message' => 'Set a 4 to 6 digit PIN before turning this on.',
            ]);
        }

        $user->use_pin_password = $usePin;
        $user->save();

        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'PIN Password Updated',
            'function' => 'userSetupPin',
            'user_log' => 'You updated your PIN password.',
            'owner_log' => auth()->user()->name . ' updated PIN password.',
            'general_log' => 'User ID (' . auth()->user()->id . ') updated PIN password.',
            'log_icon' => 'ri-lock-password-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);

        return response()->json([
            'success' => true,
            'has_pin' => !empty($user->pin_password),
            'use_pin_password' => (bool) $user->use_pin_password,
            'toast' => [
                'type' => 'success',
                'title' => 'PIN Saved',
                'message' => $user->use_pin_password
                    ? 'You can now sign in with this PIN.'
                    : 'Your PIN was saved. Turn on “Use PIN as password” to sign in with it.',
            ],
        ]);
    }

    public function settingsView()
    {
        $current = session()->get('workspace');
        if ($current) {
            $fresh = Workspace::find($current->id);
            if ($fresh) {
                session()->put('workspace', $fresh);
            }
        }

        return view('Settings.v1.index');
    }

    public function workspaceUserSettingView(Request $request)
    {
        $workspaceId = $request->input('workspace_id');

        if ($request->exists('all') || $workspaceId === 'all') {
            $users = User::with('workspaces')->orderBy('name')->get();
        } else {
            if (!$workspaceId) {
                $workspaceId = optional(session()->get('workspace'))->id;
            }
            $workspace = Workspace::findOrFail($workspaceId);
            $users = $workspace->users()->with('workspaces')->get();
        }

        $currentWorkspace = session()->get('workspace');
        $pendingInviteUserIds = $currentWorkspace
            ? WorkspaceInvite::query()
                ->where('workspace_id', $currentWorkspace->id)
                ->whereNull('is_accepted')
                ->pluck('user_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];

        return view('Settings.v1.users.index', compact('users', 'pendingInviteUserIds'));
    }

    public function storeWorkspaceUser(Request $request)
    {
        $workspace = session()->get('workspace');

        if (!$workspace || auth()->user()->role($workspace->id) !== 'owner') {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Not allowed',
                    'message' => 'Only the workspace owner can add users.',
                ],
            ]);
        }

        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'role' => 'required|in:' . implode(',', array_keys(WorkspaceInvite::ROLES)),
        ]);

        $member = User::with('workspaces')->findOrFail($data['user_id']);

        if ($workspace->users()->where('users.id', $member->id)->exists()) {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Already a member',
                    'message' => $member->name . ' is already in ' . $workspace->name . '.',
                ],
            ]);
        }

        $roleLabel = WorkspaceInvite::roleLabel($data['role']);
        $needsInvite = $member->worksInAnotherWorkspace((int) $workspace->id);

        if ($needsInvite) {
            $created = DB::transaction(function () use ($workspace, $member, $data) {
                $pending = WorkspaceInvite::query()
                    ->where('workspace_id', $workspace->id)
                    ->where('user_id', $member->id)
                    ->whereNull('is_accepted')
                    ->lockForUpdate()
                    ->exists();

                if ($pending) {
                    return false;
                }

                WorkspaceInvite::create([
                    'workspace_id' => $workspace->id,
                    'user_id' => $member->id,
                    'invited_by' => auth()->id(),
                    'role' => $data['role'],
                    'is_accepted' => null,
                ]);

                return true;
            });

            if (!$created) {
                return back()->with([
                    'toast' => [
                        'type' => 'error',
                        'title' => 'Invite already sent',
                        'message' => $member->name . ' already has a pending invite to ' . $workspace->name . '.',
                    ],
                ]);
            }

            ActivityLogger::store([
                'model' => 'WorkspaceInvite',
                'log_title' => 'Workspace Invite Sent',
                'function' => 'storeWorkspaceUser',
                'user_log' => Str::limit('You invited ' . $member->name . ' to join ' . $workspace->name . ' as ' . $roleLabel . '.', 250),
                'owner_log' => Str::limit(auth()->user()->name . ' invited ' . $member->name . ' to join as ' . $roleLabel . '.', 250),
                'general_log' => Str::limit('User ID (' . auth()->id() . ') invited user ID (' . $member->id . ') to workspace ID (' . $workspace->id . ') as ' . $data['role'] . '.', 250),
                'log_icon' => 'ri-mail-send-line',
                'log_style' => [
                    'color' => '#0d6efd',
                    'backgroundColor' => '#cfe2ff',
                ],
            ]);

            return back()->with([
                'toast' => [
                    'type' => 'success',
                    'title' => 'Invite sent',
                    'message' => $member->name . ' works in another workspace. They can accept or ignore the invite in Recent activity.',
                ],
            ]);
        }

        $this->attachWorkspaceMember($member, $workspace, $data['role'], (int) auth()->id());

        WorkspaceInvite::query()
            ->where('workspace_id', $workspace->id)
            ->where('user_id', $member->id)
            ->whereNull('is_accepted')
            ->update([
                'is_accepted' => true,
                'responded_at' => now(),
            ]);

        ActivityLogger::store([
            'model' => 'UsersRoles',
            'log_title' => 'Workspace User Added',
            'function' => 'storeWorkspaceUser',
            'user_log' => Str::limit('You added ' . $member->name . ' to ' . $workspace->name . ' as ' . $roleLabel . ' and set the user type to employee.', 250),
            'owner_log' => Str::limit(auth()->user()->name . ' added ' . $member->name . ' as ' . $roleLabel . '.', 250),
            'general_log' => Str::limit('User ID (' . auth()->id() . ') added user ID (' . $member->id . ') to workspace ID (' . $workspace->id . ') as ' . $data['role'] . '.', 250),
            'log_icon' => 'ri-user-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'User joined',
                'message' => $member->name . ' joined ' . $workspace->name . ' as ' . $roleLabel . '.',
            ],
        ]);
    }

    public function createWorkspaceEmployee(Request $request)
    {
        $workspace = session()->get('workspace');

        if (!$workspace || auth()->user()->role($workspace->id) !== 'owner') {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Not allowed',
                    'message' => 'Only the workspace owner can add users.',
                ],
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'role' => ['required', 'in:' . implode(',', array_keys(WorkspaceInvite::ROLES))],
        ]);

        $roleLabel = WorkspaceInvite::roleLabel($data['role']);

        $member = DB::transaction(function () use ($data, $workspace) {
            $member = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'user_type' => 'employee',
                'status' => 'active',
                'is_registered' => false,
            ]);

            $member->email_verified_at = now();
            $member->employe_number = 'EMP-' . $member->id;
            $member->save();

            $this->attachWorkspaceMember($member, $workspace, $data['role'], (int) auth()->id());

            return $member;
        });

        ActivityLogger::store([
            'model' => 'UsersRoles',
            'log_title' => 'Employee Account Created',
            'function' => 'createWorkspaceEmployee',
            'user_log' => Str::limit('You created ' . $member->name . ' as ' . $roleLabel . ' in ' . $workspace->name . '.', 250),
            'owner_log' => Str::limit(auth()->user()->name . ' created employee ' . $member->name . ' as ' . $roleLabel . '.', 250),
            'general_log' => Str::limit('User ID (' . auth()->id() . ') created user ID (' . $member->id . ') in workspace ID (' . $workspace->id . ') as ' . $data['role'] . '.', 250),
            'log_icon' => 'ri-user-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Employee added',
                'message' => $member->name . ' can log in and will see the workspace screen for ' . $workspace->name . '.',
            ],
        ]);
    }

    public function resetWorkspaceUserPassword(Request $request)
    {
        $workspace = session()->get('workspace');

        if (!$workspace || auth()->user()->role($workspace->id) !== 'owner') {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Not allowed',
                    'message' => 'Only the workspace owner can reset a password.',
                ],
            ]);
        }

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $member = User::findOrFail($data['user_id']);

        if ($member->is_registered) {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Password locked',
                    'message' => $member->name . ' registered this account. The password cannot be changed here.',
                ],
            ]);
        }

        if (!$workspace->users()->where('users.id', $member->id)->exists()) {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Not in this workspace',
                    'message' => $member->name . ' is not a member of ' . $workspace->name . '.',
                ],
            ]);
        }

        $member->password = Hash::make($data['password']);
        $member->save();

        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Password Reset',
            'function' => 'resetWorkspaceUserPassword',
            'user_log' => Str::limit('You reset the password for ' . $member->name . '.', 250),
            'owner_log' => Str::limit(auth()->user()->name . ' reset the password for ' . $member->name . '.', 250),
            'general_log' => Str::limit('User ID (' . auth()->id() . ') reset the password for user ID (' . $member->id . ') in workspace ID (' . $workspace->id . ').', 250),
            'log_icon' => 'ri-key-2-line',
            'log_style' => [
                'color' => '#fd7e14',
                'backgroundColor' => '#fff3cd',
            ],
        ]);

        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Password reset',
                'message' => $member->name . ' can sign in with the new password.',
            ],
        ]);
    }

    public function cancelWorkspaceInvite(Request $request)
    {
        $workspace = session()->get('workspace');

        if (!$workspace || auth()->user()->role($workspace->id) !== 'owner') {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Not allowed',
                    'message' => 'Only the workspace owner can cancel an invite.',
                ],
            ]);
        }

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $member = User::findOrFail($data['user_id']);
        $removed = WorkspaceInvite::query()
            ->where('workspace_id', $workspace->id)
            ->where('user_id', $member->id)
            ->whereNull('is_accepted')
            ->delete();

        if (!$removed) {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'No invite',
                    'message' => $member->name . ' does not have a pending invite to ' . $workspace->name . '.',
                ],
            ]);
        }

        ActivityLogger::store([
            'model' => 'WorkspaceInvite',
            'log_title' => 'Workspace Invite Cancelled',
            'function' => 'cancelWorkspaceInvite',
            'user_log' => Str::limit('You cancelled the invite for ' . $member->name . '.', 250),
            'owner_log' => Str::limit(auth()->user()->name . ' cancelled the invite for ' . $member->name . '.', 250),
            'general_log' => Str::limit('User ID (' . auth()->id() . ') cancelled the invite for user ID (' . $member->id . ') to workspace ID (' . $workspace->id . ').', 250),
            'log_icon' => 'ri-close-circle-line',
            'log_style' => [
                'color' => '#6c757d',
                'backgroundColor' => '#e9ecef',
            ],
        ]);

        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Invite cancelled',
                'message' => 'The invite for ' . $member->name . ' was cancelled.',
            ],
        ]);
    }

    public function acceptWorkspaceInvite(Request $request, WorkspaceInvite $invite)
    {
        if ((int) $invite->user_id !== (int) auth()->id()) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Not allowed',
                'message' => 'This invite belongs to another user.',
            ], 403);
        }

        if (!$invite->isPending()) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Already answered',
                'message' => 'This invite was already accepted or ignored.',
            ], 422);
        }

        $workspace = Workspace::find($invite->workspace_id);
        if (!$workspace) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Workspace unavailable',
                'message' => 'That workspace is no longer available.',
            ], 404);
        }

        $roleLabel = WorkspaceInvite::roleLabel($invite->role);
        $member = auth()->user();

        $joined = DB::transaction(function () use ($invite, $workspace, $member) {
            $fresh = WorkspaceInvite::query()->whereKey($invite->id)->lockForUpdate()->first();
            if (!$fresh || !$fresh->isPending()) {
                return false;
            }

            $this->attachWorkspaceMember($member, $workspace, $fresh->role, (int) $fresh->invited_by);
            $fresh->is_accepted = true;
            $fresh->responded_at = now();
            $fresh->save();

            return true;
        });

        if (!$joined) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Already answered',
                'message' => 'This invite was already accepted or ignored.',
            ], 422);
        }

        ActivityLogger::store([
            'model' => 'WorkspaceInvite',
            'log_title' => 'Workspace Invite Accepted',
            'function' => 'acceptWorkspaceInvite',
            'user_log' => Str::limit('You accepted the invite and joined ' . $workspace->name . ' as ' . $roleLabel . '.', 250),
            'owner_log' => Str::limit($member->name . ' accepted the invite to join ' . $workspace->name . ' as ' . $roleLabel . '.', 250),
            'general_log' => Str::limit('User ID (' . $member->id . ') accepted invite ID (' . $invite->id . ') for workspace ID (' . $workspace->id . ').', 250),
            'log_icon' => 'ri-user-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        ActivityLogger::store([
            'user_id' => $invite->invited_by,
            'workspace_id' => $workspace->id,
            'model' => 'WorkspaceInvite',
            'log_title' => 'Workspace Invite Accepted',
            'function' => 'acceptWorkspaceInvite',
            'user_log' => Str::limit($member->name . ' accepted your invite and joined ' . $workspace->name . ' as ' . $roleLabel . '.', 250),
            'owner_log' => Str::limit($member->name . ' accepted the invite to join as ' . $roleLabel . '.', 250),
            'general_log' => Str::limit('User ID (' . $member->id . ') accepted invite ID (' . $invite->id . ') from user ID (' . $invite->invited_by . ').', 250),
            'log_icon' => 'ri-user-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return $this->inviteResponse($request, [
            'type' => 'success',
            'title' => 'Invite accepted',
            'message' => 'You joined ' . $workspace->name . ' as ' . $roleLabel . '.',
        ]);
    }

    public function ignoreWorkspaceInvite(Request $request, WorkspaceInvite $invite)
    {
        if ((int) $invite->user_id !== (int) auth()->id()) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Not allowed',
                'message' => 'This invite belongs to another user.',
            ], 403);
        }

        if (!$invite->isPending()) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Already answered',
                'message' => 'This invite was already accepted or ignored.',
            ], 422);
        }

        $workspaceName = optional($invite->workspace)->name ?? 'the workspace';
        $roleLabel = WorkspaceInvite::roleLabel($invite->role);
        $member = auth()->user();

        $updated = WorkspaceInvite::query()
            ->whereKey($invite->id)
            ->whereNull('is_accepted')
            ->update([
                'is_accepted' => false,
                'responded_at' => now(),
            ]);

        if (!$updated) {
            return $this->inviteResponse($request, [
                'type' => 'error',
                'title' => 'Already answered',
                'message' => 'This invite was already accepted or ignored.',
            ], 422);
        }

        ActivityLogger::store([
            'model' => 'WorkspaceInvite',
            'log_title' => 'Workspace Invite Ignored',
            'function' => 'ignoreWorkspaceInvite',
            'user_log' => Str::limit('You ignored the invite to join ' . $workspaceName . ' as ' . $roleLabel . '.', 250),
            'owner_log' => Str::limit($member->name . ' ignored the invite to join ' . $workspaceName . '.', 250),
            'general_log' => Str::limit('User ID (' . $member->id . ') ignored invite ID (' . $invite->id . ').', 250),
            'log_icon' => 'ri-close-circle-line',
            'log_style' => [
                'color' => '#6c757d',
                'backgroundColor' => '#e9ecef',
            ],
        ]);

        if ($invite->invited_by) {
            ActivityLogger::store([
                'user_id' => $invite->invited_by,
                'workspace_id' => $invite->workspace_id,
                'model' => 'WorkspaceInvite',
                'log_title' => 'Workspace Invite Ignored',
                'function' => 'ignoreWorkspaceInvite',
                'user_log' => Str::limit($member->name . ' ignored the invite to join ' . $workspaceName . ' as ' . $roleLabel . '.', 250),
                'owner_log' => Str::limit($member->name . ' ignored the invite.', 250),
                'general_log' => Str::limit('User ID (' . $member->id . ') ignored invite ID (' . $invite->id . ') from user ID (' . $invite->invited_by . ').', 250),
                'log_icon' => 'ri-close-circle-line',
                'log_style' => [
                    'color' => '#6c757d',
                    'backgroundColor' => '#e9ecef',
                ],
            ]);
        }

        return $this->inviteResponse($request, [
            'type' => 'info',
            'title' => 'Invite ignored',
            'message' => 'You ignored the invite to ' . $workspaceName . '.',
        ]);
    }

    private function ownedWorkspaceIds(User $user)
    {
        return $user->workspaces()
            ->wherePivot('role', 'owner')
            ->pluck('workspaces.id');
    }

    private function activityLogsForViewer(User $user)
    {
        $ownedIds = $this->ownedWorkspaceIds($user);
        $query = ActivityLog::query()->with([
            'user:id,name,profile_image',
            'workspace:id,name',
        ]);

        if ($ownedIds->isNotEmpty()) {
            return $query->where(function ($scoped) use ($ownedIds, $user) {
                $scoped->whereIn('workspace_id', $ownedIds)
                    ->orWhere(function ($own) use ($user) {
                        $own->where('user_id', $user->id)->whereNull('workspace_id');
                    });
            });
        }

        $workspace = session()->get('workspace');

        return $query
            ->where('user_id', $user->id)
            ->when($workspace, function ($builder) use ($workspace) {
                $builder->where(function ($scoped) use ($workspace) {
                    $scoped->where('workspace_id', $workspace->id)
                        ->orWhereNull('workspace_id');
                });
            });
    }

    private function activityMessage(ActivityLog $log, int $viewerId): string
    {
        if ((int) $log->user_id === $viewerId) {
            return (string) $log->user_log;
        }

        return (string) ($log->owner_log ?: $log->user_log);
    }

    private function pendingInvitesFor(User $user)
    {
        return WorkspaceInvite::query()
            ->with(['workspace:id,name', 'inviter:id,name'])
            ->where('user_id', $user->id)
            ->whereNull('is_accepted')
            ->latest()
            ->get();
    }

    private function attachWorkspaceMember(User $member, Workspace $workspace, string $role, int $updatedBy): void
    {
        $exists = UsersRoles::query()
            ->where('user_id', $member->id)
            ->where('workspace_id', $workspace->id)
            ->exists();

        if (!$exists) {
            UsersRoles::create([
                'user_id' => $member->id,
                'workspace_id' => $workspace->id,
                'role' => $role,
                'role_updated_by' => $updatedBy,
            ]);
        }

        if (!in_array($member->user_type, ['owner', 'employee'], true)) {
            $member->user_type = 'employee';
        }

        $member->status = 'active';
        $member->save();
    }

    private function inviteResponse(Request $request, array $toast, int $status = 200)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => $status < 400,
                'message' => $toast['message'],
                'toast' => $toast,
            ], $status);
        }

        return back()->with(['toast' => $toast]);
    }

}
