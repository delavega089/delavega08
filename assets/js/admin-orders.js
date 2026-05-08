let ordersTable;

$(document).ready(function () {

    if ($.fn.DataTable.isDataTable('#ordersTable')) {
        $('#ordersTable').DataTable().destroy();
    }

    ordersTable = $('#ordersTable').DataTable({

        processing: true,
        responsive: true,
        destroy: true,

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
        ]

    });

});


$(document).ready(function () {

    // SAFETY CHECK (prevents duplicates forever)
    if ($.fn.DataTable.isDataTable('#ordersTable')) {
        $('#ordersTable').DataTable().destroy();
    }

    $('#ordersTable').DataTable({
        ajax: {
            url: 'api/orders.php',
            type: 'GET'
        },
        columns: [
            { data: 'id' },
            { data: 'customer' },
            { data: 'total' },
            { data: 'date' },
            { data: 'status' },
            { data: 'action' }
        ],
        pageLength: 10,
        processing: true,
        destroy: true // extra safety layer
    });

});

$(document).on("change", ".status-change", function(){
    let id = $(this).data("id");
    let status = $(this).val();

    $.post("api/update_order_status.php", {
        id: id,
        status: status
    })
    .done(function(res){
        showAlert("success", "Order updated successfully!");
        $('#ordersTable').DataTable().ajax.reload(null, false);
    })
    .fail(function(){
        showAlert("danger", "Failed to update order!");
    });
});

// ALERT FUNCTION
function showAlert(type, message){
    $("#alertBox").html(`
        <div class="alert alert-${type} alert-dismissible fade show mt-2">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    // auto hide
    setTimeout(() => {
        $(".alert").fadeOut();
    }, 3000);
}

$(document).on("click", ".viewOrderBtn", function(){

    let order_id = $(this).data("id");

    $("#viewOrderModal").modal("show");

    $("#orderDetailsContent").html("<p class='text-center'>Loading...</p>");

    $.ajax({
        url: "get_order_details.php",
        method: "POST",
        data: {order_id: order_id},
        success: function(response){
            $("#orderDetailsContent").html(response);
        },
        error: function(){
            $("#orderDetailsContent").html("<p class='text-danger'>Failed to load data</p>");
        }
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
