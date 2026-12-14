<script>
    const vendorStoreUrl = "{{ route('items.vendors.store', [], false) }}";
    const vendorUpdateUrl = "{{ route('items.vendors.update', ['id' => '__ID__'], false) }}";
    const vendorCsrf = "{{ csrf_token() }}";

    function clearVendorErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(function (field) {
            field.classList.remove('is-invalid');
        });
        form.querySelectorAll('.js-field-error').forEach(function (note) {
            note.remove();
        });
    }

    function showVendorErrors(form, errors) {
        clearVendorErrors(form);
        Object.keys(errors || {}).forEach(function (name) {
            const field = form.querySelector('[name="' + name + '"]');
            if (!field) {
                return;
            }
            field.classList.add('is-invalid');
            const note = document.createElement('div');
            note.className = 'invalid-feedback d-block js-field-error';
            note.textContent = errors[name][0];
            field.insertAdjacentElement('afterend', note);
        });
    }

    function vendorRecord(id) {
        return (window.vendorPayloads || {})['vendor-' + id] || null;
    }

    function openVendorModal(vendor) {
        const form = document.getElementById('vendorForm');
        clearVendorErrors(form);
        document.getElementById('vendorFormId').value = vendor && vendor.id ? vendor.id : '';
        document.getElementById('vendorFormCompany').value = vendor && vendor.company_name ? vendor.company_name : '';
        document.getElementById('vendorFormEmail').value = vendor && vendor.contact_email ? vendor.contact_email : '';
        document.getElementById('vendorFormPhone').value = vendor && vendor.contact_no ? vendor.contact_no : '';
        document.getElementById('vendorFormPerson').value = vendor && vendor.contact_person_name ? vendor.contact_person_name : '';
        document.getElementById('vendorFormPersonPhone').value = vendor && vendor.contact_person_number ? vendor.contact_person_number : '';
        document.getElementById('vendorFormPersonEmail').value = vendor && vendor.contact_person_email ? vendor.contact_person_email : '';
        document.getElementById('vendorFormSource').value = vendor && vendor.contact_source ? vendor.contact_source : '';
        document.getElementById('vendorModalTitle').textContent = vendor && vendor.id ? 'Edit vendor' : 'New vendor';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('vendorModal')).show();
    }

    function openVendorView(vendor) {
        document.getElementById('vendorViewCompany').textContent = vendor.company_name || 'Vendor';
        document.getElementById('vendorViewEmail').textContent = vendor.contact_email || '—';
        document.getElementById('vendorViewPhone').textContent = vendor.contact_no || '—';
        document.getElementById('vendorViewPerson').textContent = vendor.contact_person_name || '—';
        document.getElementById('vendorViewPersonPhone').textContent = vendor.contact_person_number || '—';
        document.getElementById('vendorViewPersonEmail').textContent = vendor.contact_person_email || '—';
        document.getElementById('vendorViewSource').textContent = vendor.contact_source || '—';
        document.getElementById('vendorViewItems').textContent = String(vendor.items_count || 0);
        document.getElementById('vendorViewEdit').setAttribute('data-id', vendor.id);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('vendorViewModal')).show();
    }

    document.getElementById('vendorForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const form = event.currentTarget;
        const id = document.getElementById('vendorFormId').value;
        const button = document.getElementById('vendorFormSave');
        button.disabled = true;
        const data = new FormData(form);
        data.append('_token', vendorCsrf);
        fetch(id ? vendorUpdateUrl.replace('__ID__', id) : vendorStoreUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': vendorCsrf
            },
            body: data
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                showVendorErrors(form, result.body.errors || {});
                toastr.error((result.body && result.body.message) || 'Could not save the vendor.', 'Vendor');
                return;
            }
            toastr.success(result.body.message || 'Vendor saved.', 'Vendor');
            window.location.reload();
        }).catch(function () {
            toastr.error('Could not save the vendor.', 'Vendor');
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.getElementById('vendorViewEdit').addEventListener('click', function () {
        const vendor = vendorRecord(this.getAttribute('data-id'));
        const view = bootstrap.Modal.getInstance(document.getElementById('vendorViewModal'));
        if (view) {
            view.hide();
        }
        if (vendor) {
            openVendorModal(vendor);
        }
    });

    document.addEventListener('click', function (event) {
        const viewButton = event.target.closest('.js-view-vendor');
        if (viewButton) {
            const vendor = vendorRecord(viewButton.getAttribute('data-id'));
            if (!vendor) {
                toastr.error('Could not open this vendor.', 'Vendor');
                return;
            }
            openVendorView(vendor);
            return;
        }
        const editButton = event.target.closest('.js-edit-vendor');
        if (editButton) {
            const vendor = vendorRecord(editButton.getAttribute('data-id'));
            if (!vendor) {
                toastr.error('Could not open this vendor.', 'Vendor');
                return;
            }
            openVendorModal(vendor);
            return;
        }
        if (event.target.closest('.js-new-vendor')) {
            openVendorModal(null);
        }
    });
</script>
