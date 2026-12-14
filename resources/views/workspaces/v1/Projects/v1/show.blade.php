@extends('layouts.app')
@section('content')
<style>
    /* Uses the theme's Bootstrap variables, so the teal primary stays the same */
    .pd-head h4 { font-weight: 700; letter-spacing: -.01em; }

    .pd-hero {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        overflow: hidden;
    }
    .pd-hero-band { height: 72px; }
    .pd-hero-body {
        padding: 0 22px 22px;
        margin-top: -36px;
        display: flex; flex-wrap: wrap; align-items: flex-end;
        justify-content: space-between; gap: 16px;
    }
    .pd-icon {
        width: 84px; height: 84px; flex: none;
        object-fit: contain; border-radius: 18px;
        background: var(--bs-body-bg);
        border: 4px solid var(--bs-body-bg);
        box-shadow: 0 0 0 1px var(--bs-border-color);
    }
    .pd-title { font-weight: 700; font-size: 1.4rem; line-height: 1.2; margin: 0; }
    .pd-meta { color: var(--bs-secondary-color); font-size: .85rem; margin-top: 4px; }
    .pd-meta i { opacity: .7; }
    .pd-actions .btn { border-radius: 10px; font-weight: 600; height: 40px; }

    .pd-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .pd-chip {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 10px; border-radius: 999px; font-size: .8rem;
        background: var(--bs-tertiary-bg); color: var(--bs-secondary-color);
    }
    .pd-chip b { color: var(--bs-emphasis-color); }

    /* ---------- Labels list ---------- */
    .pd-list-card {
        margin-top: 18px;
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        overflow: hidden;
    }
    .pd-list-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid var(--bs-border-color);
    }
    .pd-list-head h5 { margin: 0; font-size: 1rem; font-weight: 700; }
    .pd-list-head span { font-size: .8rem; color: var(--bs-secondary-color); }
    .pd-acc-toggle {
        display: inline-flex; padding: 3px; gap: 2px; border-radius: 10px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
    }
    .pd-acc-toggle button {
        border: 0; background: transparent; border-radius: 8px;
        padding: 4px 10px; font-size: .75rem; font-weight: 700;
        color: var(--bs-secondary-color);
    }
    .pd-acc-toggle button:hover { color: var(--bs-emphasis-color); }
    .pd-acc-toggle button.is-active { background: var(--bs-body-bg); color: var(--bs-emphasis-color); }

    .pd-label {
        display: grid;
        grid-template-columns: minmax(150px, 220px) 1fr auto;
        align-items: center;
        gap: 16px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--bs-border-color);
        transition: background-color .12s ease;
    }
    .pd-label:last-child { border-bottom: 0; }
    .pd-label:hover { background: var(--bs-tertiary-bg); }

    .pd-label-key { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .pd-dot {
        width: 9px; height: 9px; flex: none; border-radius: 50%;
        background: var(--bs-success);
        box-shadow: 0 0 0 4px rgba(var(--bs-success-rgb), .15);
    }
    .pd-label.is-hidden .pd-dot {
        background: var(--bs-secondary-color);
        box-shadow: 0 0 0 4px rgba(var(--bs-secondary-rgb), .15);
    }
    .pd-label-name {
        font-weight: 600; font-size: .95rem; margin: 0;
        color: var(--bs-emphasis-color);
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }

    .pd-content {
        min-width: 0; word-break: break-word;
        font-size: .92rem; color: var(--bs-body-color);
    }
    .pd-content p:last-child { margin-bottom: 0; }
    .pd-content ul, .pd-content ol { margin-bottom: 0; padding-left: 1.25rem; }
    .pd-dots {
        letter-spacing: .22em; font-size: 1.05rem; line-height: 1.5;
        color: var(--bs-secondary-color);
    }

    .pd-label-tools { display: inline-flex; align-items: center; gap: 6px; flex: none; }
    .pd-eye {
        width: 34px; height: 34px; flex: none;
        border-radius: 10px;
        border: 1px solid var(--bs-border-color);
        background: var(--bs-body-bg);
        color: var(--bs-secondary-color);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .pd-eye:hover { color: var(--bs-primary); border-color: rgba(var(--bs-primary-rgb), .5); background: var(--bs-body-bg); }
    .pd-eye[data-loading="1"] { opacity: .55; pointer-events: none; }

    @media (max-width: 767.98px) {
        .pd-label { grid-template-columns: 1fr auto; gap: 8px 12px; }
        .pd-content { grid-column: 1 / -1; grid-row: 2; }
        .pd-label.is-child .pd-content { grid-column: 1; grid-row: auto; }
    }

    .pd-accordion { --bs-accordion-bg: var(--bs-body-bg); --bs-accordion-border-color: var(--bs-border-color); --bs-accordion-btn-focus-box-shadow: none; }
    .pd-accordion .accordion-item { background: var(--bs-body-bg); border: 0; border-bottom: 1px solid var(--bs-border-color); }
    .pd-accordion .accordion-item:last-child { border-bottom: 0; }
    .pd-accordion .accordion-button {
        background: var(--bs-body-bg); color: var(--bs-emphasis-color);
        font-weight: 700; gap: 10px; box-shadow: none; padding: 16px 20px;
    }
    .pd-accordion .accordion-button:not(.collapsed) { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }
    .pd-accordion .accordion-button::after { display: none; }
    .pd-acc-name { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pd-acc-count {
        margin-left: auto; font-size: .75rem; font-weight: 600;
        color: var(--bs-secondary-color); background: var(--bs-tertiary-bg);
        border-radius: 999px; padding: 2px 8px;
    }
    .pd-accordion .accordion-button:not(.collapsed) .pd-acc-count { background: var(--bs-body-bg); }
    .pd-acc-chevron { color: var(--bs-secondary-color); font-size: .8rem; transition: transform .2s ease; }
    .pd-accordion .accordion-button:not(.collapsed) .pd-acc-chevron { transform: rotate(180deg); }
    .pd-accordion .accordion-body { padding: 0; }
    .pd-label.is-child { grid-template-columns: 1fr auto; background: transparent; }
    .pd-label.is-child:last-child { border-bottom: 0; }
    .pd-child-empty { padding: 4px 20px 16px; color: var(--bs-secondary-color); font-size: .85rem; }

    .pd-empty {
        text-align: center; padding: 48px 16px;
        background: var(--bs-body-bg);
    }
    .pd-empty-icon {
        width: 60px; height: 60px; border-radius: 16px; margin: 0 auto 12px;
        display: grid; place-items: center; font-size: 1.4rem;
        background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary);
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header --}}
        <div class="pd-head d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h4 class="mb-0">Project details</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </div>

        @php
            $labels = $project->labels;
            $parents = $labels->filter(fn ($label) => $label->parent_id === null)->sortBy('sort_order')->values();
            $children = $labels->filter(fn ($label) => $label->parent_id !== null);
            $publicCount = $children->filter(fn ($label) => $label->isPublic())->count();
            $hiddenCount = $children->count() - $publicCount;
        @endphp

        {{-- Project hero --}}
        <div class="pd-hero">
            <div class="pd-hero-band"></div>
            <div class="pd-hero-body">
                <div class="d-flex align-items-end gap-3 flex-wrap">
                    <img src="{{ $project->iconUrl() }}" alt="" class="pd-icon">
                    <div class="pb-1">
                        <h4 class="pd-title">{{ $project->name }}</h4>
                        <div class="pd-meta">
                            <i class="fa-regular fa-user me-1"></i>Added by {{ $project->creator->name ?? 'Unknown' }}
                            <span class="mx-1">&middot;</span>
                            <i class="fa-regular fa-calendar me-1"></i>{{ $project->created_at?->format('d M Y') }}
                        </div>
                        <div class="pd-chips">
                            <span class="pd-chip"><b>{{ $parents->count() }}</b> {{ \Illuminate\Support\Str::plural('label', $parents->count()) }}</span>
                            <span class="pd-chip"><i class="fa-solid fa-circle text-success" style="font-size:.5rem"></i><b id="pdPublicCount">{{ $publicCount }}</b> public</span>
                            <span class="pd-chip"><i class="fa-solid fa-circle" style="font-size:.5rem"></i><b id="pdHiddenCount">{{ $hiddenCount }}</b> hidden</span>
                        </div>
                    </div>
                </div>

                <div class="pd-actions d-flex gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-light">
                        <i class="fa-solid fa-arrow-left me-1"></i>Back
                    </a>
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary">
                        <i class="fa-solid fa-pen me-1"></i>Edit
                    </a>
                    <button type="button" class="btn btn-outline-danger delete-project"
                        data-url="{{ route('projects.delete', $project->id) }}"
                        data-name="{{ $project->name }}">
                        <i class="fa-solid fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>

        {{-- Labels (list) --}}
        <div class="pd-list-card">
            <div class="pd-list-head">
                <div class="d-flex align-items-center gap-2">
                    @if($parents->count())
                        <div class="pd-acc-toggle" role="group" aria-label="Open or close every label">
                            <button type="button" id="openAllLabels">Open all</button>
                            <button type="button" id="closeAllLabels">Close all</button>
                        </div>
                    @endif
                </div>
            </div>
            @if($parents->count())
                <div class="accordion pd-accordion" id="projectLabelAccordion">
                    @foreach($parents as $parent)
                        @php
                            $childLabels = $children->filter(fn ($child) => (int) $child->parent_id === (int) $parent->id)->sortBy('sort_order')->values();
                            $panelId = 'parent-label-' . $parent->id;
                        @endphp
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#{{ $panelId }}"
                                    aria-expanded="false" aria-controls="{{ $panelId }}">
                                    <span class="pd-dot"></span>
                                    <span class="pd-acc-name" title="{{ $parent->label }}">{{ $parent->label }}</span>
                                    <span class="pd-acc-count">{{ $childLabels->count() }}</span>
                                    <i class="fa-solid fa-chevron-down pd-acc-chevron"></i>
                                </button>
                            </h2>
                            <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    @forelse($childLabels as $label)
                                        <div class="pd-label is-child {{ $label->isPublic() ? '' : 'is-hidden' }}">
                                            <div class="pd-content">
                                                <div class="pd-actual {{ $label->isPublic() ? '' : 'd-none' }}">{{ $label->data }}</div>
                                                <div class="pd-mask pd-dots {{ $label->isPublic() ? 'd-none' : '' }}" aria-hidden="true">••••••••••••</div>
                                            </div>
                                            <div class="pd-label-tools">
                                                <button type="button" class="pd-eye pd-copy {{ $label->isPublic() ? '' : 'd-none' }}" aria-label="Copy this label">
                                                    <i class="fa-regular fa-copy"></i>
                                                </button>
                                                <button type="button" class="pd-eye"
                                                    data-url="{{ route('projects.labels.visibility', [$project->id, $label->id]) }}"
                                                    data-visibility="{{ $label->isPublic() ? 'public' : 'hidden' }}"
                                                    aria-label="{{ $label->isPublic() ? 'Hide this label' : 'Show this label' }}">
                                                    <i class="fa-solid {{ $label->isPublic() ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="pd-child-empty">No labels inside this one.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pd-empty">
                    <div class="pd-empty-icon"><i class="fa-solid fa-tags"></i></div>
                    <h5 class="mb-1">No labels yet</h5>
                    <p class="text-muted mb-3">Add labels to store details like IPs, emails, or credentials.</p>
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-1"></i>Add labels
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@include('workspaces.v1.Projects.v1.partials.delete-modal')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var accordion = document.getElementById('projectLabelAccordion');
        var openAll = document.getElementById('openAllLabels');
        var closeAll = document.getElementById('closeAllLabels');

        if (accordion && openAll && closeAll) {
            function panels() {
                return accordion.querySelectorAll('.accordion-collapse');
            }

            function syncAccordionToggle() {
                var all = panels();
                var openCount = accordion.querySelectorAll('.accordion-collapse.show').length;
                openAll.classList.toggle('is-active', all.length > 0 && openCount === all.length);
                closeAll.classList.toggle('is-active', openCount === 0);
            }

            function setAllAccordions(open) {
                panels().forEach(function (panel) {
                    bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false })[open ? 'show' : 'hide']();
                });
            }

            openAll.addEventListener('click', function () { setAllAccordions(true); });
            closeAll.addEventListener('click', function () { setAllAccordions(false); });
            accordion.addEventListener('shown.bs.collapse', syncAccordionToggle);
            accordion.addEventListener('hidden.bs.collapse', syncAccordionToggle);
            syncAccordionToggle();
        }

        function applyVisibility(button, visibility) {
            var card = button.closest('.pd-label');
            var icon = button.querySelector('i');
            var isPublic = visibility === 'public';

            button.dataset.visibility = visibility;
            card.classList.toggle('is-hidden', !isPublic);
            card.querySelector('.pd-actual').classList.toggle('d-none', !isPublic);
            card.querySelector('.pd-mask').classList.toggle('d-none', isPublic);
            card.querySelector('.pd-copy').classList.toggle('d-none', !isPublic);
            icon.classList.toggle('fa-eye', !isPublic);
            icon.classList.toggle('fa-eye-slash', isPublic);
            button.setAttribute('aria-label', isPublic ? 'Hide this label' : 'Show this label');
        }

        document.querySelectorAll('.pd-copy').forEach(function (button) {
            button.addEventListener('click', function () {
                var text = button.closest('.pd-label').querySelector('.pd-actual').innerText.replace(/\u00a0/g, ' ').trim();
                var done = function () {
                    if (window.toastr) {
                        toastr.success('Copied.', 'Label');
                    }
                };
                var failed = function () {
                    if (window.toastr) {
                        toastr.error('Could not copy this label.');
                    }
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(done).catch(failed);
                    return;
                }

                var area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.left = '-9999px';
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy') ? done() : failed();
                } catch (error) {
                    failed();
                }
                document.body.removeChild(area);
            });
        });

        document.querySelectorAll('.pd-eye[data-url]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (button.dataset.loading === '1') {
                    return;
                }

                var next = button.dataset.visibility === 'public' ? 'hidden' : 'public';
                button.dataset.loading = '1';

                fetch(button.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ visibility: next })
                }).then(function (response) {
                    if (!response.ok) {
                        throw new Error('Could not update this label.');
                    }
                    return response.json();
                }).then(function (data) {
                    applyVisibility(button, data.visibility);
                    document.getElementById('pdPublicCount').textContent = data.public_count;
                    document.getElementById('pdHiddenCount').textContent = data.hidden_count;
                    if (window.toastr) {
                        toastr.success(data.message, 'Label updated');
                    }
                }).catch(function () {
                    if (window.toastr) {
                        toastr.error('Could not update this label.');
                    }
                }).finally(function () {
                    button.dataset.loading = '0';
                });
            });
        });
    });
</script>
@endsection