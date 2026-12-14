@extends('layouts.app')
@section('content')

<style>
    .board-option {
        color: #333;
        padding: 2px 5px 2px 5px;
        background-color: rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: ;
    }

    .ticket-panel {
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
    }

    .ticket-line {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 42px;
        padding: 0 12px;
        border-bottom: 1px solid var(--bs-border-color);
        color: var(--bs-emphasis-color);
    }

    .ticket-line:last-child {
        border-bottom: 0;
    }

    .ticket-line:hover {
        background: var(--bs-tertiary-bg);
    }

    .ticket-main {
        min-width: 0;
        cursor: pointer;
        color: inherit;
    }

    .type-box {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        flex-shrink: 0;
        border: 1.5px solid currentColor;
    }

    .type-task { color: #3dd68c; }
    .type-feature { color: #60a5fa; }
    .type-enhancment { color: #22d3ee; }
    .type-bug { color: #f87171; font-size: 11px; }

    .ticket-done-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #198754;
        color: #fff;
        font-size: 10px;
        flex-shrink: 0;
    }

    .ticket-id {
        color: var(--bs-secondary-color);
        font-size: 13px;
        font-weight: 600;
        flex-shrink: 0;
    }

    .ticket-title {
        min-width: 0;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        font-size: 14px;
    }

    .ticket-link {
        color: var(--bs-secondary-color);
        font-size: 12px;
        flex-shrink: 0;
    }

    .ticket-side {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .status-pill {
        border: 0;
        background: transparent;
        color: var(--bs-body-color);
        font-size: 13px;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .status-pill:hover,
    .status-pill.show {
        background: var(--bs-tertiary-bg);
        color: var(--bs-emphasis-color);
    }

    .status-pill i {
        font-size: 10px;
        color: var(--bs-secondary-color);
    }

    .line-avatar {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .line-initials,
    .line-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 600;
        color: #fff;
    }

    .line-empty {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: 11px;
    }

    .line-icon,
    .line-more {
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--bs-secondary-color);
        opacity: 0;
    }

    .ticket-line:hover .line-icon,
    .ticket-line:hover .line-more,
    .line-more.show {
        opacity: 1;
    }

    .line-icon:hover,
    .line-more:hover {
        background: var(--bs-tertiary-bg);
        color: var(--bs-emphasis-color);
    }

    .ticket-empty {
        color: var(--bs-secondary-color);
        text-align: center;
        padding: 28px 12px;
    }

    .ticket-filters {
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
        padding: 16px;
    }

    .filter-label {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--bs-secondary-color);
    }

    .ticket-filters .form-control,
    .ticket-filters .form-select,
    .person-picker-btn,
    .filter-reset {
        height: 38px;
        border-radius: 8px;
    }

    .person-picker {
        position: relative;
    }

    .person-picker-btn {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 10px;
        border: 1px solid var(--bs-border-color);
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
    }

    .person-picker-value {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        overflow: hidden;
        white-space: nowrap;
    }

    .person-picker-btn .fa-chevron-down {
        margin-left: auto;
        font-size: 11px;
        color: var(--bs-secondary-color);
    }

    .person-menu {
        display: none;
        position: absolute;
        z-index: 30;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        max-height: 240px;
        overflow: auto;
        padding: 6px;
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 10px;
        box-shadow: var(--bs-box-shadow);
    }

    .person-picker.open .person-menu {
        display: block;
    }

    .person-option {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 8px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: var(--bs-emphasis-color);
        padding: 6px 8px;
        text-align: left;
    }

    .person-option:hover {
        background: var(--bs-tertiary-bg);
    }

    .person-face {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .person-initials,
    .person-face-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
    }

    .person-face-empty {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: 11px;
    }

    .ticket-action {
        transition: transform 0.2s ease;
    }

    .ticket-action-file {
        color: #20c997;
    }

    .ticket-action:hover {
        transform: scale(1.15);
    }

    .file-type-card {
        width: 140px;
    }

    .file-type-name {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .file-type-docx {
        color: #217346;
    }

    .icon-priority-lowest { color: #6c757d; }
    .icon-priority-low { color: #0d6efd; }
    .icon-priority-medium { color: #f0ad4e; }
    .icon-priority-high { color: #fd7e14; }
    .icon-priority-highest { color: #dc3545; }
    .icon-type-task { color: #6c757d; }
    .icon-type-bug { color: #dc3545; }
    .icon-type-feature { color: #f0ad4e; }
    .icon-type-enhancment { color: #0dcaf0; }

    .ticket-actions {
        flex-shrink: 0;
    }

    .ticket-status {
        width: 150px;
    }

    #sprintOverlay {
        z-index: 2000;
        background: rgba(255, 255, 255, 0.65);
    }

    #ticketDetailModal.modal {
        overflow: hidden;
    }

    #ticketDetailModal .modal-dialog {
        height: calc(100vh - 3rem);
        max-height: calc(100vh - 3rem);
    }

    #ticketDetailModal .modal-content {
        height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #ticketDetailModal .ticket-detail-head {
        flex: 0 0 auto;
    }

    #ticketDetailModal .ticket-detail-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        align-items: stretch;
    }

    #ticketDetailModal .ticket-detail-main,
    #ticketDetailModal .ticket-detail-side {
        min-height: 0;
        max-height: 100%;
    }

    #ticketDetailModal .ticket-detail-main {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding: 0;
    }

    #ticketDetailModal #ticketDetailTitle {
        flex: 0 0 auto;
        margin: 0;
        padding: 1.25rem 1.5rem 0.75rem;
        background: var(--bs-modal-bg, var(--bs-body-bg));
    }

    #ticketDetailModal .ticket-detail-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    #ticketDetailModal .ticket-detail-files {
        flex: 0 0 auto;
        max-height: 42%;
        overflow: auto;
        padding: 0.75rem 1.5rem 1.25rem;
        border-top: 1px solid var(--bs-border-color);
        background: var(--bs-modal-bg, var(--bs-body-bg));
    }

    #ticketDetailModal .ticket-detail-side {
        overflow: hidden;
    }
</style>

<?php

$priority_array = ['lowest' => 'Lowest', 'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'highest' => 'Highest'];
$type_array = ['bug' => 'Bug', 'task' => 'Task', 'enhancment' => 'Enhancement', 'feature' => 'Feature'];

?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Tickets</h4>
                    <div class="page-title-right d-flex align-items-center gap-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTicketModal">
                            New ticket
                        </button>
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">Tickets</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-md-12">
                @php
                    $memberFace = function ($user) {
                        $image = $user->profile_image;
                        $hasPhoto = $image && $image !== 'default.svg';
                        $parts = preg_split('/\s+/', trim($user->name));
                        $initials = count($parts) > 1
                            ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
                            : strtoupper(substr($user->name, 0, 2));
                        $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
                        return [
                            'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
                            'initials' => $initials ?: '?',
                            'color' => $colors[abs(crc32($user->name)) % count($colors)],
                        ];
                    };
                @endphp
                <div class="ticket-filters mb-3">
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="filter-label" for="ticketSearch">Search</label>
                            <input type="search" id="ticketSearch" class="form-control" placeholder="Title or description" autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="filter-label" for="ticketType">Ticket type</label>
                            <select id="ticketType" class="form-select">
                                <option value="">All types</option>
                                @foreach($type_array as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="filter-label" for="ticketPriority">Priority</label>
                            <select id="ticketPriority" class="form-select">
                                <option value="">All priorities</option>
                                @foreach($priority_array as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <label class="filter-label">Assigned to</label>
                            <div class="person-picker" id="assigneePicker">
                                <button type="button" class="person-picker-btn">
                                    <span class="person-picker-value">Anyone</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                                <div class="person-menu">
                                    <button type="button" class="person-option" data-id="">
                                        <span class="person-face person-face-empty"><i class="fa-solid fa-user"></i></span>
                                        <span>Anyone</span>
                                    </button>
                                    @foreach($members as $member)
                                        @php $face = $memberFace($member); @endphp
                                        <button type="button" class="person-option" data-id="{{ $member->id }}">
                                            @if($face['photo'])
                                                <img class="person-face" src="{{ $face['photo'] }}" alt="">
                                            @else
                                                <span class="person-face person-initials" style="background: {{ $face['color'] }}">{{ $face['initials'] }}</span>
                                            @endif
                                            <span>{{ $member->name }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <label class="filter-label">Created by</label>
                            <div class="person-picker" id="creatorPicker">
                                <button type="button" class="person-picker-btn">
                                    <span class="person-picker-value">Anyone</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                                <div class="person-menu">
                                    <button type="button" class="person-option" data-id="">
                                        <span class="person-face person-face-empty"><i class="fa-solid fa-user"></i></span>
                                        <span>Anyone</span>
                                    </button>
                                    @foreach($members as $member)
                                        @php $face = $memberFace($member); @endphp
                                        <button type="button" class="person-option" data-id="{{ $member->id }}">
                                            @if($face['photo'])
                                                <img class="person-face" src="{{ $face['photo'] }}" alt="">
                                            @else
                                                <span class="person-face person-initials" style="background: {{ $face['color'] }}">{{ $face['initials'] }}</span>
                                            @endif
                                            <span>{{ $member->name }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <label class="filter-label" for="ticketCreated">Created at</label>
                            <input type="date" id="ticketCreated" class="form-control">
                        </div>
                        <div class="col-lg-2 col-md-4 d-flex align-items-end">
                            <button type="button" id="ticketReset" class="btn btn-light w-100 filter-reset">Reset</button>
                        </div>
                    </div>
                </div>
                <div class="ticket-panel">
                            @forelse($tickets as $ticket)
                                @php
                                    $person = function ($user) {
                                        if (!$user) {
                                            return null;
                                        }
                                        $image = $user->profile_image;
                                        $hasPhoto = $image && $image !== 'default.svg';
                                        $parts = preg_split('/\s+/', trim($user->name));
                                        $initials = count($parts) > 1
                                            ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
                                            : strtoupper(substr($user->name, 0, 2));
                                        $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
                                        return [
                                            'name' => $user->name,
                                            'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
                                            'initials' => $initials ?: '?',
                                            'color' => $colors[abs(crc32($user->name)) % count($colors)],
                                        ];
                                    };
                                    $assignee = $person($ticket->assignee);
                                    $ticketPayload = [
                                        'id' => $ticket->id,
                                        'title' => $ticket->title,
                                        'description' => $ticket->description,
                                        'type' => $ticket->type,
                                        'priority_level' => $ticket->priority_level,
                                        'ticket_number' => $ticket->ticket_number,
                                        'assigned_to' => $ticket->assigned_to,
                                        'board_area_id' => $ticket->board_area_id,
                                        'creator' => $person($ticket->user),
                                        'assignee' => $person($ticket->assignee),
                                        'created_at' => optional($ticket->created_at)->toIso8601String(),
                                        'attachments' => $ticket->attachments->map(function ($file) {
                                            return [
                                                'name' => $file->original_name,
                                                'url' => route('tickets.attachments.download', $file->id),
                                            ];
                                        })->values(),
                                    ];
                                @endphp
                                <div class="ticket-line row_{{ $ticket->id }}"
                                    data-search="{{ \Illuminate\Support\Str::lower(trim($ticket->title.' '.preg_replace('/\s+/', ' ', strip_tags((string) $ticket->description)))) }}"
                                    data-type="{{ $ticket->type }}"
                                    data-priority="{{ $ticket->priority_level }}"
                                    data-assignee="{{ $ticket->assigned_to }}"
                                    data-creator="{{ $ticket->user_id }}"
                                    data-created="{{ optional($ticket->created_at)->format('Y-m-d') }}">
                                    <div class="ticket-main d-flex align-items-center gap-2 flex-grow-1" role="button" tabindex="0"
                                        data-ticket="{{ json_encode($ticketPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                        <span class="ticket-type-mark">
                                            @if($ticket->type == 'bug')
                                                <i class="fa-solid fa-asterisk type-bug"></i>
                                            @else
                                                <span class="type-box type-{{ $ticket->type }}"><i class="fa-solid fa-check"></i></span>
                                            @endif
                                        </span>
                                        <span class="ticket-id">{{ $ticket->ticket_number }}</span>
                                        @if($ticket->boardArea && (int) $ticket->boardArea->done_stage === 1)
                                            <span class="ticket-done-mark" title="In done stage"><i class="fa-solid fa-check"></i></span>
                                        @endif
                                        <span class="ticket-title">{{ $ticket->title }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square ticket-link ticket-file-mark {{ $ticket->attachments->isEmpty() ? 'd-none' : '' }}"></i>
                                    </div>

                                    <div class="ticket-side">
                                        <div class="sprint-slot" data-id="{{ $ticket->id }}">
                                            @if($currentSprint && (int) $ticket->sprint_id === (int) $currentSprint->id)
                                                <button type="button" class="line-icon remove-from-sprint" data-id="{{ $ticket->id }}" title="Remove from sprint">
                                                    <i class="fa-solid fa-flag"></i>
                                                </button>
                                            @else
                                                <button type="button" class="line-icon add-to-sprint" data-id="{{ $ticket->id }}" title="Add to sprint">
                                                    <i class="fa-regular fa-flag"></i>
                                                </button>
                                            @endif
                                        </div>

                                        <div class="dropdown">
                                            <button type="button" class="status-pill" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                                <span class="status-label">{{ $ticket->boardArea->area_name ?? 'To do' }}</span>
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                @foreach($boards as $board)
                                                    <li>
                                                        <button type="button" class="dropdown-item set-status" data-id="{{ $ticket->id }}" data-status="{{ $board->id }}">
                                                            {{ $board->area_name }}
                                                        </button>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="dropdown">
                                            <button type="button" class="line-more" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-label="Ticket options">
                                                <i class="fa-solid fa-ellipsis"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                @if($canEditTicket)
                                                    <li>
                                                        <button type="button" class="dropdown-item edit-ticket">
                                                            <i class="fa-solid fa-pen me-2"></i> Edit
                                                        </button>
                                                    </li>
                                                @endif
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" onclick="deleteTicket({{ $ticket->id }})">
                                                        <i class="fa-solid fa-trash me-2"></i> Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>

                                        @if($assignee && $assignee['photo'])
                                            <img class="line-avatar" src="{{ $assignee['photo'] }}" alt="{{ $assignee['name'] }}" title="{{ $assignee['name'] }}">
                                        @elseif($assignee)
                                            <span class="line-avatar line-initials" style="background: {{ $assignee['color'] }}" title="{{ $assignee['name'] }}">{{ $assignee['initials'] }}</span>
                                        @else
                                            <span class="line-avatar line-empty" title="Unassigned"><i class="fa-solid fa-user"></i></span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="ticket-empty" id="ticketListEmpty">No tickets yet.</div>
                            @endforelse
                            <div class="ticket-empty d-none" id="ticketFilterEmpty">No tickets match this search.</div>
                        </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="ticketDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="ticket-detail-head d-flex align-items-center justify-content-between gap-3 px-4 pt-3">
                <div class="d-flex align-items-center flex-wrap gap-3">
                    <span id="ticketDetailType"></span>
                    <span class="fw-semibold" id="ticketDetailNumber"></span>
                    <span id="ticketDetailPriority"></span>
                </div>
                <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="row g-0 ticket-detail-body">
                <div class="col-md-9 ticket-detail-main">
                    <h4 class="text-break" id="ticketDetailTitle"></h4>
                    <div class="ticket-detail-scroll px-4 pb-4">
                        <div class="text-muted small mb-1">Description</div>
                        <div class="text-body text-break" id="ticketDetailDescription"></div>
                    </div>
                    <div class="ticket-detail-files">
                        <div class="text-muted small mb-1">Files</div>
                        <div id="ticketDetailAttachments"></div>
                    </div>
                </div>
                <div class="col-md-3 border-start ticket-detail-side">
                    <div class="d-flex flex-column align-items-start gap-2 p-4 pb-3">
                        <a href="#" class="ticket-action small d-inline-flex align-items-center gap-2 text-decoration-none text-danger" id="ticketDeleteBtn">
                            <i class="fa-solid fa-trash"></i>
                            <span>Delete</span>
                        </a>
                        @if($canEditTicket)
                            <a href="#" class="ticket-action small d-inline-flex align-items-center gap-2 text-decoration-none text-primary" id="ticketEditBtn">
                                <i class="fa-solid fa-pen"></i>
                                <span>Edit</span>
                            </a>
                        @endif
                        @if($canEditTicket)
                            <a href="#" class="ticket-action ticket-action-file small d-inline-flex align-items-center gap-2 text-decoration-none" id="ticketFileBtn">
                                <i class="fa-solid fa-paperclip"></i>
                                <span>Add file</span>
                            </a>
                        @endif
                    </div>
                    <hr>
                    <div class="d-flex flex-column gap-3 px-4 pb-4">
                        <div id="ticketDetailCreator"></div>
                        <div id="ticketDetailAssignee"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('workspaces.v1.Tickets.partials.create-modal')
@if($canEditTicket)
    @include('workspaces.v1.Tickets.partials.edit-modal')
@endif

<div id="sprintOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading</span>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    const priorityMeta = {
        lowest: { icon: 'fa-angles-down', className: 'icon-priority-lowest', label: 'Lowest' },
        low: { icon: 'fa-angle-down', className: 'icon-priority-low', label: 'Low' },
        medium: { icon: 'fa-minus', className: 'icon-priority-medium', label: 'Medium' },
        high: { icon: 'fa-angle-up', className: 'icon-priority-high', label: 'High' },
        highest: { icon: 'fa-angles-up', className: 'icon-priority-highest', label: 'Highest' }
    };

    const typeMeta = {
        task: { icon: 'fa-list', className: 'icon-type-task', label: 'Task' },
        bug: { icon: 'fa-bug', className: 'icon-type-bug', label: 'Bug' },
        feature: { icon: 'fa-lightbulb', className: 'icon-type-feature', label: 'Feature' },
        enhancment: { icon: 'fa-wrench', className: 'icon-type-enhancment', label: 'Enhancement' }
    };

    let activeTicketId = null;

    function metaFor(map, value) {
        return map[value] || { icon: 'fa-circle', className: '', label: value || '' };
    }

    function detailChip(map, value) {
        const meta = metaFor(map, value);
        const span = document.createElement('span');
        span.className = 'd-inline-flex align-items-center gap-2';
        const icon = document.createElement('i');
        icon.className = 'fa-solid ' + meta.icon + (meta.className ? ' ' + meta.className : '');
        span.append(icon, document.createTextNode(meta.label));
        return span;
    }

    function initialsFor(name) {
        const parts = String(name).trim().split(/\s+/).filter(Boolean);
        if (parts.length === 0) {
            return '?';
        }
        if (parts.length === 1) {
            return parts[0].slice(0, 2).toUpperCase();
        }
        return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    }

    function colorFor(name) {
        const colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
        let hash = 0;
        const value = String(name);
        for (let i = 0; i < value.length; i++) {
            hash = value.charCodeAt(i) + ((hash << 5) - hash);
        }
        return colors[Math.abs(hash) % colors.length];
    }

    function avatarEl(person) {
        if (person && person.photo) {
            const img = document.createElement('img');
            img.src = person.photo;
            img.alt = person.name || '';
            img.width = 36;
            img.height = 36;
            img.className = 'rounded-circle flex-shrink-0';
            img.style.objectFit = 'cover';
            return img;
        }

        const badge = document.createElement('span');
        badge.className = 'rounded-circle d-inline-flex align-items-center justify-content-center text-white small fw-semibold flex-shrink-0';
        badge.style.width = '36px';
        badge.style.height = '36px';
        if (person && person.name) {
            badge.textContent = initialsFor(person.name);
            badge.style.backgroundColor = colorFor(person.name);
        } else {
            badge.textContent = '?';
            badge.classList.add('bg-secondary');
        }
        return badge;
    }

    function createdStamp(value) {
        const created = new Date(value);
        if (!value || Number.isNaN(created.getTime())) {
            return '';
        }

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const diff = Math.max(0, Date.now() - created.getTime());
        const minute = 60 * 1000;
        const hour = 60 * minute;
        const day = 24 * hour;
        let relative = 'just now';

        if (diff >= minute && diff < hour) {
            const count = Math.floor(diff / minute);
            relative = count + ' min ago';
        } else if (diff >= hour && diff < day) {
            const count = Math.floor(diff / hour);
            relative = count + (count === 1 ? ' hour ago' : ' hours ago');
        } else if (diff >= day && diff < 30 * day) {
            const count = Math.floor(diff / day);
            relative = count + (count === 1 ? ' day ago' : ' days ago');
        } else if (diff >= 30 * day && diff < 365 * day) {
            const count = Math.max(1, Math.floor(diff / (30 * day)));
            relative = count + (count === 1 ? ' month ago' : ' months ago');
        } else if (diff >= 365 * day) {
            const count = Math.floor(diff / (365 * day));
            relative = count + (count === 1 ? ' year ago' : ' years ago');
        }

        const clock = String(created.getHours()).padStart(2, '0') + ':'
            + String(created.getMinutes()).padStart(2, '0') + ':'
            + String(created.getSeconds()).padStart(2, '0');
        const absolute = created.getDate() + ' ' + months[created.getMonth()] + ' ' + created.getFullYear() + ' - ' + clock;

        const stamp = document.createElement('div');
        stamp.className = 'small text-muted';
        const icon = document.createElement('i');
        icon.className = 'fa-solid fa-clock me-1';
        const relativeLine = document.createElement('div');
        relativeLine.append(icon, document.createTextNode(relative));
        const absoluteLine = document.createElement('div');
        absoluteLine.textContent = absolute;
        stamp.append(relativeLine, absoluteLine);
        return stamp;
    }

    function personBlock(label, person, when) {
        const wrap = document.createElement('div');
        const caption = document.createElement('div');
        caption.className = 'small text-muted mb-1';
        caption.textContent = label;

        const row = document.createElement('div');
        row.className = 'd-flex align-items-center gap-2';

        const text = document.createElement('div');
        const nameEl = document.createElement('div');
        nameEl.textContent = person && person.name ? person.name : 'Unassigned';
        text.append(nameEl);
        if (when) {
            if (when.nodeType) {
                text.append(when);
            } else {
                const time = document.createElement('div');
                time.className = 'small text-muted';
                time.textContent = when;
                text.append(time);
            }
        }

        row.append(avatarEl(person), text);
        wrap.append(caption, row);
        return wrap;
    }

    function sanitizeDescriptionHtml(html) {
        const allowed = { P: 1, BR: 1, STRONG: 1, B: 1, EM: 1, I: 1, U: 1, UL: 1, OL: 1, LI: 1, A: 1, BLOCKQUOTE: 1, DIV: 1, SPAN: 1 };
        const blocked = { IMG: 1, SCRIPT: 1, IFRAME: 1, OBJECT: 1, EMBED: 1, VIDEO: 1, AUDIO: 1, SVG: 1, CANVAS: 1, FORM: 1, INPUT: 1, BUTTON: 1, STYLE: 1 };
        const doc = new DOMParser().parseFromString(html || '', 'text/html');

        function walk(node) {
            Array.from(node.childNodes).forEach(function (child) {
                if (child.nodeType !== 1) {
                    return;
                }
                if (blocked[child.tagName]) {
                    child.remove();
                    return;
                }
                walk(child);
                if (!allowed[child.tagName]) {
                    child.replaceWith.apply(child, Array.from(child.childNodes));
                    return;
                }
                const href = child.tagName === 'A' ? (child.getAttribute('href') || '').trim() : '';
                Array.from(child.attributes).forEach(function (attr) {
                    child.removeAttribute(attr.name);
                });
                if (child.tagName === 'A' && /^(https?:|mailto:)/i.test(href)) {
                    child.setAttribute('href', href);
                    child.setAttribute('rel', 'noopener noreferrer');
                    child.setAttribute('target', '_blank');
                }
            });
        }

        walk(doc.body);
        return doc.body.innerHTML;
    }

    function renderDescription(value) {
        const text = (value || '').trim();
        if (text === '') {
            return '';
        }
        if (!/<[a-z][\s\S]*>/i.test(text)) {
            return sanitizeDescriptionHtml(text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>'));
        }
        return sanitizeDescriptionHtml(text);
    }

    function fileExtension(name) {
        const parts = String(name).toLowerCase().split('.');
        return parts.length > 1 ? parts.pop() : '';
    }

    function openTicketDetails(trigger) {
        let ticket;
        try {
            ticket = JSON.parse(trigger.dataset.ticket);
        } catch (error) {
            return;
        }

        activeTicketId = ticket.id;
        document.getElementById('ticketDetailNumber').textContent = ticket.ticket_number || ('Ticket #' + ticket.id);
        document.getElementById('ticketDetailTitle').textContent = ticket.title || '';

        document.getElementById('ticketDetailType').replaceChildren(detailChip(typeMeta, ticket.type));
        document.getElementById('ticketDetailPriority').replaceChildren(detailChip(priorityMeta, ticket.priority_level));

        const description = (ticket.description || '').trim();
        const descriptionEl = document.getElementById('ticketDetailDescription');
        if (description === '') {
            descriptionEl.textContent = 'No description';
        } else {
            descriptionEl.innerHTML = renderDescription(description);
        }

        document.getElementById('ticketDetailCreator').replaceChildren(
            personBlock('Created by', ticket.creator, createdStamp(ticket.created_at))
        );
        document.getElementById('ticketDetailAssignee').replaceChildren(
            personBlock('Assigned to', ticket.assignee, '')
        );

        const filesEl = document.getElementById('ticketDetailAttachments');
        filesEl.replaceChildren();
        const files = ticket.attachments || [];
        if (!files.length) {
            filesEl.textContent = 'No files';
            filesEl.className = 'small text-muted';
        } else {
            filesEl.className = 'd-flex flex-wrap gap-3';
            files.forEach(function (file) {
                const extension = fileExtension(file.name || '');
                let iconClass = 'fa-file text-secondary';
                if (extension === 'pdf') {
                    iconClass = 'fa-file-pdf text-danger';
                } else if (extension === 'docx') {
                    iconClass = 'fa-file-word file-type-docx';
                } else if (extension === 'jpg' || extension === 'jpeg' || extension === 'png' || extension === 'webp') {
                    iconClass = 'fa-file-image text-warning';
                } else if (extension === 'txt') {
                    iconClass = 'fa-file-lines text-secondary';
                }

                const link = document.createElement('a');
                link.href = file.url;
                link.className = 'file-type-card card text-center text-decoration-none text-body';
                link.setAttribute('download', file.name || 'file');
                link.title = file.name || 'Download';

                const body = document.createElement('div');
                body.className = 'card-body px-2 py-3';

                const icon = document.createElement('i');
                icon.className = 'fa-solid fa-3x ' + iconClass;

                const name = document.createElement('div');
                name.className = 'file-type-name small mt-2';
                name.textContent = file.name || 'Download';

                body.append(icon, name);
                link.append(body);
                filesEl.append(link);
            });
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('ticketDetailModal')).show();
    }

    function deleteTicket(ticket_id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This ticket will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "{{ route('tickets.delete', ':id') }}".replace(':id', ticket_id),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        $('.row_' + ticket_id).remove();
                        if (String(activeTicketId) === String(ticket_id)) {
                            activeTicketId = null;
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('ticketDetailModal')).hide();
                        }

                        toastr['success'](
                            'Ticket deleted successfully',
                            'Success'
                        );
                    },
                    error: function () {
                        toastr['error'](
                            'Failed to delete column',
                            'Error'
                        );
                    }
                });

            }
        });
    }

    let ticketSearchTimer = null;

    function applyTicketFilters() {
        const query = ($('#ticketSearch').val() || '').trim().toLowerCase();
        const type = $('#ticketType').val() || '';
        const priority = $('#ticketPriority').val() || '';
        const assignee = $('#assigneePicker').attr('data-value') || '';
        const creator = $('#creatorPicker').attr('data-value') || '';
        const created = $('#ticketCreated').val() || '';
        let visible = 0;

        $('.ticket-line').each(function () {
            const row = $(this);
            const haystack = String(row.attr('data-search') || '');
            const matchesSearch = query === '' || haystack.indexOf(query) !== -1;
            const matchesType = type === '' || row.attr('data-type') === type;
            const matchesPriority = priority === '' || row.attr('data-priority') === priority;
            const matchesAssignee = assignee === '' || row.attr('data-assignee') === assignee;
            const matchesCreator = creator === '' || row.attr('data-creator') === creator;
            const matchesCreated = created === '' || row.attr('data-created') === created;
            const show = matchesSearch && matchesType && matchesPriority && matchesAssignee && matchesCreator && matchesCreated;
            row.toggleClass('d-none', !show);
            if (show) {
                visible += 1;
            }
        });

        const hasRows = $('.ticket-line').length > 0;
        $('#ticketFilterEmpty').toggleClass('d-none', !hasRows || visible > 0);
    }

    function setPickerValue(picker, option) {
        picker.attr('data-value', option.attr('data-id') || '');
        picker.find('.person-picker-value').empty().append(option.contents().clone());
        picker.removeClass('open');
    }

    $('#ticketSearch').on('input', function () {
        clearTimeout(ticketSearchTimer);
        ticketSearchTimer = setTimeout(applyTicketFilters, 200);
    });

    $('#ticketType, #ticketPriority, #ticketCreated').on('change', applyTicketFilters);

    $(document).on('click', '.person-picker-btn', function (event) {
        event.stopPropagation();
        const picker = $(this).closest('.person-picker');
        $('.person-picker').not(picker).removeClass('open');
        picker.toggleClass('open');
    });

    $(document).on('click', '.person-option', function (event) {
        event.stopPropagation();
        setPickerValue($(this).closest('.person-picker'), $(this));
        applyTicketFilters();
    });

    $(document).on('click', function () {
        $('.person-picker').removeClass('open');
    });

    $('#ticketReset').on('click', function () {
        $('#ticketSearch').val('');
        $('#ticketType').val('');
        $('#ticketPriority').val('');
        $('#ticketCreated').val('');
        $('.person-picker').each(function () {
            const anyone = $(this).find('.person-option[data-id=""]').first();
            setPickerValue($(this), anyone);
        });
        applyTicketFilters();
    });

    $(document).on('click', '.ticket-main', function () {
        openTicketDetails(this);
    });

    $(document).on('keydown', '.ticket-main', function (event) {
        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }
        event.preventDefault();
        openTicketDetails(this);
    });

    $('#ticketDeleteBtn').on('click', function (event) {
        event.preventDefault();
        if (!activeTicketId) {
            return;
        }
        deleteTicket(activeTicketId);
    });

    var currentSprintId = @json(optional($currentSprint)->id);

    function sprintActionButton(kind, ticketId) {
        if (kind === 'remove') {
            return '<button type="button" class="line-icon remove-from-sprint" data-id="' + ticketId + '" title="Remove from sprint"><i class="fa-solid fa-flag"></i></button>';
        }
        return '<button type="button" class="line-icon add-to-sprint" data-id="' + ticketId + '" title="Add to sprint"><i class="fa-regular fa-flag"></i></button>';
    }

    $(document).on('click', '.add-to-sprint', function (event) {
        event.preventDefault();

        var link = $(this);
        var ticketId = link.data('id');
        var overlay = $('#sprintOverlay');

        overlay.removeClass('d-none').addClass('d-flex');

        $.ajax({
            url: "{{ route('tickets.add.sprint') }}",
            type: 'POST',
            data: {
                ticket_id: ticketId,
                _token: '{{ csrf_token() }}'
            },
            success: function () {
                link.replaceWith(sprintActionButton('remove', ticketId));
                toastr['success']('Ticket added to the current sprint', 'Success');
            },
            error: function (xhr) {
                var message = 'Failed to add ticket to the current sprint';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                toastr['error'](message, 'Error');
            },
            complete: function () {
                overlay.removeClass('d-flex').addClass('d-none');
            }
        });
    });

    $(document).on('click', '.remove-from-sprint', function (event) {
        event.preventDefault();

        var link = $(this);
        var ticketId = link.data('id');
        var overlay = $('#sprintOverlay');

        if (!currentSprintId) {
            toastr['error']('No sprint covers today.', 'Error');
            return;
        }

        Swal.fire({
            title: 'Remove from sprint?',
            text: 'This ticket will leave the current sprint and stay in the ticket list.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            overlay.removeClass('d-none').addClass('d-flex');

            $.ajax({
                url: "{{ route('sprint.remove.ticket') }}",
                type: 'POST',
                data: {
                    sprint_id: currentSprintId,
                    ticket_id: ticketId,
                    _token: '{{ csrf_token() }}'
                },
                success: function () {
                    link.replaceWith(sprintActionButton('add', ticketId));
                    toastr['success']('Ticket removed from the current sprint', 'Success');
                },
                error: function (xhr) {
                    var message = 'Failed to remove ticket from the sprint';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    toastr['error'](message, 'Error');
                },
                complete: function () {
                    overlay.removeClass('d-flex').addClass('d-none');
                }
            });
        });
    });

    @if($canEditTicket)
    let editingTicketEl = null;

    function ticketPlainText(html) {
        const box = document.createElement('div');
        box.innerHTML = html || '';
        return (box.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function typeMarkHtml(type) {
        if (type === 'bug') {
            return '<i class="fa-solid fa-asterisk type-bug"></i>';
        }
        const known = { task: 1, feature: 1, enhancment: 1 };
        const safeType = known[type] ? type : 'task';
        return '<span class="type-box type-' + safeType + '"><i class="fa-solid fa-check"></i></span>';
    }

    function lineAvatar(person) {
        if (person && person.photo) {
            const img = document.createElement('img');
            img.className = 'line-avatar';
            img.src = person.photo;
            img.alt = person.name || '';
            img.title = person.name || '';
            return img;
        }
        if (person && person.name) {
            const badge = document.createElement('span');
            badge.className = 'line-avatar line-initials';
            badge.style.background = colorFor(person.name);
            badge.title = person.name;
            badge.textContent = initialsFor(person.name);
            return badge;
        }
        const empty = document.createElement('span');
        empty.className = 'line-avatar line-empty';
        empty.title = 'Unassigned';
        empty.innerHTML = '<i class="fa-solid fa-user"></i>';
        return empty;
    }

    function showEditError(message) {
        const error = document.getElementById('editTicketError');
        if (!message) {
            error.textContent = '';
            error.classList.add('d-none');
            return;
        }
        error.textContent = message;
        error.classList.remove('d-none');
    }

    function openTicketEditor(source) {
        if (!source) {
            return;
        }
        let ticket;
        try {
            ticket = JSON.parse(source.dataset.ticket);
        } catch (error) {
            return;
        }

        editingTicketEl = source;
        document.getElementById('editTicketId').value = ticket.id;
        document.getElementById('editTicketTitle').value = ticket.title || '';
        document.getElementById('editTicketEditor').innerHTML = renderDescription(ticket.description || '');
        document.getElementById('editTicketPriority').value = ticket.priority_level || 'medium';
        document.getElementById('editTicketType').value = ticket.type || 'task';
        document.getElementById('editTicketAssignee').value = ticket.assigned_to || '';
        document.getElementById('editTicketBoard').value = ticket.board_area_id || '';
        setEditFile(ticket);
        showEditError('');

        const detailEl = document.getElementById('ticketDetailModal');
        const detail = bootstrap.Modal.getInstance(detailEl);
        const showEditor = function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editTicketModal')).show();
        };
        if (detail && detailEl.classList.contains('show')) {
            detailEl.addEventListener('hidden.bs.modal', showEditor, { once: true });
            detail.hide();
        } else {
            showEditor();
        }
    }

    function applyEditedTicket(source, ticket) {
        const current = JSON.parse(source.dataset.ticket);
        const next = Object.assign({}, current, ticket);
        source.dataset.ticket = JSON.stringify(next);

        const line = source.closest('.ticket-line');
        const search = ((next.title || '') + ' ' + ticketPlainText(next.description || '')).toLowerCase();
        line.setAttribute('data-search', search);
        line.setAttribute('data-type', next.type || '');
        line.setAttribute('data-priority', next.priority_level || '');
        line.setAttribute('data-assignee', next.assigned_to == null ? '' : String(next.assigned_to));
        source.querySelector('.ticket-title').textContent = next.title || '';
        const mark = source.querySelector('.ticket-type-mark');
        if (mark) {
            mark.innerHTML = typeMarkHtml(next.type);
        }
        const status = line.querySelector('.status-label');
        if (status && next.board_area_name) {
            status.textContent = next.board_area_name;
        }
        syncLineDoneMark(line, next.board_area_id);
        const avatar = line.querySelector('.line-avatar');
        if (avatar) {
            avatar.replaceWith(lineAvatar(next.assignee));
        }
        const fileMark = source.querySelector('.ticket-file-mark');
        if (fileMark) {
            fileMark.classList.toggle('d-none', !(next.attachments || []).length);
        }
        applyTicketFilters();
    }

    function setEditFile(ticket) {
        const current = document.getElementById('editTicketCurrentFile');
        window.clearEditTicketChoice();
        document.getElementById('editTicketRemoveFlag').value = '0';
        const file = (ticket.attachments || [])[0];
        if (file && file.name) {
            document.getElementById('editTicketCurrentFileName').textContent = file.name;
            current.classList.remove('d-none');
            current.classList.add('d-flex');
        } else {
            current.classList.add('d-none');
            current.classList.remove('d-flex');
        }
    }

    function selectedEditFileError() {
        const input = document.getElementById('editTicketFile');
        const file = input.files && input.files[0];
        if (!file) {
            return '';
        }
        const extension = String(file.name).toLowerCase().split('.').pop();
        const allowed = ['pdf', 'png', 'jpg', 'jpeg', 'webp', 'docx', 'txt'];
        if (allowed.indexOf(extension) === -1) {
            return 'Use a PDF, PNG, JPEG, WEBP, DOCX, or TXT file.';
        }
        if (file.size > 3 * 1024 * 1024) {
            return 'The file must be 3 MB or smaller.';
        }
        return '';
    }

    document.querySelectorAll('.edit-description-cmd').forEach(function (button) {
        button.addEventListener('mousedown', function (event) {
            event.preventDefault();
        });
        button.addEventListener('click', function () {
            const editor = document.getElementById('editTicketEditor');
            editor.focus();
            if (button.dataset.cmd === 'link') {
                const url = window.prompt('Enter a link (https://...)');
                if (!url) {
                    return;
                }
                const href = /^(https?:|mailto:)/i.test(url.trim()) ? url.trim() : 'https://' + url.trim();
                document.execCommand('createLink', false, href);
            } else {
                document.execCommand(button.dataset.cmd, false, null);
            }
        });
    });

    $('#editTicketRemoveFile').on('click', function () {
        document.getElementById('editTicketRemoveFlag').value = '1';
        const current = document.getElementById('editTicketCurrentFile');
        current.classList.add('d-none');
        current.classList.remove('d-flex');
    });

    $('#ticketEditBtn, #ticketFileBtn').on('click', function (event) {
        event.preventDefault();
        if (!activeTicketId) {
            return;
        }
        openTicketEditor(document.querySelector('.ticket-line.row_' + activeTicketId + ' .ticket-main'));
    });

    $(document).on('click', '.edit-ticket', function (event) {
        event.preventDefault();
        openTicketEditor($(this).closest('.ticket-line').find('.ticket-main')[0]);
    });

    $('#editTicketForm').on('submit', function (event) {
        event.preventDefault();
        if (!editingTicketEl) {
            return;
        }

        const title = document.getElementById('editTicketTitle').value.trim();
        const description = sanitizeDescriptionHtml(document.getElementById('editTicketEditor').innerHTML);
        const fileError = selectedEditFileError();
        if (title === '' || ticketPlainText(description) === '') {
            showEditError('Title and description are required.');
            return;
        }
        if (fileError) {
            showEditError(fileError);
            return;
        }

        const save = document.getElementById('editTicketSave');
        save.disabled = true;
        showEditError('');

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('title', title);
        formData.append('description', description);
        formData.append('priority_level', document.getElementById('editTicketPriority').value);
        formData.append('type', document.getElementById('editTicketType').value);
        formData.append('assigned_to', document.getElementById('editTicketAssignee').value);
        formData.append('board_area_id', document.getElementById('editTicketBoard').value);
        formData.append('remove_file', document.getElementById('editTicketRemoveFlag').value);
        const chosenFile = document.getElementById('editTicketFile').files[0];
        if (chosenFile) {
            formData.append('file', chosenFile);
        }

        $.ajax({
            url: "{{ route('tickets.update', ':id') }}".replace(':id', document.getElementById('editTicketId').value),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                const source = editingTicketEl;
                applyEditedTicket(source, response.ticket);
                const editEl = document.getElementById('editTicketModal');
                editEl.addEventListener('hidden.bs.modal', function () {
                    openTicketDetails(source);
                }, { once: true });
                bootstrap.Modal.getOrCreateInstance(editEl).hide();
                toastr['success']('Ticket updated', 'Tickets');
            },
            error: function (xhr) {
                let message = 'Could not update the ticket.';
                if (xhr.status === 403) {
                    message = 'Only the workspace owner can edit tickets.';
                }
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const first = Object.values(xhr.responseJSON.errors)[0];
                    if (first && first[0]) {
                        message = first[0];
                    }
                }
                showEditError(message);
            },
            complete: function () {
                save.disabled = false;
            }
        });
    });
    @endif

    $(document).on('click', '.set-status', function () {
        var button = $(this);
        var value = button.data('status');
        var ticket_id = button.data('id');
        var label = $.trim(button.text());

        $.ajax({
            url: "{{ route('tickets.udpate.status') }}",
            type: 'POST',
            data: {
                ticket_id: ticket_id,
                status: value,
                _token: '{{ csrf_token() }}'
            },
            success: function () {
                const line = button.closest('.ticket-line');
                line.find('.status-label').text(label);
                syncLineDoneMark(line.get(0), value);
                toastr['success'](
                    'Ticket Status Updated successfully',
                    'Success'
                );
            },
            error: function () {
                toastr['error'](
                    'Failed to Updated Status',
                    'Error'
                );
            }
        });
    });

    @php
        $ticketBoardOptions = $boards->map(function ($board) {
            return [
                'id' => $board->id,
                'name' => $board->area_name,
                'done' => (int) $board->done_stage === 1,
            ];
        })->values();
    @endphp
    const ticketBoards = @json($ticketBoardOptions);

    function syncLineDoneMark(line, boardId) {
        if (!line) {
            return;
        }
        const board = ticketBoards.find(function (item) {
            return String(item.id) === String(boardId);
        });
        const inDone = !!(board && board.done);
        let mark = line.querySelector('.ticket-done-mark');
        if (inDone && !mark) {
            mark = document.createElement('span');
            mark.className = 'ticket-done-mark';
            mark.title = 'In done stage';
            mark.innerHTML = '<i class="fa-solid fa-check"></i>';
            const title = line.querySelector('.ticket-title');
            if (title) {
                title.before(mark);
            }
        } else if (!inDone && mark) {
            mark.remove();
        }
    }
    const canEditCreatedTicket = @json($canEditTicket);
    const profileImageBase = "{{ asset('web/uploads/profile_image') }}";

    function createPerson(user) {
        if (!user || !user.name) {
            return null;
        }
        const image = user.profile_image;
        const hasPhoto = image && image !== 'default.svg';
        return {
            name: user.name,
            photo: hasPhoto ? profileImageBase + '/' + image : null
        };
    }

    function createPlainText(html) {
        const box = document.createElement('div');
        box.innerHTML = html || '';
        return (box.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function createTypeMark(type) {
        const wrap = document.createElement('span');
        wrap.className = 'ticket-type-mark';
        if (type === 'bug') {
            wrap.innerHTML = '<i class="fa-solid fa-asterisk type-bug"></i>';
            return wrap;
        }
        const known = { task: 1, feature: 1, enhancment: 1 };
        const safeType = known[type] ? type : 'task';
        wrap.innerHTML = '<span class="type-box type-' + safeType + '"><i class="fa-solid fa-check"></i></span>';
        return wrap;
    }

    function createLineAvatar(person) {
        if (person && person.photo) {
            const img = document.createElement('img');
            img.className = 'line-avatar';
            img.src = person.photo;
            img.alt = person.name || '';
            img.title = person.name || '';
            return img;
        }
        if (person && person.name) {
            const badge = document.createElement('span');
            badge.className = 'line-avatar line-initials';
            badge.style.background = colorFor(person.name);
            badge.title = person.name;
            badge.textContent = initialsFor(person.name);
            return badge;
        }
        const empty = document.createElement('span');
        empty.className = 'line-avatar line-empty';
        empty.title = 'Unassigned';
        empty.innerHTML = '<i class="fa-solid fa-user"></i>';
        return empty;
    }

    function showCreateError(message) {
        const error = document.getElementById('createTicketError');
        if (!message) {
            error.textContent = '';
            error.classList.add('d-none');
            return;
        }
        error.textContent = message;
        error.classList.remove('d-none');
    }

    let createSelectedFiles = [];

    function resetCreateIconSelect(wrap) {
        wrap.classList.remove('open', 'is-invalid');
        const label = wrap.querySelector('.icon-select-label');
        label.className = 'icon-select-label text-muted';
        label.textContent = wrap.dataset.placeholder;
        wrap.querySelector('input[type="hidden"]').value = '';
        wrap.querySelector('.icon-select-toggle').setAttribute('aria-expanded', 'false');
        wrap.querySelectorAll('[role="option"]').forEach(function (opt) {
            opt.classList.remove('active');
            opt.setAttribute('aria-selected', 'false');
        });
    }

    function renderCreateSelectedFiles() {
        const list = document.getElementById('createTicketFileList');
        list.replaceChildren();
        createSelectedFiles.forEach(function (file, index) {
            const item = document.createElement('li');
            item.className = 'd-flex align-items-center justify-content-between gap-2 py-1';
            const name = document.createElement('span');
            name.textContent = file.name;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-link btn-sm text-danger p-0';
            remove.textContent = 'Remove';
            remove.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                createSelectedFiles.splice(index, 1);
                renderCreateSelectedFiles();
            });
            item.append(name, remove);
            list.append(item);
        });
    }

    function addCreateSelectedFiles(fileList) {
        const rejected = [];
        let chosen = null;
        const allowed = ['pdf', 'png', 'jpg', 'jpeg', 'webp', 'docx', 'txt'];
        Array.from(fileList || []).forEach(function (file) {
            if (chosen) {
                rejected.push('Only one file can be uploaded.');
                return;
            }
            const extension = String(file.name).toLowerCase().split('.').pop();
            if (allowed.indexOf(extension) === -1) {
                rejected.push(file.name + ' is not an allowed type.');
                return;
            }
            if (file.size > 3 * 1024 * 1024) {
                rejected.push(file.name + ' is larger than 3 MB.');
                return;
            }
            chosen = file;
        });
        if (chosen) {
            createSelectedFiles = [chosen];
        }
        const error = document.getElementById('createTicketFileError');
        if (rejected.length) {
            error.textContent = rejected.join(' ');
            error.classList.remove('d-none');
        } else {
            error.textContent = '';
            error.classList.add('d-none');
        }
        renderCreateSelectedFiles();
        return rejected.length === 0;
    }

    function resetCreateTicketForm() {
        document.getElementById('createTicketTitle').value = '';
        document.getElementById('createTicketTitle').classList.remove('is-invalid');
        document.getElementById('createTicketEditor').innerHTML = '';
        document.getElementById('createTicketBox').classList.remove('border-danger');
        document.getElementById('createTicketDescriptionError').classList.remove('d-block');
        document.querySelectorAll('#createTicketModal .icon-select').forEach(resetCreateIconSelect);
        const board = document.getElementById('createTicketBoard');
        if (board) {
            board.value = '';
            board.classList.remove('is-invalid');
        }
        createSelectedFiles = [];
        const fileInput = document.getElementById('createTicketFile');
        if (fileInput) {
            fileInput.value = '';
        }
        renderCreateSelectedFiles();
        document.getElementById('createTicketDrop').classList.remove('dragover');
        document.getElementById('createTicketFileError').classList.add('d-none');
        showCreateError('');
    }

    function appendCreatedTicket(ticket) {
        const creator = createPerson(ticket.user);
        const assignee = createPerson(ticket.assignee);
        const attachments = ticket.attachments || [];
        const payload = {
            id: ticket.id,
            title: ticket.title,
            description: ticket.description,
            type: ticket.type,
            priority_level: ticket.priority_level,
            ticket_number: ticket.ticket_number,
            assigned_to: ticket.assigned_to,
            board_area_id: ticket.board_area_id,
            creator: creator,
            assignee: assignee,
            created_at: ticket.created_at,
            attachments: attachments
        };

        const line = document.createElement('div');
        line.className = 'ticket-line row_' + ticket.id;
        const created = ticket.created_at ? new Date(ticket.created_at) : new Date();
        const createdDate = created.getFullYear() + '-'
            + String(created.getMonth() + 1).padStart(2, '0') + '-'
            + String(created.getDate()).padStart(2, '0');
        line.setAttribute('data-search', ((ticket.title || '') + ' ' + createPlainText(ticket.description || '')).toLowerCase());
        line.setAttribute('data-type', ticket.type || '');
        line.setAttribute('data-priority', ticket.priority_level || '');
        line.setAttribute('data-assignee', ticket.assigned_to == null ? '' : String(ticket.assigned_to));
        line.setAttribute('data-creator', ticket.user_id == null ? '' : String(ticket.user_id));
        line.setAttribute('data-created', createdDate);

        const main = document.createElement('div');
        main.className = 'ticket-main d-flex align-items-center gap-2 flex-grow-1';
        main.setAttribute('role', 'button');
        main.tabIndex = 0;
        main.dataset.ticket = JSON.stringify(payload);

        const number = document.createElement('span');
        number.className = 'ticket-id';
        number.textContent = ticket.ticket_number || '';
        const title = document.createElement('span');
        title.className = 'ticket-title';
        title.textContent = ticket.title || '';
        const fileMark = document.createElement('i');
        fileMark.className = 'fa-solid fa-arrow-up-right-from-square ticket-link ticket-file-mark' + (attachments.length ? '' : ' d-none');
        main.append(createTypeMark(ticket.type), number, title, fileMark);
        const createdBoard = ticketBoards.find(function (item) {
            return String(item.id) === String(ticket.board_area_id);
        });
        if (createdBoard && createdBoard.done) {
            const doneMark = document.createElement('span');
            doneMark.className = 'ticket-done-mark';
            doneMark.title = 'In done stage';
            doneMark.innerHTML = '<i class="fa-solid fa-check"></i>';
            title.before(doneMark);
        }

        const side = document.createElement('div');
        side.className = 'ticket-side';

        const sprint = document.createElement('div');
        sprint.className = 'sprint-slot';
        sprint.dataset.id = ticket.id;
        const sprintButton = document.createElement('button');
        sprintButton.type = 'button';
        sprintButton.dataset.id = ticket.id;
        if (ticket.sprint_id) {
            sprintButton.className = 'line-icon remove-from-sprint';
            sprintButton.title = 'Remove from sprint';
            sprintButton.innerHTML = '<i class="fa-solid fa-flag"></i>';
        } else {
            sprintButton.className = 'line-icon add-to-sprint';
            sprintButton.title = 'Add to sprint';
            sprintButton.innerHTML = '<i class="fa-regular fa-flag"></i>';
        }
        sprint.append(sprintButton);

        const statusWrap = document.createElement('div');
        statusWrap.className = 'dropdown';
        const statusButton = document.createElement('button');
        statusButton.type = 'button';
        statusButton.className = 'status-pill';
        statusButton.setAttribute('data-bs-toggle', 'dropdown');
        statusButton.setAttribute('data-bs-boundary', 'viewport');
        const statusLabel = document.createElement('span');
        statusLabel.className = 'status-label';
        const board = ticketBoards.find(function (item) {
            return String(item.id) === String(ticket.board_area_id);
        });
        statusLabel.textContent = board ? board.name : 'To do';
        statusButton.append(statusLabel);
        const chevron = document.createElement('i');
        chevron.className = 'fa-solid fa-chevron-down';
        statusButton.append(chevron);
        const statusMenu = document.createElement('ul');
        statusMenu.className = 'dropdown-menu dropdown-menu-end shadow-sm';
        ticketBoards.forEach(function (item) {
            const li = document.createElement('li');
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'dropdown-item set-status';
            option.dataset.id = ticket.id;
            option.dataset.status = item.id;
            option.textContent = item.name;
            li.append(option);
            statusMenu.append(li);
        });
        statusWrap.append(statusButton, statusMenu);

        const moreWrap = document.createElement('div');
        moreWrap.className = 'dropdown';
        const moreButton = document.createElement('button');
        moreButton.type = 'button';
        moreButton.className = 'line-more';
        moreButton.setAttribute('data-bs-toggle', 'dropdown');
        moreButton.setAttribute('data-bs-boundary', 'viewport');
        moreButton.setAttribute('aria-label', 'Ticket options');
        moreButton.innerHTML = '<i class="fa-solid fa-ellipsis"></i>';
        const moreMenu = document.createElement('ul');
        moreMenu.className = 'dropdown-menu dropdown-menu-end shadow-sm border-0';
        if (canEditCreatedTicket) {
            const editItem = document.createElement('li');
            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'dropdown-item edit-ticket';
            editButton.innerHTML = '<i class="fa-solid fa-pen me-2"></i> Edit';
            editItem.append(editButton);
            moreMenu.append(editItem);
        }
        const deleteItem = document.createElement('li');
        const deleteLink = document.createElement('a');
        deleteLink.className = 'dropdown-item text-danger';
        deleteLink.href = '#';
        deleteLink.innerHTML = '<i class="fa-solid fa-trash me-2"></i> Delete';
        deleteLink.addEventListener('click', function (event) {
            event.preventDefault();
            deleteTicket(ticket.id);
        });
        deleteItem.append(deleteLink);
        moreMenu.append(deleteItem);
        moreWrap.append(moreButton, moreMenu);

        side.append(sprint, statusWrap, moreWrap, createLineAvatar(assignee));
        line.append(main, side);

        const panel = document.querySelector('.ticket-panel');
        const empty = document.getElementById('ticketListEmpty');
        if (empty) {
            empty.remove();
        }
        panel.insertBefore(line, document.getElementById('ticketFilterEmpty'));
        applyTicketFilters();
    }

    document.querySelectorAll('.create-description-cmd').forEach(function (button) {
        button.addEventListener('mousedown', function (event) {
            event.preventDefault();
        });
        button.addEventListener('click', function () {
            const editor = document.getElementById('createTicketEditor');
            editor.focus();
            if (button.dataset.cmd === 'link') {
                const url = window.prompt('Enter a link (https://...)');
                if (!url) {
                    return;
                }
                const href = /^(https?:|mailto:)/i.test(url.trim()) ? url.trim() : 'https://' + url.trim();
                document.execCommand('createLink', false, href);
            } else {
                document.execCommand(button.dataset.cmd, false, null);
            }
        });
    });

    document.querySelectorAll('#createTicketModal .icon-select').forEach(function (wrap) {
        const toggle = wrap.querySelector('.icon-select-toggle');
        const label = wrap.querySelector('.icon-select-label');
        const input = wrap.querySelector('input[type="hidden"]');

        toggle.addEventListener('click', function () {
            const willOpen = !wrap.classList.contains('open');
            document.querySelectorAll('#createTicketModal .icon-select.open').forEach(function (openWrap) {
                if (openWrap !== wrap) {
                    openWrap.classList.remove('open');
                    openWrap.querySelector('.icon-select-toggle').setAttribute('aria-expanded', 'false');
                }
            });
            wrap.classList.toggle('open', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        wrap.querySelectorAll('[role="option"]').forEach(function (option) {
            option.addEventListener('click', function () {
                input.value = option.dataset.value;
                label.classList.remove('text-muted');
                label.innerHTML = option.innerHTML;
                wrap.classList.remove('is-invalid', 'open');
                toggle.setAttribute('aria-expanded', 'false');
                wrap.querySelectorAll('[role="option"]').forEach(function (opt) {
                    const selected = opt === option;
                    opt.classList.toggle('active', selected);
                    opt.setAttribute('aria-selected', selected ? 'true' : 'false');
                });
            });
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('#createTicketModal .icon-select')) {
            document.querySelectorAll('#createTicketModal .icon-select.open').forEach(function (wrap) {
                wrap.classList.remove('open');
                wrap.querySelector('.icon-select-toggle').setAttribute('aria-expanded', 'false');
            });
        }
    });

    const createFileDrop = document.getElementById('createTicketDrop');
    const createFileInput = document.getElementById('createTicketFile');
    document.getElementById('createTicketBrowse').addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        createFileInput.click();
    });
    createFileDrop.addEventListener('click', function (event) {
        if (event.target.closest('button') || event.target.id === 'createTicketBrowse') {
            return;
        }
        createFileInput.click();
    });
    createFileInput.addEventListener('change', function () {
        addCreateSelectedFiles(createFileInput.files);
        createFileInput.value = '';
    });
    ['dragenter', 'dragover'].forEach(function (name) {
        createFileDrop.addEventListener(name, function (event) {
            event.preventDefault();
            createFileDrop.classList.add('dragover');
        });
    });
    ['dragleave', 'drop'].forEach(function (name) {
        createFileDrop.addEventListener(name, function (event) {
            event.preventDefault();
            createFileDrop.classList.remove('dragover');
        });
    });
    createFileDrop.addEventListener('drop', function (event) {
        addCreateSelectedFiles(event.dataTransfer.files);
    });

    document.getElementById('createTicketModal').addEventListener('show.bs.modal', resetCreateTicketForm);

    $('#createTicketForm').on('submit', function (event) {
        event.preventDefault();
        const title = document.getElementById('createTicketTitle').value.trim();
        const description = sanitizeDescriptionHtml(document.getElementById('createTicketEditor').innerHTML);
        const priority = document.getElementById('createTicketPriority').value;
        const type = document.getElementById('createTicketType').value;
        const board = document.getElementById('createTicketBoard');
        let valid = true;

        document.getElementById('createTicketTitle').classList.toggle('is-invalid', title === '');
        document.getElementById('createTicketBox').classList.toggle('border-danger', createPlainText(description) === '');
        document.getElementById('createTicketDescriptionError').classList.toggle('d-block', createPlainText(description) === '');
        document.querySelectorAll('#createTicketModal .icon-select').forEach(function (wrap) {
            if (wrap.dataset.optional === 'true') {
                wrap.classList.remove('is-invalid');
                return;
            }
            const empty = wrap.querySelector('input[type="hidden"]').value === '';
            wrap.classList.toggle('is-invalid', empty);
            if (empty) {
                valid = false;
            }
        });
        if (board) {
            board.classList.toggle('is-invalid', board.value === '');
        }
        if (title === '' || createPlainText(description) === '' || !board || board.value === '') {
            valid = false;
        }
        if (!valid) {
            showCreateError(board && board.value === '' && !board.options.length
                ? 'Create a board area before adding a ticket.'
                : '');
            return;
        }

        const save = document.getElementById('createTicketSave');
        save.disabled = true;
        showCreateError('');

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('title', title);
        formData.append('description', description);
        formData.append('priority_level', priority);
        formData.append('type', type);
        formData.append('assigned_to', document.getElementById('createTicketAssignee').value);
        formData.append('board_area_id', board.value);
        createSelectedFiles.forEach(function (file) {
            formData.append('files[]', file);
        });

        $.ajax({
            url: "{{ route('tickets.store') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                appendCreatedTicket(response.ticket);
                bootstrap.Modal.getOrCreateInstance(document.getElementById('createTicketModal')).hide();
                resetCreateTicketForm();
                toastr['success']('Ticket created successfully', 'Tickets');
            },
            error: function (xhr) {
                let message = 'Could not create the ticket.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const first = Object.values(xhr.responseJSON.errors)[0];
                    if (first && first[0]) {
                        message = first[0];
                    }
                }
                showCreateError(message);
            },
            complete: function () {
                save.disabled = false;
            }
        });
    });

</script>
@stop