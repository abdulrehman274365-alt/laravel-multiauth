@extends('layouts.app')
@section('content')

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
@php
    $workspace = session()->get('workspace');
    $bgColor = auth()->user()->bg_color;
    $useSolidBg = is_string($bgColor) && preg_match('/^#[0-9A-Fa-f]{6}$/', $bgColor);
@endphp
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    .crop-stage {
        min-height: 320px;
        max-height: 420px;
        background: #0f172a;
    }

    .crop-stage img {
        display: block;
        max-width: 100%;
    }

    #cropImageModal .cropper-view-box,
    #cropImageModal .cropper-face {
        border-radius: 50%;
    }

    #cropImageModal .cropper-view-box {
        outline: none;
        box-shadow: 0 0 0 2px #fff;
    }

    #cropImageModal .cropper-line,
    #cropImageModal .cropper-point,
    #cropImageModal .cropper-dashed,
    #cropImageModal .cropper-center {
        display: none;
    }

    #cropBgModal .crop-stage {
        min-height: 360px;
        max-height: 520px;
    }

    .lock-preview {
        position: relative;
        width: 360px;
        max-width: 100%;
        aspect-ratio: 16 / 9;
        border-radius: 16px;
        overflow: hidden;
        background: #080b14;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .18);
    }
    .lock-preview .bg-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .lock-preview-clock {
        position: absolute;
        left: 14px;
        bottom: 12px;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        color: #fff;
        pointer-events: none;
        text-shadow: 0 0 16px #00eaff, 0 8px 22px rgba(15, 23, 42, .5);
    }
    .lock-preview-clock strong {
        display: block;
        font-size: 28px;
        font-weight: 500;
        letter-spacing: -.045em;
        line-height: .95;
        font-variant-numeric: tabular-nums;
    }
    .lock-preview-clock span {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        font-weight: 500;
    }
    .lock-preview.is-solid .bg-image {
        display: none;
    }
    .lock-preview-note {
        margin-top: 8px;
        font-size: .75rem;
        color: var(--bs-secondary-color);
    }
    .bg-color-picker {
        width: 42px;
        height: 32px;
        padding: 3px;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Profile</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Appzia</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>

        {{-- PROFILE IMAGE AND LOCK SCREEN BACKGROUND --}}
        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">

                        <div class="row align-items-center">
                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-camera-fill fs-5"></i>
                                <small class="text-muted fw-bold">PROFILE IMAGE</small>
                            </div>
                            <div class="col-auto">
                                <img class="img-fluid rounded-circle user-image"
                                    src="{{ asset('web/uploads/profile_image/' . auth()->user()->profile_image) }}"
                                    alt="Profile Image" style="width: 150px; height: 150px; object-fit: cover;">

                            </div>
                            <div class="col">
                                <small class="text-danger fw-bold image-error"></small>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-primary btn-sm select-image">Select Image</button>
                                    <form method="POST" action="{{ route('upload.profile.image') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <!-- Hidden file input -->
                                        <input type="file" name="profile_image" id="profileUpload"
                                            accept="image/svg+xml,image/webp,image/jpg,image/jpeg,image/png" hidden>
                                        <button class="btn btn-primary btn-sm upload-image d-none" type="submit">Upload
                                            Image</button>
                                    </form>

                                    <button class="btn btn-outline-secondary btn-sm d-none cancel-image">Cancel</button>
                                    <form method="POST" action="{{ route('default.profile.image') }}">
                                        @csrf
                                        <button class="btn btn-outline-danger btn-sm delete-image d-none"
                                            type="submit">Delete</button>
                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-12 border-bottom mb-3 d-flex align-items-center gap-2">
                                <i class="ri-image-fill fs-5"></i>
                                <small class="text-muted fw-bold">LOCK SCREEN BACKGROUND</small>
                            </div>
                            <div class="col-auto">
                                <div class="lock-preview {{ $useSolidBg ? 'is-solid' : '' }}" @if($useSolidBg) style="background: {{ $bgColor }}" @endif aria-hidden="true">
                                    <img class="bg-image"
                                        src="{{ asset('web/uploads/bg_images/' . (auth()->user()->bg_image ?: 'default.png')) }}"
                                        alt="">
                                    <div class="lock-preview-clock">
                                        <strong id="bgPreviewTime">--:--</strong>
                                        <span id="bgPreviewDate"></span>
                                    </div>
                                </div>
                                <div class="lock-preview-note">This is how your lock screen will look.</div>
                            </div>
                            <div class="col">
                                <small class="text-danger fw-bold bg-error"></small>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <button class="btn btn-sm bg-mode-image {{ $useSolidBg ? 'btn-outline-primary' : 'btn-primary' }}" type="button">Image</button>
                                    <button class="btn btn-sm bg-mode-color {{ $useSolidBg ? 'btn-primary' : 'btn-outline-primary' }}" type="button">Solid color</button>
                                </div>
                                <div class="bg-image-tools {{ $useSolidBg ? 'd-none' : '' }}">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-primary btn-sm select-bg" type="button">Select Image</button>
                                        <form method="POST" action="{{ route('upload.bg.image') }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="file" name="bg_image" id="bgUpload"
                                                accept="image/svg+xml,image/webp,image/jpg,image/jpeg,image/png" hidden>
                                            <button class="btn btn-primary btn-sm upload-bg d-none" type="submit">Upload Image</button>
                                        </form>
                                        <button class="btn btn-outline-secondary btn-sm d-none cancel-bg" type="button">Cancel</button>
                                        <form method="POST" action="{{ route('default.bg.image') }}">
                                            @csrf
                                            <button class="btn btn-outline-danger btn-sm delete-bg d-none" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="bg-color-tools {{ $useSolidBg ? '' : 'd-none' }}">
                                    <form method="POST" action="{{ route('user.bg.color') }}" class="d-flex flex-wrap align-items-center gap-2">
                                        @csrf
                                        <input type="color" name="bg_color" id="bgColor" class="form-control form-control-color bg-color-picker"
                                            value="{{ $useSolidBg ? $bgColor : '#0b1220' }}" aria-label="Lock screen color">
                                        <button class="btn btn-primary btn-sm" type="submit">Use color</button>
                                    </form>
                                </div>
                                <form id="useImageForm" method="POST" action="{{ route('user.bg.color') }}" class="d-none">
                                    @csrf
                                    <input type="hidden" name="use_image" value="1">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- GENERAL INFORMATION SECTION --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <!-- Header -->
                        <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-4">
                            <i class="ri-information-line fs-5 text-primary"></i>
                            <small class="text-muted fw-bold text-uppercase">
                                General Information
                            </small>
                        </div>

                        <!-- Form -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control form-control-sm"
                                    value="{{ auth()->user()->name }}">
                                <small class="text-danger name-error"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control form-control-sm"
                                    value="{{ auth()->user()->last_name }}">
                                <small class="text-danger last-name-error"></small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-control form-control-sm">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ auth()->user()->gender === 'male' ? 'selected' : '' }}> Male
                                    </option>
                                    <option value="female" {{ auth()->user()->gender === 'female' ? 'selected' : '' }}>
                                        Female </option>
                                    <option value="other" {{ auth()->user()->gender === 'other' ? 'selected' : '' }}>
                                        Other </option>
                                </select>
                                <small class="text-danger gender-error"></small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control form-control-sm"
                                    value="{{ auth()->user()->phone}}">
                                <small class="text-danger phone-error"></small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">ID Card</label>
                                <input type="text" name="id_card" class="form-control form-control-sm"
                                    value="{{ auth()->user()->id_card }}">
                                <small class="text-danger id-card-error"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <select name="country" class="form-select form-select-sm country-select" data-selected="{{ auth()->user()->country }}">
                                    <option value="">Select country</option>
                                </select>
                                <small class="text-danger country-error"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <select name="city" class="form-select form-select-sm city-select" data-selected="{{ auth()->user()->city }}" disabled>
                                    <option value="">Select city</option>
                                </select>
                                <small class="text-danger city-error"></small>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control form-control-sm"
                                    value="{{ auth()->user()->address }}">
                                <small class="text-danger address-error"></small>
                            </div>

                        </div>

                        <!-- Button -->
                        <div class="text-end mt-4">
                            <button class="btn btn-sm btn-primary px-4 save-general-information">Save</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- PASSWORD AND PIN --}}
        <div class="row g-3 mb-3">
            <div class="{{ auth()->user()->is_registered ? 'col-lg-6' : 'col-lg-12' }}">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-4">
                            <i class="ri-lock-unlock-line fs-5 text-primary"></i>
                            <small class="text-muted fw-bold text-uppercase">
                                Change Password
                            </small>
                        </div>
                        <div class="row g-3">
                            <form class="change-password-form">
                                <div class="col-md-12">
                                    <label class="form-label">Old password</label>
                                    <input type="password" name="old_password" class="form-control form-control-sm"
                                        value="">
                                    <small class="text-danger old-password-error"></small>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">New password</label>
                                    <input type="password" name="new_password" class="form-control form-control-sm"
                                        value="">
                                    <small class="text-danger new-password-error"></small>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Confirm password</label>
                                    <input type="password" name="confirm_password" class="form-control form-control-sm"
                                        value="">
                                    <small class="text-danger confirm-password-error"></small>
                                </div>
                            </form>
                        </div>
                        <div class="text-end mt-4">
                            <button class="btn btn-sm btn-primary px-4 update-password">Update</button>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->is_registered)
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-4">
                            <i class="ri-lock-password-line fs-5 text-primary"></i>
                            <small class="text-muted fw-bold text-uppercase">PIN Password</small>
                        </div>
                        <p class="text-muted small">Use a 4 to 6 digit PIN. Turn on the option below to sign in with it.</p>
                        @if(auth()->user()->pin_password)
                            <p class="small mb-3 text-success pin-status">A PIN is already set. Enter a new one to replace it, or leave the PIN fields empty to keep it.</p>
                        @else
                            <p class="small mb-3 text-muted pin-status">No PIN is set yet.</p>
                        @endif
                        <div class="row g-3">
                            <form class="pin-password-form">
                                <div class="col-md-12">
                                    <label class="form-label">Current password</label>
                                    <input type="password" name="pin_current_password" class="form-control form-control-sm" autocomplete="current-password">
                                    <small class="text-danger pin-current-password-error"></small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">PIN</label>
                                    <input type="password" name="pin" class="form-control form-control-sm" inputmode="numeric" maxlength="6" autocomplete="new-password" placeholder="4 to 6 digits">
                                    <small class="text-danger pin-error"></small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm PIN</label>
                                    <input type="password" name="pin_confirmation" class="form-control form-control-sm" inputmode="numeric" maxlength="6" autocomplete="new-password">
                                    <small class="text-danger pin-confirmation-error"></small>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="use_pin_password" id="usePinPassword" value="1" {{ auth()->user()->use_pin_password ? 'checked' : '' }}>
                                        <label class="form-check-label" for="usePinPassword">Use PIN as password</label>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="text-end mt-4">
                            <button class="btn btn-sm btn-primary px-4 save-pin" type="button">Save PIN</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

<div class="modal fade" id="cropImageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop profile photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="crop-stage">
                    <img id="cropImage" alt="Crop profile photo">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <small class="text-muted">Drag the photo and scroll to zoom.</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="applyCrop">Use photo</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cropBgModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop lock screen background</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="crop-stage">
                    <img id="cropBgImage" alt="Crop lock screen background">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <small class="text-muted">Drag the image and scroll to zoom. The crop stays a rectangle.</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="applyBgCrop">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page-content -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
    const user_image = "{{ auth()->user()->profile_image }}"
    let cropper = null;
    let cropApplied = false;

    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (user_image == 'default.svg') {
            console.log('hide button');
            $('.delete-image').addClass('d-none')
        } else {
            $('.delete-image').removeClass('d-none')
        }

        $('.select-image').click(function (e) {
            e.preventDefault();
            $('#profileUpload').click();
        });

        function showSelectedImage(file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('.user-image').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
            $('.cancel-image').removeClass('d-none');
            $('.upload-image').removeClass('d-none');
            $('.select-image').addClass('d-none');
            $('.delete-image').addClass('d-none');
        }

        $('#profileUpload').change(function () {
            const input = this;
            const file = input.files[0];
            if (!file) {
                return;
            }

            const allowedExtensions = ['svg', 'webp', 'jpg', 'jpeg', 'png'];
            const maxSize = 10 * 1024 * 1024;
            const fileExtension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                $('.image-error').text('Invalid file type. Only SVG, WEBP, JPG, PNG are allowed.');
                $(input).val('');
                return false;
            }

            if (file.size > maxSize) {
                $('.image-error').text('File size exceeds 10 MB.');
                $(input).val('');
                return false;
            }

            $('.image-error').text('');

            if (fileExtension === 'svg') {
                showSelectedImage(file);
                return;
            }

            const image = document.getElementById('cropImage');
            const modalEl = document.getElementById('cropImageModal');
            const reader = new FileReader();

            reader.onload = function (e) {
                image.onload = function () {
                    const startCrop = function () {
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new Cropper(image, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 0.8,
                            responsive: true,
                            background: false,
                            guides: false,
                            center: false,
                            highlight: false,
                            movable: true,
                            zoomable: true,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                        });
                    };

                    if (modalEl.classList.contains('show')) {
                        startCrop();
                    } else {
                        modalEl.addEventListener('shown.bs.modal', startCrop, { once: true });
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                };
                image.onerror = function () {
                    $('.image-error').text('This image could not be opened.');
                    $(input).val('');
                };
                image.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        $('#cropImageModal').on('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            if (!cropApplied) {
                $('#profileUpload').val('');
            }
            cropApplied = false;
        });

        $('#applyCrop').on('click', function () {
            if (!cropper) {
                return;
            }

            const cropped = cropper.getCroppedCanvas({
                width: 512,
                height: 512,
                imageSmoothingQuality: 'high',
            });

            if (!cropped) {
                $('.image-error').text('Could not crop this image.');
                return;
            }

            const size = 512;
            const circle = document.createElement('canvas');
            circle.width = size;
            circle.height = size;
            const context = circle.getContext('2d');
            context.beginPath();
            context.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
            context.closePath();
            context.clip();
            context.drawImage(cropped, 0, 0, size, size);

            const button = this;
            button.disabled = true;
            button.textContent = 'Uploading...';

            circle.toBlob(function (blob) {
                if (!blob) {
                    $('.image-error').text('Could not crop this image.');
                    button.disabled = false;
                    button.textContent = 'Use photo';
                    return;
                }

                const croppedFile = new File([blob], 'profile.png', { type: 'image/png' });
                const transfer = new DataTransfer();
                transfer.items.add(croppedFile);
                const input = document.getElementById('profileUpload');
                input.files = transfer.files;
                cropApplied = true;
                input.closest('form').submit();
            }, 'image/png');
        });

        $('.remove-image').click(function (e) {
            e.preventDefault();
            $('.user-image').attr('src', "{{ asset('web/uploads/profile_image/' . auth()->user()->profile_image) }}");
            $('#profileUpload').val('');
        });

        $('.cancel-image').click(function (e) {
            e.preventDefault();
            $('.user-image').attr('src', "{{ asset('web/uploads/profile_image/' . auth()->user()->profile_image) }}");
            $('#profileUpload').val('');
            $('.cancel-image').addClass('d-none')
            $('.upload-image').addClass('d-none')
            $('.select-image').removeClass('d-none')
            if (user_image == 'default.svg') {
                $('.delete-image').addClass('d-none')
            } else {
                $('.delete-image').removeClass('d-none')
            }
        });

        $(document).on('click', '.save-general-information', function (e) {
            e.preventDefault();
            validateGeneralInformation();
        });

        function validateGeneralInformation() {

            let name = $('input[name="name"]');
            let last_name = $('input[name="last_name"]');
            let gender = $('select[name="gender"]');
            let phone = $('input[name="phone"]');
            let id_card = $('input[name="id_card"]');
            let country = $('select[name="country"]');
            let city = $('select[name="city"]');
            let address = $('input[name="address"]');

            let hasError = false;

            let phoneRegex = /^[0-9]{7,15}$/;

            function required(field, errorClass, message) {
                if (!field.val() || !field.val().trim()) {
                    $(errorClass).text(message);
                    field.removeClass("is-valid").addClass("is-invalid");
                    hasError = true;
                } else {
                    $(errorClass).text("");
                    field.removeClass("is-invalid").addClass("is-valid");
                }
            }

            // Required validations
            required(name, ".name-error", "Name is required");
            required(last_name, ".last-name-error", "Last name is required");
            required(gender, ".gender-error", "Gender is required");
            required(phone, ".phone-error", "Phone number is required");
            required(id_card, ".id-card-error", "ID card is required");
            required(country, ".country-error", "Country is required");
            required(city, ".city-error", "City is required");
            required(address, ".address-error", "Address is required");

            // Phone format
            if (phone.val().trim() && !phoneRegex.test(phone.val().trim())) {
                $(".phone-error").text("Phone must be 7–15 digits");
                phone.removeClass("is-valid").addClass("is-invalid");
                hasError = true;
            }

            if (hasError) return false;

            saveGeneralInformation();
        }

        function saveGeneralInformation() {

            $.ajax({
                url: "{{ route('user.update.profile') }}", // adjust if needed
                type: "POST",
                data: {
                    name: $('input[name="name"]').val(),
                    last_name: $('input[name="last_name"]').val(),
                    gender: $('select[name="gender"]').val(),
                    phone: $('input[name="phone"]').val(),
                    id_card: $('input[name="id_card"]').val(),
                    country: $('select[name="country"]').val(),
                    city: $('select[name="city"]').val(),
                    address: $('input[name="address"]').val(),
                },
                success: function (response) {
                    toastr[response.toast.type](
                        response.toast.message,
                        response.toast.title
                    );
                },
                error: function (xhr) {
                    const errors = xhr.responseJSON && xhr.responseJSON.errors;
                    const idCardError = errors && errors.id_card && errors.id_card[0];
                    const duplicate = !idCardError && /users_id_card_unique|Duplicate entry/.test(xhr.responseText || '');

                    if (idCardError || duplicate) {
                        const message = idCardError || 'This ID card number is already in use.';
                        $('input[name="id_card"]').removeClass('is-valid').addClass('is-invalid');
                        $('.id-card-error').text(message);
                        toastr.error(message, 'ID card');
                        return;
                    }

                    toastr.error('Could not update your profile.', 'Profile');
                }
            });
        }

        $(document).on('click', '.update-password', function () {
            validatePasswordForm();
        });

        function validatePasswordForm() {
            let oldPassword = $('input[name="old_password"]');
            let newPassword = $('input[name="new_password"]');
            let confirmPassword = $('input[name="confirm_password"]');

            let hasError = false;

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
            required(oldPassword, ".old-password-error", "Old password is required");
            required(newPassword, ".new-password-error", "New password is required");
            required(confirmPassword, ".confirm-password-error", "Confirm password is required");

            // Password length
            if (newPassword.val().trim() && newPassword.val().length < 8) {
                $(".new-password-error").text("Password must be at least 8 characters");
                newPassword.removeClass("is-valid").addClass("is-invalid");
                hasError = true;
            }

            if (
                newPassword.val().trim() &&
                confirmPassword.val().trim() &&
                newPassword.val() !== confirmPassword.val()
            ) {
                $(".confirm-password-error").text("Passwords do not match");
                confirmPassword.removeClass("is-valid").addClass("is-invalid");
                hasError = true;
            }

            if (hasError) {
                return false;
            }
            updatePassword();
            return true;
        }

        function updatePassword() {
            $.ajax({
                url: "{{ route('user.change.password')}}",
                type: "POST",
                data: {
                    old_password: $('input[name="old_password"]').val(),
                    new_password: $('input[name="new_password"]').val(),
                    confirm_password: $('input[name="confirm_password"]').val(),
                },
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function (response) {
                    resetPasswordForm()
                    if (response.success) {
                        toastr[response.toast.type](
                            response.toast.message,
                            response.toast.title
                        );
                    } else {
                        $('input[name="old_password"]').removeClass('is-valid').addClass('is-invalid');
                        $(".old-password-error").text(response.message)
                    }
                },
                error: function (xhr) {
                    if (xhr.responseJSON?.errors) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.old_password) {
                            $(".old-password-error").text(errors.old_password[0]);
                        }
                        if (errors.new_password) {
                            $(".new-password-error").text(errors.new_password[0]);
                        }
                    }
                }
            });
        }

        function resetPasswordForm() {
            let form = $('.change-password-form');
            form[0].reset();
            form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
            form.find('small.text-danger').text('');
        }

        $(document).on('click', '.save-pin', function () {
            savePin();
        });

        function savePin() {
            let currentPassword = $('input[name="pin_current_password"]');
            let pin = $('input[name="pin"]');
            let confirmPin = $('input[name="pin_confirmation"]');
            let hasError = false;
            let pinValue = pin.val().trim();
            let confirmValue = confirmPin.val().trim();

            $('.pin-current-password-error, .pin-error, .pin-confirmation-error').text('');
            currentPassword.add(pin).add(confirmPin).removeClass('is-invalid is-valid');

            if (!currentPassword.val().trim()) {
                $('.pin-current-password-error').text('Current password is required');
                currentPassword.addClass('is-invalid');
                hasError = true;
            }

            if (pinValue !== '' || confirmValue !== '') {
                if (!/^\d{4,6}$/.test(pinValue)) {
                    $('.pin-error').text('PIN must be 4 to 6 digits');
                    pin.addClass('is-invalid');
                    hasError = true;
                }
                if (pinValue !== confirmValue) {
                    $('.pin-confirmation-error').text('PIN confirmation does not match');
                    confirmPin.addClass('is-invalid');
                    hasError = true;
                }
            }

            if ($('#usePinPassword').is(':checked') && pinValue === '' && $('.pin-status').text().indexOf('already set') === -1) {
                $('.pin-error').text('Set a 4 to 6 digit PIN before turning this on.');
                pin.addClass('is-invalid');
                hasError = true;
            }

            if (hasError) {
                return;
            }

            $.ajax({
                url: "{{ route('user.setup.pin') }}",
                type: "POST",
                data: {
                    current_password: currentPassword.val(),
                    pin: pinValue,
                    pin_confirmation: confirmValue,
                    use_pin_password: $('#usePinPassword').is(':checked') ? 1 : 0
                },
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function (response) {
                    if (!response.success) {
                        if (response.message && response.message.toLowerCase().indexOf('current password') !== -1) {
                            currentPassword.addClass('is-invalid');
                            $('.pin-current-password-error').text(response.message);
                            return;
                        }
                        if (response.message) {
                            pin.addClass('is-invalid');
                            $('.pin-error').text(response.message);
                        }
                        return;
                    }

                    pin.val('');
                    confirmPin.val('');
                    currentPassword.val('');
                    if (response.has_pin) {
                        $('.pin-status').removeClass('text-muted').addClass('text-success')
                            .text('A PIN is already set. Enter a new one to replace it, or leave the PIN fields empty to keep it.');
                    }
                    if (response.toast) {
                        toastr[response.toast.type](response.toast.message, response.toast.title);
                    }
                },
                error: function (xhr) {
                    let errors = xhr.responseJSON && xhr.responseJSON.errors;
                    if (!errors) {
                        toastr.error('Could not save the PIN.', 'PIN');
                        return;
                    }
                    if (errors.current_password) {
                        $('.pin-current-password-error').text(errors.current_password[0]);
                    }
                    if (errors.pin) {
                        $('.pin-error').text(errors.pin[0]);
                    }
                    if (errors.pin_confirmation) {
                        $('.pin-confirmation-error').text(errors.pin_confirmation[0]);
                    }
                }
            });
        }
    });
</script>
<script>
    const user_bg = "{{ auth()->user()->bg_image ?: 'default.png' }}";
    const savedBgColor = @json($useSolidBg ? strtolower($bgColor) : null);
    const savedBgUrl = @json(asset('web/uploads/bg_images/' . (auth()->user()->bg_image ?: 'default.png')));
    let bgCropper = null;
    let bgCropApplied = false;

    $(document).ready(function () {
        function paintBgPreviewClock() {
            var time = document.getElementById('bgPreviewTime');
            var date = document.getElementById('bgPreviewDate');
            if (!time || !date) {
                return;
            }
            var now = new Date();
            time.textContent = now.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
            date.textContent = now.toLocaleDateString([], { weekday: 'long', month: 'long', day: 'numeric' });
        }
        paintBgPreviewClock();
        setInterval(paintBgPreviewClock, 15000);

        if (user_bg === 'default.png') {
            $('.delete-bg').addClass('d-none');
        } else {
            $('.delete-bg').removeClass('d-none');
        }

        function activateColorMode(color) {
            $('.bg-mode-color').addClass('btn-primary').removeClass('btn-outline-primary');
            $('.bg-mode-image').addClass('btn-outline-primary').removeClass('btn-primary');
            $('.bg-image-tools').addClass('d-none');
            $('.bg-color-tools').removeClass('d-none');
            $('.lock-preview').addClass('is-solid').css('background-color', color);
        }

        function activateImageMode() {
            $('.bg-mode-image').addClass('btn-primary').removeClass('btn-outline-primary');
            $('.bg-mode-color').addClass('btn-outline-primary').removeClass('btn-primary');
            $('.bg-color-tools').addClass('d-none');
            $('.bg-image-tools').removeClass('d-none');
            $('.lock-preview').removeClass('is-solid').css('background-color', '#080b14');
            $('.bg-image').attr('src', savedBgUrl);
            $('#bgUpload').val('');
            $('.cancel-bg').addClass('d-none');
            $('.upload-bg').addClass('d-none');
            $('.select-bg').removeClass('d-none');
        }

        $('.bg-mode-color').on('click', function () {
            activateColorMode($('#bgColor').val() || '#0b1220');
        });

        $('.bg-mode-image').on('click', function () {
            if (savedBgColor) {
                document.getElementById('useImageForm').submit();
                return;
            }
            activateImageMode();
        });

        $('#bgColor').on('input', function () {
            activateColorMode(this.value);
        });

        $('.select-bg').click(function (e) {
            e.preventDefault();
            $('#bgUpload').click();
        });

        function showSelectedBg(file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                $('.bg-image').attr('src', event.target.result);
            };
            reader.readAsDataURL(file);
            $('.cancel-bg').removeClass('d-none');
            $('.upload-bg').removeClass('d-none');
            $('.select-bg').addClass('d-none');
            $('.delete-bg').addClass('d-none');
        }

        $('#bgUpload').change(function () {
            const input = this;
            const file = input.files[0];
            if (!file) {
                return;
            }

            const allowedExtensions = ['svg', 'webp', 'jpg', 'jpeg', 'png'];
            const maxSize = 10 * 1024 * 1024;
            const fileExtension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                $('.bg-error').text('Invalid file type. Only SVG, WEBP, JPG, PNG are allowed.');
                $(input).val('');
                return false;
            }

            if (file.size > maxSize) {
                $('.bg-error').text('File size exceeds 10 MB.');
                $(input).val('');
                return false;
            }

            $('.bg-error').text('');

            if (fileExtension === 'svg') {
                showSelectedBg(file);
                return;
            }

            const image = document.getElementById('cropBgImage');
            const modalEl = document.getElementById('cropBgModal');
            const reader = new FileReader();

            reader.onload = function (event) {
                image.onload = function () {
                    const startCrop = function () {
                        if (bgCropper) {
                            bgCropper.destroy();
                        }
                        bgCropper = new Cropper(image, {
                            aspectRatio: 16 / 9,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 0.9,
                            responsive: true,
                            background: false,
                            guides: true,
                            center: true,
                            highlight: true,
                            movable: true,
                            zoomable: true,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                        });
                    };

                    if (modalEl.classList.contains('show')) {
                        startCrop();
                    } else {
                        modalEl.addEventListener('shown.bs.modal', startCrop, { once: true });
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                };
                image.onerror = function () {
                    $('.bg-error').text('This image could not be opened.');
                    $(input).val('');
                };
                image.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });

        $('#cropBgModal').on('hidden.bs.modal', function () {
            if (bgCropper) {
                bgCropper.destroy();
                bgCropper = null;
            }
            if (!bgCropApplied) {
                $('#bgUpload').val('');
            }
            bgCropApplied = false;
        });

        $('#applyBgCrop').on('click', function () {
            if (!bgCropper) {
                return;
            }

            const cropped = bgCropper.getCroppedCanvas({
                width: 1600,
                height: 900,
                imageSmoothingQuality: 'high',
            });

            if (!cropped) {
                $('.bg-error').text('Could not crop this image.');
                return;
            }

            const button = this;
            button.disabled = true;
            button.textContent = 'Updating...';

            cropped.toBlob(function (blob) {
                if (!blob) {
                    $('.bg-error').text('Could not crop this image.');
                    button.disabled = false;
                    button.textContent = 'OK';
                    return;
                }

                const croppedFile = new File([blob], 'background.png', { type: 'image/png' });
                const transfer = new DataTransfer();
                transfer.items.add(croppedFile);
                const input = document.getElementById('bgUpload');
                input.files = transfer.files;
                bgCropApplied = true;
                input.closest('form').submit();
            }, 'image/png');
        });

        $('.cancel-bg').click(function (e) {
            e.preventDefault();
            $('.bg-image').attr('src', "{{ asset('web/uploads/bg_images/' . (auth()->user()->bg_image ?: 'default.png')) }}");
            $('#bgUpload').val('');
            $('.cancel-bg').addClass('d-none');
            $('.upload-bg').addClass('d-none');
            $('.select-bg').removeClass('d-none');
            if (user_bg === 'default.png') {
                $('.delete-bg').addClass('d-none');
            } else {
                $('.delete-bg').removeClass('d-none');
            }
        });
    });
</script>
<script src="{{ asset('web/assets/js/country-city.js') }}"></script>
@stop