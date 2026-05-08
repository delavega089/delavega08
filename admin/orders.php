<?php include "../config/auth.php"; 
requireLogin(); 
requireAdmin(); 
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php include "../includes/admin_header.php"; ?>

<div id="alertBox"></div>
<h3>Order Management</h3>
<div class="table-responsive">
<table id="ordersTable" class="table table-bordered">

    <thead class="table-dark">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody></tbody>

</table>
</div>

</div>


<div class="modal fade" id="viewOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Order Details</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="orderDetailsContent">
            <p class="text-center">Loading...</p>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// UPDATE STATUS
let ordersTable;

$(document).ready(function () {

    // prevent duplicate init
    if ($.fn.DataTable.isDataTable('#ordersTable')) {
        $('#ordersTable').DataTable().destroy();
    }

    ordersTable = $('#ordersTable').DataTable({

        processing: true,
        responsive: true,

        ajax: {
            url: "/ecommerce/admin/api/orders_fetch.php",
            type: "GET",
            dataSrc: "data"
        },

        columns: [
            { data: "id" },
            { data: "customer" },
            { data: "total" },
            { data: "date" },
            { data: "status" },
            { data: "action" }
        ],

        pageLength: 10
    });

});


// STATUS UPDATE
$(document).on("change", ".status-change", function () {

    let id = $(this).data("id");
    let status = $(this).val();

    $.post("api/update_order_status.php", {
        id: id,
        status: status
    })
    .done(function (res) {

        showAlert("success", "Order updated successfully!");

        // reload ONLY data (no reinit, no duplicate)
        ordersTable.ajax.reload(null, false);

    })
    .fail(function () {
        showAlert("danger", "Failed to update order!");
    });

});


// ALERT
function showAlert(type, message) {

    $("#alertBox").html(`
        <div class="alert alert-${type} alert-dismissible fade show mt-2">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    setTimeout(() => $(".alert").fadeOut(), 3000);
}


// VIEW ORDER
$(document).on("click", ".viewOrderBtn", function () {

    let order_id = $(this).data("id");

    $("#viewOrderModal").modal("show");

    $("#orderDetailsContent").html("<p class='text-center'>Loading...</p>");

    $.ajax({
        url: "get_order_details.php",
        type: "POST",
        data: { order_id: order_id },
        success: function (response) {
            $("#orderDetailsContent").html(response);
        },
        error: function () {
            $("#orderDetailsContent").html("<p class='text-danger'>Failed to load data</p>");
        }
    });

});

$(document).on("click", ".cancel-order", function () {

    let id = $(this).data("id");

    Swal.fire({
        title: "Cancel Order?",
        text: "Please provide a reason",
        input: "text",
        inputPlaceholder: "Enter cancel reason...",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Cancel Order",
        preConfirm: (reason) => {

            if (!reason) {
                Swal.showValidationMessage("Reason is required!");
            }

            return reason;
        }
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "/ecommerce/admin/api/update_order_status.php",
                type: "POST",
                dataType: "json",
                data: {
                    id: id,
                    status: "cancelled",
                    reason: result.value
                },
                success: function (res) {

                    if (res.status === "success") {

                        Swal.fire("Cancelled!", "Order has been cancelled.", "success");

                        ordersTable.ajax.reload(null, false);

                    } else {
                        Swal.fire("Error", res.message, "error");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Request failed", "error");
                }
            });

        }
    });

});

</script>
<?php include "../includes/admin_footer.php"; ?>