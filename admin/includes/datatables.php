<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap.js"></script>
<script>
$(document).ready(function () {
	$('.data-table').DataTable({
		pageLength: 10,
		lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
		order: []
	});
});
</script>
