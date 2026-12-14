@extends('layouts.app')
@section('content')
@php
    $workspace = session()->get('workspace')
@endphp
<style>
    /* ------------------------------------------------------------
       Design tokens (inherit from the Bootstrap theme where possible
       so light/dark themes keep working)
    ------------------------------------------------------------ */
    .board-page {
        --bd-radius: 8px;
        --bd-radius-sm: 6px;
        --bd-border: var(--bs-border-color, #e3e6ea);
        --bd-surface: var(--bs-card-bg, var(--bs-body-bg, #fff));
        --bd-muted: var(--bs-secondary-color, #6c757d);
        --bd-shadow: 0 1px 2px rgba(16, 24, 40, 0.06);
        --bd-shadow-hover: 0 4px 12px rgba(16, 24, 40, 0.12);
        --bd-focus: 0 0 0 3px rgba(13, 110, 253, 0.25);
    }

    /* ------------------------------------------------------------
       Sprint bar + toolbar
    ------------------------------------------------------------ */
    .sprint-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        margin-bottom: 16px;
        background: var(--bd-surface);
        border: 1px solid var(--bd-border);
        border-left: 4px solid #0d6efd;
        border-radius: var(--bd-radius);
        box-shadow: var(--bd-shadow);
    }

    .sprint-bar-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
    }

    .sprint-bar-id {
        padding: 2px 8px;
        border-radius: 999px;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        font-size: 12px;
        font-weight: 600;
    }

    .sprint-bar-dates {
        color: var(--bd-muted);
        font-size: 13px;
    }

    .board-notice {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        padding: 12px 16px;
        margin-bottom: 16px;
        border-radius: var(--bd-radius);
        border: 1px solid var(--bd-border);
        background: var(--bd-surface);
        font-size: 14px;
    }

    .board-notice.is-info { border-left: 4px solid #0dcaf0; }
    .board-notice.is-warning { border-left: 4px solid #f0ad4e; }

    .board-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 4px;
    }

    .board-toolbar h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    /* ------------------------------------------------------------
       Kanban
    ------------------------------------------------------------ */
    .kanban {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 12px 4px 20px;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .column {
        --area-rgb: 108, 117, 125;
        display: flex;
        flex-direction: column;
        flex: 0 0 304px;
        min-width: 304px;
        max-width: 304px;
        height: fit-content;
        max-height: 75vh;
        padding: 12px;
        border: 1px solid var(--bd-border);
        border-top: 3px solid rgb(var(--area-rgb));
        border-radius: var(--bd-radius);
        box-shadow: var(--bd-shadow);
    }

    .column-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 2px 2px 10px;
    }

    .column-head h6 {
        flex: 1;
        min-width: 0;
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.02em;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .column-drag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        padding: 0;
        border: 0;
        border-radius: 4px;
        background: transparent;
        color: var(--bd-muted);
        cursor: grab;
    }

    .column-drag:active {
        cursor: grabbing;
    }

    .column.is-done .column-lock {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        color: var(--bd-muted);
        opacity: 0.7;
    }

    .column-sortable-ghost {
        opacity: 0.55;
    }

    .board-option {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: var(--bd-radius-sm);
        color: var(--bd-muted);
        background: transparent;
        transition: background 0.15s ease;
    }

    .board-option:hover,
    .board-option:focus-visible {
        background: rgba(0, 0, 0, 0.08);
        color: inherit;
    }

    .board-option.dropdown-toggle::after {
        display: none;
    }

    .ticket-drop-area {
        overflow-x: hidden;
        overflow-y: auto;
        padding: 2px;
        border-radius: var(--bd-radius-sm);
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 0, 0, 0.2) transparent;
    }

    .ticket-drop-area::-webkit-scrollbar { width: 6px; }
    .ticket-drop-area::-webkit-scrollbar-track { background: transparent; }
    .ticket-drop-area::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
    }

    .task-list {
        min-height: 56px;
        max-height: calc(100vh - 260px);
        padding-bottom: 2px;
    }

    .task-list::-webkit-scrollbar { display: none; }

    .task-list.drag-over {
        background: rgba(0, 0, 0, 0.05);
    }

    .add-task-btn {
        margin-top: 10px;
        width: 100%;
        padding: 8px;
        border: 1px dashed var(--bd-border);
        border-radius: var(--bd-radius-sm);
        background: transparent;
        color: var(--bd-muted);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        opacity: 0.55;
        transition: opacity 0.15s ease, background 0.15s ease, color 0.15s ease;
    }

    .column:hover .add-task-btn,
    .add-task-btn:focus-visible {
        opacity: 1;
    }

    .add-task-btn:hover {
        background: rgba(var(--area-rgb), 0.12);
        color: inherit;
    }

    .add-task-btn:focus-visible {
        outline: none;
        box-shadow: var(--bd-focus);
    }

    /* ------------------------------------------------------------
       Ticket cards
    ------------------------------------------------------------ */
    .card-task {
        padding: 12px;
        margin-bottom: 8px;
        background: var(--bd-surface);
        border: 1px solid var(--bd-border);
        border-radius: var(--bd-radius-sm);
        box-shadow: var(--bd-shadow);
        cursor: pointer;
        transition: box-shadow 0.15s ease, border-color 0.15s ease;
    }

    .card-task:hover {
        border-color: rgba(var(--area-rgb), 0.9);
        box-shadow: var(--bd-shadow-hover);
    }

    .card-task:focus-visible {
        outline: none;
        border-color: #0d6efd;
        box-shadow: var(--bd-focus);
    }

    .ticket-title {
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
        word-break: break-word;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.4;
    }

    .ticket-symbols {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .ticket-meta-left {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }

    .ticket-number {
        font-size: 12px;
        font-weight: 500;
        color: var(--bd-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ticket-symbol {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        border-radius: 5px;
        background: rgba(0, 0, 0, 0.05);
        font-size: 12px;
    }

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

    /* drag states */
    .sortable-ghost {
        opacity: 0.45;
        background: rgba(13, 110, 253, 0.08);
        border: 2px dashed #0d6efd;
    }

    .sortable-drag {
        transform: rotate(2deg);
        opacity: 0.95;
        box-shadow: var(--bd-shadow-hover);
    }

    .sortable-chosen {
        border-left: 3px solid #0d6efd;
    }

    .placeholder {
        height: 50px;
        margin: 8px 0;
        border: 2px dashed #0d6efd;
        border-radius: 6px;
        background: rgba(13, 110, 253, 0.1);
    }

    .task-placeholder {
        border: 2px dashed #aaa;
        height: 45px;
        margin: 8px 0;
        border-radius: 6px;
    }

    /* ------------------------------------------------------------
       Icon colours
    ------------------------------------------------------------ */
    .icon-priority-lowest { color: #6c757d; }
    .icon-priority-low { color: #0d6efd; }
    .icon-priority-medium { color: #f0ad4e; }
    .icon-priority-high { color: #fd7e14; }
    .icon-priority-highest { color: #dc3545; }
    .icon-type-task { color: #6c757d; }
    .icon-type-bug { color: #dc3545; }
    .icon-type-feature { color: #f0ad4e; }
    .icon-type-enhancment { color: #0dcaf0; }

    /* ------------------------------------------------------------
       Icon select (priority / type / assignee)
    ------------------------------------------------------------ */
    .icon-select {
        position: relative;
    }

    .icon-select-toggle.form-select {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        min-height: calc(1.5em + 0.5rem + 2px);
        text-align: left;
        cursor: pointer;
    }

    .icon-select-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        overflow: hidden;
        white-space: nowrap;
    }

    .icon-select-menu {
        display: none;
        position: absolute;
        z-index: 20;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        margin: 0;
        padding: 4px 0;
        list-style: none;
        background: var(--bs-body-bg, #fff);
        border: 1px solid var(--bd-border);
        border-radius: var(--bd-radius-sm);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14);
    }

    .icon-select.open .icon-select-menu {
        display: block;
    }

    .icon-select-menu li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 8px 12px;
        cursor: pointer;
    }

    .icon-select-menu li:hover,
    .icon-select-menu li.active {
        background: rgba(13, 110, 253, 0.08);
    }

    .assignee-select .icon-select-menu {
        max-height: 240px;
        overflow-y: auto;
    }

    .assignee-select .icon-select-label {
        white-space: normal;
        overflow: visible;
    }

    .assignee-avatar {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        object-fit: cover;
    }

    .icon-select.is-invalid .icon-select-toggle {
        border-color: #dc3545;
    }

    .icon-select .field-error {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .icon-select.is-invalid .field-error {
        display: block;
    }

    /* ------------------------------------------------------------
       File drop + file cards
    ------------------------------------------------------------ */
    .file-drop {
        border: 1px dashed var(--bd-border);
        background: rgba(0, 0, 0, 0.02);
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .file-drop:hover { border-color: #0d6efd; }

    .file-drop.dragover {
        background: rgba(13, 110, 253, 0.08);
        border-color: #0d6efd;
    }

    .file-type-card { width: 140px; }

    .file-type-name {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .file-type-docx { color: #217346; }

    /* ------------------------------------------------------------
       Modals (shared)
    ------------------------------------------------------------ */
    .board-modal .modal-content {
        border: 0;
        border-radius: 10px;
        box-shadow: 0 16px 48px rgba(16, 24, 40, 0.22);
    }

    .board-modal .modal-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--bd-border);
    }

    .board-modal .modal-title {
        font-size: 16px;
        font-weight: 600;
    }

    .board-modal .modal-footer {
        padding: 12px 24px;
        border-top: 1px solid var(--bd-border);
        background: rgba(0, 0, 0, 0.02);
    }

    .board-modal .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .desc-editor-box:focus-within {
        border-color: #0d6efd !important;
        box-shadow: var(--bd-focus);
    }

    /* ------------------------------------------------------------
       Ticket detail modal
    ------------------------------------------------------------ */
    #ticketDetailModal.modal { overflow: hidden; }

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
        padding: 14px 24px;
        border-bottom: 1px solid var(--bd-border);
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
        font-size: 20px;
        font-weight: 600;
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
        background: rgba(0, 0, 0, 0.02);
    }

    .ticket-action {
        padding: 6px 10px;
        border-radius: var(--bd-radius-sm);
        transition: background 0.15s ease;
    }

    .ticket-action:hover { background: rgba(0, 0, 0, 0.06); }

    .ticket-action-file { color: #20c997; }

    .detail-section-label {
        margin-bottom: 4px;
        font-size: 12px;
        font-weight: 600;
        color: var(--bd-muted);
    }

    /* ------------------------------------------------------------
       Create / edit modals
    ------------------------------------------------------------ */
    #createTaskModal.modal,
    #editTicketModal.modal { overflow: hidden; }

    #createTaskModal .modal-dialog,
    #editTicketModal .modal-dialog {
        height: calc(100vh - 3rem);
        max-height: calc(100vh - 3rem);
    }

    #createTaskModal .modal-content,
    #editTicketModal .modal-content,
    #createTaskModal .ticket-form-layout,
    #editTicketModal .ticket-form-layout {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    #createTaskModal .modal-content,
    #editTicketModal .modal-content {
        height: 100%;
        overflow: hidden;
    }

    #createTaskModal .ticket-form-layout,
    #editTicketModal .ticket-form-layout {
        flex: 1 1 auto;
        overflow: hidden;
    }

    #createTaskModal .modal-header,
    #editTicketModal .modal-header,
    #createTaskModal .modal-footer,
    #editTicketModal .modal-footer {
        flex: 0 0 auto;
    }

    #createTaskModal .modal-body,
    #editTicketModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 24px;
    }

    .ticket-form-side {
        padding-left: 24px;
    }

    @media (max-width: 991.98px) {
        .ticket-form-side {
            padding-left: 12px;
            margin-top: 8px;
        }
    }

    @media (max-width: 575.98px) {
        .column {
            flex-basis: 280px;
            min-width: 280px;
            max-width: 280px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .card-task,
        .add-task-btn,
        .ticket-action,
        .file-drop {
            transition: none;
        }
    }
</style>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->


<div class="page-content board-page">
    <div class="container-fluid">

        <section>
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Board</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                                <li class="breadcrumb-item active">Board</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
        </section>
        @if($currentSprint)
            <div class="sprint-bar">
                <div class="sprint-bar-title">
                    <span class="sprint-bar-id">Sprint #{{ $currentSprint->id }}</span>
                    <span>{{ $currentSprint->title }}</span>
                </div>
                <span class="sprint-bar-dates">
                    <i class="fa-regular fa-calendar me-1"></i>
                    {{ $currentSprint->start_date->format('d M Y') }}
                    –
                    {{ $currentSprint->end_date->format('d M Y') }}
                </span>
            </div>
            @if($currentSprintTicketCount === 0)
                <div class="board-notice is-info">
                    <i class="fa-solid fa-circle-info text-info"></i>
                    <span>This sprint has no tickets yet.</span>
                    <a href="{{ route('tickets.index') }}" class="fw-semibold">Open tickets</a>
                    <span>and add tickets to this sprint.</span>
                </div>
            @endif
        @else
            <div class="board-notice is-warning">
                <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                <span>No sprint covers today, so this board is empty.</span>
                <a href="{{ route('sprint.create') }}" class="fw-semibold">Create a sprint</a>
                <span>and add tickets to that sprint. The board layout stays the same once a sprint is active.</span>
            </div>
        @endif
        @if($board_areas->isNotEmpty())
            <section>
                <div class="board-toolbar">
                    <span class="text-muted small">Drag a column by the grip. The done stage stays last.</span>
                    <a href="{{ route('board.create') }}" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-plus me-1"></i>Create more
                    </a>
                </div>

                @php
                    $priorityMeta = [
                        'lowest' => ['icon' => 'fa-angles-down', 'class' => 'icon-priority-lowest', 'label' => 'Lowest'],
                        'low' => ['icon' => 'fa-angle-down', 'class' => 'icon-priority-low', 'label' => 'Low'],
                        'medium' => ['icon' => 'fa-minus', 'class' => 'icon-priority-medium', 'label' => 'Medium'],
                        'high' => ['icon' => 'fa-angle-up', 'class' => 'icon-priority-high', 'label' => 'High'],
                        'highest' => ['icon' => 'fa-angles-up', 'class' => 'icon-priority-highest', 'label' => 'Highest'],
                    ];
                    $typeMeta = [
                        'task' => ['icon' => 'fa-list', 'class' => 'icon-type-task', 'label' => 'Task'],
                        'bug' => ['icon' => 'fa-bug', 'class' => 'icon-type-bug', 'label' => 'Bug'],
                        'feature' => ['icon' => 'fa-lightbulb', 'class' => 'icon-type-feature', 'label' => 'Feature'],
                        'enhancment' => ['icon' => 'fa-wrench', 'class' => 'icon-type-enhancment', 'label' => 'Enhancement'],
                    ];
                @endphp
                <div class="kanban">
                    @foreach ($board_areas as $board_area)
                        <div class="column column_{{ $board_area->id }} {{ (int) $board_area->done_stage === 1 ? 'is-done' : '' }}"
                            data-board-id="{{ $board_area->id }}"
                            style="--area-rgb: {{$board_area->background_color}}; background-color: rgba({{$board_area->background_color}},0.12);">
                            <div class="column-head">
                                @if((int) $board_area->done_stage === 1)
                                    <span class="column-lock" title="Done stage stays last"><i class="fa-solid fa-lock"></i></span>
                                @else
                                    <button type="button" class="column-drag" aria-label="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></button>
                                @endif
                                <h6 class="text-uppercase" title="{{ $board_area->area_name }}">{{ $board_area->area_name }}</h6>
                                <div class="dropdown">
                                    <a class="board-option dropdown-toggle clickable" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Column options">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item clickable text-primary edit-board-area" href="#"
                                                data-id="{{ $board_area->id }}"
                                                data-name="{{ $board_area->area_name }}"
                                                data-color="{{ $board_area->background_color }}"
                                                data-done="{{ (int) $board_area->done_stage === 1 ? '1' : '0' }}"><i
                                                    class="fa-solid fa-square-pen me-2"></i>Edit</a></li>

                                        <li><a class="dropdown-item clickable text-danger"
                                                onclick="deleteColumn('{{ $board_area->id }}')"><i
                                                    class="fa-solid fa-trash me-2"></i>Delete</a></li>

                                        <li><a class="dropdown-item clickable"><i
                                                    class="fa-solid fa-wrench me-2"></i>Clear</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="ticket-drop-area">
                                <!-- TASKS -->
                                <div class="task-list" data-area-id="{{ $board_area->id }}">
                                    @foreach ($board_area->tickets as $ticket)
                                        @php
                                            $priority = $priorityMeta[$ticket->priority_level] ?? ['icon' => 'fa-minus', 'class' => '', 'label' => $ticket->priority_level];
                                            $type = $typeMeta[$ticket->type] ?? ['icon' => 'fa-list', 'class' => '', 'label' => $ticket->type];
                                            $person = function ($user) {
                                                if (!$user) {
                                                    return null;
                                                }
                                                $image = $user->profile_image;
                                                $hasPhoto = $image && $image !== 'default.svg';
                                                return [
                                                    'name' => $user->name,
                                                    'photo' => $hasPhoto ? asset('web/uploads/profile_image/' . $image) : null,
                                                ];
                                            };
                                            $ticketPayload = [
                                                'id' => $ticket->id,
                                                'rank' => $ticket->rank,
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
                                        <div class="card-task" id="task-{{ $ticket->id }}" data-id="{{ $ticket->id }}"
                                            data-rank="{{ $ticket->rank }}" role="button" tabindex="0"
                                            data-ticket="{{ json_encode($ticketPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                            <div class="ticket-title">{{ $ticket->title }}</div>
                                            <div class="ticket-symbols">
                                                <span class="ticket-meta-left">
                                                    @if((int) $board_area->done_stage === 1)
                                                        <span class="ticket-done-mark" title="In done stage"><i class="fa-solid fa-check"></i></span>
                                                    @endif
                                                    <span class="ticket-symbol" title="{{ $type['label'] }}">
                                                        <i class="fa-solid {{ $type['icon'] }} {{ $type['class'] }}"></i>
                                                    </span>
                                                    <span class="ticket-number">{{ $ticket->ticket_number }}</span>
                                                </span>
                                                <span class="ticket-symbol" title="{{ $priority['label'] }}">
                                                    <i class="fa-solid {{ $priority['icon'] }} {{ $priority['class'] }}"></i>
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <!-- CREATE BUTTON ALWAYS LAST -->
                            <button class="add-task-btn" data-bs-toggle="modal" data-bs-target="#createTaskModal"
                                data-id="{{ $board_area->id }}" data-name="{{ $board_area->area_name }}">
                                <i class="fa-solid fa-plus me-1"></i>Create
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @else
            <section>
                <div class="board-notice is-warning">
                    <i class="fa-solid fa-table-columns text-warning"></i>
                    <span>No board area found. Please create a board area to start using the board.</span>
                    <a href="{{ route('board.create') }}" class="fw-semibold">Start making new board</a>
                </div>
            </section>
        @endif
    </div>
</div>

<div class="modal fade board-modal" id="editBoardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="editBoardForm">
                <div class="modal-header">
                    <h5 class="modal-title">Edit board</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editBoardId">
                    <div class="mb-3">
                        <label class="form-label" for="editBoardName">Name</label>
                        <input type="text" class="form-control" id="editBoardName" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="editBoardColor">Color</label>
                        <input type="color" class="form-control form-control-color" id="editBoardColor" value="#04a2b3" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="editBoardDone">Is done stage?</label>
                        <select id="editBoardDone" class="form-select">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                        <small class="text-muted d-block mt-2" id="editBoardDoneHelp"></small>
                    </div>
                    <small class="text-danger d-block mt-2" id="editBoardError"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editBoardSave">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade board-modal" id="createTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Create task in <span id="boardAreaName" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="taskForm" class="ticket-form-layout" novalidate>
            <div class="modal-body">

                    <input type="hidden" name="board_area_id" id="board_area_id">

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label mb-1" for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" required maxlength="255">
                                <div class="invalid-feedback">Title is required.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label mb-1" for="descriptionEditor">Description <span class="text-danger">*</span></label>
                                <div id="descriptionBox" class="border rounded desc-editor-box">
                                    <div class="btn-group btn-group-sm p-1 border-bottom w-100 justify-content-start" role="toolbar" aria-label="Description formatting">
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="underline" title="Underline"><i class="fa-solid fa-underline"></i></button>
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="insertUnorderedList" title="Bullets"><i class="fa-solid fa-list-ul"></i></button>
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="insertOrderedList" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
                                        <button type="button" class="btn btn-light description-cmd" data-cmd="link" title="Link"><i class="fa-solid fa-link"></i></button>
                                    </div>
                                    <div id="descriptionEditor" class="p-3" contenteditable="true" role="textbox" aria-multiline="true" style="min-height: 240px; outline: none;"></div>
                                </div>
                                <textarea name="description" id="description" class="d-none"></textarea>
                                <div class="invalid-feedback" id="descriptionError">Description is required.</div>
                            </div>
                        </div>

                        <div class="col-lg-4 ticket-form-side border-start-lg">
                            <div class="mb-3">
                                <label class="form-label mb-1" id="priorityLabel">Priority <span class="text-danger">*</span></label>
                                <div class="icon-select" data-placeholder="Select priority">
                                    <button type="button" class="icon-select-toggle form-select"
                                        aria-haspopup="listbox" aria-expanded="false" aria-labelledby="priorityLabel">
                                        <span class="icon-select-label text-muted">Select priority</span>
                                    </button>
                                    <ul class="icon-select-menu" role="listbox" aria-labelledby="priorityLabel">
                                        <li role="option" data-value="lowest" aria-selected="false">
                                            <i class="fa-solid fa-angles-down icon-priority-lowest"></i>
                                            <span>Lowest</span>
                                        </li>
                                        <li role="option" data-value="low" aria-selected="false">
                                            <i class="fa-solid fa-angle-down icon-priority-low"></i>
                                            <span>Low</span>
                                        </li>
                                        <li role="option" data-value="medium" aria-selected="false">
                                            <i class="fa-solid fa-minus icon-priority-medium"></i>
                                            <span>Medium</span>
                                        </li>
                                        <li role="option" data-value="high" aria-selected="false">
                                            <i class="fa-solid fa-angle-up icon-priority-high"></i>
                                            <span>High</span>
                                        </li>
                                        <li role="option" data-value="highest" aria-selected="false">
                                            <i class="fa-solid fa-angles-up icon-priority-highest"></i>
                                            <span>Highest</span>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="priority" id="priority" value="">
                                    <div class="field-error">Priority is required.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label mb-1" id="typeLabel">Type <span class="text-danger">*</span></label>
                                <div class="icon-select" data-placeholder="Select type">
                                    <button type="button" class="icon-select-toggle form-select"
                                        aria-haspopup="listbox" aria-expanded="false" aria-labelledby="typeLabel">
                                        <span class="icon-select-label text-muted">Select type</span>
                                    </button>
                                    <ul class="icon-select-menu" role="listbox" aria-labelledby="typeLabel">
                                        <li role="option" data-value="task" aria-selected="false">
                                            <i class="fa-solid fa-list icon-type-task"></i>
                                            <span>Task</span>
                                        </li>
                                        <li role="option" data-value="bug" aria-selected="false">
                                            <i class="fa-solid fa-bug icon-type-bug"></i>
                                            <span>Bug</span>
                                        </li>
                                        <li role="option" data-value="feature" aria-selected="false">
                                            <i class="fa-solid fa-lightbulb icon-type-feature"></i>
                                            <span>Feature</span>
                                        </li>
                                        <li role="option" data-value="enhancment" aria-selected="false">
                                            <i class="fa-solid fa-wrench icon-type-enhancment"></i>
                                            <span>Enhancement</span>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="type" id="type" value="">
                                    <div class="field-error">Type is required.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label mb-1" id="assigneeLabel">Assigned to</label>
                                <div class="icon-select assignee-select" data-placeholder="Assign to" data-optional="true">
                                    <button type="button" class="icon-select-toggle form-select"
                                        aria-haspopup="listbox" aria-expanded="false" aria-labelledby="assigneeLabel">
                                        <span class="icon-select-label text-muted">Assign to</span>
                                    </button>
                                    <ul class="icon-select-menu" role="listbox" aria-labelledby="assigneeLabel">
                                        @forelse ($members as $member)
                                            @php
                                                $image = $member->profile_image;
                                                $hasPhoto = $image && $image !== 'default.svg';
                                                $nameParts = preg_split('/\s+/', trim($member->name));
                                                $initials = count($nameParts) > 1
                                                    ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
                                                    : strtoupper(substr($member->name, 0, 2));
                                                $avatarColors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
                                                $avatarColor = $avatarColors[abs(crc32($member->name)) % count($avatarColors)];
                                                $roleLabels = [
                                                    'owner' => 'Owner',
                                                    'hr' => 'HR',
                                                    'accountant' => 'Accountant',
                                                    'inventory_manager' => 'Inventory manager',
                                                ];
                                                $roleLabel = $roleLabels[$member->pivot->role] ?? ucfirst(str_replace('_', ' ', (string) $member->pivot->role));
                                            @endphp
                                            <li role="option" data-value="{{ $member->id }}" aria-selected="false">
                                                @if ($hasPhoto)
                                                    <img src="{{ asset('web/uploads/profile_image/' . $image) }}" alt="" class="rounded-circle assignee-avatar">
                                                @else
                                                    <span class="rounded-circle assignee-avatar d-inline-flex align-items-center justify-content-center text-white small fw-semibold" style="background-color: {{ $avatarColor }}">{{ $initials }}</span>
                                                @endif
                                                <span class="d-flex flex-column lh-sm">
                                                    <span>{{ $member->name }}</span>
                                                    <span class="small text-muted">{{ $roleLabel }}</span>
                                                </span>
                                            </li>
                                        @empty
                                            <li class="text-muted">No members in this workspace</li>
                                        @endforelse
                                    </ul>
                                    <input type="hidden" name="assigned_to" id="assigned_to" value="">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label mb-1">Add file</label>
                                <div id="fileDrop" class="file-drop rounded p-3 text-center">
                                    <i class="fa-solid fa-cloud-arrow-up fs-4 text-muted mb-1"></i>
                                    <div class="small">Drag a file here or <a href="#" id="fileBrowse">browse</a></div>
                                    <div class="small text-muted">PDF, PNG, JPEG, WEBP, DOCX, or TXT. One file, 3 MB. Optional.</div>
                                    <input type="file" id="ticketFiles" class="d-none" accept=".pdf,.png,.jpg,.jpeg,.webp,.docx,.txt">
                                    <ul id="fileList" class="list-unstyled small text-start mt-2 mb-0"></ul>
                                    <div class="text-danger small d-none mt-2" id="fileError"></div>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    Create Task
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade board-modal" id="ticketDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="ticket-detail-head d-flex align-items-center justify-content-between gap-3">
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
                        <div class="detail-section-label">Description</div>
                        <div class="text-body text-break" id="ticketDetailDescription"></div>
                    </div>
                    <div class="ticket-detail-files">
                        <div class="detail-section-label">Files</div>
                        <div id="ticketDetailAttachments"></div>
                    </div>
                </div>
                <div class="col-md-3 border-start ticket-detail-side">
                    <div class="d-flex flex-column align-items-start gap-1 p-3 pb-2">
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
                    <hr class="my-2">
                    <div class="d-flex flex-column gap-3 px-4 py-3">
                        <div id="ticketDetailCreator"></div>
                        <div id="ticketDetailAssignee"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($canEditTicket)
    @include('workspaces.v1.Tickets.partials.edit-modal')
@endif

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>


<script>
    function rgbToHex(rgb) {
        const parts = String(rgb || '').split(',').map(function (part) {
            return parseInt(part, 10);
        });
        if (parts.length !== 3 || parts.some(function (part) { return Number.isNaN(part); })) {
            return '#04a2b3';
        }
        return '#' + parts.map(function (part) {
            return Math.max(0, Math.min(255, part)).toString(16).padStart(2, '0');
        }).join('');
    }

    function deleteColumn(columnId) {

        Swal.fire({
            title: 'Are you sure?',
            text: "This column will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (result.isConfirmed) {

                // 🔥 AJAX CALL
                $.ajax({
                    url: "{{ route('board.delete', ':id') }}".replace(':id', columnId),
                    type: 'DELETE', // or POST depending on your backend
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        // ✅ remove column from UI
                        $('.column_' + columnId).remove();

                        toastr['success'](
                            'Column deleted successfully',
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
    document.addEventListener("DOMContentLoaded", function () {

        @php
            $boardHasDoneStage = $board_areas->contains(function ($area) {
                return (int) $area->done_stage === 1;
            });
        @endphp
        let boardHasDone = @json($boardHasDoneStage);

        function prepareDoneField(isDone) {
            const select = $('#editBoardDone');
            const blocked = boardHasDone && !isDone;
            select.prop('disabled', blocked).val(isDone ? '1' : '0');
            let help = 'Yes marks this board as the done stage and moves it last.';
            if (blocked) {
                help = 'A done stage already exists. Only one done stage is allowed, so this choice is blocked.';
            } else if (isDone) {
                help = 'No removes this board from the done stage.';
            }
            $('#editBoardDoneHelp').text(help);
        }

        function setColumnDoneState(column, isDone) {
            column.toggleClass('is-done', isDone);
            const head = column.find('.column-head');
            head.find('.column-drag, .column-lock').remove();
            if (isDone) {
                head.prepend('<span class="column-lock" title="Done stage stays last"><i class="fa-solid fa-lock"></i></span>');
                column.appendTo(column.parent());
            } else {
                head.prepend('<button type="button" class="column-drag" aria-label="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></button>');
            }
            column.find('.card-task').each(function () {
                syncTicketDoneMark(this);
            });
            column.find('.edit-board-area').attr('data-done', isDone ? '1' : '0');
        }

        $(document).on('click', '.edit-board-area', function (event) {
            event.preventDefault();
            const link = $(this);
            const isDone = link.attr('data-done') === '1';
            $('#editBoardId').val(link.attr('data-id'));
            $('#editBoardName').val(link.attr('data-name'));
            $('#editBoardColor').val(rgbToHex(link.attr('data-color')));
            $('#editBoardError').text('');
            prepareDoneField(isDone);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editBoardModal')).show();
        });

        $('#editBoardForm').on('submit', function (event) {
            event.preventDefault();
            const id = $('#editBoardId').val();
            const name = $('#editBoardName').val().trim();
            const button = $('#editBoardSave');
            $('#editBoardError').text('');
            if (!name) {
                $('#editBoardError').text('Name is required.');
                return;
            }
            button.prop('disabled', true);
            $.ajax({
                url: "{{ route('board.update', ':id') }}".replace(':id', id),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    area_name: name,
                    background_color: $('#editBoardColor').val(),
                    done_stage: $('#editBoardDone').prop('disabled') ? 0 : $('#editBoardDone').val()
                },
                success: function (response) {
                    const column = $('.column_' + id);
                    column.css('background-color', 'rgba(' + response.background_color + ',0.12)');
                    column[0].style.setProperty('--area-rgb', response.background_color);
                    column.find('h6').first().text(response.area_name).attr('title', response.area_name);
                    column.find('.add-task-btn').attr('data-name', response.area_name);
                    column.find('.edit-board-area')
                        .attr('data-name', response.area_name)
                        .attr('data-color', response.background_color);
                    setColumnDoneState(column, !!response.done_stage);
                    boardHasDone = !!response.done_stage || $('.column.is-done').length > 0;
                    bootstrap.Modal.getInstance(document.getElementById('editBoardModal')).hide();
                    toastr.success('Board updated', 'Success');
                },
                error: function (xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.errors
                        ? Object.values(xhr.responseJSON.errors)[0][0]
                        : 'Could not update the board.';
                    $('#editBoardError').text(message);
                },
                complete: function () {
                    button.prop('disabled', false);
                }
            });
        });

        const kanban = document.querySelector('.kanban');
        if (kanban) {
            new Sortable(kanban, {
                animation: 200,
                handle: '.column-drag',
                draggable: '.column',
                direction: 'horizontal',
                filter: '.is-done',
                ghostClass: 'column-sortable-ghost',
                onMove: function (evt) {
                    if (evt.dragged.classList.contains('is-done')) {
                        return false;
                    }
                    if (evt.related && evt.related.classList.contains('is-done') && evt.willInsertAfter) {
                        return false;
                    }
                    return true;
                },
                onEnd: function () {
                    const order = Array.from(kanban.querySelectorAll('.column[data-board-id]')).map(function (column) {
                        return column.getAttribute('data-board-id');
                    });
                    fetch("{{ route('board.reorder') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ order: order })
                    }).then(function (response) {
                        if (!response.ok) {
                            throw new Error('reorder failed');
                        }
                    }).catch(function () {
                        toastr.error('Could not save the board order.', 'Error');
                    });
                }
            });
        }

        document.querySelectorAll(".task-list").forEach(function (list) {

            new Sortable(list, {
                group: "kanban",
                animation: 200,

                onEnd: function (evt) {

                    let item = evt.item;
                    item.dataset.suppressClick = '1';
                    setTimeout(function () {
                        delete item.dataset.suppressClick;
                    }, 0);

                    let ticketId = item.getAttribute("data-id");

                    let newAreaId = item.closest(".task-list")
                        .getAttribute("data-area-id");

                    let prev = item.previousElementSibling;
                    let next = item.nextElementSibling;

                    let prevRank = prev ? prev.getAttribute("data-rank") : null;
                    let nextRank = next ? next.getAttribute("data-rank") : null;

                    syncTicketDoneMark(item);

                    fetch("{{ route('tickets.reorder') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            ticket_id: ticketId,
                            board_area_id: newAreaId,
                            prev_rank: prevRank,
                            next_rank: nextRank
                        })
                    });

                }
            });

        });

    });

    function syncTicketDoneMark(card) {
        if (!card) {
            return;
        }
        const column = card.closest('.column');
        const inDone = !!(column && column.classList.contains('is-done'));
        let mark = card.querySelector('.ticket-done-mark');
        if (inDone && !mark) {
            mark = document.createElement('span');
            mark.className = 'ticket-done-mark';
            mark.title = 'In done stage';
            mark.innerHTML = '<i class="fa-solid fa-check"></i>';
            const left = card.querySelector('.ticket-meta-left');
            if (left) {
                left.prepend(mark);
            }
        } else if (!inDone && mark) {
            mark.remove();
        }
    }

    function resetIconSelect(wrap) {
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

    function closeIconSelects(except) {
        document.querySelectorAll('.icon-select.open').forEach(function (wrap) {
            if (wrap === except) {
                return;
            }
            wrap.classList.remove('open');
            wrap.querySelector('.icon-select-toggle').setAttribute('aria-expanded', 'false');
        });
    }

    function markField(input, invalid) {
        input.classList.toggle('is-invalid', invalid);
    }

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

    function metaFor(map, value) {
        return map[value] || { icon: 'fa-circle', className: '', label: value || '' };
    }

    function symbolEl(map, value) {
        const meta = metaFor(map, value);
        const span = document.createElement('span');
        span.className = 'ticket-symbol';
        span.title = meta.label;
        const icon = document.createElement('i');
        icon.className = 'fa-solid ' + meta.icon + (meta.className ? ' ' + meta.className : '');
        span.append(icon);
        return span;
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

    const profileBase = "{{ asset('web/uploads/profile_image') }}";

    function personFromUser(user) {
        if (!user || !user.name) {
            return null;
        }
        const image = user.profile_image;
        const hasPhoto = image && image !== 'default.svg';
        return {
            name: user.name,
            photo: hasPhoto ? profileBase + '/' + image : null
        };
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
        caption.className = 'detail-section-label';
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

    function buildTicketCard(ticket) {
        const payload = {
            id: ticket.id,
            rank: ticket.rank,
            title: ticket.title,
            description: ticket.description,
            type: ticket.type,
            priority_level: ticket.priority_level,
            ticket_number: ticket.ticket_number,
            creator: personFromUser(ticket.user) || (ticket.creator && ticket.creator.name ? ticket.creator : null),
            assignee: personFromUser(ticket.assignee) || (ticket.assignee && ticket.assignee.name ? ticket.assignee : null),
            assigned_to: ticket.assigned_to || null,
            board_area_id: ticket.board_area_id || null,
            created_at: ticket.created_at,
            attachments: (ticket.attachments || []).map(function (file) {
                return {
                    name: file.name || file.original_name || 'File',
                    url: file.url || ''
                };
            }).filter(function (file) {
                return file.url !== '';
            })
        };

        const card = document.createElement('div');
        card.className = 'card-task';
        card.id = 'task-' + ticket.id;
        card.dataset.id = ticket.id;
        card.dataset.rank = ticket.rank || '';
        card.dataset.ticket = JSON.stringify(payload);
        card.setAttribute('role', 'button');
        card.tabIndex = 0;

        const title = document.createElement('div');
        title.className = 'ticket-title';
        title.textContent = ticket.title || '';

        const metaLeft = document.createElement('span');
        metaLeft.className = 'ticket-meta-left';
        const number = document.createElement('span');
        number.className = 'ticket-number';
        number.textContent = ticket.ticket_number || '';
        metaLeft.append(symbolEl(typeMeta, ticket.type), number);

        const symbols = document.createElement('div');
        symbols.className = 'ticket-symbols';
        symbols.append(metaLeft, symbolEl(priorityMeta, ticket.priority_level));

        card.append(title, symbols);
        return card;
    }

    let activeTicketCard = null;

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

    function descriptionPlainText() {
        const editor = document.getElementById('descriptionEditor');
        return (editor.innerText || '').replace(/\u00a0/g, ' ').trim();
    }

    function syncDescription() {
        const html = sanitizeDescriptionHtml(document.getElementById('descriptionEditor').innerHTML);
        document.getElementById('description').value = html;
        return html;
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

    function openTicketDetails(card) {
        let ticket;
        try {
            ticket = JSON.parse(card.dataset.ticket);
        } catch (error) {
            return;
        }

        activeTicketCard = card;
        document.getElementById('ticketDetailNumber').textContent = ticket.ticket_number || ('Ticket #' + ticket.id);
        document.getElementById('ticketDetailTitle').textContent = ticket.title || '';

        const typeSlot = document.getElementById('ticketDetailType');
        const prioritySlot = document.getElementById('ticketDetailPriority');
        typeSlot.replaceChildren(detailChip(typeMeta, ticket.type));
        prioritySlot.replaceChildren(detailChip(priorityMeta, ticket.priority_level));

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

    const allowedFileTypes = ['pdf', 'png', 'jpg', 'jpeg', 'webp', 'docx', 'txt'];
    const maxFileBytes = 3 * 1024 * 1024;
    let selectedFiles = [];

    function fileExtension(name) {
        const parts = String(name).toLowerCase().split('.');
        return parts.length > 1 ? parts.pop() : '';
    }

    function showFileError(message) {
        const error = document.getElementById('fileError');
        if (!message) {
            error.textContent = '';
            error.classList.add('d-none');
            return;
        }
        error.textContent = message;
        error.classList.remove('d-none');
    }

    function renderSelectedFiles() {
        const list = document.getElementById('fileList');
        list.replaceChildren();
        selectedFiles.forEach(function (file, index) {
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
                selectedFiles.splice(index, 1);
                renderSelectedFiles();
            });
            item.append(name, remove);
            list.append(item);
        });
    }

    function addSelectedFiles(fileList) {
        const rejected = [];
        let chosen = null;
        Array.from(fileList || []).forEach(function (file) {
            if (chosen) {
                rejected.push('Only one file can be uploaded.');
                return;
            }
            const extension = fileExtension(file.name);
            if (!allowedFileTypes.includes(extension)) {
                rejected.push(file.name + ' is not an allowed type.');
                return;
            }
            if (file.size > maxFileBytes) {
                rejected.push(file.name + ' is larger than 3 MB.');
                return;
            }
            chosen = file;
        });
        if (chosen) {
            selectedFiles = [chosen];
        }
        showFileError(rejected.join(' '));
        renderSelectedFiles();
        return rejected.length === 0;
    }

    function resetSelectedFiles() {
        selectedFiles = [];
        const input = document.getElementById('ticketFiles');
        if (input) {
            input.value = '';
        }
        renderSelectedFiles();
        showFileError('');
        document.getElementById('fileDrop').classList.remove('dragover');
    }

    $(document).ready(function () {

        const fileDrop = document.getElementById('fileDrop');
        const fileInput = document.getElementById('ticketFiles');

        $('#fileBrowse').on('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            fileInput.click();
        });

        fileDrop.addEventListener('click', function (event) {
            if (event.target.closest('button') || event.target.id === 'fileBrowse') {
                return;
            }
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            addSelectedFiles(fileInput.files);
            fileInput.value = '';
        });

        ['dragenter', 'dragover'].forEach(function (name) {
            fileDrop.addEventListener(name, function (event) {
                event.preventDefault();
                fileDrop.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (name) {
            fileDrop.addEventListener(name, function (event) {
                event.preventDefault();
                fileDrop.classList.remove('dragover');
            });
        });

        fileDrop.addEventListener('drop', function (event) {
            addSelectedFiles(event.dataTransfer.files);
        });

        document.querySelectorAll('.icon-select').forEach(function (wrap) {
            const toggle = wrap.querySelector('.icon-select-toggle');
            const label = wrap.querySelector('.icon-select-label');
            const input = wrap.querySelector('input[type="hidden"]');

            toggle.addEventListener('click', function () {
                const willOpen = !wrap.classList.contains('open');
                closeIconSelects(wrap);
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
            if (!event.target.closest('.icon-select')) {
                closeIconSelects();
            }

            const card = event.target.closest('.card-task');
            if (!card || !card.closest('.kanban')) {
                return;
            }
            if (card.dataset.suppressClick === '1') {
                delete card.dataset.suppressClick;
                return;
            }
            openTicketDetails(card);
        });

        document.addEventListener('keydown', function (event) {
            const card = event.target.closest('.card-task');
            if (!card || (event.key !== 'Enter' && event.key !== ' ')) {
                return;
            }
            event.preventDefault();
            openTicketDetails(card);
        });

        $('#ticketDeleteBtn').on('click', function (e) {
            e.preventDefault();
            if (!activeTicketCard) {
                return;
            }

            let ticket;
            try {
                ticket = JSON.parse(activeTicketCard.dataset.ticket);
            } catch (error) {
                return;
            }

            Swal.fire({
                title: 'Delete this ticket?',
                text: ticket.ticket_number || ticket.title || 'This ticket will be deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: "{{ route('tickets.delete', ':id') }}".replace(':id', ticket.id),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function () {
                        activeTicketCard.remove();
                        activeTicketCard = null;
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('ticketDetailModal')).hide();
                        toastr['success']('Ticket deleted successfully', 'Tickets');
                    },
                    error: function () {
                        toastr['error']('Failed to delete ticket', 'Error');
                    }
                });
            });
        });

        @if($canEditTicket)
        let editingTicketEl = null;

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
            source.querySelector('.ticket-title').textContent = next.title || '';

            const symbols = source.querySelector('.ticket-symbols');
            const left = document.createElement('span');
            left.className = 'ticket-meta-left';
            const number = document.createElement('span');
            number.className = 'ticket-number';
            number.textContent = next.ticket_number || '';
            left.append(symbolEl(typeMeta, next.type), number);
            symbols.replaceChildren(left, symbolEl(priorityMeta, next.priority_level));
            syncTicketDoneMark(source);

            if (next.board_area_id) {
                const list = document.querySelector('.task-list[data-area-id="' + next.board_area_id + '"]');
                if (list && source.parentElement !== list) {
                    list.appendChild(source);
                }
            }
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
            openTicketEditor(activeTicketCard);
        });

        $('#editTicketForm').on('submit', function (event) {
            event.preventDefault();
            if (!editingTicketEl) {
                return;
            }

            const title = document.getElementById('editTicketTitle').value.trim();
            const description = sanitizeDescriptionHtml(document.getElementById('editTicketEditor').innerHTML);
            const plain = (document.getElementById('editTicketEditor').innerText || '').replace(/\u00a0/g, ' ').trim();
            const fileError = selectedEditFileError();
            if (title === '' || plain === '') {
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

        $('#title').on('input', function () {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
            }
        });

        document.querySelectorAll('.description-cmd').forEach(function (button) {
            button.addEventListener('mousedown', function (event) {
                event.preventDefault();
            });
            button.addEventListener('click', function () {
                const editor = document.getElementById('descriptionEditor');
                editor.focus();
                const command = button.dataset.cmd;
                if (command === 'link') {
                    const url = window.prompt('Enter a link (https://...)');
                    if (!url) {
                        return;
                    }
                    const href = /^(https?:|mailto:)/i.test(url.trim()) ? url.trim() : 'https://' + url.trim();
                    document.execCommand('createLink', false, href);
                } else {
                    document.execCommand(command, false, null);
                }
                document.getElementById('descriptionBox').classList.remove('border-danger');
                document.getElementById('descriptionError').classList.remove('d-block');
            });
        });

        const descriptionEditor = document.getElementById('descriptionEditor');
        descriptionEditor.addEventListener('input', function () {
            if (descriptionPlainText() !== '') {
                document.getElementById('descriptionBox').classList.remove('border-danger');
                document.getElementById('descriptionError').classList.remove('d-block');
            }
        });
        descriptionEditor.addEventListener('paste', function (event) {
            const items = event.clipboardData ? event.clipboardData.items : null;
            if (items) {
                for (let i = 0; i < items.length; i++) {
                    if (items[i].type && items[i].type.indexOf('image') === 0) {
                        event.preventDefault();
                        return;
                    }
                }
            }
            event.preventDefault();
            const html = event.clipboardData ? event.clipboardData.getData('text/html') : '';
            const text = event.clipboardData ? event.clipboardData.getData('text/plain') : '';
            if (html) {
                document.execCommand('insertHTML', false, sanitizeDescriptionHtml(html));
            } else {
                document.execCommand('insertText', false, text);
            }
        });
        descriptionEditor.addEventListener('drop', function (event) {
            if (event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length) {
                event.preventDefault();
            }
        });

        // 1. OPEN MODAL AND FILL DATA
        $('.add-task-btn').on('click', function () {

            let id = $(this).data('id');
            let name = $(this).data('name');

            $('#taskForm')[0].reset();
            $('#title').removeClass('is-invalid');
            document.getElementById('descriptionEditor').innerHTML = '';
            document.getElementById('descriptionBox').classList.remove('border-danger');
            document.getElementById('descriptionError').classList.remove('d-block');
            document.querySelectorAll('.icon-select').forEach(resetIconSelect);
            resetSelectedFiles();

            $('#board_area_id').val(id);
            $('#boardAreaName').text(name);
        });


        // 2. FORM SUBMIT VIA AJAX
        $('#taskForm').on('submit', function (e) {
            e.preventDefault();

            let title = $('input[name="title"]').val().trim();
            let descriptionText = descriptionPlainText();
            let description = syncDescription();
            let priority = $('input[name="priority"]').val();
            let type = $('input[name="type"]').val();
            let assignedTo = $('input[name="assigned_to"]').val();
            let valid = true;

            markField(document.getElementById('title'), title === '');
            document.getElementById('descriptionBox').classList.toggle('border-danger', descriptionText === '');
            document.getElementById('descriptionError').classList.toggle('d-block', descriptionText === '');

            document.querySelectorAll('.icon-select').forEach(function (wrap) {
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

            if (title === '' || descriptionText === '') {
                valid = false;
            }

            if (!valid) {
                return;
            }

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('board_area_id', $('#board_area_id').val());
            formData.append('title', title);
            formData.append('description', description);
            formData.append('priority_level', priority);
            formData.append('type', type);
            formData.append('assigned_to', assignedTo);
            selectedFiles.forEach(function (file) {
                formData.append('files[]', file);
            });

            $.ajax({
                url: "{{ route('tickets.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    toastr['success'](
                        'Ticket created successfully',
                        'Tickets'
                    );
                    let ticket = response.ticket;
                    let targetList = document.querySelector(
                        `.task-list[data-area-id="${ticket.board_area_id}"]`
                    );

                    if (targetList) {
                        const card = buildTicketCard(ticket);
                        targetList.append(card);
                        syncTicketDoneMark(card);
                    }
                    let modalEl = document.getElementById('createTaskModal');
                    let modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.hide();

                    document.getElementById('taskForm').reset();
                    document.getElementById('descriptionEditor').innerHTML = '';
                    document.getElementById('descriptionBox').classList.remove('border-danger');
                    document.getElementById('descriptionError').classList.remove('d-block');
                    document.querySelectorAll('.icon-select').forEach(resetIconSelect);
                    resetSelectedFiles();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        markField(document.getElementById('title'), !!errors.title);
                        markField(document.getElementById('description'), !!errors.description);
                        const prioritySelect = document.getElementById('priority').closest('.icon-select');
                        const typeSelect = document.getElementById('type').closest('.icon-select');
                        const assigneeSelect = document.getElementById('assigned_to').closest('.icon-select');
                        prioritySelect.classList.toggle('is-invalid', !!errors.priority_level);
                        typeSelect.classList.toggle('is-invalid', !!errors.type);
                        assigneeSelect.classList.toggle('is-invalid', !!errors.assigned_to);
                        const fileMessages = Object.keys(errors)
                            .filter(function (key) { return key === 'files' || key.indexOf('files.') === 0; })
                            .map(function (key) { return errors[key][0]; });
                        showFileError(fileMessages.join(' '));
                        const first = Object.values(errors)[0];
                        toastr['error'](Array.isArray(first) ? first[0] : 'Please check the form.', 'Tickets');
                        return;
                    }
                    toastr['error']('Something went wrong!', 'Error');
                }
            });

        });

    });
</script>

@stop