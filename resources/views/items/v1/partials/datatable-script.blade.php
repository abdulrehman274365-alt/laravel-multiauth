<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.jQuery || !jQuery.fn.DataTable) {
            return;
        }
        jQuery('.js-datatable').each(function () {
            const table = jQuery(this);
            table.DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                autoWidth: false,
                order: [],
                columnDefs: [
                    { orderable: false, searchable: false, targets: -1 }
                ],
                language: {
                    emptyTable: table.attr('data-empty') || 'Nothing here yet.',
                    zeroRecords: 'Nothing matches this search.'
                }
            });
        });
    });
</script>
