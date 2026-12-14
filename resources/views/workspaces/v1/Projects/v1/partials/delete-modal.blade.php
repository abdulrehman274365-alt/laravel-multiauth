<div class="modal fade" id="deleteProjectModal" tabindex="-1" aria-labelledby="deleteProjectTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteProjectForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteProjectTitle">Delete project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Delete <strong id="deleteProjectName"></strong>? This removes the project and all of its labels.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('deleteProjectModal');
        if (!modalEl || modalEl.dataset.bound === '1') {
            return;
        }
        modalEl.dataset.bound = '1';

        var form = document.getElementById('deleteProjectForm');
        var nameEl = document.getElementById('deleteProjectName');

        document.addEventListener('click', function (event) {
            var button = event.target.closest('.delete-project');
            if (!button) {
                return;
            }
            form.action = button.getAttribute('data-url');
            nameEl.textContent = button.getAttribute('data-name') || 'this project';
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });
</script>
