@php
    use App\Models\Item;
@endphp
<link href="{{ asset('web/assets/libs/dropzone/dropzone.css') }}" rel="stylesheet">
<style>
    #itemModal.modal { overflow: hidden; }
    #itemModal .modal-dialog {
        height: calc(100vh - 2rem);
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
    }
    #itemModal .modal-content {
        height: 100%;
        overflow: hidden;
    }
    #itemModal #itemForm {
        height: 100%;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }
    #itemModal .modal-header,
    #itemModal .modal-footer { flex: 0 0 auto; }
    #itemModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }
    #itemPhotoDropzone {
        min-height: 140px;
        padding: 8px;
        border: 2px dashed var(--bs-border-color);
        background: var(--bs-tertiary-bg);
        border-radius: 10px;
    }
    #itemPhotoDropzone .dz-message { font-size: .95rem; margin: 1.4rem 0; }
</style>
<div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="itemForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="itemModalTitle">New item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="itemFormId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="itemFormCategory">Category</label>
                            <div class="d-flex gap-2">
                                <select name="item_category_id" id="itemFormCategory" class="form-select" required>
                                    <option value="">Select a category</option>
                                    @foreach($categoryOptions as $option)
                                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-light text-nowrap" id="toggleNewCategory">New</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="itemFormVendor">Vendor</label>
                            <div class="d-flex gap-2">
                                <select name="vendor_id" id="itemFormVendor" class="form-select" required>
                                    <option value="">Select a vendor</option>
                                    @foreach($vendorOptions as $option)
                                        <option value="{{ $option->id }}">{{ $option->company_name }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-light text-nowrap" id="toggleNewVendor">New</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="itemFormName">Name</label>
                            <input type="text" name="name" id="itemFormName" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-12 d-none" id="newCategoryBox">
                            <div class="border rounded p-3">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-5">
                                        <label class="form-label" for="quickCategoryName">New category name</label>
                                        <input type="text" id="quickCategoryName" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="quickCategoryDescription">Description</label>
                                        <input type="text" id="quickCategoryDescription" class="form-control" maxlength="1000">
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-primary w-100" id="saveQuickCategory">Save category</button>
                                    </div>
                                </div>
                                <small class="text-danger d-block mt-2" id="quickCategoryError"></small>
                            </div>
                        </div>
                        <div class="col-12 d-none" id="newVendorBox">
                            <div class="border rounded p-3">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label" for="quickVendorCompany">Company name</label>
                                        <input type="text" id="quickVendorCompany" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="quickVendorSource">Contact source</label>
                                        <input type="text" id="quickVendorSource" class="form-control" maxlength="255" placeholder="Website, referral, trade show">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="quickVendorEmail">Contact email</label>
                                        <input type="email" id="quickVendorEmail" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="quickVendorPhone">Contact no.</label>
                                        <input type="text" id="quickVendorPhone" class="form-control" maxlength="30">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="quickVendorPerson">Contact person name</label>
                                        <input type="text" id="quickVendorPerson" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="quickVendorPersonPhone">Contact person number</label>
                                        <input type="text" id="quickVendorPersonPhone" class="form-control" maxlength="30">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="quickVendorPersonEmail">Contact person email</label>
                                        <input type="email" id="quickVendorPersonEmail" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-primary w-100" id="saveQuickVendor">Save vendor</button>
                                    </div>
                                </div>
                                <small class="text-danger d-block mt-2" id="quickVendorError"></small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormSku">SKU</label>
                            <input type="text" name="sku" id="itemFormSku" class="form-control" maxlength="64">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormBarcode">Barcode</label>
                            <input type="text" name="barcode" id="itemFormBarcode" class="form-control" maxlength="64">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormUnit">Unit</label>
                            <select name="unit" id="itemFormUnit" class="form-select">
                                @foreach(Item::UNITS as $unit => $label)
                                    <option value="{{ $unit }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="itemFormDescription">Description</label>
                            <textarea name="description" id="itemFormDescription" class="form-control" rows="2" maxlength="2000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Photos</label>
                            <div id="itemPhotoDropzone" class="dropzone">
                                <div class="dz-message">Drop photos here or click to upload</div>
                            </div>
                            <div class="form-text">Optional. Up to 5 photos. JPEG, JPG, PNG, or WEBP. 1 MB each.</div>
                            <div id="itemPhotoError" class="text-danger small mt-1"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormCost">Cost price</label>
                            <input type="number" step="0.01" min="0" name="cost_price" id="itemFormCost" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormRetail">Retail price (per unit)</label>
                            <input type="number" step="0.01" min="0" name="retail_price" id="itemFormRetail" class="form-control item-price" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormWholesale">Wholesale price</label>
                            <input type="number" step="0.01" min="0" name="wholesale_price" id="itemFormWholesale" class="form-control item-price" value="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="itemFormDiscountType">Per-unit discount</label>
                            <select name="discount_type" id="itemFormDiscountType" class="form-select item-price">
                                <option value="none">None</option>
                                <option value="percent">Percent</option>
                                <option value="fixed">Fixed amount</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="itemFormDiscountValue">Discount value</label>
                            <input type="number" step="0.01" min="0" name="discount_value" id="itemFormDiscountValue" class="form-control item-price" value="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="itemFormWholesaleType">Wholesale discount</label>
                            <select name="wholesale_discount_type" id="itemFormWholesaleType" class="form-select item-price">
                                <option value="none">None</option>
                                <option value="percent">Percent</option>
                                <option value="fixed">Fixed amount</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="itemFormWholesaleValue">Wholesale value</label>
                            <input type="number" step="0.01" min="0" name="wholesale_discount_value" id="itemFormWholesaleValue" class="form-control item-price" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormTax">Tax rate %</label>
                            <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="itemFormTax" class="form-control item-price" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormStock">Stock quantity</label>
                            <input type="number" step="0.001" min="0" name="stock_qty" id="itemFormStock" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormLow">Low stock alert</label>
                            <input type="number" step="0.001" min="0" name="low_stock" id="itemFormLow" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFormStatus">Status</label>
                            <select name="status" id="itemFormStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input item-price" type="checkbox" name="tax_inclusive" id="itemFormTaxInclusive" value="1">
                                <label class="form-check-label" for="itemFormTaxInclusive">Tax included in sale amount</label>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="track_stock" id="itemFormTrackStock" value="1" checked>
                                <label class="form-check-label" for="itemFormTrackStock">Track stock</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Sale amount per unit</div>
                            <div class="fs-4 fw-semibold" id="itemRetailSale">0.00</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Wholesale sale amount</div>
                            <div class="fs-4 fw-semibold" id="itemWholesaleSale">0.00</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="itemFormSave">Save item</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('web/assets/libs/dropzone/dropzone.js') }}"></script>
<script>
    if (window.Dropzone) {
        Dropzone.autoDiscover = false;
    }
</script>
