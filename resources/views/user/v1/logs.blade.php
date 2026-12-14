@extends('layouts.app')
@section('content')
<style>
    .activity-page {
        width: 100%;
    }

    .activity-layout {
        display: block;
    }

    .activity-detail {
        display: none;
    }

    .activity-stage {
        width: 100%;
        max-width: 920px;
    }

    .activity-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .activity-kicker {
        margin: 0 0 6px;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--bs-secondary-color);
    }

    .activity-head h1 {
        margin: 0;
        font-size: 28px;
        letter-spacing: -0.04em;
        font-weight: 600;
        color: var(--bs-emphasis-color);
    }

    .activity-head p {
        margin: 6px 0 0;
        max-width: 460px;
        color: var(--bs-secondary-color);
    }

    .activity-panel {
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 20px;
        overflow: hidden;
    }

    .activity-toolbar {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) minmax(150px, 0.7fr) 148px;
        gap: 10px;
        padding: 14px;
        background: var(--bs-tertiary-bg);
        border-bottom: 1px solid var(--bs-border-color);
    }

    .activity-toolbar .form-control,
    .activity-toolbar .form-select {
        height: 40px;
        border-radius: 12px;
        border-color: var(--bs-border-color);
        background: var(--bs-secondary-bg);
    }

    .activity-search {
        position: relative;
    }

    .activity-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--bs-secondary-color);
        pointer-events: none;
    }

    .activity-search input {
        padding-left: 38px;
    }

    .activity-list {
        position: relative;
        padding: 8px 10px 8px 14px;
    }

    .activity-list::before {
        content: "";
        position: absolute;
        left: 35px;
        top: 28px;
        bottom: 28px;
        width: 1px;
        background: var(--bs-border-color);
    }

    .activity-log .log-item {
        position: relative;
        display: grid;
        grid-template-columns: 44px minmax(0, 1fr) auto;
        grid-template-areas: "icon copy time";
        align-items: start;
        gap: 12px;
        width: 100%;
        margin: 0;
        padding: 12px 10px;
        border: 0;
        border-radius: 14px;
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .activity-log .log-item:hover,
    .activity-log .log-item:focus-visible,
    .activity-log .log-item.is-active {
        background: var(--bs-tertiary-bg);
        outline: none;
    }

    .log-icon {
        grid-area: icon;
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 0 0 4px var(--bs-secondary-bg);
    }

    .log-copy {
        grid-area: copy;
        min-width: 0;
        padding-top: 1px;
    }

    .log-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .log-title {
        margin: 0;
        min-width: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--bs-emphasis-color);
    }

    .log-chip {
        flex-shrink: 0;
        border-radius: 999px;
        padding: 2px 8px;
        font-size: 11px;
        color: var(--bs-secondary-color);
        background: var(--bs-secondary-bg);
        border: 1px solid var(--bs-border-color);
    }

    .log-message {
        margin: 4px 0 0;
        color: var(--bs-secondary-color);
        font-size: 13px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .log-time {
        grid-area: time;
        flex-shrink: 0;
        padding-top: 4px;
        color: var(--bs-secondary-color);
        font-size: 12px;
        white-space: nowrap;
    }

    .activity-empty {
        position: relative;
        z-index: 1;
        padding: 56px 16px;
        text-align: center;
        color: var(--bs-secondary-color);
    }

    .activity-pager {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        border-top: 1px solid var(--bs-border-color);
    }

    .activity-pager .btn {
        min-width: 34px;
        border-radius: 10px;
    }

    .log-person {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .log-initials {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
        font-size: 16px;
    }

    .log-detail {
        background: var(--bs-tertiary-bg);
        border-radius: 10px;
        padding: 10px 12px;
        height: 100%;
    }

    .log-detail small {
        display: block;
        color: var(--bs-secondary-color);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    @media (min-width: 1200px) {
        .activity-stage {
            max-width: none;
        }

        .activity-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
            gap: 20px;
            align-items: start;
        }

        .activity-detail {
            display: block;
            position: sticky;
            top: 88px;
            min-height: 420px;
            padding: 22px;
            border-radius: 20px;
            background: var(--bs-secondary-bg);
            border: 1px solid var(--bs-border-color);
        }

        .activity-detail-empty {
            display: flex;
            min-height: 360px;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--bs-secondary-color);
        }

        .activity-detail-body[hidden] {
            display: none;
        }
    }

    @media (max-width: 900px) {
        .activity-toolbar {
            grid-template-columns: 1fr 1fr;
        }

        .activity-search {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .activity-head h1 {
            font-size: 24px;
        }

        .activity-toolbar {
            grid-template-columns: 1fr;
            padding: 12px;
        }

        .activity-panel {
            border-radius: 16px;
        }

        .activity-list {
            padding: 4px 6px;
        }

        .activity-list::before {
            left: 27px;
        }

        .activity-log .log-item {
            grid-template-columns: 40px minmax(0, 1fr);
            grid-template-areas:
                "icon copy"
                "icon time";
            gap: 8px 10px;
            padding: 12px 8px;
        }

        .log-time {
            padding-top: 0;
        }

        .activity-pager {
            justify-content: center;
        }

        .activity-pager > small {
            width: 100%;
            text-align: center;
        }
    }
</style>
<div class="page-content">
    <div class="container-fluid">
        <div class="activity-page">
        <header class="activity-head">
            <div>
                <p class="activity-kicker">{{ !empty($seesTeamActivity) ? 'All your workspaces' : (optional(session('workspace'))->name ?? 'Workspace') }}</p>
                <h1>Recent activity</h1>
                <p>{{ !empty($seesTeamActivity) ? 'Activity from every employee in the workspaces you own.' : 'A record of what you changed in this workspace.' }}</p>
            </div>
        </header>

        <div class="activity-layout">
        <div class="activity-stage">
        @if(isset($invites) && $invites->isNotEmpty())
        <div class="activity-panel mb-3">
            <div class="px-3 py-3 border-bottom">
                <div class="fw-semibold">Workspace invites</div>
                <div class="text-muted small">Accept to join that workspace, or ignore to dismiss the invite.</div>
            </div>
            @foreach($invites as $invite)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-3 py-3 {{ $loop->last ? '' : 'border-bottom' }}">
                    <div>
                        <div class="fw-semibold">{{ $invite->workspace->name ?? 'Workspace' }}</div>
                        <div class="text-muted small">
                            {{ $invite->inviter->name ?? 'A workspace owner' }} invited you to join as {{ \App\Models\WorkspaceInvite::roleLabel($invite->role) }}.
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('workspace.invites.accept', $invite) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Accept</button>
                        </form>
                        <form method="POST" action="{{ route('workspace.invites.ignore', $invite) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light">Ignore</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
        <div class="activity-panel">
            <div class="activity-toolbar">
                <div class="activity-search">
                    <i class="ri-search-line"></i>
                    <input type="search" id="activitySearch" class="form-control"
                        placeholder="Search title or description" autocomplete="off" aria-label="Search activity">
                </div>
                <select id="activityModel" class="form-select" aria-label="Activity type">
                    <option value="">All activity</option>
                    @foreach ($filters as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select id="activityPerPage" class="form-select" aria-label="Rows per page">
                    @foreach ($perPageOptions as $size)
                        <option value="{{ $size }}">{{ $size }} per page</option>
                    @endforeach
                </select>
            </div>

            <div class="activity-log activity-list" id="activityLogList"></div>
            <div class="activity-pager" id="activityLogPager"></div>
        </div>
        </div>

        <aside class="activity-detail" id="activityDetail">
            <div class="activity-detail-empty" id="activityDetailEmpty">
                <div>
                    <div class="fw-semibold mb-1">Activity details</div>
                    <div>Select an activity to read it here.</div>
                </div>
            </div>
            <div class="activity-detail-body" id="activityDetailBody" hidden>
                <div class="activity-kicker mb-2">Details</div>
                <h2 class="h5 mb-3" id="activityDetailTitle"></h2>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div id="activityDetailAvatar"></div>
                    <div>
                        <div class="fw-semibold" id="activityDetailUserName"></div>
                        <div class="text-muted small" id="activityDetailCreated"></div>
                    </div>
                </div>
                <p class="mb-3" id="activityDetailMessage"></p>
                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="log-detail">
                            <small>Model</small>
                            <span id="activityDetailModel"></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="log-detail">
                            <small>Action</small>
                            <span id="activityDetailAction"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="log-detail">
                            <small>Owner log</small>
                            <span id="activityDetailOwner"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="log-detail">
                            <small>Admin log</small>
                            <span id="activityDetailGeneral"></span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        </div>
        </div>
    </div>
</div>

<div class="modal fade" id="activityLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable mx-3 mx-sm-auto">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="activityLogModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div id="activityLogAvatar"></div>
                    <div>
                        <div class="fw-semibold" id="activityLogUserName"></div>
                        <div class="text-muted small" id="activityLogCreated"></div>
                    </div>
                </div>
                <p class="mb-3" id="activityLogMessage"></p>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <div class="log-detail">
                            <small>Model</small>
                            <span id="activityLogModel"></span>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="log-detail">
                            <small>Action</small>
                            <span id="activityLogAction"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="log-detail">
                            <small>Owner log</small>
                            <span id="activityLogOwner"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="log-detail">
                            <small>Admin log</small>
                            <span id="activityLogGeneral"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const list = document.getElementById('activityLogList');
        const pager = document.getElementById('activityLogPager');
        const search = document.getElementById('activitySearch');
        const model = document.getElementById('activityModel');
        const perPage = document.getElementById('activityPerPage');
        const endpoint = "{{ route('user.recent.activity') }}";
        const desktop = window.matchMedia('(min-width: 1200px)');
        let page = 1;
        let timer = null;
        let request = null;

        function safeColor(value, fallback) {
            return /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test(value || '') ? value : fallback;
        }

        function safeIcon(value) {
            return /^[a-z0-9 _-]+$/i.test(value || '') ? value : 'ri-information-line';
        }

        function emptyState(message) {
            list.replaceChildren();
            const empty = document.createElement('div');
            empty.className = 'activity-empty';
            empty.textContent = message;
            list.appendChild(empty);
        }

        function renderLogs(rows) {
            list.replaceChildren();
            if (!rows.length) {
                emptyState('No activity found');
                clearDetail();
                return;
            }

            rows.forEach(function (log, index) {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'log-item';

                item.addEventListener('click', function () {
                    openLog(log, item);
                });

                const iconWrap = document.createElement('div');
                iconWrap.className = 'log-icon';
                iconWrap.style.color = safeColor(log.color, '#6b7280');
                iconWrap.style.background = safeColor(log.background, '#f3f4f6');

                const icon = document.createElement('i');
                icon.className = safeIcon(log.log_icon);
                iconWrap.appendChild(icon);

                const content = document.createElement('div');
                content.className = 'log-copy';

                const meta = document.createElement('div');
                meta.className = 'log-meta';

                const title = document.createElement('h6');
                title.className = 'log-title';
                title.textContent = log.log_title || '';

                const chip = document.createElement('span');
                chip.className = 'log-chip';
                chip.textContent = [log.model || 'Activity', log.workspace].filter(Boolean).join(' · ');

                const message = document.createElement('p');
                message.className = 'log-message';
                message.textContent = log.user_log || '';

                const time = document.createElement('span');
                time.className = 'log-time';
                time.textContent = log.time || '';

                meta.append(title, chip);
                content.append(meta, message);
                item.append(iconWrap, content, time);
                list.appendChild(item);

                if (index === 0 && desktop.matches) {
                    openLog(log, item);
                }
            });
        }

        function fillAvatar(target, person) {
            target.replaceChildren();
            if (person.photo) {
                const photo = document.createElement('img');
                photo.className = 'log-person';
                photo.alt = person.name || '';
                photo.src = person.photo;
                target.appendChild(photo);
                return;
            }
            const initials = document.createElement('div');
            initials.className = 'log-person log-initials';
            initials.style.background = safeColor(person.color, '#0d6efd');
            initials.textContent = person.initials || '?';
            target.appendChild(initials);
        }

        function clearDetail() {
            document.getElementById('activityDetailEmpty').hidden = false;
            document.getElementById('activityDetailBody').hidden = true;
            list.querySelectorAll('.log-item.is-active').forEach(function (active) {
                active.classList.remove('is-active');
            });
        }

        function showDetail(log) {
            const person = log.user || {};
            fillAvatar(document.getElementById('activityDetailAvatar'), person);
            document.getElementById('activityDetailTitle').textContent = log.log_title || 'Activity';
            document.getElementById('activityDetailUserName').textContent = person.name || 'Unknown';
            document.getElementById('activityDetailCreated').textContent = [log.created_at, log.time].filter(Boolean).join(' · ');
            document.getElementById('activityDetailMessage').textContent = log.user_log || '';
            document.getElementById('activityDetailModel').textContent = log.model || '—';
            document.getElementById('activityDetailAction').textContent = readableAction(log.action) || '—';
            document.getElementById('activityDetailOwner').textContent = log.owner_log || '—';
            document.getElementById('activityDetailGeneral').textContent = log.general_log || '—';
            document.getElementById('activityDetailEmpty').hidden = true;
            document.getElementById('activityDetailBody').hidden = false;
        }

        function readableAction(value) {
            return String(value || '')
                .replace(/[_-]+/g, ' ')
                .replace(/([a-z])([A-Z])/g, '$1 $2');
        }

        function openLog(log, item) {
            list.querySelectorAll('.log-item.is-active').forEach(function (active) {
                active.classList.remove('is-active');
            });
            if (item) {
                item.classList.add('is-active');
            }

            if (desktop.matches) {
                showDetail(log);
                return;
            }

            const person = log.user || {};
            fillAvatar(document.getElementById('activityLogAvatar'), person);
            document.getElementById('activityLogModalTitle').textContent = log.log_title || 'Activity';
            document.getElementById('activityLogUserName').textContent = person.name || 'Unknown';
            document.getElementById('activityLogCreated').textContent = [log.created_at, log.time].filter(Boolean).join(' · ');
            document.getElementById('activityLogMessage').textContent = log.user_log || '';
            document.getElementById('activityLogModel').textContent = log.model || '—';
            document.getElementById('activityLogAction').textContent = readableAction(log.action) || '—';
            document.getElementById('activityLogOwner').textContent = log.owner_log || '—';
            document.getElementById('activityLogGeneral').textContent = log.general_log || '—';

            bootstrap.Modal.getOrCreateInstance(document.getElementById('activityLogModal')).show();
        }

        function pageList(current, last) {
            const pages = [1, last, current - 2, current - 1, current, current + 1, current + 2]
                .filter(function (number, index, all) {
                    return number >= 1 && number <= last && all.indexOf(number) === index;
                })
                .sort(function (a, b) {
                    return a - b;
                });
            return pages;
        }

        function renderPager(meta) {
            pager.replaceChildren();
            const summary = document.createElement('small');
            summary.className = 'text-muted';
            summary.textContent = meta.total
                ? 'Showing ' + meta.from + ' to ' + meta.to + ' of ' + meta.total
                : 'Showing 0 of 0';

            const nav = document.createElement('div');
            nav.className = 'd-flex flex-wrap gap-1';

            function addButton(label, target, disabled, active) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn btn-sm ' + (active ? 'btn-primary' : 'btn-light');
                button.textContent = label;
                button.disabled = disabled;
                if (!disabled && !active) {
                    button.addEventListener('click', function () {
                        page = target;
                        load();
                    });
                }
                nav.appendChild(button);
            }

            if (meta.last_page > 1) {
                addButton('Prev', meta.current_page - 1, meta.current_page === 1, false);
                let previous = 0;
                pageList(meta.current_page, meta.last_page).forEach(function (number) {
                    if (previous && number - previous > 1) {
                        const gap = document.createElement('span');
                        gap.className = 'px-1 text-muted align-self-center';
                        gap.textContent = '…';
                        nav.appendChild(gap);
                    }
                    addButton(String(number), number, false, number === meta.current_page);
                    previous = number;
                });
                addButton('Next', meta.current_page + 1, meta.current_page === meta.last_page, false);
            }

            pager.append(summary, nav);
        }

        function load() {
            if (request) {
                request.abort();
            }
            request = new AbortController();
            const params = new URLSearchParams({
                search: search.value.trim(),
                model: model.value,
                per_page: perPage.value,
                page: String(page),
            });

            fetch(endpoint + '?' + params.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                signal: request.signal,
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Could not load activity');
                    }
                    return response.json();
                })
                .then(function (payload) {
                    renderLogs(payload.data || []);
                    renderPager(payload);
                })
                .catch(function (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }
                    emptyState('Activity could not be loaded.');
                });
        }

        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                page = 1;
                load();
            }, 300);
        });

        model.addEventListener('change', function () {
            page = 1;
            load();
        });

        perPage.addEventListener('change', function () {
            page = 1;
            load();
        });

        load();
    });
</script>
@stop
