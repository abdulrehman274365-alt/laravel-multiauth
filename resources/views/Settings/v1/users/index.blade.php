@extends('layouts.app')
@section('content')
@php
    $workspace = session()->get('workspace');
    $canAddWorkspaceUser = $workspace && auth()->user()->role($workspace->id) === 'owner';
    $pendingInviteUserIds = $pendingInviteUserIds ?? [];
    $icons = [

        // ========== USER / PROFILE ==========
        "fa-solid fa-user",
        "fa-solid fa-users",
        "fa-solid fa-user-plus",
        "fa-solid fa-user-check",
        "fa-solid fa-user-gear",
        "fa-solid fa-user-tie",
        "fa-solid fa-id-badge",

        // ========== DASHBOARD / UI ==========
        "fa-solid fa-house",
        "fa-solid fa-gauge",
        "fa-solid fa-bars",
        "fa-solid fa-border-all",
        "fa-solid fa-list",
        "fa-solid fa-table",
        "fa-solid fa-layer-group",

        // ========== BUSINESS / OFFICE ==========
        "fa-solid fa-briefcase",
        "fa-solid fa-building",
        "fa-solid fa-chart-line",
        "fa-solid fa-chart-pie",
        "fa-solid fa-chart-column",
        "fa-solid fa-diagram-project",
        "fa-solid fa-sitemap",

        // ========== COMMUNICATION ==========
        "fa-solid fa-envelope",
        "fa-solid fa-envelope-open",
        "fa-solid fa-comments",
        "fa-solid fa-message",
        "fa-solid fa-phone",
        "fa-solid fa-phone-volume",
        "fa-solid fa-headset",

        // ========== FILES / DOCUMENTS ==========
        "fa-solid fa-file",
        "fa-solid fa-file-lines",
        "fa-solid fa-file-circle-check",
        "fa-solid fa-file-pen",
        "fa-solid fa-folder",
        "fa-solid fa-folder-open",
        "fa-solid fa-folder-plus",

        // ========== E-COMMERCE ==========
        "fa-solid fa-cart-shopping",
        "fa-solid fa-bag-shopping",
        "fa-solid fa-store",
        "fa-solid fa-credit-card",
        "fa-solid fa-wallet",
        "fa-solid fa-tag",
        "fa-solid fa-tags",

        // ========== SETTINGS / TOOLS ==========
        "fa-solid fa-gear",
        "fa-solid fa-gears",
        "fa-solid fa-wrench",
        "fa-solid fa-screwdriver-wrench",
        "fa-solid fa-toolbox",
        "fa-solid fa-sliders",

        // ========== SECURITY ==========
        "fa-solid fa-lock",
        "fa-solid fa-lock-open",
        "fa-solid fa-shield",
        "fa-solid fa-shield-halved",
        "fa-solid fa-key",
        "fa-solid fa-fingerprint",

        // ========== MEDIA ==========
        "fa-solid fa-camera",
        "fa-solid fa-image",
        "fa-solid fa-photo-film",
        "fa-solid fa-video",
        "fa-solid fa-volume-high",

        // ========== SOCIAL ==========
        "fa-solid fa-thumbs-up",
        "fa-solid fa-heart",
        "fa-solid fa-star",
        "fa-solid fa-share",
        "fa-solid fa-bell",

        // ========== NAVIGATION ==========
        "fa-solid fa-arrow-right",
        "fa-solid fa-arrow-left",
        "fa-solid fa-arrow-up",
        "fa-solid fa-arrow-down",
        "fa-solid fa-up-right-from-square",

        // ========== STATUS / FEEDBACK ==========
        "fa-solid fa-check",
        "fa-solid fa-xmark",
        "fa-solid fa-circle-check",
        "fa-solid fa-circle-exclamation",
        "fa-solid fa-circle-info",
        "fa-solid fa-triangle-exclamation",

        // ========== MISC ==========
        "fa-solid fa-globe",
        "fa-solid fa-location-dot",
        "fa-solid fa-map",
        "fa-solid fa-clock",
        "fa-solid fa-calendar",
        "fa-solid fa-lightbulb",
        "fa-solid fa-paperclip",
        "fa-solid fa-magnifying-glass",
        "fa-solid fa-truck",
    ];
@endphp
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<style>
    .menu-item {
        transition: 0.25s ease;
    }

    .menu-item:hover {
        border-radius: 6px;
        cursor: pointer;
        padding-left: 40px;
        transform: scale(1.03);
    }

    a[aria-expanded="true"] .ri-arrow-down-s-line {
        transform: rotate(180deg);
        transition: 0.3s ease;
    }

    .icon-option {
        padding: 8px;
        border: 2px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .icon-option:hover {
        background: #f1f5f9;
    }

    .icon-option input {
        display: none;
    }

    /* Highlight selected icon */
    .icon-option:has(input:checked) {
        border-color: #04a2b3;
        background: #e7f1ff;
    }

    /* Card look */
    .card {
        background: #ffffff;
    }

    /* Table */
    .custom-table {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    /* Header */
    .custom-table thead th {
        font-size: 13px;
        text-transform: uppercase;
        color: #9ca3af;
        font-weight: 600;
        border: none;
    }

    /* Rows */
    .custom-table tbody tr {
        background: #f9fafb;
        border-radius: 12px;
        transition: 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background: #f1f5f9;
    }

    /* Cells */
    .custom-table tbody td {
        border-top: none;
        border-bottom: none;
        padding: 14px;
    }

    /* Rounded row effect */
    .custom-table tbody tr td:first-child {
        border-radius: 12px 0 0 12px;
    }

    .custom-table tbody tr td:last-child {
        border-radius: 0 12px 12px 0;
    }

    /* Profile Image */
    .user-img {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e5e7eb;
    }

    /* Status badge */
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-badge.active {
        background: #dcfce7;
        color: #16a34a;
    }

    .status-badge.inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Button */
    .action-btn {
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
        transition: 0.2s;
    }

    .action-btn:hover {
        background: #111827;
        color: #fff;
    }

    .workspace-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #16a34a;
        display: inline-block;
        flex-shrink: 0;
    }

    .user-menu-btn {
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #6b7280;
    }

    .user-menu-btn:hover,
    .user-menu-btn:focus,
    .user-menu-btn.show {
        background: #f3f4f6;
        color: #111827;
        border-color: #d1d5db;
    }

    .add-user-photo {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e5e7eb;
    }

    .add-user-detail {
        background: #f9fafb;
        border-radius: 10px;
        padding: 10px 12px;
    }

    .add-user-detail small {
        display: block;
        color: #9ca3af;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Users & Pemissions</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">Settings</li>
                            <li class="breadcrumb-item active">Users List</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="p-4">
                    <div class="border-bottom mb-2 d-flex align-items-center justify-content-between gap-2">
                        <small class="text-muted fw-bold text-uppercase ">Users & Roles</small>
                        @if($canAddWorkspaceUser)
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">
                                <i class="fa-solid fa-user-plus me-1"></i>Add user
                            </button>
                        @endif
                    </div>
                    <!------------- TABLE AREA (START)------------>
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4">

                            <table id="usersTable" class="table align-middle custom-table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name<br><small class="fw-light">Email</small></th>
                                        <th>Details</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <img src="{{ asset('web/uploads/profile_image/' . $user->profile_image) }}"
                                                    class="user-img">
                                            </td>

                                            @php
                                                $inWorkspace = $workspace && $user->workspaces->contains('id', $workspace->id);
                                                $worksElsewhere = $workspace && $user->workspaces->contains(function ($memberWorkspace) use ($workspace) {
                                                    return (int) $memberWorkspace->id !== (int) $workspace->id;
                                                });
                                                $invitePending = in_array((int) $user->id, $pendingInviteUserIds, true);
                                                $canResetPassword = $canAddWorkspaceUser
                                                    && $inWorkspace
                                                    && !$user->is_registered
                                                    && (int) $user->id !== (int) auth()->id();
                                            @endphp
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($inWorkspace)
                                                        <span class="workspace-dot" title="In {{ $workspace->name }}"></span>
                                                    @endif
                                                    <span class="fw-semibold">{{ $user->name }}</span>
                                                </div>
                                                <div class="small {{ $inWorkspace ? 'text-success' : 'text-muted' }}">
                                                    {{ $inWorkspace ? 'In '.$workspace->name : 'Not in '.$workspace->name }}
                                                </div>
                                                @if($invitePending)
                                                    <div class="small text-warning">Invite pending</div>
                                                @endif
                                                <small class="fw-light">{{ $user->email }}</small>
                                            </td>
                                            <td>
                                                <div><small class="fw-light"><b>Gender:</b> {{ $user->gender }}</small>
                                                </div>
                                                <div><small class="fw-light"><b>Phone:</b> {{ $user->phone }}</small></div>
                                                <div><small class="fw-light"><b>ID No.:</b> {{ $user->id_card }}</small>
                                                </div>
                                                <div><small class="fw-light"><b>Employe No:</b>
                                                        {{ $user->employe_number }}</small></div>
                                            </td>
                                            <td>
                                                @if(isset($user->pivot))
                                                    <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $user->pivot->role)) }}</span>
                                                @else
                                                    @forelse($user->workspaces as $memberWorkspace)
                                                        <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $memberWorkspace->pivot->role)) }}</span>
                                                    @empty
                                                        <span class="text-muted">—</span>
                                                    @endforelse
                                                @endif
                                            </td>
                                            <td>
                                                <span
                                                    class="status-badge {{ $user->status == 'active' ? 'active' : 'inactive' }}">
                                                    {{ ucfirst($user->status) }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                <div class="dropdown d-inline-block">
                                                    <button type="button" class="user-menu-btn" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false" aria-label="User actions">
                                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                        @if($canAddWorkspaceUser)
                                                            <li>
                                                                @if(!$inWorkspace && !$invitePending)
                                                                    <button type="button" class="dropdown-item add-workspace-user"
                                                                        data-id="{{ $user->id }}"
                                                                        data-name="{{ $user->name }}"
                                                                        data-email="{{ $user->email }}"
                                                                        data-needs-invite="{{ $worksElsewhere ? '1' : '0' }}"
                                                                        data-photo="{{ asset('web/uploads/profile_image/' . $user->profile_image) }}">
                                                                        <i class="fa-solid fa-user-plus me-2"></i>Join
                                                                    </button>
                                                                @else
                                                                    <button type="button" class="dropdown-item" disabled>
                                                                        <i class="fa-solid fa-user-plus me-2"></i>Join
                                                                    </button>
                                                                @endif
                                                            </li>
                                                            @if($inWorkspace)
                                                                <li>
                                                                    @if($canResetPassword)
                                                                        <button type="button" class="dropdown-item reset-workspace-password"
                                                                            data-id="{{ $user->id }}"
                                                                            data-name="{{ $user->name }}"
                                                                            data-email="{{ $user->email }}">
                                                                            <i class="fa-solid fa-key me-2"></i>Reset password
                                                                        </button>
                                                                    @else
                                                                        <button type="button" class="dropdown-item" disabled>
                                                                            <i class="fa-solid fa-key me-2"></i>Reset password
                                                                        </button>
                                                                    @endif
                                                                </li>
                                                            @endif
                                                            @if($invitePending)
                                                                <li>
                                                                    <form method="POST" action="{{ route('workspace.invites.cancel') }}">
                                                                        @csrf
                                                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="fa-solid fa-xmark me-2"></i>Cancel invite
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endif
                                                        @else
                                                            <li><span class="dropdown-item-text text-muted small">Only the owner can add users</span></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <!------------- TABLE AREA (END)------------>
                </div>
            </div>
        </div>

    </div>
</div>

@if($canAddWorkspaceUser)
<div class="modal fade" id="addToWorkspaceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('workspace.users.store') }}">
                @csrf
                <input type="hidden" name="user_id" id="addWorkspaceUserId">
                <div class="modal-header">
                    <h5 class="modal-title">Join {{ $workspace->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="" alt="" id="addWorkspaceUserPhoto" class="add-user-photo">
                        <div>
                            <div class="fw-semibold" id="addWorkspaceUserName"></div>
                            <div class="text-muted small" id="addWorkspaceUserEmail"></div>
                        </div>
                    </div>
                    <p class="small text-muted mb-3" id="addWorkspaceUserNote"></p>
                    <label class="form-label" for="addWorkspaceUserRole">Role</label>
                    <select name="role" id="addWorkspaceUserRole" class="form-select" required>
                        <option value="owner">Owner</option>
                        <option value="hr">HR</option>
                        <option value="accountant" selected>Accountant</option>
                        <option value="inventory_manager">Inventory manager</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Join</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="createEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('workspace.users.create') }}">
                @csrf
                <input type="hidden" name="intent" value="create-employee">
                <div class="modal-header">
                    <h5 class="modal-title">Add user to {{ $workspace->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">This creates an employee account in {{ $workspace->name }}. After login they see the workspace screen.</p>
                    <div class="mb-3">
                        <label class="form-label" for="createEmployeeName">Name</label>
                        <input type="text" name="name" id="createEmployeeName" class="form-control @error('name') is-invalid @enderror" value="{{ old('intent') === 'create-employee' ? old('name') : '' }}" required maxlength="255">
                        @if(old('intent') === 'create-employee')
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="createEmployeeEmail">Email</label>
                        <input type="email" name="email" id="createEmployeeEmail" class="form-control @error('email') is-invalid @enderror" value="{{ old('intent') === 'create-employee' ? old('email') : '' }}" required maxlength="255">
                        @if(old('intent') === 'create-employee')
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="createEmployeePassword">Password</label>
                        <input type="password" name="password" id="createEmployeePassword" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                        @if(old('intent') === 'create-employee')
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="createEmployeeRole">Role</label>
                        <select name="role" id="createEmployeeRole" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="owner" @selected(old('intent') === 'create-employee' && old('role') === 'owner')>Owner</option>
                            <option value="hr" @selected(old('intent') === 'create-employee' && old('role') === 'hr')>HR</option>
                            <option value="accountant" @selected(old('intent') !== 'create-employee' || old('role', 'accountant') === 'accountant')>Accountant</option>
                            <option value="inventory_manager" @selected(old('intent') === 'create-employee' && old('role') === 'inventory_manager')>Inventory manager</option>
                        </select>
                        @if(old('intent') === 'create-employee')
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('workspace.users.password') }}">
                @csrf
                <input type="hidden" name="intent" value="reset-password">
                <input type="hidden" name="user_id" id="resetPasswordUserId" value="{{ old('intent') === 'reset-password' ? old('user_id') : '' }}">
                <div class="modal-header">
                    <h5 class="modal-title">Reset password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="resetPasswordUserName">Name</label>
                        <input type="text" id="resetPasswordUserName" class="form-control" value="{{ old('intent') === 'reset-password' ? old('reset_name') : '' }}" readonly>
                        <input type="hidden" name="reset_name" id="resetPasswordNameInput" value="{{ old('intent') === 'reset-password' ? old('reset_name') : '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="resetPasswordUserEmail">Email</label>
                        <input type="email" id="resetPasswordUserEmail" class="form-control" value="{{ old('intent') === 'reset-password' ? old('reset_email') : '' }}" readonly>
                        <input type="hidden" name="reset_email" id="resetPasswordEmailInput" value="{{ old('intent') === 'reset-password' ? old('reset_email') : '' }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="resetPasswordValue">Password</label>
                        <input type="password" name="password" id="resetPasswordValue" class="form-control" required minlength="8">
                        @if(old('intent') === 'reset-password')
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    $(document).ready(function () {
        $('#usersTable').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            lengthChange: true
        });

        $(document).on('click', '.add-workspace-user', function () {
            const button = $(this);
            const needsInvite = button.attr('data-needs-invite') === '1';

            $('#addWorkspaceUserId').val(button.attr('data-id'));
            $('#addWorkspaceUserName').text(button.attr('data-name'));
            $('#addWorkspaceUserEmail').text(button.attr('data-email'));
            $('#addWorkspaceUserPhoto').attr('src', button.attr('data-photo')).attr('alt', button.attr('data-name'));
            $('#addWorkspaceUserRole').val('accountant');
            $('#addWorkspaceUserNote').text(needsInvite
                ? 'This person works in another workspace. Join sends an invite to their Recent activity. They join after they accept.'
                : 'This person has no other workspace. Join adds them to this workspace now.');

            bootstrap.Modal.getOrCreateInstance(document.getElementById('addToWorkspaceModal')).show();
        });

        $(document).on('click', '.reset-workspace-password', function () {
            const button = $(this);
            $('#resetPasswordUserId').val(button.attr('data-id'));
            $('#resetPasswordUserName').val(button.attr('data-name'));
            $('#resetPasswordNameInput').val(button.attr('data-name'));
            $('#resetPasswordUserEmail').val(button.attr('data-email'));
            $('#resetPasswordEmailInput').val(button.attr('data-email'));
            $('#resetPasswordValue').val('');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('resetPasswordModal')).show();
        });
    });
</script>
@if($canAddWorkspaceUser && old('intent') === 'reset-password' && $errors->any())
<script>
    window.addEventListener('load', function () {
        var modal = document.getElementById('resetPasswordModal');
        if (modal && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
</script>
@endif
@if($canAddWorkspaceUser && old('intent') === 'create-employee' && $errors->any())
<script>
    window.addEventListener('load', function () {
        var modal = document.getElementById('createEmployeeModal');
        if (modal && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
</script>
@endif

@stop