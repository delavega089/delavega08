
<script>
$("#toggleBtn").click(function(){
    $("#sidebar").toggleClass("active");
    $("#content").toggleClass("shift");
});
$(function () {
    $('#productsTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true,
        responsive: true
    });
});


</script>
<script>
$(document).ready(function () {
    $('#deliveredTable').DataTable({
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search delivered orders:",
            emptyTable: "No delivered orders found"
        }
    });
});

$('#cancelledTable').DataTable({
    pageLength: 10,
    language: {
        emptyTable: "No cancelled orders found"
    }
});
</script>
</body>
</html>