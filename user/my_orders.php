


<?php include "../includes/user_header.php"; ?>


<div class="container mt-5">
    <h3 class="mb-4">🧾 My Orders</h3>

    <div class="card shadow">
        <div class="card-body">

            <table id="ordersTableData" class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="ordersTable">
                    <!-- AJAX data here -->
                </tbody>
            </table>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Order Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
            </thead>

            <tbody id="orderDetails">
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Select an order to view details
                    </td>
                </tr>
            </tbody>
        </table>

      </div>

    </div>
  </div>
</div>

<script>
function getStatusColor(status){
    if(!status) return "secondary";

    status = status.toString().trim().toLowerCase();

    if(status === "pending") return "warning";
    if(status === "completed") return "success";
    if(status === "cancelled") return "danger";

    return "secondary";
}

let ordersTable;

function initTable(){

    if (!$.fn.DataTable.isDataTable('#ordersTableData')) {
        ordersTable = $('#ordersTableData').DataTable({
            pageLength: 5,
            responsive: true
        });
    }
}

function loadOrders(){

    $.ajax({
        url: "orders_fetch.php",
        type: "GET",
        dataType: "json",

        success: function(res){

            // ✔ ENSURE DATATABLE EXISTS
            let table;

            if ($.fn.DataTable.isDataTable('#ordersTableData')) {
                table = $('#ordersTableData').DataTable();
            } else {
                table = $('#ordersTableData').DataTable({
                    pageLength: 5,
                    responsive: true
                });
            }

            let rows = [];

            if (res && res.status === "success" && Array.isArray(res.orders)) {

                res.orders.forEach(order => {

                    rows.push([
                        order.id ?? '',
                        "₱" + (order.total ?? '0.00'),

                        // ✅ STATUS BADGE (SAFE)
                        (
                            order.status === "Pending"
                                ? '<span class="badge bg-warning">Pending</span>'
                                : order.status === "Completed"
                                    ? '<span class="badge bg-success">Completed</span>'
                                    : '<span class="badge bg-danger">Cancelled</span>'
                        ),

                        order.created_at ?? '',

                        `<button class="btn btn-primary btn-sm viewBtn" data-id="${order.id}">
                            View
                        </button>`
                    ]);
                });
            }

            // ✔ SAFE UPDATE (NO destroy needed)
            table.clear();
            table.rows.add(rows);
            table.draw();
        },

        error: function(xhr){

            console.log(xhr.responseText);

            if ($.fn.DataTable.isDataTable('#ordersTableData')) {
                let table = $('#ordersTableData').DataTable();
                table.clear().draw();
            }
        }
    });
}
/* ✅ VIEW ORDER MODAL */
$(document).on("click", ".viewBtn", function () {

    let orderId = $(this).data("id");

    $(this).blur();
    document.activeElement?.blur();

    $("#orderDetails").html(`
        <tr>
            <td colspan="3" class="text-center text-muted">Loading...</td>
        </tr>
    `);

    let modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('orderModal')
    );
    modal.show();

    $.ajax({
        url: "order_details.php",
        type: "GET",
        data: { id: orderId },
        dataType: "json",

        success: function(res){

            let html = "";

            if (!res || res.status === "error") {
                html = `<tr><td colspan="3" class="text-center text-danger">
                    ${res.message || "Invalid response"}
                </td></tr>`;
            }
            else if (!Array.isArray(res.items) || res.items.length === 0) {
                html = `<tr><td colspan="3" class="text-center text-warning">
                    No items found
                </td></tr>`;
            }
            else {
                res.items.forEach(item => {
                    html += `
                        <tr>
                            <td>${item.product_name}</td>
                            <td>${item.qty}</td>
                            <td>₱${item.price}</td>
                        </tr>
                    `;
                });
            }

            $("#orderDetails").html(html);
        },

        error: function(xhr){
            console.log(xhr.responseText);

            $("#orderDetails").html(`
                <tr>
                    <td colspan="3" class="text-center text-danger">
                        Server error
                    </td>
                </tr>
            `);
        }
    });
});

$(document).ready(function(){
    loadOrders();
});

$(document).ready(function(){
    console.log("READY");
    loadOrders();
});
</script>

<?php include "../includes/user_footer.php"; ?>
