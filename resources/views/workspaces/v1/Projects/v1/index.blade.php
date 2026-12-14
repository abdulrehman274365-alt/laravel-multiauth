@extends('layouts.app')
@section('content')
<style>
    /* Uses the theme's own Bootstrap variables, so your teal primary stays the same */
    .pj-head h4 { font-weight: 700; letter-spacing: -.01em; }

    .pj-toolbar {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px;
        padding: 12px;
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
    }
    .pj-search { position: relative; flex: 1 1 280px; }
    .pj-search i {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--bs-secondary-color); pointer-events: none;
    }
    .pj-search .form-control { padding-left: 40px; }
    .pj-toolbar .form-control,
    .pj-toolbar .form-select {
        height: 42px; border-radius: 10px;
        background-color: var(--bs-tertiary-bg); border-color: transparent;
    }
    .pj-toolbar .form-control:focus,
    .pj-toolbar .form-select:focus {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 .2rem rgba(var(--bs-primary-rgb), .15);
    }
    .pj-toolbar .btn { height: 42px; border-radius: 10px; font-weight: 600; }

    .pj-grid {
        display: grid; gap: 16px;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    }
    .pj-card {
        position: relative;
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        padding: 18px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .pj-card:hover {
        border-color: rgba(var(--bs-primary-rgb), .5);
        box-shadow: 0 8px 24px rgba(var(--bs-primary-rgb), .10);
    }
    .pj-icon {
        width: 52px; height: 52px; flex: none;
        object-fit: contain; border-radius: 14px;
        background: var(--bs-tertiary-bg);
        border: 1px solid var(--bs-border-color);
    }
    .pj-name { font-weight: 700; font-size: 1.05rem; line-height: 1.25; color: var(--bs-emphasis-color); }
    .pj-name:hover { color: var(--bs-primary); }
    .pj-by { font-size: .8rem; color: var(--bs-secondary-color); }

    .pj-menu {
        width: 34px; height: 34px; padding: 0; flex: none;
        border: 0; border-radius: 10px; background: transparent;
        color: var(--bs-secondary-color);
    }
    .pj-menu:hover, .pj-menu.show { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }

    .pj-stats {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;
        margin-top: 16px;
    }
    .pj-stat {
        background: var(--bs-tertiary-bg);
        border-radius: 10px; padding: 8px 10px;
    }
    .pj-stat b { display: block; font-size: 1.1rem; line-height: 1.2; color: var(--bs-emphasis-color); }
    .pj-stat span { font-size: .72rem; color: var(--bs-secondary-color); }
    .pj-stat.is-public b { color: var(--bs-success); }

    .pj-foot {
        display: flex; align-items: center; justify-content: space-between;
        margin-top: 14px; padding-top: 12px;
        border-top: 1px dashed var(--bs-border-color);
        font-size: .8rem; color: var(--bs-secondary-color);
    }
    .pj-foot a { font-weight: 600; text-decoration: none; }

    .pj-empty {
        text-align: center; padding: 56px 16px;
        border: 1px dashed var(--bs-border-color); border-radius: 16px;
        background: var(--bs-body-bg);
    }
    .pj-empty .pj-empty-icon {
        width: 64px; height: 64px; border-radius: 18px; margin: 0 auto 14px;
        display: grid; place-items: center; font-size: 1.5rem;
        background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary);
    }
    .pj-results.is-loading { opacity: .45; pointer-events: none; transition: opacity .15s ease; }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header --}}
        <div class="pj-head d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="mb-1">Projects</h4>
                <p class="text-muted mb-0 small" id="projectTotal">
                    {{ $workspace->name }} &middot;
                    {{ $projects->total() }} {{ \Illuminate\Support\Str::plural('project', $projects->total()) }}
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <ol class="breadcrumb m-0 d-none d-md-flex">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Projects</li>
                </ol>
                <a href="{{ route('projects.create') }}" class="btn btn-primary px-3" style="border-radius:10px;font-weight:600;">
                    <i class="fa-solid fa-plus me-1"></i>Add new project
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('projects.index') }}" class="pj-toolbar mb-4">
            <div class="pj-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" id="projectSearch" class="form-control"
                    value="{{ $filters['search'] }}" placeholder="Search by project or label" aria-label="Search">
            </div>

            <select name="visibility" id="visibilityFilter" class="form-select w-auto" aria-label="Label visibility">
                <option value="" {{ $filters['visibility'] === '' ? 'selected' : '' }}>All projects</option>
                <option value="public" {{ $filters['visibility'] === 'public' ? 'selected' : '' }}>Has public labels</option>
                <option value="hidden" {{ $filters['visibility'] === 'hidden' ? 'selected' : '' }}>Has hidden labels</option>
            </select>

            <select name="sort" id="sortFilter" class="form-select w-auto" aria-label="Sort">
                <option value="newest" {{ $filters['sort'] === 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ $filters['sort'] === 'oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="name_asc" {{ $filters['sort'] === 'name_asc' ? 'selected' : '' }}>Name A–Z</option>
                <option value="name_desc" {{ $filters['sort'] === 'name_desc' ? 'selected' : '' }}>Name Z–A</option>
            </select>

            <a href="{{ route('projects.index') }}" class="btn btn-light d-inline-flex align-items-center">Reset</a>
        </form>

        {{-- Projects --}}
        <div id="projectResults">
        @if($projects->count())
            <div class="pj-grid">
                @foreach($projects as $project)
                    <div class="pj-card">
                        <div class="d-flex align-items-start gap-3">
                            <img src="{{ $project->iconUrl() }}" alt="" class="pj-icon">
                            <div class="flex-grow-1 min-w-0">
                                <a href="{{ route('projects.show', $project->id) }}" class="pj-name text-decoration-none d-block text-truncate">
                                    {{ $project->name }}
                                </a>
                                <div class="pj-by">by {{ $project->creator->name ?? 'Unknown' }}</div>
                            </div>

                            <div class="dropdown">
                                <button type="button" class="pj-menu" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false" aria-label="Project actions">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('projects.show', $project->id) }}">
                                            <i class="fa-solid fa-eye me-2"></i>View
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('projects.edit', $project->id) }}">
                                            <i class="fa-solid fa-pen me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" class="dropdown-item text-danger delete-project"
                                            data-url="{{ route('projects.delete', $project->id) }}"
                                            data-name="{{ $project->name }}">
                                            <i class="fa-solid fa-trash me-2"></i>Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="pj-stats">
                            <div class="pj-stat">
                                <b>{{ $project->labels_count }}</b>
                                <span>{{ \Illuminate\Support\Str::plural('Label', $project->labels_count) }}</span>
                            </div>
                            <div class="pj-stat is-public">
                                <b>{{ $project->public_labels_count }}</b>
                                <span>Public</span>
                            </div>
                            <div class="pj-stat">
                                <b>{{ $project->hidden_labels_count }}</b>
                                <span>Hidden</span>
                            </div>
                        </div>

                        <div class="pj-foot">
                            <span><i class="fa-regular fa-calendar me-1"></i>{{ $project->created_at?->format('d M Y') }}</span>
                            <a href="{{ route('projects.show', $project->id) }}">View project</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pj-empty">
                <div class="pj-empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                @if($filters['search'] !== '' || $filters['visibility'] !== '')
                    <h5 class="mb-1">No projects match this search</h5>
                    <p class="text-muted mb-3">Try a different keyword or clear the filters.</p>
                    <a href="{{ route('projects.index') }}" class="btn btn-light">Reset filters</a>
                @else
                    <h5 class="mb-1">No projects yet</h5>
                    <p class="text-muted mb-3">Create your first project to start adding labels.</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-1"></i>Add new project
                    </a>
                @endif
            </div>
        @endif

        @if($projects->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $projects->links('pagination::bootstrap-5') }}
            </div>
        @endif
        </div>
    </div>
</div>
<script>
    (function () {
        var form = document.querySelector('.pj-toolbar');
        var search = document.getElementById('projectSearch');
        var results = document.getElementById('projectResults');
        if (!form || !search || !results) {
            return;
        }

        var timer = null;
        var request = null;
        var requestId = 0;

        function filterUrl() {
            var params = new URLSearchParams();
            var term = search.value.trim();
            var visibility = document.getElementById('visibilityFilter').value;
            var sort = document.getElementById('sortFilter').value;
            if (term !== '') {
                params.set('search', term);
            }
            if (visibility !== '') {
                params.set('visibility', visibility);
            }
            if (sort !== '' && sort !== 'newest') {
                params.set('sort', sort);
            }
            var query = params.toString();
            return form.action + (query ? '?' + query : '');
        }

        function applyFilters() {
            var url = filterUrl();
            var id = ++requestId;
            if (request) {
                request.abort();
            }
            request = new AbortController();
            results.classList.add('is-loading');
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: request.signal
            }).then(function (response) {
                if (!response.ok) {
                    throw new Error('Filter request failed');
                }
                return response.text();
            }).then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var nextResults = doc.getElementById('projectResults');
                var nextTotal = doc.getElementById('projectTotal');
                var currentTotal = document.getElementById('projectTotal');
                if (nextResults) {
                    results.replaceWith(nextResults);
                    results = nextResults;
                }
                if (nextTotal && currentTotal) {
                    currentTotal.replaceWith(nextTotal);
                }
                history.replaceState(null, '', url);
            }).catch(function (error) {
                if (error.name === 'AbortError') {
                    return;
                }
            }).finally(function () {
                if (id !== requestId || !results) {
                    return;
                }
                results.classList.remove('is-loading');
            });
        }

        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(applyFilters, 300);
        });
        search.addEventListener('search', function () {
            clearTimeout(timer);
            applyFilters();
        });
        document.getElementById('visibilityFilter').addEventListener('change', applyFilters);
        document.getElementById('sortFilter').addEventListener('change', applyFilters);
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(timer);
            applyFilters();
        });
    })();
</script>
@include('workspaces.v1.Projects.v1.partials.delete-modal')
@endsection