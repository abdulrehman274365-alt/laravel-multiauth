<script>
    const buyerStoreUrl = "{{ route('orders.buyers.store', [], false) }}";
    const buyerUpdateUrl = "{{ route('orders.buyers.update', ['id' => '__ID__'], false) }}";
    const buyerCsrf = "{{ csrf_token() }}";

    function clearBuyerErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(function (field) {
            field.classList.remove('is-invalid');
        });
        form.querySelectorAll('.js-field-error').forEach(function (note) {
            note.remove();
        });
    }

    function showBuyerErrors(form, errors) {
        clearBuyerErrors(form);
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

    function openBuyerModal(buyer) {
        const form = document.getElementById('buyerForm');
        clearBuyerErrors(form);
        const editing = buyer && buyer.id;
        document.getElementById('buyerFormId').value = editing ? buyer.id : '';
        document.getElementById('buyerCompany').value = editing ? buyer.company : '';
        document.getElementById('buyerSource').value = editing ? buyer.source : '';
        document.getElementById('buyerEmail').value = editing ? buyer.email : '';
        document.getElementById('buyerNumber').value = editing ? buyer.number : '';
        document.getElementById('buyerPerson').value = editing ? buyer.contact_person_name : '';
        document.getElementById('buyerPersonEmail').value = editing ? buyer.contact_person_email : '';
        document.getElementById('buyerPending').value = editing ? buyer.pending_amount : '0';
        document.getElementById('buyerPaid').value = editing ? buyer.paid_amount : '0';
        document.getElementById('buyerAvailable').value = editing ? buyer.available_amount : '0';
        document.getElementById('buyerModalTitle').textContent = editing ? 'Edit buyer' : 'New buyer';
        document.getElementById('buyerFormSave').textContent = editing ? 'Save buyer' : 'Save buyer';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('buyerModal')).show();
    }

    document.getElementById('buyerForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const form = event.currentTarget;
        const button = document.getElementById('buyerFormSave');
        const id = document.getElementById('buyerFormId').value;
        button.disabled = true;
        const data = new FormData(form);
        data.append('_token', buyerCsrf);
        fetch(id ? buyerUpdateUrl.replace('__ID__', id) : buyerStoreUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': buyerCsrf
            },
            body: data
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                showBuyerErrors(form, result.body.errors || {});
                toastr.error((result.body && result.body.message) || 'Could not save the buyer.', 'Buyer');
                return;
            }
            toastr.success(result.body.message || 'Buyer saved.', 'Buyer');
            const modal = bootstrap.Modal.getInstance(document.getElementById('buyerModal'));
            if (modal) {
                modal.hide();
            }
            if (typeof window.onBuyerSaved === 'function') {
                window.onBuyerSaved(result.body.buyer);
                return;
            }
            window.location.reload();
        }).catch(function () {
            toastr.error('Could not save the buyer.', 'Buyer');
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.addEventListener('click', function (event) {
        if (event.target.closest('.js-new-buyer')) {
            openBuyerModal(null);
            return;
        }
        const editButton = event.target.closest('.js-edit-buyer');
        if (!editButton) {
            return;
        }
        const buyer = (window.buyerPayloads || {})['buyer-' + editButton.getAttribute('data-id')];
        if (!buyer) {
            toastr.error('Could not open this buyer.', 'Buyer');
            return;
        }
        openBuyerModal(buyer);
    });
</script>
