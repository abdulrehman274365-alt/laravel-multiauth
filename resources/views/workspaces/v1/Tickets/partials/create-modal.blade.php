<div class="modal fade" id="createTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createTicketForm" class="ticket-form-layout" novalidate>
            <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label mb-1" for="createTicketTitle">Title <span class="text-danger">*</span></label>
                        <input type="text" id="createTicketTitle" class="form-control form-control-sm" required maxlength="255">
                        <div class="invalid-feedback">Title is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label mb-1" for="createTicketEditor">Description <span class="text-danger">*</span></label>
                        <div id="createTicketBox" class="border rounded">
                            <div class="btn-group btn-group-sm p-1 border-bottom" role="toolbar" aria-label="Description formatting">
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="underline" title="Underline"><i class="fa-solid fa-underline"></i></button>
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="insertUnorderedList" title="Bullets"><i class="fa-solid fa-list-ul"></i></button>
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="insertOrderedList" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
                                <button type="button" class="btn btn-light create-description-cmd" data-cmd="link" title="Link"><i class="fa-solid fa-link"></i></button>
                            </div>
                            <div id="createTicketEditor" class="p-2" contenteditable="true" role="textbox" aria-multiline="true" style="min-height: 140px; outline: none;"></div>
                        </div>
                        <div class="invalid-feedback" id="createTicketDescriptionError">Description is required.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label mb-1" id="createPriorityLabel">Priority <span class="text-danger">*</span></label>
                            <div class="icon-select" data-placeholder="Select priority">
                                <button type="button" class="icon-select-toggle form-select form-select-sm"
                                    aria-haspopup="listbox" aria-expanded="false" aria-labelledby="createPriorityLabel">
                                    <span class="icon-select-label text-muted">Select priority</span>
                                </button>
                                <ul class="icon-select-menu" role="listbox" aria-labelledby="createPriorityLabel">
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
                                <input type="hidden" id="createTicketPriority" value="">
                                <div class="field-error">Priority is required.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" id="createTypeLabel">Type <span class="text-danger">*</span></label>
                            <div class="icon-select" data-placeholder="Select type">
                                <button type="button" class="icon-select-toggle form-select form-select-sm"
                                    aria-haspopup="listbox" aria-expanded="false" aria-labelledby="createTypeLabel">
                                    <span class="icon-select-label text-muted">Select type</span>
                                </button>
                                <ul class="icon-select-menu" role="listbox" aria-labelledby="createTypeLabel">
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
                                <input type="hidden" id="createTicketType" value="">
                                <div class="field-error">Type is required.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label mb-1" id="createAssigneeLabel">Assigned to</label>
                        <div class="icon-select assignee-select" data-placeholder="Assign to" data-optional="true">
                            <button type="button" class="icon-select-toggle form-select form-select-sm"
                                aria-haspopup="listbox" aria-expanded="false" aria-labelledby="createAssigneeLabel">
                                <span class="icon-select-label text-muted">Assign to</span>
                            </button>
                            <ul class="icon-select-menu" role="listbox" aria-labelledby="createAssigneeLabel">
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
                            <input type="hidden" id="createTicketAssignee" value="">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label mb-1" for="createTicketBoard">Board area <span class="text-danger">*</span></label>
                        <select id="createTicketBoard" class="form-select form-select-sm" required>
                            <option value="">Select board area</option>
                            @foreach ($boards as $board)
                                <option value="{{ $board->id }}">{{ $board->area_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-3">
                        <label class="form-label mb-1">Add file</label>
                        <div id="createTicketDrop" class="file-drop rounded p-3 text-center">
                            <div class="small">Drag a file here or <a href="#" id="createTicketBrowse">browse</a></div>
                            <div class="small text-muted">PDF, PNG, JPEG, WEBP, DOCX, or TXT. One file, 3 MB. Optional.</div>
                            <input type="file" id="createTicketFile" class="d-none" accept=".pdf,.png,.jpg,.jpeg,.webp,.docx,.txt">
                            <ul id="createTicketFileList" class="list-unstyled small text-start mt-2 mb-0"></ul>
                            <div class="text-danger small d-none mt-2" id="createTicketFileError"></div>
                        </div>
                    </div>

                    <div class="text-danger small d-none mt-3" id="createTicketError"></div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="createTicketSave" @if($boards->isEmpty()) disabled @endif>Create Task</button>
            </div>
            </form>
        </div>
    </div>
</div>
<style>
    #createTicketModal.modal { overflow: hidden; }
    #createTicketModal .modal-dialog {
        height: calc(100vh - 3rem);
        max-height: calc(100vh - 3rem);
    }
    #createTicketModal .modal-content,
    #createTicketModal .ticket-form-layout {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    #createTicketModal .modal-content {
        height: 100%;
        overflow: hidden;
    }
    #createTicketModal .ticket-form-layout {
        flex: 1 1 auto;
        overflow: hidden;
    }
    #createTicketModal .modal-header,
    #createTicketModal .modal-footer { flex: 0 0 auto; }
    #createTicketModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }
    #createTicketModal .icon-select { position: relative; }
    #createTicketModal .icon-select-toggle.form-select {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        min-height: calc(1.5em + 0.5rem + 2px);
        text-align: left;
        cursor: pointer;
        background-color: #fff;
    }
    #createTicketModal .icon-select-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        overflow: hidden;
        white-space: nowrap;
    }
    #createTicketModal .icon-select-menu {
        display: none;
        position: absolute;
        z-index: 20;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        margin: 0;
        padding: 4px 0;
        list-style: none;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-radius: 6px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }
    #createTicketModal .icon-select.open .icon-select-menu { display: block; }
    #createTicketModal .icon-select-menu li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 8px 12px;
        cursor: pointer;
    }
    #createTicketModal .icon-select-menu li:hover,
    #createTicketModal .icon-select-menu li.active { background: #f1f5f9; }
    #createTicketModal .assignee-select .icon-select-menu { max-height: 240px; overflow-y: auto; }
    #createTicketModal .assignee-select .icon-select-label { white-space: normal; overflow: visible; }
    #createTicketModal .assignee-avatar { width: 32px; height: 32px; flex-shrink: 0; object-fit: cover; }
    #createTicketModal .icon-select.is-invalid .icon-select-toggle { border-color: #dc3545; }
    #createTicketModal .icon-select .field-error { display: none; width: 100%; margin-top: 0.25rem; font-size: 0.875em; color: #dc3545; }
    #createTicketModal .icon-select.is-invalid .field-error { display: block; }
    #createTicketModal .icon-priority-lowest { color: #6c757d; }
    #createTicketModal .icon-priority-low { color: #0d6efd; }
    #createTicketModal .icon-priority-medium { color: #f0ad4e; }
    #createTicketModal .icon-priority-high { color: #fd7e14; }
    #createTicketModal .icon-priority-highest { color: #dc3545; }
    #createTicketModal .icon-type-task { color: #6c757d; }
    #createTicketModal .icon-type-bug { color: #dc3545; }
    #createTicketModal .icon-type-feature { color: #f0ad4e; }
    #createTicketModal .icon-type-enhancment { color: #0dcaf0; }
    #createTicketModal .file-drop { border: 1px dashed #ced4da; cursor: pointer; }
    #createTicketModal .file-drop.dragover { background: #f8f9fa; }
    #createTicketModal #createTicketDescriptionError { display: none; }
    #createTicketModal #createTicketDescriptionError.d-block { display: block; }
</style>
