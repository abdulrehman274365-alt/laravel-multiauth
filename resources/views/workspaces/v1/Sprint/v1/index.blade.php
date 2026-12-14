@extends('layouts.app')
@section('content')
@php
    $workspace = session()->get('workspace')
@endphp
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Sprint</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item ">Sprint</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">

            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h4 class="card-title mb-1">Activity Logs</h4>
                        <p>All sprints visible here Active , Inactive etc</p>
                        <small class="text-muted">Design you own sprint. <a href="{{ route('sprint.create') }}">Create
                                New Sprint</a></small>
                        <div class="activity-log mt-3">

                            @forelse ($sprints as $sprint)
                                <div class="d-flex align-items-start gap-2 p-2 border rounded-1 small mt-2">

                                    <!-- Indicator -->
                                    <div class="mt-1">
                                        <span class="badge rounded-pill 
                                                                                @if($sprint->status == 'completed') bg-success
                                                                                @elseif($sprint->status == 'in_progress') bg-primary
                                                                                @elseif($sprint->status == 'start') bg-info
                                                                                @elseif($sprint->status == 'stop') bg-danger
                                                                                @else bg-secondary
                                                                                @endif">
                                        </span>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-grow-1">

                                        <!-- TITLE + ACTIONS -->
                                        <div class="d-flex justify-content-between align-items-start">

                                            <div class="fw-semibold text-dark">
                                                {{ $sprint->title }}
                                            </div>

                                            <!-- Actions -->
                                            <div class="d-flex align-items-center gap-1">

                                                <!-- View Button -->
                                                <button class="btn btn-sm btn-light border view-sprint-btn"
                                                    data-id="{{ $sprint->id }}">
                                                    View
                                                </button>

                                                <!-- Status Dropdown -->
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown">
                                                        Action
                                                    </button>

                                                    <ul class="dropdown-menu dropdown-menu-end">

                                                        <li>
                                                            <form action="{{ route('sprint.start', $sprint->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item">▶ Start</button>
                                                            </form>
                                                        </li>

                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                ⏸ Stop
                                                            </a>
                                                        </li>

                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                ✔ Complete
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </div>

                                            </div>

                                        </div>

                                        <!-- Creator + Time -->
                                        <div class="d-flex align-items-center justify-content-between mt-1">

                                            <div class="d-flex align-items-center gap-1 text-muted"
                                                style="font-size: 11px;">
                                                <img src="{{ asset('web/uploads/profile_image/' . $sprint->creator->profile_image) }}"
                                                    class="rounded-circle" width="20" height="20"
                                                    style="object-fit: cover;">
                                                <span>{{ $sprint->creator->name ?? 'N/A' }}</span>
                                            </div>

                                            <small class="text-muted">
                                                {{ $sprint->created_at->diffForHumans() }}
                                            </small>

                                        </div>

                                        <!-- Meta -->
                                        <div class="text-muted d-flex flex-wrap gap-2 mt-1 align-items-center">

                                            @if($sprint->start_date)
                                                <span><i class="fa-solid fa-calendar"></i>
                                                    {{ \Carbon\Carbon::parse($sprint->start_date)->format('d M') }}
                                                </span>
                                            @endif

                                            @if($sprint->end_date)
                                                <span><i class="fa-solid fa-arrow-right-long"></i>
                                                    {{ \Carbon\Carbon::parse($sprint->end_date)->format('d M') }}
                                                </span>
                                            @endif

                                            @if($sprint->sprint_days)
                                                <span><i class="fa-solid fa-stopwatch"></i>
                                                    {{ $sprint->sprint_days }}d
                                                </span>
                                            @endif

                                            <span class="badge 
                                                                                    @if($sprint->status == 'completed') bg-success
                                                                                    @elseif($sprint->status == 'in_progress') bg-primary
                                                                                    @elseif($sprint->status == 'start') bg-info
                                                                                    @elseif($sprint->status == 'stop') bg-danger
                                                                                    @else bg-secondary
                                                                                    @endif">
                                                {{ ucfirst(str_replace('_', ' ', $sprint->status)) }}
                                            </span>

                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 12px;">
                                            <b>Tasks:</b> <span class="sprint-count" data-id="{{ $sprint->id }}">{{ $sprint->tickets_count }}</span>
                                            @if($sprint->description)
                                                <br>
                                                {{ Str::limit($sprint->description, 80) }}
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    No activity found
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>

</div>
<div class="modal fade" id="sprintModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sprint Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="sprintModalBody">
                <div class="text-center py-4 text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
    const sprintViewUrl = "{{ route('sprint.view', ['id' => '__ID__']) }}";
    const sprintRemoveUrl = "{{ route('sprint.remove.ticket') }}";
    const sprintCsrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const sprintStatusClass = {
        completed: 'bg-success',
        in_progress: 'bg-primary',
        start: 'bg-info',
        stop: 'bg-danger'
    };

    const sprintTypeMeta = {
        bug: { icon: 'fa-bug', className: 'text-danger', label: 'Bug' },
        feature: { icon: 'fa-lightbulb', className: 'text-primary', label: 'Feature' },
        enhancment: { icon: 'fa-wrench', className: 'text-info', label: 'Enhancement' },
        task: { icon: 'fa-list', className: 'text-secondary', label: 'Task' }
    };

    function sprintInitials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (parts.length === 0) {
            return '?';
        }
        if (parts.length === 1) {
            return parts[0].slice(0, 2).toUpperCase();
        }
        return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    }

    function sprintColor(name) {
        const colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
        let hash = 0;
        const value = String(name || '');
        for (let i = 0; i < value.length; i++) {
            hash = value.charCodeAt(i) + ((hash << 5) - hash);
        }
        return colors[Math.abs(hash) % colors.length];
    }

    function sprintEl(tag, className, value) {
        const el = document.createElement(tag);
        if (className) {
            el.className = className;
        }
        if (value !== undefined) {
            el.textContent = value;
        }
        return el;
    }

    function sprintStat(label, value) {
        const col = sprintEl('div', 'col-6 col-md-3');
        const box = sprintEl('div', 'border rounded p-3 h-100 bg-light');
        box.append(sprintEl('div', 'text-muted small', label), sprintEl('div', 'fw-semibold mt-1', value));
        col.append(box);
        return col;
    }

    function sprintAvatar(user) {
        if (user && user.photo) {
            const img = document.createElement('img');
            img.src = user.photo;
            img.alt = user.name || '';
            img.width = 48;
            img.height = 48;
            img.className = 'rounded-circle flex-shrink-0';
            img.style.objectFit = 'cover';
            return img;
        }

        const badge = sprintEl('span', 'rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-semibold flex-shrink-0', sprintInitials(user && user.name));
        badge.style.width = '48px';
        badge.style.height = '48px';
        badge.style.backgroundColor = sprintColor(user && user.name);
        return badge;
    }

    function updateSprintCount(sprintId, count) {
        document.querySelectorAll('.sprint-count[data-id="' + sprintId + '"]').forEach(function (el) {
            el.textContent = count;
        });
        const modalCount = document.getElementById('sprintTicketCount');
        if (modalCount) {
            modalCount.textContent = count;
        }
    }

    function renderSprintTickets(list, tickets, sprintId) {
        list.replaceChildren();
        if (!tickets.length) {
            list.append(sprintEl('div', 'text-muted small border rounded p-3 text-center', 'No tickets on this sprint.'));
            return;
        }

        tickets.forEach(function (ticket) {
            const meta = sprintTypeMeta[ticket.type] || sprintTypeMeta.task;
            const row = sprintEl('div', 'd-flex align-items-center gap-2 border rounded px-3 py-2 mb-2');

            const type = document.createElement('i');
            type.className = 'fa-solid ' + meta.icon + ' ' + meta.className;
            type.title = meta.label;

            const number = sprintEl('span', 'fw-semibold text-primary text-nowrap', ticket.ticket_number || ('#' + ticket.id));
            const title = sprintEl('span', 'text-truncate flex-grow-1', ticket.title || 'Untitled');
            title.style.minWidth = '0';

            const remove = sprintEl('button', 'btn btn-sm btn-outline-danger text-nowrap flex-shrink-0');
            remove.type = 'button';
            remove.innerHTML = '<i class="fa-solid fa-xmark me-1"></i>Remove';
            remove.addEventListener('click', function () {
                removeSprintTicket(sprintId, ticket, row, remove);
            });

            row.append(type, number, title, remove);
            list.append(row);
        });
    }

    function removeSprintTicket(sprintId, ticket, row, button) {
        Swal.fire({
            title: 'Remove from sprint?',
            text: (ticket.ticket_number || ticket.title || 'This ticket') + ' will leave the sprint and stay in the ticket list.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            button.disabled = true;

            fetch(sprintRemoveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': sprintCsrf
                },
                body: JSON.stringify({
                    sprint_id: sprintId,
                    ticket_id: ticket.id
                })
            }).then(function (response) {
                return response.json().then(function (payload) {
                    return { ok: response.ok, payload: payload };
                });
            }).then(function (result) {
                if (!result.ok) {
                    throw new Error((result.payload && result.payload.message) || 'Failed to remove ticket');
                }

                row.remove();
                const list = document.getElementById('sprintTicketList');
                const count = typeof result.payload.tickets_count === 'number'
                    ? result.payload.tickets_count
                    : list.querySelectorAll('button').length;
                updateSprintCount(sprintId, count);
                if (!list.querySelector('button')) {
                    renderSprintTickets(list, [], sprintId);
                }
                toastr['success']('Ticket removed from the sprint', 'Success');
            }).catch(function (error) {
                button.disabled = false;
                toastr['error'](error.message || 'Failed to remove ticket', 'Error');
            });
        });
    }

    function renderSprintModal(data) {
        const body = document.getElementById('sprintModalBody');
        body.replaceChildren();

        const heading = sprintEl('div', 'd-flex align-items-center justify-content-between gap-3 mb-3');
        heading.append(sprintEl('h4', 'mb-0 text-break', data.title || 'Sprint'));
        heading.append(sprintEl('span', 'badge ' + (sprintStatusClass[data.status] || 'bg-secondary'), data.status_label || 'Not start'));
        body.append(heading);

        const person = sprintEl('div', 'd-flex align-items-center gap-3 mb-4');
        const personText = document.createElement('div');
        personText.append(
            sprintEl('div', 'fw-semibold', data.user ? data.user.name : 'Unknown'),
            sprintEl('div', 'small text-muted', data.created_at || '')
        );
        person.append(sprintAvatar(data.user), personText);
        body.append(person);

        const stats = sprintEl('div', 'row g-2 mb-4');
        stats.append(
            sprintStat('Start', data.start_date || 'Not set'),
            sprintStat('End', data.end_date || 'Not set'),
            sprintStat('Duration', (data.sprint_days || '—') + (data.sprint_days ? ' days' : '')),
            sprintStat('Tickets', String(data.tickets_count || 0))
        );
        const ticketStat = stats.lastElementChild.querySelector('.fw-semibold');
        ticketStat.id = 'sprintTicketCount';
        body.append(stats);

        const descriptionWrap = sprintEl('div', 'mb-4');
        descriptionWrap.append(sprintEl('div', 'text-muted small text-uppercase mb-2', 'Description'));
        descriptionWrap.append(sprintEl('div', 'border rounded p-3', data.description || 'No description'));
        body.append(descriptionWrap);

        const ticketsHead = sprintEl('div', 'd-flex align-items-center justify-content-between mb-2');
        ticketsHead.append(sprintEl('div', 'fw-semibold', 'Tickets'));
        ticketsHead.append(sprintEl('div', 'small text-muted', 'Remove a ticket to take it off this sprint'));
        body.append(ticketsHead);

        const list = sprintEl('div', '');
        list.id = 'sprintTicketList';
        renderSprintTickets(list, data.tickets || [], data.id);
        body.append(list);
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.view-sprint-btn');
        if (!button) {
            return;
        }

        const id = button.getAttribute('data-id');
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('sprintModal'));
        const body = document.getElementById('sprintModalBody');
        body.replaceChildren(sprintEl('div', 'text-center py-4 text-muted', 'Loading...'));
        modal.show();

        fetch(sprintViewUrl.replace('__ID__', id), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Could not load this sprint');
                }
                return response.json();
            })
            .then(renderSprintModal)
            .catch(function () {
                body.replaceChildren(sprintEl('div', 'text-center py-4 text-danger', 'Could not load this sprint.'));
            });
    });
</script>
@stop