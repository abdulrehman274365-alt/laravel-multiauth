<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="categoryForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalTitle">New category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="categoryFormId">
                    <div class="mb-3">
                        <label class="form-label" for="categoryFormName">Name</label>
                        <input type="text" name="name" id="categoryFormName" class="form-control" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="categoryFormDescription">Description</label>
                        <textarea name="description" id="categoryFormDescription" class="form-control" rows="3" maxlength="1000"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="categoryFormStatus">Status</label>
                        <select name="status" id="categoryFormStatus" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="categoryFormSave">Save category</button>
                </div>
            </form>
        </div>
    </div>
</div>
