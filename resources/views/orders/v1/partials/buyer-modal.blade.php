<div class="modal fade" id="buyerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="buyerForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyerModalTitle">New buyer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="buyerFormId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="buyerCompany">Company</label>
                            <input type="text" name="company" id="buyerCompany" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="buyerSource">Source</label>
                            <input type="text" name="source" id="buyerSource" class="form-control" maxlength="255" required placeholder="Website, referral, walk-in">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="buyerEmail">Email</label>
                            <input type="email" name="email" id="buyerEmail" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="buyerNumber">Number</label>
                            <input type="text" name="number" id="buyerNumber" class="form-control" maxlength="30" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="buyerPerson">Contact person name</label>
                            <input type="text" name="contact_person_name" id="buyerPerson" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="buyerPersonEmail">Contact person email</label>
                            <input type="email" name="contact_person_email" id="buyerPersonEmail" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="buyerPending">Pending amount</label>
                            <input type="number" name="pending_amount" id="buyerPending" class="form-control" min="0" step="0.01" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="buyerPaid">Paid amount</label>
                            <input type="number" name="paid_amount" id="buyerPaid" class="form-control" min="0" step="0.01" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="buyerAvailable">Available amount</label>
                            <input type="number" name="available_amount" id="buyerAvailable" class="form-control" min="0" step="0.01" value="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="buyerFormSave">Save buyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
