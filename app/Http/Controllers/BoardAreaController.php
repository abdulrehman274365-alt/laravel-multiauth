<?php

namespace App\Http\Controllers;

use App\Models\BoardArea;
use App\Models\Sprint;
use App\Models\Tickets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogger;


class BoardAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $workspace = session()->get('workspace');
        $currentSprint = Sprint::current($workspace->id);
        $this->normalizeBoardOrder($workspace->id);
        $board_areas = BoardArea::with([
            'tickets' => function ($query) use ($currentSprint) {
                $query->with([
                    'user:id,name,profile_image',
                    'assignee:id,name,profile_image',
                    'attachments:id,ticket_id,original_name',
                ])
                    ->where('sprint_id', $currentSprint->id ?? 0)
                    ->orderBy('rank', 'asc');
            }
        ])
            ->where('workspace_id', $workspace->id)
            ->orderBy('area_order', 'asc')
            ->get();
        $members = $workspace->users()->orderBy('name')->get();
        $currentSprintTicketCount = $currentSprint
            ? $board_areas->sum(function ($area) {
                return $area->tickets->count();
            })
            : 0;
        $canEditTicket = auth()->user()->role($workspace->id) === 'owner';
        return view('workspaces.v1.Board.v1.index', compact('board_areas', 'members', 'currentSprint', 'currentSprintTicketCount', 'canEditTicket'));
    }

    public function menu()
    {
        $workspace = session()->get('workspace');
        $boardAreaIds = BoardArea::where('workspace_id', $workspace->id)->pluck('id');

        $summary = [
            'areas' => $boardAreaIds->count(),
            'tickets' => Tickets::whereIn('board_area_id', $boardAreaIds)->count(),
            'assigned' => Tickets::whereIn('board_area_id', $boardAreaIds)->whereNotNull('assigned_to')->count(),
            'members' => $workspace->users()->count(),
        ];

        return view('workspaces.v1.Board.v1.menu', compact('summary'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $workspace = session()->get('workspace');
        $this->normalizeBoardOrder($workspace->id);
        $boards = BoardArea::with('user:id,name')->withCount('tickets')
            ->where('workspace_id', $workspace->id)
            ->orderBy('area_order')
            ->orderBy('id')
            ->get();
        $hasDone = $boards->contains(function ($board) {
            return (int) $board->done_stage === 1;
        });

        return view('workspaces.v1.Board.v1.create', compact('boards', 'hasDone'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    private function hexToRgbString($hex)
    {
        $hex = str_replace('#', '', $hex);

        if (strlen($hex) == 3) {
            $r = hexdec(str_repeat(substr($hex, 0, 1), 2));
            $g = hexdec(str_repeat(substr($hex, 1, 1), 2));
            $b = hexdec(str_repeat(substr($hex, 2, 1), 2));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }

        return "$r,$g,$b";
    }
    public function reorder(Request $request)
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        $data = $request->validate([
            'order' => 'required|array|min:1',
            'order.*' => 'integer',
        ]);

        $order = $this->applyBoardOrder($workspace->id, $data['order']);

        return response()->json([
            'status' => true,
            'order' => $order,
        ]);
    }

    public function store(Request $request)
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        $data = $request->validate([
            'area_name' => 'required|string|max:255',
            'background_color' => ['required', 'regex:/^#?[0-9A-Fa-f]{6}$/'],
            'done_stage' => 'nullable|in:0,1',
        ]);

        $doneExists = BoardArea::where('workspace_id', $workspace->id)->where('done_stage', 1)->exists();
        if ((int) ($data['done_stage'] ?? 0) === 1 && $doneExists) {
            return back()->withErrors([
                'done_stage' => 'A done stage already exists. Only one done stage is allowed.',
            ])->withInput();
        }

        $newBoardArea = DB::transaction(function () use ($workspace, $data, $doneExists) {
            $existing = BoardArea::where('workspace_id', $workspace->id)
                ->orderBy('area_order')
                ->orderBy('id')
                ->get();
            $isDone = $existing->isNotEmpty() && !$doneExists && (int) ($data['done_stage'] ?? 0) === 1;

            $board = BoardArea::create([
                'area_name' => $data['area_name'],
                'workspace_id' => $workspace->id,
                'user_id' => auth()->id(),
                'area_order' => 0,
                'status' => 1,
                'done_stage' => $isDone ? 1 : 0,
                'background_color' => $this->hexToRgbString($data['background_color']),
            ]);

            $ids = $existing->pluck('id')->map(function ($id) {
                return (int) $id;
            })->values();

            if ($isDone) {
                $ids->push($board->id);
            } else {
                $doneIndex = $existing->search(function ($area) {
                    return (int) $area->done_stage === 1;
                });
                if ($doneIndex === false) {
                    $ids->push($board->id);
                } else {
                    $ids->splice($doneIndex, 0, [$board->id]);
                }
            }

            $this->applyBoardOrder($workspace->id, $ids->all());

            return $board;
        });

        ActivityLogger::store([
            'model' => 'BoardArea',
            'log_title' => 'Board Area Created',
            'function' => 'createBoardArea',
            'user_log' => 'You created a new board area: ' . $newBoardArea->area_name,
            'owner_log' => auth()->user()->name . ' created a new board area ID (' . $newBoardArea->id . ').',
            'general_log' => 'User ID (' . auth()->user()->id . ') created a new board area ID (' . $newBoardArea->id . ').',
            'log_icon' => 'ri-building-2-line',
            'log_style' => [
                'color' => '#0dcaf0',
                'backgroundColor' => '#cff4fc',
            ],
        ]);

        return redirect()->route('board.create')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Board Created',
                'message' => 'Board created successfully.',
            ],
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BoardArea  $boardArea
     * @return \Illuminate\Http\Response
     */
    public function show(BoardArea $boardArea)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BoardArea  $boardArea
     * @return \Illuminate\Http\Response
     */
    public function edit(BoardArea $boardArea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BoardArea  $boardArea
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        $boardArea = BoardArea::where('workspace_id', $workspace->id)->findOrFail($id);

        $data = $request->validate([
            'area_name' => 'required|string|max:255',
            'background_color' => ['required', 'regex:/^#?[0-9A-Fa-f]{6}$/'],
            'done_stage' => 'nullable|in:0,1',
        ]);

        $wantsDone = (int) ($data['done_stage'] ?? 0) === 1;
        $otherDone = BoardArea::where('workspace_id', $workspace->id)
            ->where('done_stage', 1)
            ->where('id', '!=', $boardArea->id)
            ->exists();

        if ($wantsDone && $otherDone) {
            return response()->json([
                'message' => 'A done stage already exists. Only one done stage is allowed.',
                'errors' => [
                    'done_stage' => ['A done stage already exists. Only one done stage is allowed.'],
                ],
            ], 422);
        }

        DB::transaction(function () use ($workspace, $boardArea, $data, $wantsDone) {
            $boardArea->update([
                'area_name' => $data['area_name'],
                'background_color' => $this->hexToRgbString($data['background_color']),
                'done_stage' => $wantsDone ? 1 : 0,
            ]);

            if ($wantsDone) {
                $ids = BoardArea::where('workspace_id', $workspace->id)
                    ->orderBy('area_order')
                    ->orderBy('id')
                    ->pluck('id')
                    ->all();
                $this->applyBoardOrder($workspace->id, $ids);
            }
        });

        $boardArea->refresh();

        ActivityLogger::store([
            'model' => 'BoardArea',
            'log_title' => 'Board Area Updated',
            'function' => 'updateBoardArea',
            'user_log' => 'You updated board area ' . $boardArea->area_name . '.',
            'owner_log' => auth()->user()->name . ' updated board area ID (' . $boardArea->id . ').',
            'general_log' => 'User ID (' . auth()->user()->id . ') updated board area ID (' . $boardArea->id . ').',
            'log_icon' => 'ri-building-2-line',
            'log_style' => [
                'color' => '#0dcaf0',
                'backgroundColor' => '#cff4fc',
            ],
        ]);

        return response()->json([
            'status' => true,
            'area_name' => $boardArea->area_name,
            'background_color' => $boardArea->background_color,
            'done_stage' => (int) $boardArea->done_stage === 1,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BoardArea  $boardArea
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $column = BoardArea::findOrFail($id);
            $column->delete();
            ActivityLogger::store([
                'model' => 'BoardArea',
                'log_title' => 'Board Area Deleted',
                'function' => 'deleteBoardArea',
                'user_log' => 'You deleted a board area: ' . $column->area_name,
                'owner_log' => auth()->user()->name . ' deleted a board area ID (' . $column->id . ').',
                'general_log' => 'User ID (' . auth()->user()->id . ') deleted a board area ID (' . $column->id . ').',
                'log_icon' => 'ri-building-2-line',
                'log_style' => [
                    'color' => '#860309',
                    'backgroundColor' => '#cff4fc',
                ],
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Column deleted successfully'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed to delete column'
            ], 500);
        }
    }

    private function normalizeBoardOrder($workspaceId)
    {
        $areas = BoardArea::where('workspace_id', $workspaceId)
            ->orderBy('area_order')
            ->orderBy('id')
            ->get();

        if ($areas->isEmpty()) {
            return;
        }

        $doneIds = $areas->filter(function ($area) {
            return (int) $area->done_stage === 1;
        })->pluck('id')->map(function ($id) {
            return (int) $id;
        })->values();

        $current = $areas->pluck('id')->map(function ($id) {
            return (int) $id;
        })->values();

        $desired = $current->reject(function ($id) use ($doneIds) {
            return $doneIds->contains($id);
        })->values();

        foreach ($doneIds as $id) {
            $desired->push($id);
        }

        $needsRewrite = $current->all() !== $desired->all();
        if (!$needsRewrite) {
            $expected = 1;
            foreach ($areas as $area) {
                if ((int) $area->area_order !== $expected) {
                    $needsRewrite = true;
                    break;
                }
                $expected++;
            }
        }

        if ($needsRewrite) {
            $this->applyBoardOrder($workspaceId, $desired->all());
        }
    }

    private function applyBoardOrder($workspaceId, array $orderedIds)
    {
        $areas = BoardArea::where('workspace_id', $workspaceId)
            ->orderBy('area_order')
            ->orderBy('id')
            ->get();
        $allowed = $areas->pluck('id')->map(function ($id) {
            return (int) $id;
        });
        $doneIds = $areas->filter(function ($area) {
            return (int) $area->done_stage === 1;
        })->pluck('id')->map(function ($id) {
            return (int) $id;
        })->values();

        $order = collect($orderedIds)
            ->map(function ($id) {
                return (int) $id;
            })
            ->filter(function ($id) use ($allowed) {
                return $allowed->contains($id);
            })
            ->unique()
            ->values();

        foreach ($allowed as $id) {
            if (!$order->contains($id) && !$doneIds->contains($id)) {
                $order->push($id);
            }
        }

        $order = $order->reject(function ($id) use ($doneIds) {
            return $doneIds->contains($id);
        })->values();

        foreach ($doneIds as $id) {
            $order->push($id);
        }

        foreach ($order->values() as $index => $id) {
            BoardArea::where('workspace_id', $workspaceId)
                ->where('id', $id)
                ->update(['area_order' => $index + 1]);
        }

        return $order->values()->all();
    }
}
