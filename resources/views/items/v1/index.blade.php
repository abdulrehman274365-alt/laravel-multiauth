@extends('layouts.app')
@section('content')
<style>
    /* ---------- Page header ---------- */
    .it-page-title { font-weight: 700; letter-spacing: -.01em; }
    .it-page-sub   { color: var(--bs-secondary-color); font-size: .875rem; }
    .it-workspace  {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 2px 10px; border-radius: 999px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
        font-size: .78rem; font-weight: 600; color: var(--bs-body-color);
    }

    /* ---------- Toolbar ---------- */
    .it-toolbar {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 12px;
        padding: 10px;
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
    }
    .it-search { position: relative; flex: 1 1 260px; }
    .it-search i {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--bs-secondary-color); pointer-events: none; font-size: .9rem;
    }
    .it-search .form-control {
        padding-left: 40px; height: 42px; border-radius: 9px;
        background: var(--bs-tertiary-bg); border-color: transparent;
    }
    .it-search .form-control:focus {
        background: var(--bs-body-bg); border-color: var(--bs-primary);
        box-shadow: 0 0 0 .2rem rgba(var(--bs-primary-rgb), .15);
    }

    /* ---------- Grid ---------- */
    .it-grid {
        display: grid; gap: 18px;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
    }

    /* ---------- Card ---------- */
    .it-card {
        position: relative;
        display: flex; flex-direction: column;
        min-width: 0;                       /* lets text truncate inside grid/flex */
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .it-card:hover {
        border-color: rgba(var(--bs-primary-rgb), .5);
        box-shadow: 0 6px 20px rgba(var(--bs-body-color-rgb), .06);
    }
    .it-card-body { padding: 18px 18px 14px; display: flex; gap: 14px; align-items: flex-start; }
    .it-icon {
        flex: 0 0 44px; width: 44px; height: 44px;
        display: grid; place-items: center;
        border-radius: 11px; font-size: 1.1rem;
        background: rgba(var(--bs-primary-rgb), .1);
        color: var(--bs-primary);
    }
    .it-info { flex: 1 1 auto; min-width: 0; }   /* the fix for the overflow */
    .it-name {
        display: block; font-weight: 650; font-size: 1.02rem; line-height: 1.3;
        color: var(--bs-emphasis-color); text-decoration: none;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .it-name:hover { color: var(--bs-primary); }
    .it-name::after { content: ""; position: absolute; inset: 0; border-radius: 14px; } /* whole card clickable */
    .it-desc {
        margin-top: 4px; font-size: .84rem; line-height: 1.45;
        color: var(--bs-secondary-color);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        overflow: hidden; overflow-wrap: anywhere;
        min-height: calc(.84rem * 1.45 * 2);
    }
    .it-desc.is-empty { font-style: italic; opacity: .7; }

    .it-actions { position: relative; z-index: 2; flex: 0 0 auto; margin: -4px -6px 0 0; }
    .it-menu {
        width: 34px; height: 34px; border: 0; border-radius: 9px;
        background: transparent; color: var(--bs-secondary-color);
        display: grid; place-items: center;
    }
    .it-menu:hover, .it-menu[aria-expanded="true"] {
        background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color);
    }
    .it-actions .dropdown-menu { border-radius: 10px; min-width: 170px; padding: 6px; }
    .it-actions .dropdown-item { border-radius: 7px; font-size: .875rem; padding: 7px 10px; }

    /* ---------- Card footer ---------- */
    .it-card-foot {
        margin-top: auto;
        padding: 12px 18px;
        border-top: 1px solid var(--bs-border-color);
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .it-count { display: inline-flex; align-items: baseline; gap: 6px; font-size: .84rem; color: var(--bs-secondary-color); }
    .it-count b { font-size: 1.15rem; font-weight: 700; color: var(--bs-emphasis-color); }
    .it-status {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 999px;
        font-size: .76rem; font-weight: 600;
    }
    .it-status::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .it-status.is-active   { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .it-status.is-inactive { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }

    /* ---------- Empty state ---------- */
    .it-empty {
        text-align: center; padding: 64px 20px;
        background: var(--bs-body-bg);
        border: 1px dashed var(--bs-border-color); border-radius: 14px;
    }
    .it-empty-icon {
        width: 60px; height: 60px; margin: 0 auto 16px;
        display: grid; place-items: center; border-radius: 16px; font-size: 1.5rem;
        background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary);
    }
    .it-empty p { max-width: 380px; margin-inline: auto; }
    #itemResults.is-loading { opacity: .55; pointer-events: none; }

    @media (max-width: 575.98px) {
        .it-head-actions { width: 100%; }
        .it-head-actions .btn { flex: 1 1 0; }
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="it-page-title mb-1">Items</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Create categories first, then add items inside them.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 it-head-actions">
                <a href="{{ route('items.all') }}" class="btn btn-light border">
                    <i class="fa-solid fa-list me-1"></i>All items
                </a>
                <a href="{{ route('items.categories.all') }}" class="btn btn-light border">
                    <i class="fa-solid fa-folder-open me-1"></i>All categories
                </a>
                <a href="{{ route('items.vendors') }}" class="btn btn-light border">
                    <i class="fa-solid fa-truck-field me-1"></i>Vendors
                </a>
                <button type="button" class="btn btn-light border js-new-item">
                    <i class="fa-solid fa-plus me-1"></i>New item
                </button>
                <button type="button" class="btn btn-primary js-new-category">
                    <i class="fa-solid fa-folder-plus me-1"></i>New category
                </button>
            </div>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('items.index') }}" id="itemSearchForm" class="it-toolbar mb-4">
            <div class="it-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" id="itemSearch" value="{{ $search }}" class="form-control" placeholder="Search categories" aria-label="Search categories" autocomplete="off">
            </div>
        </form>

        <div id="itemResults">
        @if($categories->count())
            <div class="it-grid">
                @foreach($categories as $category)
                    <div class="it-card">
                        <div class="it-card-body">
                            <div class="it-icon"><i class="fa-solid fa-folder"></i></div>

                            <div class="it-info">
                                <a href="{{ route('items.categories.show', $category->id) }}"
                                   class="it-name" title="{{ $category->name }}">{{ $category->name }}</a>
                                <div class="it-desc {{ $category->description ? '' : 'is-empty' }}"
                                     @if($category->description) title="{{ $category->description }}" @endif>
                                    {{ $category->description ?: 'No description' }}
                                </div>
                            </div>

                            <div class="dropdown it-actions">
                                <button type="button" class="it-menu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Category actions">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li><a class="dropdown-item" href="{{ route('items.categories.show', $category->id) }}"><i class="fa-solid fa-eye me-2 text-muted"></i>View items</a></li>
                                    <li>
                                        <button type="button" class="dropdown-item js-edit-category"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-description="{{ $category->description }}"
                                            data-status="{{ $category->status }}">
                                            <i class="fa-solid fa-pen me-2 text-muted"></i>Edit
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" class="dropdown-item text-danger js-delete"
                                            data-url="{{ route('items.categories.delete', $category->id) }}"
                                            data-name="{{ $category->name }}"
                                            data-note="Items in this category will be removed too.">
                                            <i class="fa-solid fa-trash me-2"></i>Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="it-card-foot">
                            <div class="it-count">
                                <b>{{ $category->items_count }}</b>
                                <span>{{ $category->items_count === 1 ? 'item' : 'items' }}</span>
                            </div>
                            <span class="it-status {{ $category->status === 'active' ? 'is-active' : 'is-inactive' }}">
                                {{ ucfirst($category->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $categories->links() }}</div>
        @else
            <div class="it-empty">
                <div class="it-empty-icon"><i class="fa-solid {{ $search !== '' ? 'fa-magnifying-glass' : 'fa-folder-open' }}"></i></div>
                <h5 class="mb-1">{{ $search !== '' ? 'No categories match this search' : 'No categories yet' }}</h5>
                <p class="text-muted mb-3">
                    {{ $search !== '' ? 'Try a different name, or reset the search to see all categories.' : 'Create a category first. Items are added inside a category.' }}
                </p>
                @if($search !== '')
                    <a href="{{ route('items.index') }}" class="btn btn-light border me-1">Reset search</a>
                @endif
                <button type="button" class="btn btn-primary js-new-category">
                    <i class="fa-solid fa-folder-plus me-1"></i>New category
                </button>
            </div>
        @endif
        </div>
    </div>
</div>
<script>
    (function () {
        var form = document.getElementById('itemSearchForm');
        var search = document.getElementById('itemSearch');
        var results = document.getElementById('itemResults');
        if (!form || !search || !results) {
            return;
        }

        var timer = null;
        var request = null;
        var requestId = 0;

        function filterUrl() {
            var params = new URLSearchParams();
            var term = search.value.trim();
            if (term !== '') {
                params.set('search', term);
            }
            var query = params.toString();
            return form.action + (query ? '?' + query : '');
        }

        function applySearch() {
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
                    throw new Error('Search request failed');
                }
                return response.text();
            }).then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var nextResults = doc.getElementById('itemResults');
                if (nextResults) {
                    results.replaceWith(nextResults);
                    results = nextResults;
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
            timer = setTimeout(applySearch, 250);
        });
        search.addEventListener('search', function () {
            clearTimeout(timer);
            applySearch();
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(timer);
            applySearch();
        });
    })();
</script>
@include('items.v1.partials.category-modal')
@include('items.v1.partials.item-modal')
@include('items.v1.partials.catalog-script')
@include('items.v1.partials.delete-script')
@stop