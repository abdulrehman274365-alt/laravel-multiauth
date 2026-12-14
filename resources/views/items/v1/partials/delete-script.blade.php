<script>
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.js-delete');
        if (!button) {
            return;
        }
        const name = button.getAttribute('data-name') || 'this record';
        const note = button.getAttribute('data-note') || 'This cannot be undone from the list.';
        Swal.fire({
            title: 'Delete ' + name + '?',
            text: note,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }
            fetch(button.getAttribute('data-url'), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok) {
                        throw new Error((data && data.message) || 'Could not delete this record.');
                    }
                    return data;
                });
            }).then(function (data) {
                window.location = data.redirect;
            }).catch(function (error) {
                toastr.error(error.message || 'Could not delete this record.', 'Error');
            });
        });
    });
</script>
