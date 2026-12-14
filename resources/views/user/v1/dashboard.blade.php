@extends('layouts.app')
@section('content')

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = trim(strtok(auth()->user()->name, ' '));
@endphp

<style>
    .dash-stat {
        border: 0;
    }

    .dash-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .todo-item.is-done .todo-title {
        text-decoration: line-through;
        color: #6c757d;
    }

    .note-card {
        min-height: 140px;
    }

    .note-yellow { background: #fff6d8; }
    .note-green { background: #e7f8ef; }
    .note-blue { background: #e8f1ff; }
    .note-pink { background: #fde8f1; }

    .note-color {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid transparent;
        padding: 0;
    }

    .note-color.active {
        border-color: #212529;
    }

    .note-delete i,
    .todo-delete i,
    .announce-open i,
    .announce-delete i {
        display: inline-block;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .note-delete:hover i,
    .todo-delete:hover i,
    .announce-open:hover i,
    .announce-delete:hover i {
        transform: scale(1.6);
    }

    .announce-strip {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .announce-card {
        min-width: 280px;
        max-width: 320px;
        flex: 0 0 auto;
    }

    .announce-avatar {
        width: 28px;
        height: 28px;
        font-size: 11px;
        object-fit: cover;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Dashboard</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">{{ $workspace->name }}</li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-1">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="text-muted small">{{ now()->format('l, d M Y') }}</div>
                            <h4 class="mb-1">{{ $greeting }}, {{ $firstName }}</h4>
                            <div class="text-muted">Here is what is happening in {{ $workspace->name }}.</div>
                        </div>
                        <a href="{{ route('board.index') }}" class="btn btn-primary">Open board</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase mb-1">Current sprint</div>
                        @if($currentSprint)
                            <div class="fw-semibold">{{ $currentSprint->title }}</div>
                            <div class="small text-muted mb-2">
                                {{ optional($currentSprint->start_date)->format('d M') }}
                                –
                                {{ optional($currentSprint->end_date)->format('d M Y') }}
                            </div>
                            <a href="{{ route('sprint.index') }}" class="small">View sprints</a>
                        @else
                            <div class="fw-semibold mb-1">No sprint covers today</div>
                            <a href="{{ route('sprint.create') }}" class="small">Create a sprint</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="mb-0">Announcements</h5>
                            @if($canManageAnnouncements)
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#announcementModal">
                                    Announcement
                                </button>
                            @endif
                        </div>
                        @if($announcements->isEmpty())
                            <div id="announceEmpty" class="text-muted text-center py-3">No announcements or ads right now.</div>
                        @endif
                        <div class="announce-strip" id="announceList">
                            @foreach($announcements as $item)
                                @php
                                    $authorName = $item->user->name ?? 'Unknown';
                                    $authorImage = $item->user->profile_image ?? null;
                                    $authorPhoto = $authorImage && $authorImage !== 'default.svg'
                                        ? asset('web/uploads/profile_image/' . $authorImage)
                                        : null;
                                    $authorParts = preg_split('/\s+/', trim($authorName));
                                    $authorInitials = count($authorParts) > 1
                                        ? strtoupper(substr($authorParts[0], 0, 1) . substr($authorParts[1], 0, 1))
                                        : strtoupper(substr($authorName, 0, 2));
                                    $authorColors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
                                    $authorColor = $authorColors[abs(crc32($authorName)) % count($authorColors)];
                                @endphp
                                <div class="announce-card border rounded p-3" data-id="{{ $item->id }}">
                                    <span class="badge {{ $item->type === 'ad' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary' }} mb-2">
                                        {{ $item->type === 'ad' ? 'Ad' : 'Announcement' }}
                                    </span>
                                    <div class="fw-semibold announce-title">{{ $item->title }}</div>
                                    @if($item->body)
                                        <div class="small text-muted mt-1 announce-body">{{ $item->body }}</div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between gap-2 mt-3">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            @if($authorPhoto)
                                                <img src="{{ $authorPhoto }}" alt="" class="announce-avatar rounded-circle flex-shrink-0">
                                            @else
                                                <span class="announce-avatar rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-semibold flex-shrink-0" style="background-color: {{ $authorColor }}">{{ $authorInitials ?: '?' }}</span>
                                            @endif
                                            <div class="lh-sm min-w-0">
                                                <div class="small text-truncate">{{ $authorName }}</div>
                                                <div class="small text-muted">{{ $item->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <span class="d-flex align-items-center gap-2 flex-shrink-0">
                                            @if($item->link && preg_match('/^https?:\/\//i', $item->link))
                                                <a href="{{ $item->link }}" class="announce-open text-primary" target="_blank" rel="noopener noreferrer" aria-label="Open"><i class="fa-solid fa-up-right-from-square"></i></a>
                                            @endif
                                            @if($canManageAnnouncements && (int) $item->workspace_id === (int) $workspace->id)
                                                <button type="button" class="btn btn-sm btn-link text-danger announce-delete p-0" aria-label="Remove announcement"><i class="fa-solid fa-trash"></i></button>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="mb-0">Sticky notes</h5>
                        </div>
                        <form id="noteForm" class="mb-3">
                            <textarea id="noteBody" class="form-control mb-2" rows="2" maxlength="400" placeholder="Write a note"></textarea>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex gap-2" id="noteColors">
                                    <button type="button" class="note-color note-yellow active" data-color="yellow" aria-label="Yellow"></button>
                                    <button type="button" class="note-color note-green" data-color="green" aria-label="Green"></button>
                                    <button type="button" class="note-color note-blue" data-color="blue" aria-label="Blue"></button>
                                    <button type="button" class="note-color note-pink" data-color="pink" aria-label="Pink"></button>
                                </div>
                                <button type="submit" class="btn btn-primary">Add note</button>
                            </div>
                        </form>
                        <div class="row g-3" id="noteList">
                            @forelse($notes as $note)
                                <div class="col-md-6 note-wrap" data-id="{{ $note->id }}">
                                    <div class="note-card note-{{ $note->color }} rounded p-3 h-100 d-flex flex-column">
                                        <div class="flex-grow-1">{{ $note->body }}</div>
                                        <div class="d-flex align-items-center justify-content-between mt-3">
                                            <span class="small text-muted">{{ $note->created_at->diffForHumans() }}</span>
                                            <button type="button" class="btn btn-sm btn-link text-danger note-delete p-0" aria-label="Remove note"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-muted small note-empty">No notes yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">To do</h5>
                        <form id="todoForm" class="d-flex gap-2 mb-3">
                            <input type="text" id="todoTitle" class="form-control" maxlength="120" placeholder="Add a task">
                            <button type="submit" class="btn btn-primary text-nowrap">Add</button>
                        </form>
                        <div id="todoList">
                            @forelse($todos as $todo)
                                <div class="todo-item d-flex align-items-center gap-2 py-2 border-bottom {{ $todo->is_done ? 'is-done' : '' }}" data-id="{{ $todo->id }}">
                                    <input class="form-check-input mt-0 todo-check" type="checkbox" {{ $todo->is_done ? 'checked' : '' }} aria-label="Mark done">
                                    <span class="todo-title flex-grow-1">{{ $todo->title }}</span>
                                    <button type="button" class="btn btn-sm btn-link text-danger todo-delete p-0" aria-label="Delete task">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            @empty
                                <div class="text-muted small todo-empty">No tasks yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1 mb-3">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-2">Reminders</h5>
                        <div class="text-center text-muted py-4">
                            <i class="ri-alarm-line fs-2 d-block mb-2"></i>
                            Reminders will live here. This area is ready for them.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="mb-0">Latest tickets</h5>
                            <a href="{{ route('tickets.index') }}" class="small">View all</a>
                        </div>
                        @forelse($latestTickets as $ticket)
                            <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <span class="fw-semibold text-primary text-nowrap">{{ $ticket->ticket_number ?: ('#'.$ticket->id) }}</span>
                                <span class="text-truncate flex-grow-1">{{ $ticket->title }}</span>
                                <span class="badge bg-light text-dark text-nowrap">{{ $ticket->boardArea->area_name ?? 'No column' }}</span>
                                <span class="small text-muted text-nowrap">{{ optional($ticket->created_at)->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="text-muted text-center py-4">No tickets yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@if($canManageAnnouncements)
<div class="modal fade" id="announcementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="announcementForm">
                <div class="modal-header">
                    <h5 class="modal-title">Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="announcementType">Type</label>
                        <select id="announcementType" class="form-select">
                            <option value="announcement">Announcement</option>
                            <option value="ad">Ad</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="announcementTitle">Title</label>
                        <input type="text" id="announcementTitle" class="form-control" maxlength="120" placeholder="Title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="announcementBody">Message</label>
                        <textarea id="announcementBody" class="form-control" rows="3" maxlength="500" placeholder="Short message"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="announcementLink">Link</label>
                        <input type="url" id="announcementLink" class="form-control" maxlength="255" placeholder="https:// optional">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Post</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    const dashCsrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let noteColor = 'yellow';

    function dashPost(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': dashCsrf
            },
            body: JSON.stringify(payload || {})
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) {
                    throw data;
                }
                return data;
            });
        });
    }

    function dashDelete(url) {
        return fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': dashCsrf
            }
        });
    }

    const announcementForm = document.getElementById('announcementForm');
    if (announcementForm) {
        announcementForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const title = document.getElementById('announcementTitle').value.trim();
            const body = document.getElementById('announcementBody').value.trim();
            const link = document.getElementById('announcementLink').value.trim();
            const type = document.getElementById('announcementType').value;
            if (!title) {
                return;
            }
            dashPost("{{ route('dashboard.announcements.store') }}", {
                type: type,
                title: title,
                body: body,
                link: link || null
            }).then(function (data) {
                const item = data.announcement;
                const author = data.author || { name: 'Unknown', photo: null, initials: '?', color: '#6c757d' };
                const empty = document.getElementById('announceEmpty');
                if (empty) {
                    empty.remove();
                }
                const card = document.createElement('div');
                card.className = 'announce-card border rounded p-3';
                card.dataset.id = item.id;
                const badge = document.createElement('span');
                badge.className = 'badge mb-2 ' + (item.type === 'ad' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary');
                badge.textContent = item.type === 'ad' ? 'Ad' : 'Announcement';
                const heading = document.createElement('div');
                heading.className = 'fw-semibold announce-title';
                heading.textContent = item.title;
                card.append(badge, heading);
                if (item.body) {
                    const text = document.createElement('div');
                    text.className = 'small text-muted mt-1 announce-body';
                    text.textContent = item.body;
                    card.append(text);
                }
                const person = document.createElement('div');
                person.className = 'd-flex align-items-center gap-2 min-w-0';
                if (author.photo) {
                    const photo = document.createElement('img');
                    photo.src = author.photo;
                    photo.alt = '';
                    photo.className = 'announce-avatar rounded-circle flex-shrink-0';
                    person.append(photo);
                } else {
                    const mark = document.createElement('span');
                    mark.className = 'announce-avatar rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-semibold flex-shrink-0';
                    mark.style.backgroundColor = author.color || '#6c757d';
                    mark.textContent = author.initials || '?';
                    person.append(mark);
                }
                const personText = document.createElement('div');
                personText.className = 'lh-sm min-w-0';
                const personName = document.createElement('div');
                personName.className = 'small text-truncate';
                personName.textContent = author.name || 'Unknown';
                const time = document.createElement('div');
                time.className = 'small text-muted';
                time.textContent = 'Just now';
                personText.append(personName, time);
                person.append(personText);
                const foot = document.createElement('div');
                foot.className = 'd-flex align-items-center justify-content-between gap-2 mt-3';
                const actions = document.createElement('span');
                actions.className = 'd-flex align-items-center gap-2';
                if (item.link) {
                    const open = document.createElement('a');
                    open.href = item.link;
                    open.className = 'announce-open text-primary';
                    open.target = '_blank';
                    open.rel = 'noopener noreferrer';
                    open.setAttribute('aria-label', 'Open');
                    open.innerHTML = '<i class="fa-solid fa-up-right-from-square"></i>';
                    actions.append(open);
                }
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-sm btn-link text-danger announce-delete p-0';
                remove.setAttribute('aria-label', 'Remove announcement');
                remove.innerHTML = '<i class="fa-solid fa-trash"></i>';
                actions.append(remove);
                foot.append(person, actions);
                card.append(foot);
                document.getElementById('announceList').prepend(card);
                announcementForm.reset();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('announcementModal')).hide();
                toastr['success']('Posted', 'Success');
            }).catch(function () {
                toastr['error']('Could not post that', 'Error');
            });
        });
    }

    const announceList = document.getElementById('announceList');
    if (announceList) {
        announceList.addEventListener('click', function (event) {
            const button = event.target.closest('.announce-delete');
            if (!button) {
                return;
            }
            const card = button.closest('.announce-card');
            dashDelete("{{ url('/dashboard/announcements') }}/" + card.dataset.id).then(function (response) {
                if (!response.ok) {
                    throw new Error();
                }
                card.remove();
                if (!announceList.querySelector('.announce-card')) {
                    const empty = document.createElement('div');
                    empty.id = 'announceEmpty';
                    empty.className = 'text-muted text-center py-3';
                    empty.textContent = 'No announcements or ads right now.';
                    announceList.before(empty);
                }
            }).catch(function () {
                toastr['error']('Could not remove that', 'Error');
            });
        });
    }

    document.getElementById('todoForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const input = document.getElementById('todoTitle');
        const title = input.value.trim();
        if (!title) {
            return;
        }
        dashPost("{{ route('dashboard.todos.store') }}", { title: title }).then(function (data) {
            const empty = document.querySelector('.todo-empty');
            if (empty) {
                empty.remove();
            }
            const row = document.createElement('div');
            row.className = 'todo-item d-flex align-items-center gap-2 py-2 border-bottom';
            row.dataset.id = data.todo.id;
            row.innerHTML = '<input class="form-check-input mt-0 todo-check" type="checkbox" aria-label="Mark done"><span class="todo-title flex-grow-1"></span><button type="button" class="btn btn-sm btn-link text-danger todo-delete p-0" aria-label="Delete task"><i class="fa-solid fa-trash"></i></button>';
            row.querySelector('.todo-title').textContent = data.todo.title;
            document.getElementById('todoList').prepend(row);
            input.value = '';
        }).catch(function () {
            toastr['error']('Could not add that task', 'Error');
        });
    });

    document.getElementById('todoList').addEventListener('click', function (event) {
        const row = event.target.closest('.todo-item');
        if (!row) {
            return;
        }
        const id = row.dataset.id;
        if (event.target.closest('.todo-delete')) {
            dashDelete("{{ url('/dashboard/todos') }}/" + id).then(function () {
                row.remove();
                if (!document.querySelector('.todo-item')) {
                    document.getElementById('todoList').innerHTML = '<div class="text-muted small todo-empty">No tasks yet.</div>';
                }
            });
            return;
        }
    });

    document.getElementById('todoList').addEventListener('change', function (event) {
        const check = event.target.closest('.todo-check');
        if (!check) {
            return;
        }
        const row = check.closest('.todo-item');
        dashPost("{{ url('/dashboard/todos') }}/" + row.dataset.id + "/toggle").then(function (data) {
            row.classList.toggle('is-done', !!data.todo.is_done);
            check.checked = !!data.todo.is_done;
        }).catch(function () {
            check.checked = !check.checked;
        });
    });

    document.getElementById('noteColors').addEventListener('click', function (event) {
        const button = event.target.closest('.note-color');
        if (!button) {
            return;
        }
        noteColor = button.dataset.color;
        document.querySelectorAll('.note-color').forEach(function (item) {
            item.classList.toggle('active', item === button);
        });
    });

    document.getElementById('noteForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const input = document.getElementById('noteBody');
        const body = input.value.trim();
        if (!body) {
            return;
        }
        dashPost("{{ route('dashboard.notes.store') }}", { body: body, color: noteColor }).then(function (data) {
            const empty = document.querySelector('.note-empty');
            if (empty) {
                empty.remove();
            }
            const col = document.createElement('div');
            col.className = 'col-md-6 note-wrap';
            col.dataset.id = data.note.id;
            col.innerHTML = '<div class="note-card rounded p-3 h-100 d-flex flex-column"><div class="note-body flex-grow-1"></div><div class="d-flex align-items-center justify-content-between mt-3"><span class="small text-muted">Just now</span><button type="button" class="btn btn-sm btn-link text-danger note-delete p-0" aria-label="Remove note"><i class="fa-solid fa-trash"></i></button></div></div>';
            col.querySelector('.note-card').classList.add('note-' + data.note.color);
            col.querySelector('.note-body').textContent = data.note.body;
            document.getElementById('noteList').prepend(col);
            input.value = '';
        }).catch(function () {
            toastr['error']('Could not add that note', 'Error');
        });
    });

    document.getElementById('noteList').addEventListener('click', function (event) {
        const button = event.target.closest('.note-delete');
        if (!button) {
            return;
        }
        const wrap = button.closest('.note-wrap');
        dashDelete("{{ url('/dashboard/notes') }}/" + wrap.dataset.id).then(function () {
            wrap.remove();
            if (!document.querySelector('.note-wrap')) {
                document.getElementById('noteList').innerHTML = '<div class="col-12 text-muted small note-empty">No notes yet.</div>';
            }
        });
    });
</script>
@stop
