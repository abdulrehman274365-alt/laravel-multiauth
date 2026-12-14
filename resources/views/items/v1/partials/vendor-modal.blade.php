<div class="modal fade" id="vendorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="vendorForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="vendorModalTitle">New vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="vendorFormId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="vendorFormCompany">Company name</label>
                            <input type="text" name="company_name" id="vendorFormCompany" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="vendorFormSource">Contact source</label>
                            <input type="text" name="contact_source" id="vendorFormSource" class="form-control" maxlength="255" required placeholder="Website, referral, trade show">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="vendorFormEmail">Contact email</label>
                            <input type="email" name="contact_email" id="vendorFormEmail" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="vendorFormPhone">Contact no.</label>
                            <input type="text" name="contact_no" id="vendorFormPhone" class="form-control" maxlength="30" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="vendorFormPerson">Contact person name</label>
                            <input type="text" name="contact_person_name" id="vendorFormPerson" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="vendorFormPersonPhone">Contact person number</label>
                            <input type="text" name="contact_person_number" id="vendorFormPersonPhone" class="form-control" maxlength="30" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="vendorFormPersonEmail">Contact person email</label>
                            <input type="email" name="contact_person_email" id="vendorFormPersonEmail" class="form-control" maxlength="255" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="vendorFormSave">Save vendor</button>
                </div>
            </form>
        </div>
    </div>
</div>
