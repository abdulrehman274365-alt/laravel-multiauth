<?php

namespace App\Http\Controllers;

use App\Models\BoardArea;
use App\Models\Sprint;
use App\Models\TicketAttachment;
use App\Models\Tickets;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\ActivityLogger;


class TicketsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);
        $tickets = Tickets::with(['sprint', 'boardArea', 'user', 'assignee', 'attachments'])
            ->inWorkspace($workspace->id)
            ->latest()
            ->get();
        $boards = BoardArea::where('workspace_id', $workspace->id)
            ->orderBy('area_order')
            ->get();
        $currentSprint = Sprint::current($workspace->id);
        $members = $workspace
            ? $workspace->users()->orderBy('users.name')->get()
            : collect();
        $canEditTicket = auth()->user()->role($workspace->id) === 'owner';
        return view('workspaces.v1.Tickets.v1.index', compact('tickets', 'boards', 'currentSprint', 'members', 'canEditTicket'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    private function getMiddleRank($prev = null, $next = null)
    {
        $base = 36;

        // convert rank → number
        $toNumber = function ($str) use ($base) {
            if (!$str)
                return null;
            return intval(base_convert($str, $base, 10));
        };

        // convert number → rank
        $toString = function ($num) use ($base) {
            return strtoupper(base_convert($num, 10, $base));
        };

        $prevNum = $toNumber($prev);
        $nextNum = $toNumber($next);

        // CASE 1: first item
        if ($prevNum === null && $nextNum === null) {
            return 'H'; // middle
        }

        // CASE 2: insert at top
        if ($prevNum === null) {
            return $toString($nextNum - 1);
        }

        // CASE 3: insert at bottom
        if ($nextNum === null) {
            return $toString($prevNum + 1);
        }

        // CASE 4: insert between
        if ($nextNum - $prevNum <= 1) {
            // fallback → expand space
            return $prev . 'H';
        }

        $mid = intval(($prevNum + $nextNum) / 2);

        return $toString($mid);
    }

    public function store(Request $request)
    {
        $workspace = session()->get('workspace');

        $request->merge([
            'description' => $this->cleanDescription($request->input('description')),
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority_level' => 'required|in:lowest,low,medium,high,highest',
            'type' => 'required|in:bug,feature,enhancment,task',
            'assigned_to' => [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($workspace) {
                    if (!$value) {
                        return;
                    }
                    $isMember = $workspace && $workspace->users()->where('users.id', $value)->exists();
                    if (!$isMember) {
                        $fail('Select a member of this workspace.');
                    }
                },
            ],
            'files' => 'nullable|array|max:1',
            'files.*' => 'file|mimes:pdf,png,jpg,jpeg,webp,docx,txt|max:3072',
            'board_area_id' => [
                'required',
                function ($attribute, $value, $fail) use ($workspace) {
                    $belongs = $workspace && BoardArea::where('id', $value)
                        ->where('workspace_id', $workspace->id)
                        ->exists();
                    if (!$belongs) {
                        $fail('Select a board area in this workspace.');
                    }
                },
            ],
        ]);

        $lastTicket = Tickets::where('board_area_id', $request->board_area_id)
            ->orderBy('rank', 'desc')
            ->first();

        $rank = $this->getMiddleRank(
            $lastTicket?->rank,
            null
        );

        // Create ticket
        $ticket = Tickets::create([
            'title' => $request->title,
            'description' => $request->description,
            'board_area_id' => $request->board_area_id,
            'user_id' => auth()->id(),
            'assigned_to' => $request->filled('assigned_to') ? $request->assigned_to : null,
            'priority_level' => $request->priority_level,
            'type' => $request->type,
            'rank' => $rank,
            'sprint_id' => optional(Sprint::current(optional($workspace)->id))->id,
        ]);

        $workspaceName = $workspace->name ?? 'WS';

        $words = array_values(array_filter(explode(' ', trim($workspaceName))));
        $initials = '';

        if (count($words) >= 2) {
            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(substr($workspaceName, 0, 1));
        }
        $ticketNumber = $initials . '-' . $ticket->id;
        $ticket->update([
            'ticket_number' => $ticketNumber
        ]);

        $fileName = null;
        foreach ($request->file('files', []) as $file) {
            $path = $file->store('ticket-attachments', 'local');
            $fileName = $file->getClientOriginalName();
            $ticket->attachments()->create([
                'user_id' => auth()->id(),
                'original_name' => $fileName,
                'file_path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        $sprintNote = $ticket->sprint_id ? ' and added it to the current sprint' : '';
        $fileNote = $fileName ? ' File: ' . $fileName . '.' : '';
        ActivityLogger::store([
            'model' => 'Tickets',
            'log_title' => 'Ticket Created',
            'function' => 'createTicket',
            'user_log' => 'You created ticket ' . $ticketNumber . ': ' . $ticket->title . $sprintNote . '.' . $fileNote,
            'owner_log' => auth()->user()->name . ' created ticket ' . $ticketNumber . ' (' . $ticket->title . ').' . $fileNote,
            'general_log' => 'User ID (' . auth()->user()->id . ') created ticket ID (' . $ticket->id . ').',
            'log_icon' => 'ri-ticket-line',
            'log_style' => [
                'color' => '#0dcaf0',
                'backgroundColor' => '#cff4fc',
            ],
        ]);

        if ($ticket->assigned_to) {
            $assignee = User::find($ticket->assigned_to);
            if ($assignee) {
                ActivityLogger::store([
                    'model' => 'Tickets',
                    'log_title' => 'Ticket Assigned',
                    'function' => 'assignTicket',
                    'user_log' => 'You assigned ticket ' . $ticketNumber . ' to ' . $assignee->name . '.',
                    'owner_log' => auth()->user()->name . ' assigned ticket ' . $ticketNumber . ' to ' . $assignee->name . '.',
                    'general_log' => 'User ID (' . auth()->id() . ') assigned ticket ID (' . $ticket->id . ') to user ID (' . $assignee->id . ').',
                    'log_icon' => 'ri-user-shared-line',
                    'log_style' => [
                        'color' => '#198754',
                        'backgroundColor' => '#d1e7dd',
                    ],
                ]);

                if ((int) $assignee->id !== (int) auth()->id()) {
                    ActivityLogger::store([
                        'user_id' => $assignee->id,
                        'model' => 'Tickets',
                        'log_title' => 'Ticket Assigned',
                        'function' => 'ticketAssignedToYou',
                        'user_log' => auth()->user()->name . ' assigned ticket ' . $ticketNumber . ' to you.',
                        'owner_log' => auth()->user()->name . ' assigned ticket ' . $ticketNumber . ' to ' . $assignee->name . '.',
                        'general_log' => 'User ID (' . auth()->id() . ') assigned ticket ID (' . $ticket->id . ') to user ID (' . $assignee->id . ').',
                        'log_icon' => 'ri-user-received-line',
                        'log_style' => [
                            'color' => '#0d6efd',
                            'backgroundColor' => '#e7f1ff',
                        ],
                    ]);
                }
            }
        }

        $ticket = $ticket->fresh()->load([
            'user:id,name,profile_image',
            'assignee:id,name,profile_image',
            'attachments',
        ]);

        $data = $ticket->toArray();
        $data['attachments'] = $ticket->attachments->map(function ($file) {
            return [
                'name' => $file->original_name,
                'url' => route('tickets.attachments.download', $file->id),
            ];
        })->values();

        return response()->json([
            'ticket' => $data,
            'status' => true
        ]);
    }

    public function downloadAttachment($id)
    {
        $attachment = TicketAttachment::with('ticket.boardArea', 'ticket.sprint')->findOrFail($id);
        $workspace = session()->get('workspace');
        $ticketWorkspaceId = optional(optional($attachment->ticket)->boardArea)->workspace_id
            ?: optional(optional($attachment->ticket)->sprint)->workspace_id;

        if (!$workspace || (int) $ticketWorkspaceId !== (int) $workspace->id) {
            abort(403);
        }

        if (!Storage::disk('local')->exists($attachment->file_path)) {
            abort(404);
        }

        $name = basename(str_replace(['\\', '/'], '', $attachment->original_name)) ?: 'attachment';

        return Storage::disk('local')->download($attachment->file_path, $name);
    }

    private function cleanDescription($html)
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'a', 'blockquote', 'div', 'span'];
        $blocked = ['img', 'script', 'iframe', 'object', 'embed', 'video', 'audio', 'svg', 'canvas', 'form', 'input', 'button', 'style'];

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<meta charset="utf-8">' . $html);
        libxml_clear_errors();

        $body = $doc->getElementsByTagName('body')->item(0);
        if (!$body) {
            return '';
        }

        $this->sanitizeDescriptionNode($body, $allowed, $blocked);

        $result = '';
        foreach ($body->childNodes as $child) {
            $result .= $doc->saveHTML($child);
        }

        $plain = trim(str_replace("\xc2\xa0", '', strip_tags($result)));
        if ($plain === '') {
            return '';
        }

        return trim($result);
    }

    private function sanitizeDescriptionNode(\DOMNode $node, array $allowed, array $blocked)
    {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if (!$child || $child->nodeType !== XML_ELEMENT_NODE || !($child instanceof \DOMElement)) {
                continue;
            }

            $tag = strtolower($child->nodeName);
            $this->sanitizeDescriptionNode($child, $allowed, $blocked);

            if (in_array($tag, $blocked, true)) {
                $node->removeChild($child);
                continue;
            }

            if (!in_array($tag, $allowed, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $href = null;
            if ($tag === 'a' && $child->hasAttribute('href')) {
                $candidate = trim($child->getAttribute('href'));
                if (preg_match('/^(https?:|mailto:)/i', $candidate)) {
                    $href = $candidate;
                }
            }

            while ($child->attributes->length) {
                $child->removeAttribute($child->attributes->item(0)->nodeName);
            }

            if ($href) {
                $child->setAttribute('href', $href);
                $child->setAttribute('rel', 'noopener noreferrer');
                $child->setAttribute('target', '_blank');
            }
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tickets  $tickets
     * @return \Illuminate\Http\Response
     */
    public function show(Tickets $tickets)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tickets  $tickets
     * @return \Illuminate\Http\Response
     */
    public function edit(Tickets $tickets)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tickets  $tickets
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $workspace = session()->get('workspace');
        if (!$workspace || auth()->user()->role($workspace->id) !== 'owner') {
            return response()->json([
                'message' => 'Only the workspace owner can edit tickets.',
            ], 403);
        }

        $ticket = $this->ticketInWorkspace($id);

        $request->merge([
            'description' => $this->cleanDescription($request->input('description')),
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority_level' => 'required|in:lowest,low,medium,high,highest',
            'type' => 'required|in:bug,feature,enhancment,task',
            'assigned_to' => [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($workspace) {
                    if (!$value) {
                        return;
                    }
                    $isMember = $workspace->users()->where('users.id', $value)->exists();
                    if (!$isMember) {
                        $fail('Select a member of this workspace.');
                    }
                },
            ],
            'board_area_id' => [
                'required',
                function ($attribute, $value, $fail) use ($workspace) {
                    $belongs = BoardArea::where('id', $value)
                        ->where('workspace_id', $workspace->id)
                        ->exists();
                    if (!$belongs) {
                        $fail('Select a board area in this workspace.');
                    }
                },
            ],
            'remove_file' => 'nullable|boolean',
            'file' => 'nullable|file|mimes:pdf,png,jpg,jpeg,webp,docx,txt|max:3072',
        ]);

        $previousAssignee = $ticket->assigned_to;
        $ticket->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority_level' => $request->priority_level,
            'type' => $request->type,
            'assigned_to' => $request->filled('assigned_to') ? $request->assigned_to : null,
            'board_area_id' => $request->board_area_id,
        ]);

        $ticketLabel = $ticket->ticket_number ?: $ticket->title;
        ActivityLogger::store([
            'model' => 'Tickets',
            'log_title' => 'Ticket Updated',
            'function' => 'updateTicket',
            'user_log' => 'You updated ticket ' . $ticketLabel . '.',
            'owner_log' => auth()->user()->name . ' updated ticket ' . $ticketLabel . '.',
            'general_log' => 'User ID (' . auth()->id() . ') updated ticket ID (' . $ticket->id . ').',
            'log_icon' => 'ri-edit-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#cfe2ff',
            ],
        ]);

        $ticket = $ticket->fresh()->load([
            'assignee:id,name,profile_image',
            'boardArea:id,area_name',
            'attachments',
        ]);
        $this->syncTicketFile($ticket, $request, $ticketLabel);

        if ((int) $previousAssignee !== (int) $ticket->assigned_to && $ticket->assignee && (int) $ticket->assignee->id !== (int) auth()->id()) {
            ActivityLogger::store([
                'user_id' => $ticket->assignee->id,
                'model' => 'Tickets',
                'log_title' => 'Ticket Assigned',
                'function' => 'ticketAssignedToYou',
                'user_log' => auth()->user()->name . ' assigned ticket ' . $ticketLabel . ' to you.',
                'owner_log' => auth()->user()->name . ' assigned ticket ' . $ticketLabel . ' to ' . $ticket->assignee->name . '.',
                'general_log' => 'User ID (' . auth()->id() . ') assigned ticket ID (' . $ticket->id . ') to user ID (' . $ticket->assignee->id . ').',
                'log_icon' => 'ri-user-received-line',
                'log_style' => [
                    'color' => '#0d6efd',
                    'backgroundColor' => '#e7f1ff',
                ],
            ]);
        }

        return response()->json([
            'status' => true,
            'ticket' => [
                'id' => $ticket->id,
                'title' => $ticket->title,
                'description' => $ticket->description,
                'type' => $ticket->type,
                'priority_level' => $ticket->priority_level,
                'ticket_number' => $ticket->ticket_number,
                'assigned_to' => $ticket->assigned_to,
                'board_area_id' => $ticket->board_area_id,
                'board_area_name' => optional($ticket->boardArea)->area_name,
                'assignee' => $this->ticketPerson($ticket->assignee),
                'attachments' => $this->ticketAttachments($ticket),
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tickets  $tickets
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $row = $this->ticketInWorkspace($id);
            $row->delete();
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket Deleted',
                'function' => 'deleteTicket',
                'user_log' => 'You deleted ticket ' . ($row->ticket_number ?: $row->title) . '.',
                'owner_log' => auth()->user()->name . ' deleted a ticket ID (' . $row->id . ').',
                'general_log' => 'User ID (' . auth()->user()->id . ') deleted a ticket ID (' . $row->id . ').',
                'log_icon' => 'ri-building-2-line',
                'log_style' => [
                    'color' => '#860309',
                    'backgroundColor' => '#cff4fc',
                ],
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Ticket deleted successfully'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed to delete column'
            ], 500);
        }
    }

    public function reorder(Request $request)
    {
        $ticket = $this->ticketInWorkspace($request->ticket_id);
        $oldAreaId = (int) $ticket->board_area_id;
        $newAreaId = (int) $request->board_area_id;
        $newArea = $this->boardAreaInWorkspace($newAreaId);
        $oldAreaName = optional($ticket->boardArea)->area_name ?: ('column ' . $oldAreaId);

        $newRank = $this->getMiddleRank(
            $request->prev_rank,
            $request->next_rank
        );

        $ticket->update([
            'board_area_id' => $newAreaId,
            'rank' => $newRank
        ]);

        $user = auth()->user();
        $ticketLabel = $ticket->ticket_number ?: $ticket->title;

        if ($oldAreaId !== $newAreaId) {
            $newAreaName = $newArea->area_name ?: ('column ' . $newAreaId);
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket Moved',
                'function' => 'moveTicket',
                'user_log' => 'You moved ticket ' . $ticketLabel . ' from ' . $oldAreaName . ' to ' . $newAreaName . '.',
                'owner_log' => $user->name . ' moved ticket ' . $ticketLabel . ' from ' . $oldAreaName . ' to ' . $newAreaName . '.',
                'general_log' => 'User ID (' . $user->id . ') moved ticket ID (' . $ticket->id . ') from board area ID (' . $oldAreaId . ') to board area ID (' . $newAreaId . ').',
                'log_icon' => 'ri-drag-move-2-line',
                'log_style' => [
                    'color' => '#0d6efd',
                    'backgroundColor' => '#cfe2ff',
                ],
            ]);
        } else {
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket Reordered',
                'function' => 'reorderTicket',
                'user_log' => 'You reordered ticket ' . $ticketLabel . ' in ' . $oldAreaName . '.',
                'owner_log' => $user->name . ' reordered ticket ' . $ticketLabel . ' in ' . $oldAreaName . '.',
                'general_log' => 'User ID (' . $user->id . ') reordered ticket ID (' . $ticket->id . ') in board area ID (' . $oldAreaId . ').',
                'log_icon' => 'ri-list-ordered',
                'log_style' => [
                    'color' => '#6f42c1',
                    'backgroundColor' => '#e2d9f3',
                ],
            ]);
        }

        return response()->json(['status' => true]);
    }

    public function addToCurrentSprint(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|integer',
        ]);

        $workspace = session()->get('workspace');
        $currentSprint = Sprint::current(optional($workspace)->id);
        if (!$currentSprint) {
            return response()->json([
                'message' => 'No sprint covers today.',
            ], 422);
        }

        $ticket = $this->ticketInWorkspace($request->ticket_id);
        $ticket->update([
            'sprint_id' => $currentSprint->id,
        ]);

        $ticketLabel = $ticket->ticket_number ?: $ticket->title;
        ActivityLogger::store([
            'model' => 'Tickets',
            'log_title' => 'Ticket Added To Sprint',
            'function' => 'addToCurrentSprint',
            'user_log' => 'You added ticket ' . $ticketLabel . ' to sprint ' . $currentSprint->title . '.',
            'owner_log' => auth()->user()->name . ' added ticket ' . $ticketLabel . ' to sprint ' . $currentSprint->title . '.',
            'general_log' => 'User ID (' . auth()->user()->id . ') added ticket ID (' . $ticket->id . ') to sprint ID (' . $currentSprint->id . ').',
            'log_icon' => 'ri-timer-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'In Current Sprint',
        ]);
    }

    public function updateStatus(Request $request)
    {
        try {
            $row = $this->ticketInWorkspace($request->ticket_id);
            $oldAreaId = $row->board_area_id;
            $oldAreaName = optional($row->boardArea)->area_name ?: 'Unassigned';
            $newArea = $this->boardAreaInWorkspace($request->status);
            $newAreaName = optional($newArea)->area_name ?: 'Unassigned';
            $row->update([
                'board_area_id'=>$request->status
            ]);
            $ticketLabel = $row->ticket_number ?: $row->title;
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket Status Updated',
                'function' => 'updateStatus',
                'user_log' => 'You moved ticket ' . $ticketLabel . ' from ' . $oldAreaName . ' to ' . $newAreaName . '.',
                'owner_log' => auth()->user()->name . ' moved ticket ' . $ticketLabel . ' from ' . $oldAreaName . ' to ' . $newAreaName . '.',
                'general_log' => 'User ID (' . auth()->user()->id . ') moved ticket ID (' . $row->id . ') from board area ID (' . $oldAreaId . ') to board area ID (' . $request->status . ').',
                'log_icon' => 'ri-building-2-line',
                'log_style' => [
                    'color' => '#860309',
                    'backgroundColor' => '#cff4fc',
                ],
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Ticket Status Update successfully'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed to update titkcet status'
            ], 500);
        }
    }

    private function syncTicketFile(Tickets $ticket, Request $request, $ticketLabel)
    {
        $existing = $ticket->attachments->first();
        $replace = $request->hasFile('file');
        $remove = $request->boolean('remove_file') || $replace;
        if (!$existing && !$replace) {
            return;
        }
        if (!$remove) {
            return;
        }

        $removedName = null;
        if ($existing) {
            Storage::disk('local')->delete($existing->file_path);
            $removedName = $existing->original_name;
            $existing->delete();
        }

        $addedName = null;
        if ($replace) {
            $file = $request->file('file');
            $ticket->attachments()->create([
                'user_id' => auth()->id(),
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $file->store('ticket-attachments', 'local'),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
            $addedName = $file->getClientOriginalName();
        }

        $ticket->unsetRelation('attachments');

        if ($removedName) {
            $name = $this->shortFileName($removedName);
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket File Removed',
                'function' => 'removeTicketFile',
                'user_log' => 'You removed the file ' . $name . ' from ticket ' . $ticketLabel . '.',
                'owner_log' => auth()->user()->name . ' removed the file ' . $name . ' from ticket ' . $ticketLabel . '.',
                'general_log' => 'User ID (' . auth()->id() . ') removed a file from ticket ID (' . $ticket->id . ').',
                'log_icon' => 'ri-attachment-line',
                'log_style' => [
                    'color' => '#dc3545',
                    'backgroundColor' => '#f8d7da',
                ],
            ]);
        }

        if ($addedName) {
            $name = $this->shortFileName($addedName);
            ActivityLogger::store([
                'model' => 'Tickets',
                'log_title' => 'Ticket File Added',
                'function' => 'addTicketFile',
                'user_log' => 'You added the file ' . $name . ' to ticket ' . $ticketLabel . '.',
                'owner_log' => auth()->user()->name . ' added the file ' . $name . ' to ticket ' . $ticketLabel . '.',
                'general_log' => 'User ID (' . auth()->id() . ') added a file to ticket ID (' . $ticket->id . ').',
                'log_icon' => 'ri-attachment-line',
                'log_style' => [
                    'color' => '#198754',
                    'backgroundColor' => '#d1e7dd',
                ],
            ]);
        }
    }

    private function ticketAttachments(Tickets $ticket)
    {
        return $ticket->attachments()->get()->map(function ($file) {
            return [
                'name' => $file->original_name,
                'url' => route('tickets.attachments.download', $file->id),
            ];
        })->values();
    }

    private function shortFileName($name)
    {
        $name = basename(str_replace(['\\', '/'], '', (string) $name)) ?: 'file';
        if (strlen($name) <= 80) {
            return $name;
        }

        return substr($name, 0, 77) . '...';
    }

    private function ticketPerson($user)
    {
        if (!$user) {
            return null;
        }

        $image = $user->profile_image;
        $hasPhoto = $image && $image !== 'default.svg';

        return [
            'name' => $user->name,
            'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
        ];
    }

    private function ticketInWorkspace($id)
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        return Tickets::with('boardArea')
            ->inWorkspace($workspace->id)
            ->findOrFail($id);
    }

    private function boardAreaInWorkspace($id)
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);

        return BoardArea::where('workspace_id', $workspace->id)->findOrFail($id);
    }
}
