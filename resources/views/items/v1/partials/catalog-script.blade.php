<script>
    const categoryStoreUrl = "{{ route('items.categories.store', [], false) }}";
    const categoryUpdateUrl = "{{ route('items.categories.update', ['id' => '__ID__'], false) }}";
    const vendorStoreUrl = "{{ route('items.vendors.store', [], false) }}";
    const itemStoreUrl = "{{ route('items.store', [], false) }}";
    const itemUpdateUrl = "{{ route('items.update', ['id' => '__ID__'], false) }}";
    const csrfToken = "{{ csrf_token() }}";
    const latestCategoryId = "{{ $latestCategoryId }}";
    let removedPhotoIds = [];
    let ignorePhotoRemove = false;
    let itemDropzone = null;

    function money(value) {
        return (Math.round(value * 100) / 100).toFixed(2);
    }

    function saleAmount(price, type, discount) {
        price = Math.max(0, Number(price) || 0);
        discount = Math.max(0, Number(discount) || 0);
        if (type === 'percent') {
            return Math.max(0, price - (price * Math.min(100, discount) / 100));
        }
        if (type === 'fixed') {
            return Math.max(0, price - discount);
        }
        return price;
    }

    function paintItemSale() {
        const retail = saleAmount(
            document.getElementById('itemFormRetail').value,
            document.getElementById('itemFormDiscountType').value,
            document.getElementById('itemFormDiscountValue').value
        );
        const wholesale = saleAmount(
            document.getElementById('itemFormWholesale').value,
            document.getElementById('itemFormWholesaleType').value,
            document.getElementById('itemFormWholesaleValue').value
        );
        document.getElementById('itemRetailSale').textContent = money(retail);
        document.getElementById('itemWholesaleSale').textContent = money(wholesale);
    }

    function clearFormErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(function (field) {
            field.classList.remove('is-invalid');
        });
        form.querySelectorAll('.js-field-error').forEach(function (note) {
            note.remove();
        });
    }

    function showFormErrors(form, errors) {
        clearFormErrors(form);
        const photoError = document.getElementById('itemPhotoError');
        if (photoError) {
            photoError.textContent = '';
        }
        Object.keys(errors || {}).forEach(function (name) {
            if (name === 'photos' || name.indexOf('photos.') === 0) {
                const input = document.getElementById('itemPhotoDropzone');
                if (input) {
                    input.classList.add('is-invalid');
                }
                if (photoError && !photoError.textContent) {
                    photoError.textContent = errors[name][0];
                }
                return;
            }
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

    function postForm(url, form, extra) {
        const data = new FormData(form);
        data.append('_token', csrfToken);
        if (extra) {
            extra(data);
        }
        return fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: data
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        });
    }

    function openCategoryModal(category) {
        const form = document.getElementById('categoryForm');
        clearFormErrors(form);
        document.getElementById('categoryFormId').value = category && category.id ? category.id : '';
        document.getElementById('categoryFormName').value = category && category.name ? category.name : '';
        document.getElementById('categoryFormDescription').value = category && category.description ? category.description : '';
        document.getElementById('categoryFormStatus').value = category && category.status ? category.status : 'active';
        document.getElementById('categoryModalTitle').textContent = category && category.id ? 'Edit category' : 'New category';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('categoryModal')).show();
    }

    function blankItem(categoryId) {
        return {
            id: '',
            item_category_id: categoryId || latestCategoryId || '',
            vendor_id: '',
            name: '',
            sku: '',
            barcode: '',
            description: '',
            unit: 'pcs',
            cost_price: 0,
            retail_price: 0,
            wholesale_price: 0,
            discount_type: 'none',
            discount_value: 0,
            wholesale_discount_type: 'none',
            wholesale_discount_value: 0,
            tax_rate: 0,
            tax_inclusive: false,
            stock_qty: 0,
            low_stock: 0,
            track_stock: true,
            status: 'active',
            photos: []
        };
    }

    function initItemDropzone() {
        if (itemDropzone || !window.Dropzone || !document.getElementById('itemPhotoDropzone')) {
            return;
        }
        itemDropzone = new Dropzone('#itemPhotoDropzone', {
            url: itemStoreUrl,
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 5,
            maxFiles: 5,
            maxFilesize: 1,
            acceptedFiles: 'image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp',
            addRemoveLinks: true,
            clickable: true,
            dictDefaultMessage: 'Drop photos here or click to upload',
            dictFileTooBig: 'Each photo must be 1 MB or smaller.',
            dictInvalidFileType: 'Photos must be jpeg, jpg, png, or webp.',
            dictMaxFilesExceeded: 'An item can have at most 5 photos.',
            dictRemoveFile: 'Remove'
        });
        itemDropzone.on('removedfile', function (file) {
            if (ignorePhotoRemove || !file.existingId) {
                return;
            }
            removedPhotoIds.push(String(file.existingId));
        });
        itemDropzone.on('error', function (file, message) {
            const text = typeof message === 'string' ? message : 'This photo could not be added.';
            document.getElementById('itemPhotoError').textContent = text;
            if (!file || file.accepted === true || file.existingId) {
                return;
            }
            setTimeout(function () {
                if (file.previewElement) {
                    itemDropzone.removeFile(file);
                }
            }, 0);
        });
        itemDropzone.on('addedfile', function () {
            document.getElementById('itemPhotoError').textContent = '';
        });
    }

    function resetItemPhotos(photos) {
        initItemDropzone();
        removedPhotoIds = [];
        document.getElementById('itemPhotoError').textContent = '';
        if (!itemDropzone) {
            return;
        }
        ignorePhotoRemove = true;
        itemDropzone.removeAllFiles(true);
        ignorePhotoRemove = false;
        (photos || []).forEach(function (photo) {
            const mock = {
                name: 'Photo ' + photo.id,
                size: 12345,
                existingId: photo.id,
                accepted: true,
                status: Dropzone.SUCCESS
            };
            itemDropzone.displayExistingFile(mock, photo.url, null, null, false);
            itemDropzone.files.push(mock);
        });
    }

    function openItemModal(item) {
        const form = document.getElementById('itemForm');
        clearFormErrors(form);
        document.getElementById('newCategoryBox').classList.add('d-none');
        document.getElementById('newVendorBox').classList.add('d-none');
        document.getElementById('quickCategoryError').textContent = '';
        document.getElementById('quickVendorError').textContent = '';
        document.getElementById('itemFormId').value = item.id || '';
        document.getElementById('itemFormCategory').value = item.item_category_id || '';
        document.getElementById('itemFormVendor').value = item.vendor_id || '';
        document.getElementById('itemFormName').value = item.name || '';
        document.getElementById('itemFormSku').value = item.sku || '';
        document.getElementById('itemFormBarcode').value = item.barcode || '';
        document.getElementById('itemFormUnit').value = item.unit || 'pcs';
        document.getElementById('itemFormDescription').value = item.description || '';
        document.getElementById('itemFormCost').value = item.cost_price ?? 0;
        document.getElementById('itemFormRetail').value = item.retail_price ?? 0;
        document.getElementById('itemFormWholesale').value = item.wholesale_price ?? 0;
        document.getElementById('itemFormDiscountType').value = item.discount_type || 'none';
        document.getElementById('itemFormDiscountValue').value = item.discount_value ?? 0;
        document.getElementById('itemFormWholesaleType').value = item.wholesale_discount_type || 'none';
        document.getElementById('itemFormWholesaleValue').value = item.wholesale_discount_value ?? 0;
        document.getElementById('itemFormTax').value = item.tax_rate ?? 0;
        document.getElementById('itemFormStock').value = item.stock_qty ?? 0;
        document.getElementById('itemFormLow').value = item.low_stock ?? 0;
        document.getElementById('itemFormStatus').value = item.status || 'active';
        document.getElementById('itemFormTaxInclusive').checked = !!item.tax_inclusive;
        document.getElementById('itemFormTrackStock').checked = item.track_stock !== false && item.track_stock !== 0;
        document.getElementById('itemModalTitle').textContent = item.id ? 'Edit item' : 'New item';
        resetItemPhotos(item.photos || []);
        paintItemSale();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('itemModal')).show();
    }

    document.getElementById('categoryForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const form = event.currentTarget;
        const id = document.getElementById('categoryFormId').value;
        const button = document.getElementById('categoryFormSave');
        button.disabled = true;
        postForm(id ? categoryUpdateUrl.replace('__ID__', id) : categoryStoreUrl, form).then(function (result) {
            if (!result.ok) {
                showFormErrors(form, result.body.errors || {});
                toastr.error((result.body.message) || 'Could not save the category.', 'Category');
                return;
            }
            toastr.success(result.body.message || 'Category saved.', 'Category');
            window.location.reload();
        }).catch(function () {
            toastr.error('Could not save the category.', 'Category');
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.getElementById('itemForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const form = event.currentTarget;
        const id = document.getElementById('itemFormId').value;
        const button = document.getElementById('itemFormSave');
        button.disabled = true;
        const photoError = document.getElementById('itemPhotoError');
        const freshPhotos = itemDropzone ? itemDropzone.files.filter(function (file) {
            return !file.existingId && file.accepted;
        }) : [];
        const keptPhotos = itemDropzone ? itemDropzone.files.filter(function (file) {
            return !!file.existingId;
        }) : [];
        if (freshPhotos.length + keptPhotos.length > 5) {
            photoError.textContent = 'An item can have at most 5 photos.';
            button.disabled = false;
            return;
        }
        postForm(id ? itemUpdateUrl.replace('__ID__', id) : itemStoreUrl, form, function (data) {
            freshPhotos.forEach(function (file) {
                data.append('photos[]', file);
            });
            removedPhotoIds.forEach(function (photoId) {
                data.append('remove_photo_ids[]', photoId);
            });
        }).then(function (result) {
            if (!result.ok) {
                showFormErrors(form, result.body.errors || {});
                toastr.error((result.body && result.body.message) || 'Please check the item fields.', 'Item');
                return;
            }
            toastr.success(result.body.message || 'Item saved.', 'Item');
            if (!id && typeof window.onItemSaved === 'function') {
                const modal = bootstrap.Modal.getInstance(document.getElementById('itemModal'));
                if (modal) {
                    modal.hide();
                }
                window.onItemSaved(result.body.item || null);
                return;
            }
            window.location.reload();
        }).catch(function () {
            toastr.error('Could not save the item.', 'Item');
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.getElementById('toggleNewCategory').addEventListener('click', function () {
        document.getElementById('newCategoryBox').classList.toggle('d-none');
        document.getElementById('quickCategoryName').focus();
    });

    document.getElementById('toggleNewVendor').addEventListener('click', function () {
        document.getElementById('newVendorBox').classList.toggle('d-none');
        document.getElementById('quickVendorCompany').focus();
    });

    document.getElementById('saveQuickVendor').addEventListener('click', function () {
        const error = document.getElementById('quickVendorError');
        const fields = {
            company_name: document.getElementById('quickVendorCompany').value.trim(),
            contact_email: document.getElementById('quickVendorEmail').value.trim(),
            contact_no: document.getElementById('quickVendorPhone').value.trim(),
            contact_person_name: document.getElementById('quickVendorPerson').value.trim(),
            contact_person_number: document.getElementById('quickVendorPersonPhone').value.trim(),
            contact_person_email: document.getElementById('quickVendorPersonEmail').value.trim(),
            contact_source: document.getElementById('quickVendorSource').value.trim()
        };
        error.textContent = '';
        if (!fields.company_name || !fields.contact_email || !fields.contact_no || !fields.contact_person_name || !fields.contact_person_number || !fields.contact_person_email || !fields.contact_source) {
            error.textContent = 'Fill in every vendor field.';
            return;
        }
        const button = this;
        button.disabled = true;
        const data = new FormData();
        data.append('_token', csrfToken);
        Object.keys(fields).forEach(function (key) {
            data.append(key, fields[key]);
        });
        fetch(vendorStoreUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: data
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                const errors = result.body.errors || {};
                const first = Object.keys(errors)[0];
                error.textContent = (first && errors[first][0]) || result.body.message || 'Could not save the vendor.';
                return;
            }
            const vendor = result.body.vendor;
            const select = document.getElementById('itemFormVendor');
            const option = document.createElement('option');
            option.value = vendor.id;
            option.textContent = vendor.company_name;
            select.appendChild(option);
            select.value = vendor.id;
            ['quickVendorCompany', 'quickVendorSource', 'quickVendorEmail', 'quickVendorPhone', 'quickVendorPerson', 'quickVendorPersonPhone', 'quickVendorPersonEmail'].forEach(function (id) {
                document.getElementById(id).value = '';
            });
            document.getElementById('newVendorBox').classList.add('d-none');
            toastr.success(result.body.message || 'Vendor saved.', 'Vendor');
        }).catch(function () {
            error.textContent = 'Could not save the vendor.';
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.getElementById('saveQuickCategory').addEventListener('click', function () {
        const name = document.getElementById('quickCategoryName').value.trim();
        const error = document.getElementById('quickCategoryError');
        error.textContent = '';
        if (!name) {
            error.textContent = 'Category name is required.';
            return;
        }
        const button = this;
        button.disabled = true;
        const data = new FormData();
        data.append('_token', csrfToken);
        data.append('name', name);
        data.append('description', document.getElementById('quickCategoryDescription').value);
        data.append('status', 'active');
        fetch(categoryStoreUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: data
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                const errors = result.body.errors || {};
                error.textContent = (errors.name && errors.name[0]) || result.body.message || 'Could not save the category.';
                return;
            }
            const category = result.body.category;
            const select = document.getElementById('itemFormCategory');
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            select.appendChild(option);
            select.value = category.id;
            document.getElementById('quickCategoryName').value = '';
            document.getElementById('quickCategoryDescription').value = '';
            document.getElementById('newCategoryBox').classList.add('d-none');
            toastr.success(result.body.message || 'Category saved.', 'Category');
        }).catch(function () {
            error.textContent = 'Could not save the category.';
        }).finally(function () {
            button.disabled = false;
        });
    });

    document.querySelectorAll('.item-price').forEach(function (input) {
        input.addEventListener('input', paintItemSale);
        input.addEventListener('change', paintItemSale);
    });

    document.addEventListener('click', function (event) {
        const categoryButton = event.target.closest('.js-edit-category');
        if (categoryButton) {
            openCategoryModal({
                id: categoryButton.getAttribute('data-id'),
                name: categoryButton.getAttribute('data-name'),
                description: categoryButton.getAttribute('data-description'),
                status: categoryButton.getAttribute('data-status')
            });
            return;
        }
        const newCategory = event.target.closest('.js-new-category');
        if (newCategory) {
            openCategoryModal(null);
            return;
        }
        const newItem = event.target.closest('.js-new-item');
        if (newItem) {
            openItemModal(blankItem(newItem.getAttribute('data-category') || latestCategoryId));
            return;
        }
        const editItem = event.target.closest('.js-edit-item');
        if (editItem) {
            const payload = (window.itemEditPayloads || {})['item-' + editItem.getAttribute('data-id')];
            if (!payload) {
                toastr.error('Could not open this item.', 'Item');
                return;
            }
            openItemModal(payload);
        }
    });

    try {
        initItemDropzone();
    } catch (error) {
        itemDropzone = null;
    }
</script>
