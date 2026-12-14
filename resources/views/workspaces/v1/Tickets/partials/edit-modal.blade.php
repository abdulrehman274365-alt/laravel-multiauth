<div class="modal fade" id="editTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editTicketForm" class="ticket-form-layout">
                <div class="modal-header">
                    <h5 class="modal-title">Edit ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editTicketId">
                    <div class="mb-3">
                        <label class="form-label" for="editTicketTitle">Title</label>
                        <input type="text" class="form-control" id="editTicketTitle" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="editTicketEditor">Description</label>
                        <div id="editTicketBox" class="border rounded">
                            <div class="btn-group btn-group-sm p-1 border-bottom" role="toolbar" aria-label="Description formatting">
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="underline" title="Underline"><i class="fa-solid fa-underline"></i></button>
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="insertUnorderedList" title="Bullets"><i class="fa-solid fa-list-ul"></i></button>
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="insertOrderedList" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
                                <button type="button" class="btn btn-light edit-description-cmd" data-cmd="link" title="Link"><i class="fa-solid fa-link"></i></button>
                            </div>
                            <div id="editTicketEditor" class="p-2" contenteditable="true" role="textbox" aria-multiline="true" style="min-height: 140px; outline: none;"></div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="editTicketPriority">Priority</label>
                            <select id="editTicketPriority" class="form-select" required>
                                <option value="lowest">Lowest</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="highest">Highest</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editTicketType">Type</label>
                            <select id="editTicketType" class="form-select" required>
                                <option value="task">Task</option>
                                <option value="bug">Bug</option>
                                <option value="feature">Feature</option>
                                <option value="enhancment">Enhancement</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editTicketAssignee">Assigned to</label>
                            <select id="editTicketAssignee" class="form-select">
                                <option value="">Unassigned</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editTicketBoard">Board area</label>
                            <select id="editTicketBoard" class="form-select" required>
                                @foreach (($boards ?? $board_areas ?? []) as $board)
                                    <option value="{{ $board->id }}">{{ $board->area_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">File</label>
                        <input type="hidden" id="editTicketRemoveFlag" value="0">
                        <div id="editTicketCurrentFile" class="d-none align-items-center justify-content-between gap-2 border rounded px-3 py-2 mb-2">
                            <span id="editTicketCurrentFileName" class="small text-truncate"></span>
                            <button type="button" class="btn btn-link btn-sm text-danger p-0 flex-shrink-0" id="editTicketRemoveFile">Remove</button>
                        </div>
                        <div id="editTicketDrop" class="edit-file-drop rounded p-3 text-center">
                            <div class="small">Drag a file here or <a href="#" id="editTicketBrowse">browse</a></div>
                            <div class="small text-muted">PDF, PNG, JPEG, WEBP, DOCX, or TXT. One file, 3 MB. A new file replaces the current one.</div>
                            <input type="file" id="editTicketFile" class="d-none" accept=".pdf,.png,.jpg,.jpeg,.webp,.docx,.txt">
                            <div id="editTicketChosen" class="d-none d-flex align-items-center justify-content-between gap-2 small text-start mt-2">
                                <span id="editTicketChosenName" class="text-truncate"></span>
                                <button type="button" class="btn btn-link btn-sm text-danger p-0 flex-shrink-0" id="editTicketClearChosen">Remove</button>
                            </div>
                        </div>
                    </div>
                    <div class="text-danger small d-none mt-3" id="editTicketError"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editTicketSave">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    #editTicketModal.modal {
        overflow: hidden;
    }

    #editTicketModal .modal-dialog {
        height: calc(100vh - 3rem);
        max-height: calc(100vh - 3rem);
    }

    #editTicketModal .modal-content,
    #editTicketModal .ticket-form-layout {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    #editTicketModal .modal-content {
        height: 100%;
        overflow: hidden;
    }

    #editTicketModal .ticket-form-layout {
        flex: 1 1 auto;
        overflow: hidden;
    }

    #editTicketModal .modal-header,
    #editTicketModal .modal-footer {
        flex: 0 0 auto;
    }

    #editTicketModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    .edit-file-drop {
        border: 1px dashed var(--bs-border-color);
        cursor: pointer;
        background: var(--bs-body-bg);
    }

    .edit-file-drop.dragover {
        background: var(--bs-tertiary-bg);
        border-color: var(--bs-primary);
    }
</style>
<script>
    (function () {
        const drop = document.getElementById('editTicketDrop');
        const input = document.getElementById('editTicketFile');
        const chosen = document.getElementById('editTicketChosen');
        const chosenName = document.getElementById('editTicketChosenName');

        function showChosen(file) {
            if (!file) {
                chosen.classList.add('d-none');
                chosen.classList.remove('d-flex');
                chosenName.textContent = '';
                return;
            }
            chosenName.textContent = file.name;
            chosen.classList.remove('d-none');
            chosen.classList.add('d-flex');
        }

        function assignFile(file) {
            const transfer = new DataTransfer();
            if (file) {
                transfer.items.add(file);
            }
            input.files = transfer.files;
            showChosen(file || null);
        }

        window.clearEditTicketChoice = function () {
            input.value = '';
            showChosen(null);
            drop.classList.remove('dragover');
        };

        document.getElementById('editTicketBrowse').addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            input.click();
        });

        drop.addEventListener('click', function (event) {
            if (event.target.closest('button') || event.target.id === 'editTicketBrowse') {
                return;
            }
            input.click();
        });

        input.addEventListener('change', function () {
            showChosen(input.files && input.files[0] ? input.files[0] : null);
        });

        ['dragenter', 'dragover'].forEach(function (name) {
            drop.addEventListener(name, function (event) {
                event.preventDefault();
                drop.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (name) {
            drop.addEventListener(name, function (event) {
                event.preventDefault();
                drop.classList.remove('dragover');
            });
        });

        drop.addEventListener('drop', function (event) {
            const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
            if (file) {
                assignFile(file);
            }
        });

        document.getElementById('editTicketClearChosen').addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            window.clearEditTicketChoice();
        });
    })();
</script>
