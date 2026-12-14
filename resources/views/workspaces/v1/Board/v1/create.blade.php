@extends('layouts.app')
@section('content')

@php
    $workspace = session()->get('workspace');
@endphp

<style>
    .board-swatch {
        display: inline-block;
        width: 18px;
        height: 18px;
        border-radius: 4px;
        border: 1px solid rgba(15, 23, 42, 0.15);
        vertical-align: middle;
    }

    .board-row-drag {
        cursor: grab;
        line-height: 1;
    }

    .board-row-drag:active {
        cursor: grabbing;
    }

    #boardsTable tr.is-done {
        background: rgba(25, 135, 84, 0.06);
    }

    #boardsTable .sortable-ghost {
        opacity: 0.55;
        background: rgba(13, 110, 253, 0.08);
    }
</style>

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Boards</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('board.index') }}">Board</a></li>
                            <li class="breadcrumb-item active">Boards</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="mb-1">Board order</h5>
                        <p class="text-muted mb-0 small">Drag a row to change the order. The done stage always stays last. A new board is placed before the done stage.</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBoardModal">
                        <i class="fa-solid fa-plus me-1"></i>New board
                    </button>
                </div>

                <div class="table-responsive">
                    <table id="boardsTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 42px;"></th>
                                <th style="width: 70px;">Order</th>
                                <th>Name</th>
                                <th style="width: 80px;">Color</th>
                                <th style="width: 90px;">Tickets</th>
                                <th style="width: 110px;">Stage</th>
                                <th>Created by</th>
                                <th style="width: 130px;">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($boards as $board)
                                @php
                                    $isDone = (int) $board->done_stage === 1;
                                    $color = preg_match('/^\d{1,3},\d{1,3},\d{1,3}$/', (string) $board->background_color)
                                        ? $board->background_color
                                        : '108,117,125';
                                @endphp
                                <tr data-id="{{ $board->id }}" class="{{ $isDone ? 'is-done' : '' }}">
                                    <td>
                                        @if($isDone)
                                            <span class="text-muted" data-board-id="{{ $board->id }}" data-done="1" title="Done stage stays last"><i class="fa-solid fa-lock"></i></span>
                                        @else
                                            <button type="button" class="btn btn-link text-muted board-row-drag p-0" data-board-id="{{ $board->id }}" data-done="0" aria-label="Drag to reorder">
                                                <i class="fa-solid fa-grip-vertical"></i>
                                            </button>
                                        @endif
                                    </td>
                                    <td class="board-order">{{ $loop->iteration }}</td>
                                    <td>{{ $board->area_name }}</td>
                                    <td><span class="board-swatch" style="background: rgb({{ $color }})" title="{{ $board->area_name }}"></span></td>
                                    <td>{{ $board->tickets_count }}</td>
                                    <td>{{ optional($board->user)->name ?: '—' }}</td>
                                    <td>
                                        @if($isDone)
                                            <span class="badge bg-success">Done</span>
                                        @else
                                            <span class="badge bg-secondary">Open</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($board->created_at)->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createBoardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('board.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">New board</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="board_name" class="form-label">Board name</label>
                        <input type="text" class="form-control @error('area_name') is-invalid @enderror" id="board_name" name="area_name"
                            value="{{ old('area_name') }}" maxlength="255" placeholder="Enter board name" required>
                        @error('area_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="background_color" class="form-label">Background color</label>
                        <input type="color" class="form-control form-control-color @error('background_color') is-invalid @enderror" id="background_color" name="background_color"
                            value="{{ old('background_color', '#04a2b3') }}" required>
                        @error('background_color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    @if($boards->isNotEmpty())
                        <div class="mb-0">
                            <label for="done_stage" class="form-label">Is done stage?</label>
                            @if($hasDone)
                                <select id="done_stage" class="form-select" disabled>
                                    <option value="0" selected>No</option>
                                </select>
                                <input type="hidden" name="done_stage" value="0">
                                <small class="text-muted d-block mt-2">A done stage already exists. Only one done stage is allowed, so this choice is blocked.</small>
                            @else
                                <select name="done_stage" id="done_stage" class="form-select @error('done_stage') is-invalid @enderror">
                                    <option value="0" {{ old('done_stage', '0') == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('done_stage') == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                <small class="text-muted d-block mt-2">Yes puts this board last and marks it as the only done stage.</small>
                            @endif
                            @error('done_stage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create board</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableElement = document.getElementById('boardsTable');
        if (tableElement && window.jQuery && jQuery.fn.DataTable) {
            window.boardsTable = jQuery('#boardsTable').DataTable({
                ordering: false,
                paging: false,
                info: false,
                searching: true,
                autoWidth: false,
                language: {
                    emptyTable: 'No boards yet.',
                    zeroRecords: 'No boards match this search.'
                }
            });
            window.boardsTable.on('draw', tagBoardRows);
            tagBoardRows();
        }

        const tbody = document.querySelector('#boardsTable tbody');
        if (!tbody || typeof Sortable === 'undefined') {
            return;
        }

        function tagBoardRows() {
            const body = document.querySelector('#boardsTable tbody');
            if (!body) {
                return;
            }
            body.querySelectorAll('tr').forEach(function (row) {
                const holder = row.querySelector('[data-board-id]');
                if (!holder) {
                    row.removeAttribute('data-id');
                    row.classList.remove('is-done');
                    return;
                }
                row.setAttribute('data-id', holder.getAttribute('data-board-id'));
                row.classList.toggle('is-done', holder.getAttribute('data-done') === '1');
            });
        }

        function renumber() {
            let number = 1;
            tbody.querySelectorAll('tr[data-id]').forEach(function (row) {
                const cell = row.querySelector('.board-order');
                if (cell) {
                    cell.textContent = number++;
                }
            });
        }

        function searchValue() {
            const input = document.querySelector('#boardsTable_filter input');
            return input ? input.value.trim() : '';
        }

        Sortable.create(tbody, {
            animation: 150,
            handle: '.board-row-drag',
            draggable: 'tr[data-id]',
            filter: '.is-done',
            onMove: function (evt) {
                if (searchValue() !== '') {
                    return false;
                }
                if (evt.dragged.classList.contains('is-done')) {
                    return false;
                }
                if (evt.related && evt.related.classList.contains('is-done') && evt.willInsertAfter) {
                    return false;
                }
                return true;
            },
            onEnd: function () {
                if (searchValue() !== '') {
                    toastr.info('Clear the search before changing the board order.', 'Board order');
                    return;
                }
                renumber();
                const order = Array.from(tbody.querySelectorAll('tr[data-id]')).map(function (row) {
                    return row.getAttribute('data-id');
                });
                if (window.boardsTable) {
                    const data = order.map(function (id, index) {
                        const row = tbody.querySelector('tr[data-id="' + id + '"]');
                        const rowData = window.boardsTable.row(row).data().slice();
                        rowData[1] = String(index + 1);
                        return rowData;
                    });
                    window.boardsTable.clear();
                    window.boardsTable.rows.add(data).draw(false);
                }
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

        @if($errors->any())
            const modal = document.getElementById('createBoardModal');
            if (modal && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        @endif
    });
</script>

@stop
