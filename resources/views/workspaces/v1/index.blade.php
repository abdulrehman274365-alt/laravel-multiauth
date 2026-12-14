<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Workspace Grid — Modern</title>


    <!-- Bootstrap Css -->
    <link href="{{ asset('web/assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet">

    <!-- Icons Css -->
    <link href="{{ asset('web/assets/css/icons.min.css') }}" rel="stylesheet">

    <!-- App Css -->
    <link href="{{ asset('web/assets/css/app.min.css') }}" id="app-style" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css"
        integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="csrf-token" content="{{ csrf_token() }}">


    @php
        $workspace = session()->get('workspace');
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


    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: #0f172a;
            background:
                radial-gradient(900px 480px at 50% -10%, rgba(148, 163, 184, 0.28), transparent 60%),
                #0f172a;
        }

        .ws-screen {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 48px 20px 36px;
        }

        .ws-head {
            text-align: center;
            margin-bottom: 28px;
        }

        .ws-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #e2e8f0;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .ws-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .ws-head h1 {
            margin: 16px 0 6px;
            color: #fff;
            font-size: 28px;
            font-weight: 600;
        }

        .ws-head p {
            margin: 0;
            color: #94a3b8;
            font-size: 14px;
        }

        .ws-panel {
            width: min(980px, 100%);
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
            min-height: 220px;
        }

        .ws-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            height: 100%;
            min-height: 148px;
            padding: 22px 12px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .ws-card:hover {
            transform: translateY(-3px);
            border-color: #0f172a;
            background: #fff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .ws-card-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            color: #fff;
            font-size: 20px;
        }

        .ws-card-copy {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .ws-card-name {
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
            line-height: 1.3;
        }

        .ws-card-role {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.2;
            color: #64748b;
        }

        .ws-empty {
            text-align: center;
            padding: 48px 16px;
            color: #64748b;
        }

        .ws-empty i {
            font-size: 28px;
            color: #0f172a;
        }

        .ws-empty h2 {
            margin: 12px 0 6px;
            font-size: 18px;
            color: #0f172a;
        }

        .ws-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 18px;
        }

        .ws-btn {
            height: 42px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: transparent;
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .ws-btn:hover {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.4);
        }

        .ws-btn.solid {
            background: #fff;
            color: #0f172a;
            border-color: #fff;
        }

        .ws-btn.solid:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.55);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .icon-picker-container {
            max-height: 250px;
            /* fixed height */
            overflow-y: auto;
            /* vertical scroll */
            background: #fff;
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
            border-color: #0f172a;
            background: #f1f5f9;
        }

        .add-workspace-modal .modal-dialog {
            max-height: 90vh;
        }

        .add-workspace-modal .modal-content {
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            border: 0;
            border-radius: 18px;
            overflow: hidden;
        }

        .add-workspace-modal .btn-primary {
            background: #0f172a;
            border-color: #0f172a;
        }

        .add-workspace-modal .modal-body {
            overflow-y: auto !important;
            padding-right: 10px;
        }

        .add-workspace-modal .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .add-workspace-modal .modal-body::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 20px;
        }
    </style>

</head>

<body>
    <div class="loading-screen d-none">
        <div class="loading-content text-center">
            <i class="fa-solid fa-spinner fa-spin-pulse" style="font-size: 42px; color: #fff;"></i>
        </div>
    </div>
    <main class="ws-screen">
        <header class="ws-head">
            <div class="ws-brand">
                <span class="ws-mark"><i class="fa-solid fa-building"></i></span>
                <span>Workspace</span>
            </div>
            <h1>Choose a workspace</h1>
            <p>Signed in as {{ auth()->user()->name }}</p>
        </header>

        <section class="ws-panel">
            <div class="loading-div text-center py-5">
                <i class="fa-solid fa-spinner fa-spin-pulse" style="font-size: 28px; color: #0f172a;"></i>
            </div>
            <div id="get-workspace-container"></div>
        </section>

        <div class="ws-actions button-div d-none">
            @if(Auth::check())
                @if($workspace)
                    <a href="{{ route('dashboard') }}" class="ws-btn">
                        <i class="fa-solid fa-gauge"></i>
                        Dashboard
                    </a>
                @endif
                @if(auth()->user()->user_type == 'owner')
                    <button type="button" class="ws-btn solid" data-bs-toggle="modal" data-bs-target=".add-workspace-modal">
                        <i class="fa-solid fa-plus"></i>
                        Add workspace
                    </button>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="ws-btn">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        Sign out
                    </button>
                </form>
            @endif
        </div>
    </main>


    <!--  Modal content for the above example -->
    <div class="modal fade add-workspace-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel">New workspace</h5>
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


    <script>
        const user_type = "{{ auth()->user()->user_type }}";
        $(document).ready(function () {
            getWorkspaces();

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
                            window.location.href = response.redirect;
                        }
                    }
                });

            });

            $(document).on('click', '.add-new-workspace', function () {
                validateData();
            });

            function resetWorkspaceForm() {
                let form = $('.add-new-workspace-form');
                form[0].reset();
                form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
                form.find('small.text-danger').text('');
                $('input[name="iconRadio"]').prop('checked', false);
                if (window.resetCountryCity) {
                    window.resetCountryCity(form);
                }
            }

            function validateData() {
                let name = $('input[name="name"]');
                let website = $('input[name="website"]');
                let email = $('input[name="email"]');
                let phone = $('input[name="phone"]');
                let country = $('select[name="country"]');
                let city = $('select[name="city"]');
                let address = $('input[name="address"]');

                let icon = $("input[name='iconRadio']:checked");

                let color = $('input[name="color"]');
                let backgroundcolor = $('input[name="backgroundcolor"]');

                let hasError = false;

                // Regex validators
                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                let websiteRegex = /^(https?:\/\/)?([\w\-]+\.)+[\w]{2,}(\/.*)?$/;
                let phoneRegex = /^[0-9]{7,15}$/;

                function required(field, errorClass, message) {
                    if (!field.val().trim()) {
                        $(errorClass).text(message);
                        field.removeClass("is-valid").addClass("is-invalid");
                        hasError = true;
                    } else {
                        $(errorClass).text("");
                        field.removeClass("is-invalid").addClass("is-valid");
                    }
                }

                // Required fields
                required(name, ".name-error", "Workspace name is required");
                required(phone, ".phone-error", "Phone number is required");
                required(country, ".country-error", "Country is required");
                required(city, ".city-error", "City is required");
                required(address, ".address-error", "Address is required");

                // Icon required
                if (icon.length === 0) {
                    $(".icon-error").text("Please select an icon");
                    hasError = true;
                } else {
                    $(".icon-error").text("");
                }

                // Phone
                if (phone.val().trim() && !phoneRegex.test(phone.val().trim())) {
                    $(".phone-error").text("Phone must contain only numbers");
                    phone.removeClass("is-valid").addClass("is-invalid");
                    hasError = true;
                }

                // Website optional
                if (website.val().trim()) {
                    if (!websiteRegex.test(website.val().trim())) {
                        $(".website-error").text("Enter a valid website URL");
                        website.removeClass("is-valid").addClass("is-invalid");
                        hasError = true;
                    } else {
                        $(".website-error").text("");
                        website.removeClass("is-invalid").addClass("is-valid");
                    }
                }

                // Email optional
                if (email.val().trim()) {
                    if (!emailRegex.test(email.val().trim())) {
                        $(".email-error").text("Enter a valid email address");
                        email.removeClass("is-valid").addClass("is-invalid");
                        hasError = true;
                    } else {
                        $(".email-error").text("");
                        email.removeClass("is-invalid").addClass("is-valid");
                    }
                }

                // Log all values
                console.log("FORM DATA:", {
                    name: name.val(),
                    website: website.val(),
                    email: email.val(),
                    phone: phone.val(),
                    country: country.val(),
                    city: city.val(),
                    address: address.val(),
                    icon: icon.val(),   // ✔ From radio
                    color: color.val(),
                    backgroundcolor: backgroundcolor.val()
                });

                if (hasError) {
                    return false;
                }

                addNewWorkspace()
                return true;
            }

            function addNewWorkspace() {
                let name = $('input[name="name"]').val();
                let website = $('input[name="website"]').val();
                let email = $('input[name="email"]').val();
                let phone = $('input[name="phone"]').val();
                let country = $('select[name="country"]').val();
                let city = $('select[name="city"]').val();
                let address = $('input[name="address"]').val();

                let icon = $("input[name='iconRadio']:checked").val();

                let color = $('input[name="color"]').val();
                let backgroundcolor = $('input[name="backgroundcolor"]').val();

                $.ajax({
                    url: "{{ route('workspace.create') }}",
                    data: {
                        name: name,
                        website: website,
                        email: email,
                        phone: phone,
                        country: country,
                        city: city,
                        address: address,
                        icon: icon,
                        color: color,
                        backgroundcolor: backgroundcolor,
                    },
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function (response) {
                        getWorkspaces();
                    }
                });

            }

            function getWorkspaces() {
                $('.loading-div').removeClass('d-none');
                $('.add-workspace-modal').modal('hide');
                resetWorkspaceForm()
                $.ajax({
                    url: "{{ route('get.workspaces') }}",
                    type: "GET",

                    success: function (response) {
                        $('.loading-div').addClass('d-none');
                        $('.button-div').removeClass('d-none');

                        let html = "";

                        function escapeHtml(value) {
                            return $('<div>').text(value == null ? '' : String(value)).html();
                        }

                        function safeIcon(value) {
                            return /^fa-solid fa-[a-z0-9-]+$/.test(value || '') ? value : 'fa-solid fa-building';
                        }

                        function roleLabel(workspace) {
                            const role = workspace.pivot && workspace.pivot.role ? workspace.pivot.role : '';
                            const labels = {
                                owner: 'Owner',
                                hr: 'HR',
                                accountant: 'Accountant',
                                inventory_manager: 'Inventory manager'
                            };
                            return labels[role] || role.replaceAll('_', ' ');
                        }

                        if (response.success) {

                            html += `<div class="row g-3" id="workspace-list">`;

                            response.data.forEach(function (workspace) {
                                html += `
                        <div class="col-6 col-md-4 col-lg-3 d-flex">
                            <input type="radio" name="workspace" id="workspace-${workspace.id}"
                                value="${workspace.id}" class="d-none workspace-radio">

                            <label for="workspace-${workspace.id}" class="ws-card w-100">
                                <span class="ws-card-icon">
                                    <i class="${safeIcon(workspace.icon)}"></i>
                                </span>
                                <span class="ws-card-copy">
                                    <span class="ws-card-name">${escapeHtml(workspace.name)}</span>
                                    <small class="ws-card-role">${escapeHtml(roleLabel(workspace))}</small>
                                </span>
                            </label>
                        </div>
                    `;
                            });

                            html += `</div>`;

                        } else {

                            if (user_type == "owner") {
                                html = `
                    <div class="ws-empty">
                        <i class="fa-solid fa-building"></i>
                        <h2>No workspaces yet</h2>
                        <p class="mb-0">Create a workspace to get started.</p>
                    </div>
                `;
                            } else if (user_type == "employee") {
                                html = `
                    <div class="ws-empty">
                        <i class="fa-solid fa-building"></i>
                        <h2>No workspaces yet</h2>
                        <p class="mb-0">Ask an owner to add you to a workspace.</p>
                    </div>
                `;
                            }
                        }

                        $("#get-workspace-container").html(html);
                    },

                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            }

        });
    </script>
    <script src="{{ asset('web/assets/js/country-city.js') }}"></script>
</body>

</html>