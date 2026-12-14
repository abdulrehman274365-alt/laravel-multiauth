@extends('layouts.app')
@section('content')
@php
    $workspace = session()->get('workspace');
    $workspaceStyle = $workspace->style ?? [];
    if (is_string($workspaceStyle)) {
        $workspaceStyle = json_decode($workspaceStyle, true) ?: [];
    }
    if (!is_array($workspaceStyle)) {
        $workspaceStyle = [];
    }
    $workspaceColor = $workspaceStyle['color'] ?? '#04a2b3';
    $workspaceBackground = $workspaceStyle['backgroundColor'] ?? ($workspaceStyle['backgroundcolor'] ?? '#ffffff');
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $workspaceColor)) {
        $workspaceColor = '#04a2b3';
    }
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $workspaceBackground)) {
        $workspaceBackground = '#ffffff';
    }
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

</style>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Settings</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">Settings</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="p-4">
                    <div class="border-bottom mb-2">
                        <small class="text-muted fw-bold text-uppercase ">Settings</small>
                    </div>

                    <ul class="list-unstyled m-0" id="settingsAccordion">

                        <!-- Workspace Settings -->
                        <li class="py-2 menu-item">
                            <a class="text-decoration-none d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#workspaceSettings" role="button" aria-expanded="false"
                                aria-controls="workspaceSettings">
                                <span>
                                    <i class="fa-solid fa-building me-2 fs-5"></i>
                                    {{ $workspace->name }} settings
                                </span>
                            </a>
                        </li>
                        <li class="collapse ps-4" id="workspaceSettings" data-bs-parent="#settingsAccordion">
                            <ul class="list-unstyled">
                                <li class="py-2 menu-item">
                                    <a href="{{ route('workspace.profile') }}" class="text-decoration-none">
                                        <i class="fa-solid fa-building me-2"></i>
                                        Company profile
                                    </a>
                                </li>
                                <li class="py-2 menu-item">
                                    <a href="#" type="button" data-bs-toggle="modal"
                                        data-bs-target=".edit-workspace-modal" class="text-decoration-none">
                                        <i class="fa-solid fa-file-pen"></i> Workspace Profile
                                    </a>
                                </li>
                                <li class="py-2 menu-item">
                                    <form id="workspaceForm" method="POST"
                                        action="{{ route('user.workspace.settings') }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="workspace_id" value="{{ $workspace->id }}">
                                    </form>

                                    <a href="javascript:void(0);"
                                        onclick="document.getElementById('workspaceForm').submit();"
                                        class="text-decoration-none">
                                        <i class="fa-solid fa-users me-2"></i>
                                        Users
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- All Workspaces -->
                        <li class="py-2 menu-item">
                            <a class="text-decoration-none d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#workspacesSettings" role="button" aria-expanded="false"
                                aria-controls="workspacesSettings">
                                <span>
                                    <i class="fa-solid fa-city me-2 fs-5"></i>
                                    All Workspaces
                                </span>
                            </a>
                        </li>
                        <li class="collapse ps-4" id="workspacesSettings" data-bs-parent="#settingsAccordion">
                            <ul class="list-unstyled">

                                <li class="py-2 menu-item">
                                    <a type="button" data-bs-toggle="modal" data-bs-target=".add-workspace-modal"
                                        class="text-decoration-none">
                                        <i class="fa-solid fa-building-circle-arrow-right"></i>
                                        New Workspace
                                    </a>
                                </li>

                                <li class="py-2 menu-item">
                                    <a href="#" class="text-decoration-none">
                                        <i class="fa-solid fa-pen-to-square me-2"></i>
                                        Edit Workspaces
                                    </a>
                                </li>


                            </ul>
                        </li>

                        <!-- All Users -->
                        <li class="py-2 menu-item">
                            <a class="text-decoration-none d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#usersSettings" role="button" aria-expanded="false"
                                aria-controls="usersSettings">
                                <span>
                                    <i class="fa-solid fa-users me-2 fs-5"></i>
                                    Users
                                </span>
                            </a>
                        </li>
                        <li class="collapse ps-4" id="usersSettings" data-bs-parent="#settingsAccordion">
                            <ul class="list-unstyled">
                                <li class="py-2 menu-item">
                                    <a href="{{ route('user.workspace.settings', ['all']) }}"
                                        class="text-decoration-none">
                                        <i class="fa-solid fa-list"></i>
                                        All Users
                                    </a>
                                </li>
                                <li class="py-2 menu-item">
                                    <a href="#" class="text-decoration-none">
                                        <i class="fa-solid fa-user-plus"></i>
                                        New User
                                    </a>
                                </li>
                                <li class="py-2 menu-item">
                                    <a href="#" class="text-decoration-none">
                                        <i class="fa-solid fa-pen-to-square me-2"></i>
                                        Edit Users
                                    </a>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- EDIT NEW WORKSPACE --}}
<div class="modal fade edit-workspace-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Edit Workspace</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="container">
                    <form class="edit-workspace-form">
                        <div class="row">

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-information-line fs-5"></i>
                                <small class="text-muted fw-bold">GENERAL INFORMATION</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <small class="text-danger fw-bold name-error"></small>
                                <input type="text" name="name" class=" form-control form-control-sm"
                                    value="{{ $workspace->name }}" placeholder="Enter workspace name" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Website</label>
                                <small class="text-danger fw-bold website-error"></small>
                                <input type="text" name="website" class=" form-control form-control-sm"
                                    value="{{ $workspace->website }}" placeholder="Enter workspace website" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <small class="text-danger fw-bold email-error"></small>
                                <input type="text" name="email" class="form-control form-control-sm"
                                    placeholder="Enter workspace email" value="{{ $workspace->email }}" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <small class="text-danger fw-bold phone-error"></small>
                                <input type="text" name="phone" class=" form-control form-control-sm"
                                    placeholder="Enter workspace phone" value="{{ $workspace->phone }}" />
                            </div>

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-map-pin-line fs-5"></i>
                                <small class="text-muted fw-bold">ADDRESS</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Country</label>
                                <small class="text-danger fw-bold country-error"></small>
                                <select name="country" class="form-select form-select-sm country-select" data-selected="{{ $workspace->country }}">
                                    <option value="">Select country</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <small class="text-danger fw-bold city-error"></small>
                                <select name="city" class="form-select form-select-sm city-select" data-selected="{{ $workspace->city }}" disabled>
                                    <option value="">Select city</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <small class="text-danger fw-bold address-error"></small>
                                <input type="text" name="address" class="form-control form-control-sm"
                                    value="{{ $workspace->address }}" placeholder="Enter workspace address" />
                            </div>

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-palette-line fs-5"></i>
                                <small class="text-muted fw-bold">STYLE</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Icons</label>
                                <small class="text-danger fw-bold icon-error"></small>

                                <!-- Scrollable Grid Container -->
                                <div class="icon-picker-container border rounded p-2">
                                    <div class="row g-2 icon-grid">

                                        @foreach ($icons as $icon)
                                            <div class="col-2 col-md-1">
                                                <label
                                                    class="icon-option w-100 d-flex justify-content-center align-items-center">
                                                    <input type="radio" name="iconRadio" value="{{ $icon }}" {{ ($workspace->icon ?? '') === $icon ? 'checked' : '' }}>
                                                    <i class="{{ $icon }} fs-4"></i>
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>


                            </div>


                            <div class="col-md-6 mb-3">
                                <label>Color</label>
                                <small class="text-danger fw-bold color-error"></small>
                                <input type="color" name="color" class="form-control form-control-sm" value="{{ $workspaceColor }}" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Background Color</label>
                                <small class="text-danger fw-bold backgroundcolor-error"></small>
                                <input type="color" name="backgroundcolor" class="form-control form-control-sm" value="{{ $workspaceBackground }}" />
                            </div>


                        </div>
                    </form>
                </div>
            </div>

            <!-- ✅ Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary save-workspace">
                    Save
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ADD NEW WORKSPACE --}}
<div class="modal fade add-workspace-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Add new Workspace</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="container">
                    <form class="add-new-workspace-form">
                        <div class="row">

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-information-line fs-5"></i>
                                <small class="text-muted fw-bold">GENERAL INFORMATION</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <small class="text-danger fw-bold name-error"></small>
                                <input type="text" name="name" class=" form-control form-control-sm"
                                    placeholder="Enter workspace name" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Website</label>
                                <small class="text-danger fw-bold website-error"></small>
                                <input type="text" name="website" class=" form-control form-control-sm"
                                    placeholder="Enter workspace website" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <small class="text-danger fw-bold email-error"></small>
                                <input type="text" name="email" class="form-control form-control-sm"
                                    placeholder="Enter workspace email" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <small class="text-danger fw-bold phone-error"></small>
                                <input type="text" name="phone" class=" form-control form-control-sm"
                                    placeholder="Enter workspace phone" />
                            </div>

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-map-pin-line fs-5"></i>
                                <small class="text-muted fw-bold">ADDRESS</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Country</label>
                                <small class="text-danger fw-bold country-error"></small>
                                <select name="country" class="form-select form-select-sm country-select">
                                    <option value="">Select country</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <small class="text-danger fw-bold city-error"></small>
                                <select name="city" class="form-select form-select-sm city-select" disabled>
                                    <option value="">Select city</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <small class="text-danger fw-bold address-error"></small>
                                <input type="text" name="address" class="form-control form-control-sm"
                                    placeholder="Enter workspace address" />
                            </div>

                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-palette-line fs-5"></i>
                                <small class="text-muted fw-bold">STYLE</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Icons</label>
                                <small class="text-danger fw-bold icon-error"></small>

                                <!-- Scrollable Grid Container -->
                                <div class="icon-picker-container border rounded p-2">
                                    <div class="row g-2 icon-grid">

                                        @foreach ($icons as $icon)
                                            <div class="col-2 col-md-1">
                                                <label
                                                    class="icon-option w-100 d-flex justify-content-center align-items-center">
                                                    <input type="radio" name="iconRadio" value="{{ $icon }}">
                                                    <i class="{{ $icon }} fs-4"></i>
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>


                            </div>


                            <div class="col-md-6 mb-3">
                                <label>Color</label>
                                <small class="text-danger fw-bold color-error"></small>
                                <input type="color" name="color" class="form-control form-control-sm" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Background Color</label>
                                <small class="text-danger fw-bold backgroundcolor-error"></small>
                                <input type="color" name="backgroundcolor" class="form-control form-control-sm" />
                            </div>


                        </div>
                    </form>
                </div>
            </div>

            <!-- ✅ Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary add-new-workspace">
                    Save
                </button>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    const user_type = "{{ auth()->user()->user_type }}";
    $(document).ready(function () {

        $(document).on('change', '.workspace-radio', function () {
            let selectedId = $(this).val();
            console.log("Selected Workspace:", selectedId);
            $('.loading-screen').removeClass('d-none')
            $.ajax({
                url: "{{ route('workspaces.selected') }}",
                data: { workspace_id: selectedId },
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function (response) {
                    if (response.success) {
                        console.log(response.success)
                        window.location.href = '{{ route('dashboard') }}';
                    }
                }
            });

        });

        $('.edit-workspace-modal').on('shown.bs.modal', function () {
            if (window.refreshCountryCity) {
                window.refreshCountryCity(this);
            }
        });

        $(document).on('click', '.save-workspace', function () {
            let form = $('.edit-workspace-form');
            if (!validateWorkspaceForm(form)) {
                return;
            }
            updateWorkspace(form);
        });

        $(document).on('click', '.add-workspace-modal .add-new-workspace', function () {
            let form = $('.add-workspace-modal form');
            if (!validateWorkspaceForm(form)) {
                return;
            }
            addNewWorkspace(form);
        });

        function resetWorkspaceForm() {
            let form = $('.add-workspace-modal form');
            form[0].reset();
            form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
            form.find('small.text-danger').text('');
            form.find('input[name="iconRadio"]').prop('checked', false);
            if (window.resetCountryCity) {
                window.resetCountryCity(form);
            }
        }

        function markField(field, message) {
            let error = field.parent().find('small.text-danger').first();
            if (message) {
                error.text(message);
                field.removeClass('is-valid').addClass('is-invalid');
                return true;
            }
            error.text('');
            field.removeClass('is-invalid').addClass('is-valid');
            return false;
        }

        function validateWorkspaceForm(form) {
            let name = form.find('input[name="name"]');
            let website = form.find('input[name="website"]');
            let email = form.find('input[name="email"]');
            let phone = form.find('input[name="phone"]');
            let country = form.find('select[name="country"]');
            let city = form.find('select[name="city"]');
            let address = form.find('input[name="address"]');
            let icon = form.find('input[name="iconRadio"]:checked');
            let hasError = false;
            let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let websiteRegex = /^(https?:\/\/)?([\w\-]+\.)+[\w]{2,}(\/.*)?$/;
            let phoneRegex = /^[0-9]{7,15}$/;

            function required(field, message) {
                if (markField(field, !(field.val() || '').trim() ? message : '')) {
                    hasError = true;
                }
            }

            required(name, 'Workspace name is required');
            required(phone, 'Phone number is required');
            required(country, 'Country is required');
            required(city, 'City is required');
            required(address, 'Address is required');

            if (icon.length === 0) {
                form.find('.icon-error').text('Please select an icon');
                hasError = true;
            } else {
                form.find('.icon-error').text('');
            }

            if ((phone.val() || '').trim() && !phoneRegex.test(phone.val().trim())) {
                markField(phone, 'Phone must contain only numbers');
                hasError = true;
            }

            if ((website.val() || '').trim() && !websiteRegex.test(website.val().trim())) {
                markField(website, 'Enter a valid website URL');
                hasError = true;
            } else if ((website.val() || '').trim()) {
                markField(website, '');
            }

            if ((email.val() || '').trim() && !emailRegex.test(email.val().trim())) {
                markField(email, 'Enter a valid email address');
                hasError = true;
            } else if ((email.val() || '').trim()) {
                markField(email, '');
            }

            return !hasError;
        }

        function workspacePayload(form) {
            return {
                name: form.find('input[name="name"]').val(),
                website: form.find('input[name="website"]').val(),
                email: form.find('input[name="email"]').val(),
                phone: form.find('input[name="phone"]').val(),
                country: form.find('select[name="country"]').val(),
                city: form.find('select[name="city"]').val(),
                address: form.find('input[name="address"]').val(),
                icon: form.find('input[name="iconRadio"]:checked').val(),
                color: form.find('input[name="color"]').val(),
                backgroundColor: form.find('input[name="backgroundcolor"]').val(),
            };
        }

        function showRequestErrors(form, xhr) {
            let response = xhr.responseJSON || {};
            if (response.errors) {
                Object.keys(response.errors).forEach(function (key) {
                    let fieldName = key === 'backgroundColor' ? 'backgroundcolor' : key;
                    let field = form.find('[name="' + fieldName + '"]').first();
                    if (field.length) {
                        markField(field, response.errors[key][0]);
                    }
                });
            }
            toastr.error(response.message || 'Could not save the workspace.', 'Failed');
        }

        function updateWorkspace(form) {
            $.ajax({
                url: "{{ route('workspace.update') }}",
                data: workspacePayload(form),
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function (response) {
                    if (response.success) {
                        $('.edit-workspace-modal').modal('hide');
                        toastr.success('Workspace updated.', 'Workspace');
                        window.location.reload();
                    } else {
                        toastr.error(response.message || 'Could not update the workspace.', 'Failed');
                    }
                },
                error: function (xhr) {
                    showRequestErrors(form, xhr);
                }
            });
        }

        function addNewWorkspace(form) {
            let payload = workspacePayload(form);
            payload.backgroundcolor = payload.backgroundColor;

            $.ajax({
                url: "{{ route('workspace.create') }}",
                data: payload,
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function (response) {
                    if (response.success) {
                        $('.add-workspace-modal').modal('hide');
                        resetWorkspaceForm();
                        toastr.success('New Workspace Added', 'New Workspace');
                    } else {
                        toastr.error('Something went wrong.', 'Failed');
                    }
                },
                error: function (xhr) {
                    showRequestErrors(form, xhr);
                }
            });
        }
    });
</script>
<script src="{{ asset('web/assets/js/country-city.js') }}"></script>
@stop