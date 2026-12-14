<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use App\Models\Tickets;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    public function index(Request $request)
    {
        $workspace = $this->workspace();
        $sprints = Sprint::with('creator')
            ->withCount(['tickets' => function ($query) use ($workspace) {
                $query->inWorkspace($workspace->id);
            }])
            ->where('workspace_id', $workspace->id)
            ->latest()
            ->get();
        return view('workspaces.v1.Sprint.v1.index', compact('sprints'));
    }

    public function create(Request $request)
    {

        return view('workspaces.v1.Sprint.v1.create');
    }

    public function store(Request $request)
    {
        // 1. Validate input
        $workspace = $this->workspace();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sprint_days' => 'nullable|integer|min:1',
        ]);

        $sprint = Sprint::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sprint_days' => $validated['sprint_days'] ?? null,
            'user_id' => auth()->id(),
            'workspace_id' => $workspace->id,
            'action_by' => auth()->id(),
        ]);

        ActivityLogger::store([
            'model' => 'Sprint',
            'log_title' => 'Sprint Created',
            'function' => 'createSprint',
            'user_log' => 'You created sprint ' . $sprint->title . '.',
            'owner_log' => auth()->user()->name . ' created sprint ' . $sprint->title . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') created sprint ID (' . $sprint->id . ').',
            'log_icon' => 'ri-add-circle-line',
            'log_style' => [
                'color' => '#0dcaf0',
                'backgroundColor' => '#cff4fc',
            ],
        ]);

        // 3. Redirect back with success message
        return redirect()
            ->back()
            ->with('success', 'Sprint created successfully.');
    }

    public function start($id)
    {
        $sprint = $this->sprintForWorkspace($id);

        if (!$sprint->sprint_days || $sprint->sprint_days < 1) {
            return redirect()
                ->back()
                ->with('error', 'Set the number of sprint days before starting this sprint.');
        }

        $start = now()->startOfDay();
        $end = $start->copy()->addDays($sprint->sprint_days - 1)->endOfDay();

        $sprint->update([
            'start_date' => $start,
            'end_date' => $end,
            'status' => 'in_progress',
            'is_started' => true,
            'action_by' => auth()->id(),
        ]);

        ActivityLogger::store([
            'model' => 'Sprint',
            'log_title' => 'Sprint Started',
            'function' => 'startSprint',
            'user_log' => 'You started sprint ' . $sprint->title . ' from ' . $start->format('d M Y') . ' to ' . $end->format('d M Y') . '.',
            'owner_log' => auth()->user()->name . ' started sprint ' . $sprint->title . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') started sprint ID (' . $sprint->id . ').',
            'log_icon' => 'ri-play-circle-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Sprint started from ' . $start->format('d M Y') . ' to ' . $end->format('d M Y') . '.');
    }
    public function view($id)
    {
        $workspace = $this->workspace();
        $sprint = Sprint::with([
            'creator',
            'tickets' => function ($query) use ($workspace) {
                $query->inWorkspace($workspace->id);
            },
        ])
            ->where('workspace_id', $workspace->id)
            ->findOrFail($id);
        $creator = $sprint->creator;
        $image = $creator?->profile_image;
        $hasPhoto = $image && $image !== 'default.svg';

        return response()->json([
            'id' => $sprint->id,
            'title' => $sprint->title,
            'description' => $sprint->description,
            'status' => $sprint->status,
            'status_label' => ucfirst(str_replace('_', ' ', (string) $sprint->status)),
            'start_date' => optional($sprint->start_date)->format('d M Y'),
            'end_date' => optional($sprint->end_date)->format('d M Y'),
            'sprint_days' => $sprint->sprint_days,
            'created_at' => optional($sprint->created_at)->diffForHumans(),
            'user' => [
                'name' => $creator->name ?? 'Unknown',
                'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
            ],
            'tickets_count' => $sprint->tickets->count(),
            'tickets' => $sprint->tickets->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'title' => $ticket->title,
                    'ticket_number' => $ticket->ticket_number,
                    'type' => $ticket->type,
                ];
            })->values(),
        ]);
    }

    public function removeTicket(Request $request)
    {
        $request->validate([
            'sprint_id' => 'required|integer',
            'ticket_id' => 'required|integer',
        ]);

        $workspace = $this->workspace();
        $sprint = Sprint::where('workspace_id', $workspace->id)->find($request->sprint_id);
        $ticket = $sprint
            ? Tickets::inWorkspace($workspace->id)
                ->where('id', $request->ticket_id)
                ->where('sprint_id', $sprint->id)
                ->first()
            : null;

        if (!$ticket) {
            return response()->json([
                'message' => 'This ticket is not on that sprint.',
            ], 422);
        }
        $ticket->update([
            'sprint_id' => null,
        ]);

        $ticketLabel = $ticket->ticket_number ?: $ticket->title;
        $sprintTitle = $sprint->title ?? ('sprint ' . $request->sprint_id);
        ActivityLogger::store([
            'model' => 'Tickets',
            'log_title' => 'Ticket Removed From Sprint',
            'function' => 'removeTicketFromSprint',
            'user_log' => 'You removed ticket ' . $ticketLabel . ' from sprint ' . $sprintTitle . '.',
            'owner_log' => auth()->user()->name . ' removed ticket ' . $ticketLabel . ' from sprint ' . $sprintTitle . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') removed ticket ID (' . $ticket->id . ') from sprint ID (' . $request->sprint_id . ').',
            'log_icon' => 'ri-close-circle-line',
            'log_style' => [
                'color' => '#dc3545',
                'backgroundColor' => '#f8d7da',
            ],
        ]);

        return response()->json([
            'status' => true,
            'tickets_count' => Tickets::inWorkspace($workspace->id)->where('sprint_id', $request->sprint_id)->count(),
        ]);
    }

    private function workspace()
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        return $workspace;
    }

    private function sprintForWorkspace($id)
    {
        return Sprint::where('workspace_id', $this->workspace()->id)->findOrFail($id);
    }
}
