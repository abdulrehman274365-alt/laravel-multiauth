@php
    $labelSeed = old('labels');
    if (!is_array($labelSeed)) {
        $labelSeed = [];
        if (!empty($project)) {
            $allLabels = $project->labels;
            $labelSeed = $allLabels->filter(function ($label) {
                return $label->parent_id === null;
            })->sortBy('sort_order')->values()->map(function ($parent) use ($allLabels) {
                return [
                    'id' => $parent->id,
                    'label' => $parent->label,
                    'children' => $allLabels->filter(function ($child) use ($parent) {
                        return (int) $child->parent_id === (int) $parent->id;
                    })->sortBy('sort_order')->values()->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'data' => $child->data,
                            'visibility' => $child->visibility,
                        ];
                    })->all(),
                ];
            })->all();
        }
    } else {
        $labelSeed = array_values(array_map(function ($row) {
            $children = array_values($row['children'] ?? []);

            return [
                'id' => $row['id'] ?? '',
                'label' => $row['label'] ?? '',
                'children' => array_map(function ($child) {
                    $visibility = $child['visibility'] ?? 'public';

                    return [
                        'id' => $child['id'] ?? '',
                        'data' => \App\Models\ProjectLabel::plainText($child['data'] ?? ''),
                        'visibility' => in_array($visibility, ['public', 'hidden'], true) ? $visibility : 'public',
                    ];
                }, $children),
            ];
        }, $labelSeed));
    }

    $hasIcon = !empty($project) && !empty($project->icon);
@endphp

<style>
    .pf-head h4 { font-weight: 700; letter-spacing: -.01em; }

    .pf-card {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        margin-bottom: 18px;
    }
    .pf-card-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 16px 22px; border-bottom: 1px solid var(--bs-border-color);
    }
    .pf-card-head h5 { margin: 0; font-size: 1rem; font-weight: 700; }
    .pf-card-head p { margin: 2px 0 0; font-size: .8rem; color: var(--bs-secondary-color); }
    .pf-card-body { padding: 22px; }

    .pf-card .form-label { font-weight: 600; font-size: .85rem; margin-bottom: 6px; }
    .pf-card .form-control,
    .pf-card .form-select {
        border-radius: 10px; min-height: 42px;
        background-color: var(--bs-tertiary-bg); border-color: transparent;
    }
    .pf-card .form-control:focus,
    .pf-card .form-select:focus {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 .2rem rgba(var(--bs-primary-rgb), .15);
    }

    .pf-upload {
        display: block; text-align: center; cursor: pointer;
        border: 2px dashed var(--bs-border-color); border-radius: 14px;
        padding: 22px 14px; transition: border-color .15s ease, background-color .15s ease;
    }
    .pf-upload:hover, .pf-upload.is-drag {
        border-color: var(--bs-primary); background: rgba(var(--bs-primary-rgb), .05);
    }
    .pf-upload img {
        width: 88px; height: 88px; object-fit: contain; border-radius: 20px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
        margin-bottom: 12px;
    }
    .pf-upload-placeholder {
        width: 88px; height: 88px; border-radius: 20px; margin: 0 auto 12px;
        display: grid; place-items: center; font-size: 1.6rem;
        background: var(--bs-tertiary-bg); color: var(--bs-secondary-color);
        border: 1px solid var(--bs-border-color);
    }
    .pf-upload strong { display: block; font-size: .9rem; color: var(--bs-emphasis-color); }
    .pf-upload span { font-size: .78rem; color: var(--bs-secondary-color); }
    .pf-upload input { display: none; }

    .pf-label {
        border: 1px solid var(--bs-border-color);
        border-left: 4px solid var(--bs-success);
        border-radius: 14px; padding: 16px; margin-bottom: 14px;
        background: var(--bs-body-bg);
    }
    .pf-label-top {
        display: flex; align-items: center; justify-content: space-between;
        gap: 10px; margin-bottom: 12px;
    }
    .pf-label-index {
        font-size: .75rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
        color: var(--bs-secondary-color);
    }
    .pf-remove {
        width: 34px; height: 34px; flex: none; border-radius: 10px;
        border: 1px solid var(--bs-border-color);
        background: var(--bs-body-bg); color: var(--bs-secondary-color);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .pf-remove:hover { color: var(--bs-danger); border-color: var(--bs-danger); }

    .pf-child {
        display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
        border: 1px solid var(--bs-border-color);
        border-left: 4px solid var(--bs-success);
        border-radius: 12px; padding: 10px; margin-bottom: 10px;
        background: var(--bs-body-bg);
    }
    .pf-child.is-hidden { border-left-color: var(--bs-secondary-color); }
    .pf-child.is-dragging { opacity: .45; }
    .pf-child .form-control { flex: 1 1 180px; }
    .pf-drag {
        width: 28px; height: 34px; flex: none; border: 0; padding: 0;
        border-radius: 8px; background: transparent; color: var(--bs-secondary-color);
        display: inline-flex; align-items: center; justify-content: center;
        cursor: grab; touch-action: none; user-select: none;
    }
    .pf-drag i { pointer-events: none; }
    .pf-drag:active { cursor: grabbing; }
    .child-list.is-sorting { outline: 1px dashed var(--bs-border-color); outline-offset: 4px; border-radius: 12px; }

    .pf-seg {
        display: inline-flex; padding: 3px; border-radius: 10px;
        background: var(--bs-tertiary-bg); flex: none;
    }
    .pf-seg input { display: none; }
    .pf-seg label {
        margin: 0; padding: 6px 14px; border-radius: 8px; cursor: pointer;
        font-size: .82rem; font-weight: 600; color: var(--bs-secondary-color);
    }
    .pf-seg input:checked + label {
        background: var(--bs-body-bg); color: var(--bs-emphasis-color);
        box-shadow: 0 1px 3px rgba(0,0,0,.12);
    }

    .pf-actions-row { display: flex; flex-wrap: wrap; gap: 8px; }
    .pf-add {
        flex: 1 1 200px; padding: 12px; border-radius: 14px; font-weight: 600;
        border: 2px dashed var(--bs-border-color); background: transparent;
        color: var(--bs-secondary-color); transition: all .15s ease;
    }
    .pf-add:hover:not(:disabled) {
        border-color: var(--bs-primary); color: var(--bs-primary);
        background: rgba(var(--bs-primary-rgb), .05);
    }
    .pf-add:disabled { opacity: .45; cursor: not-allowed; }
    .parent-button-name {
        display: inline-block; max-width: 160px; overflow: hidden;
        text-overflow: ellipsis; vertical-align: bottom;
    }

    .pf-sticky { position: sticky; top: 90px; }
    .pf-save .btn { height: 44px; border-radius: 10px; font-weight: 600; }
    .pf-tip { font-size: .78rem; color: var(--bs-secondary-color); }
</style>

<div class="page-content">
    <div class="container-fluid">
        <div class="pf-head d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h4 class="mb-1">{{ $pageTitle }}</h4>
                <p class="text-muted small mb-0">{{ $pageSubtitle }}</p>
            </div>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
                <li class="breadcrumb-item active">{{ $breadcrumb }}</li>
            </ol>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3">
                <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Please fix the following:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="projectForm">
            @csrf

            <div class="row g-4">
                <div class="col-xl-8">
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h5>Project details</h5>
                                <p>Basic information shown across the workspace.</p>
                            </div>
                        </div>
                        <div class="pf-card-body">
                            <label for="projectName" class="form-label">Project name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="projectName" maxlength="255"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $project->name ?? '') }}" placeholder="e.g. Mieunacom" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h5>Labels</h5>
                                <p>A parent name is always visible. Drag the handle to reorder labels inside it. Each one can be public or hidden.</p>
                            </div>
                            <span class="badge bg-primary-subtle text-primary" id="labelCount">0</span>
                        </div>
                        <div class="pf-card-body">
                            <div id="labelFormError" class="alert alert-danger d-none"></div>
                            <div id="labelSets"></div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="pf-sticky">
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <div>
                                    <h5>Project icon @if($requireIcon)<span class="text-danger">*</span>@endif</h5>
                                </div>
                            </div>
                            <div class="pf-card-body">
                                <label class="pf-upload" id="iconDrop">
                                    <img src="{{ $hasIcon ? $project->iconUrl() : '' }}" alt="" id="iconPreview" class="{{ $hasIcon ? '' : 'd-none' }}">
                                    <div class="pf-upload-placeholder {{ $hasIcon ? 'd-none' : '' }}" id="iconPlaceholder">
                                        <i class="fa-regular fa-image"></i>
                                    </div>
                                    <strong>{{ $hasIcon ? 'Click or drop to replace' : 'Click or drop an icon' }}</strong>
                                    <span>PNG, JPG, WEBP, GIF or SVG · max 512×512 and 512 KB</span>
                                    <input type="file" name="icon" id="iconInput" accept="image/png,image/jpeg,image/webp,image/gif,image/svg+xml" {{ $requireIcon ? 'required' : '' }}>
                                </label>
                                @unless($requireIcon)
                                    <div class="pf-tip text-center mt-2">Leave this empty to keep the current icon.</div>
                                @endunless
                                @error('icon')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="pf-card">
                            <div class="pf-card-body pf-save d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-check me-1"></i>{{ $submitLabel }}
                                </button>
                                <a href="{{ $cancelUrl }}" class="btn btn-light">Cancel</a>
                                <div class="pf-tip text-center mt-1">Changes apply to everyone in this workspace.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="application/json" id="projectLabelSeed">{!! json_encode($labelSeed, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
<script>
    (function () {
        var seed = [];
        try {
            seed = JSON.parse(document.getElementById('projectLabelSeed').textContent || '[]');
        } catch (error) {
            seed = [];
        }

        var container = document.getElementById('labelSets');
        var errorBox = document.getElementById('labelFormError');
        var form = document.getElementById('projectForm');
        var count = document.getElementById('labelCount');
        var parentIndex = 0;
        var radioUid = 0;
        var confirmRemoves = {{ !empty($project) ? 'true' : 'false' }};

        function askRemove(message) {
            if (!confirmRemoves) {
                return Promise.resolve(true);
            }
            if (window.Swal) {
                return Swal.fire({
                    title: 'Remove label',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#dc3545'
                }).then(function (result) {
                    return !!result.isConfirmed;
                });
            }
            return Promise.resolve(window.confirm(message));
        }

        function inputsAreFilled() {
            var parents = container.querySelectorAll('.pf-label');
            if (!parents.length) {
                return false;
            }
            var ready = true;
            parents.forEach(function (parent) {
                if (parent.querySelector('.parent-name').value.trim() === '') {
                    ready = false;
                }
                parent.querySelectorAll('.child-data').forEach(function (input) {
                    if (input.value.trim() === '') {
                        ready = false;
                    }
                });
            });
            return ready;
        }

        function refreshButtons() {
            var ready = inputsAreFilled();
            container.querySelectorAll('.pf-label').forEach(function (parent, index) {
                parent.querySelector('.pf-label-index').textContent = 'Label ' + (index + 1);
                parent.querySelector('.parent-button-name').textContent = parent.querySelector('.parent-name').value.trim();
            });
            container.querySelectorAll('.add-parent, .add-child').forEach(function (button) {
                button.disabled = !ready;
            });
            count.textContent = container.querySelectorAll('.pf-label').length;
        }

        function applyVisibility(row) {
            var selected = row.querySelector('input[type="radio"]:checked');
            var hidden = !!(selected && selected.value === 'hidden');
            var field = row.querySelector('.child-data');
            var value = field.value;
            row.classList.toggle('is-hidden', hidden);
            field.type = hidden ? 'password' : 'text';
            if (field.value !== value) {
                field.value = value;
            }
        }

        function bindVisibility(row) {
            applyVisibility(row);
            row.querySelectorAll('input[type="radio"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    applyVisibility(row);
                });
            });
        }

        function reindexChildren(parent) {
            if (!parent) {
                return;
            }
            var parentKey = parent.dataset.index;
            var rows = parent.querySelectorAll('.pf-child');
            var visibilities = [];
            rows.forEach(function (row, index) {
                var selected = row.querySelector('input[type="radio"]:checked');
                visibilities[index] = selected && selected.value === 'hidden' ? 'hidden' : 'public';
            });
            rows.forEach(function (row, index) {
                row.querySelectorAll('input[type="radio"]').forEach(function (radio) {
                    radio.name = 'reorder_vis_' + parentKey + '_' + index + '_' + radio.value;
                });
            });
            rows.forEach(function (row, index) {
                var visibility = visibilities[index] === 'hidden' ? 'hidden' : 'public';
                row.querySelector('.child-id').name = 'labels[' + parentKey + '][children][' + index + '][id]';
                row.querySelector('.child-data').name = 'labels[' + parentKey + '][children][' + index + '][data]';
                row.querySelectorAll('input[type="radio"]').forEach(function (radio) {
                    radio.name = 'labels[' + parentKey + '][children][' + index + '][visibility]';
                    radio.checked = radio.value === visibility;
                });
                applyVisibility(row);
            });
            parent.dataset.childIndex = String(rows.length);
        }

        function rowBeforePointer(list, y) {
            var rows = list.querySelectorAll('.pf-child:not(.is-dragging)');
            for (var i = 0; i < rows.length; i++) {
                var box = rows[i].getBoundingClientRect();
                if (y < box.top + box.height / 2) {
                    return rows[i];
                }
            }
            return null;
        }

        function addChild(parent, data, focus) {
            data = data || {};
            var parentKey = parent.dataset.index;
            var childKey = Number(parent.dataset.childIndex || 0);
            parent.dataset.childIndex = String(childKey + 1);
            var group = 'vis_' + (++radioUid);
            var visibility = data.visibility === 'hidden' ? 'hidden' : 'public';
            var row = document.createElement('div');
            row.className = 'pf-child' + (visibility === 'hidden' ? ' is-hidden' : '');
            row.innerHTML =
                '<span class="pf-drag" role="button" tabindex="0" aria-label="Drag to reorder" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>' +
                '<input type="hidden" class="child-id" name="labels[' + parentKey + '][children][' + childKey + '][id]">' +
                '<input type="text" class="form-control child-data" maxlength="5000" placeholder="Label value" name="labels[' + parentKey + '][children][' + childKey + '][data]">' +
                '<div class="pf-seg">' +
                    '<input type="radio" name="labels[' + parentKey + '][children][' + childKey + '][visibility]" id="' + group + '_public" value="public">' +
                    '<label for="' + group + '_public">Public</label>' +
                    '<input type="radio" name="labels[' + parentKey + '][children][' + childKey + '][visibility]" id="' + group + '_hidden" value="hidden">' +
                    '<label for="' + group + '_hidden">Hidden</label>' +
                '</div>' +
                '<button type="button" class="pf-remove remove-child" aria-label="Remove label"><i class="fa-solid fa-trash"></i></button>';

            parent.querySelector('.child-list').appendChild(row);
            row.querySelector('.child-id').value = data.id || '';
            row.querySelector('.child-data').value = data.data || '';
            row.querySelector('input[value="' + visibility + '"]').checked = true;
            bindVisibility(row);
            reindexChildren(parent);
            refreshButtons();
            if (focus) {
                row.querySelector('.child-data').focus();
            }
        }

        function addParent(data, focus) {
            data = data || {};
            var index = parentIndex++;
            var set = document.createElement('div');
            set.className = 'pf-label';
            set.dataset.index = String(index);
            set.innerHTML =
                '<div class="pf-label-top">' +
                    '<span class="pf-label-index">Label</span>' +
                    '<button type="button" class="pf-remove remove-parent" aria-label="Remove parent label"><i class="fa-solid fa-trash"></i></button>' +
                '</div>' +
                '<div class="mb-3">' +
                    '<label class="form-label">Parent label <span class="text-danger">*</span></label>' +
                    '<input type="hidden" class="parent-id" name="labels[' + index + '][id]">' +
                    '<input type="text" class="form-control parent-name" maxlength="255" placeholder="e.g. Official Mail" name="labels[' + index + '][label]">' +
                    '<div class="pf-tip mt-1">Always visible.</div>' +
                '</div>' +
                '<div class="child-list"></div>' +
                '<div class="pf-actions-row">' +
                    '<button type="button" class="pf-add add-parent" disabled><i class="fa-solid fa-plus me-1"></i>Add another label</button>' +
                    '<button type="button" class="pf-add add-child" disabled>Add label in <strong class="parent-button-name"></strong></button>' +
                '</div>';

            container.appendChild(set);
            set.querySelector('.parent-id').value = data.id || '';
            set.querySelector('.parent-name').value = data.label || '';
            (data.children || []).forEach(function (child) {
                addChild(set, child, false);
            });
            refreshButtons();
            if (focus) {
                set.scrollIntoView({ behavior: 'smooth', block: 'center' });
                set.querySelector('.parent-name').focus();
            }
        }

        container.addEventListener('input', function (event) {
            if (event.target.classList.contains('parent-name') || event.target.classList.contains('child-data')) {
                refreshButtons();
            }
        });

        container.addEventListener('click', function (event) {
            if (event.target.closest('.add-parent')) {
                if (!inputsAreFilled()) {
                    return;
                }
                addParent({}, true);
                return;
            }
            if (event.target.closest('.add-child')) {
                if (!inputsAreFilled()) {
                    return;
                }
                addChild(event.target.closest('.pf-label'), { visibility: 'public' }, true);
                return;
            }
            var removeChild = event.target.closest('.remove-child');
            if (removeChild) {
                var childRow = removeChild.closest('.pf-child');
                var childText = childRow.querySelector('.child-data').value.trim();
                askRemove(childText ? 'Remove "' + childText + '"?' : 'Remove this label?').then(function (ok) {
                    if (!ok) {
                        return;
                    }
                    var parentOfChild = childRow.closest('.pf-label');
                    childRow.remove();
                    reindexChildren(parentOfChild);
                    refreshButtons();
                });
                return;
            }
            var removeParent = event.target.closest('.remove-parent');
            if (removeParent) {
                var parentRow = removeParent.closest('.pf-label');
                var parentName = parentRow.querySelector('.parent-name').value.trim();
                var inside = parentRow.querySelectorAll('.pf-child').length;
                var parentMessage = parentName ? 'Remove "' + parentName + '"?' : 'Remove this label?';
                if (inside) {
                    parentMessage += ' The labels inside it will be removed too.';
                }
                askRemove(parentMessage).then(function (ok) {
                    if (!ok) {
                        return;
                    }
                    parentRow.remove();
                    if (!container.querySelector('.pf-label')) {
                        addParent({}, true);
                        return;
                    }
                    refreshButtons();
                });
            }
        });

        var draggedChild = null;

        container.addEventListener('mousedown', function (event) {
            var handle = event.target.closest('.pf-drag');
            if (!handle || !container.contains(handle)) {
                return;
            }
            handle.closest('.pf-child').setAttribute('draggable', 'true');
        });

        container.addEventListener('dragstart', function (event) {
            var row = event.target.closest ? event.target.closest('.pf-child') : null;
            if (!row || !row.hasAttribute('draggable')) {
                event.preventDefault();
                return;
            }
            draggedChild = row;
            row.classList.add('is-dragging');
            row.parentElement.classList.add('is-sorting');
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', 'child-label');
        });

        container.addEventListener('dragover', function (event) {
            if (!draggedChild) {
                return;
            }
            var list = event.target.closest('.child-list');
            if (!list || draggedChild.parentElement !== list) {
                return;
            }
            event.preventDefault();
            var before = rowBeforePointer(list, event.clientY);
            if (before) {
                list.insertBefore(draggedChild, before);
            } else {
                list.appendChild(draggedChild);
            }
        });

        container.addEventListener('drop', function (event) {
            if (!draggedChild) {
                return;
            }
            var list = event.target.closest('.child-list');
            if (list && draggedChild.parentElement === list) {
                event.preventDefault();
            }
        });

        container.addEventListener('dragend', function () {
            if (!draggedChild) {
                return;
            }
            var parent = draggedChild.closest('.pf-label');
            draggedChild.classList.remove('is-dragging');
            draggedChild.removeAttribute('draggable');
            if (draggedChild.parentElement) {
                draggedChild.parentElement.classList.remove('is-sorting');
            }
            reindexChildren(parent);
            draggedChild = null;
        });

        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }
            container.querySelectorAll('.pf-label').forEach(reindexChildren);
            errorBox.classList.add('d-none');
            errorBox.textContent = '';
            if (!container.querySelector('.pf-label')) {
                event.preventDefault();
                errorBox.textContent = 'Add at least one label.';
                errorBox.classList.remove('d-none');
                return;
            }
            if (!inputsAreFilled()) {
                event.preventDefault();
                errorBox.textContent = 'A parent has an empty field. Type something in it, or remove it.';
                errorBox.classList.remove('d-none');
                return;
            }
            form.dataset.submitting = '1';
        });

        var input = document.getElementById('iconInput');
        var preview = document.getElementById('iconPreview');
        var placeholder = document.getElementById('iconPlaceholder');
        var drop = document.getElementById('iconDrop');

        function showFile(file) {
            if (!file) {
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
        function isFileDrag(event) {
            var types = event.dataTransfer ? event.dataTransfer.types : null;
            if (!types) {
                return false;
            }
            for (var i = 0; i < types.length; i++) {
                if (types[i] === 'Files') {
                    return true;
                }
            }
            return false;
        }
        input.addEventListener('change', function () { showFile(input.files[0]); });
        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                if (!isFileDrag(e)) {
                    return;
                }
                e.preventDefault();
                drop.classList.add('is-drag');
            });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                if (!isFileDrag(e)) {
                    return;
                }
                e.preventDefault();
                drop.classList.remove('is-drag');
            });
        });
        drop.addEventListener('drop', function (e) {
            if (!isFileDrag(e) || !e.dataTransfer.files.length) {
                return;
            }
            e.preventDefault();
            input.files = e.dataTransfer.files;
            showFile(input.files[0]);
        });

        if (seed.length) {
            seed.forEach(function (item) { addParent(item, false); });
        } else {
            addParent({}, false);
        }
    })();
</script>
