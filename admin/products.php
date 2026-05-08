<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_once "../config/functions.php";

requireLogin();
requireAdmin();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../includes/admin_header.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>



    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Products</h2>
       <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
  <i class="bi bi-plus-circle"></i> Add Product
</button>
    </div>

<div class="table-responsive">

    <table id="productsTable" class="table table-hover align-middle shadow-sm">

        <!-- HEADER -->
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody id="productTable"></tbody>

    </table>

</div>

<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <form id="addProductForm" enctype="multipart/form-data">

          <div class="mb-2">
            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
          </div>

          <div class="mb-2">
            <input type="number" name="price" class="form-control" placeholder="Price" required>
          </div>

          <div class="mb-2">
            <input type="number" name="stock" class="form-control" placeholder="Stock" required>
          </div>

          <div class="mb-2">
            <input type="file" name="image" class="form-control">
          </div>

        <button type="submit" class="btn btn-primary w-100 d-flex justify-content-center align-items-center gap-2">
    <i class="fa fa-save"></i>
    <span>Save Product</span>
</button>

        </form>
      </div>
    </div>
  </div>
</div>

<!-- ADD UPDATE MODAL -->
<div class="modal fade" id="editProductModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit Product</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="editProductForm">
                    <input type="hidden" name="id" id="edit_id">

                    <input name="name" id="edit_name" class="form-control mb-2">
                    <input name="price" id="edit_price" class="form-control mb-2">
                    <input name="stock" id="edit_stock" class="form-control mb-2">
                    <button class="btn btn-success w-100 d-flex justify-content-center align-items-center gap-2">
                        <i class="fa fa-edit"></i>
                        <span>Update</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// EDIT PRODUCT
function editProduct(id){

    $.ajax({
        url: "product_single.php",
        type: "GET",
        data: { id: id },
        dataType: "json", // ⭐ IMPORTANT
        success: function(p){

            if(!p || !p.id){
                alert("Invalid product data");
                return;
            }

            $("#edit_id").val(p.id);
            $("#edit_name").val(p.name);
            $("#edit_price").val(p.price);
            $("#edit_stock").val(p.stock);

            $("#editProductModal").modal("show");
        },
        error: function(xhr){
            console.log(xhr.responseText);
            alert("Failed to load product data");
        }
    });
}
$("#editProductForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "product_update.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(res){

            Swal.fire({
                icon: "success",
                title: "Updated!",
                text: "Product updated successfully.",
                timer: 1500,
                showConfirmButton: false
            });

            $("#editProductModal").modal("hide");

            loadProducts(); // refresh table

        },
        error: function(){

            Swal.fire({
                icon: "error",
                title: "Update Failed!",
                text: "Something went wrong. Please try again."
            });

        }
    });
});
// DELETE PRODUCT
function deleteProduct(id){

    Swal.fire({
        title: "Delete this product?",
        text: "This action cannot be undone!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {

        if (result.isConfirmed) {

            $.post("product_delete.php", {id:id}, function(){

                Swal.fire({
                    title: "Deleted!",
                    text: "Product has been removed.",
                    icon: "success",
                    timer: 1200,
                    showConfirmButton: false
                });

                loadProducts(); // refresh list

            });

        }

    });

}

$("#addProductForm").on("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "product_add.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {

            Swal.fire({
                icon: "success",
                title: "Product Added!",
                text: "New product has been saved successfully.",
                timer: 1500,
                showConfirmButton: false
            });

            // close modal
            $("#addProductModal").modal("hide");

            // reset form
            $("#addProductForm")[0].reset();

            // reload products table (better than full reload)
            loadProducts();
        }
    });
});

let table;

$(document).ready(function () {
    loadProducts();
});

// LOAD PRODUCTS
function loadProducts() {
    $.ajax({
        url: "product_fetch.php",
        type: "GET",
        success: function (data) {

            // destroy old instance safely
            if ($.fn.DataTable.isDataTable("#productsTable")) {
                $('#productsTable').DataTable().destroy();
            }

            // replace tbody content
            $("#productTable").html(data);

            // re-init AFTER DOM update
            table = $('#productsTable').DataTable({
                pageLength: 10
            });
        }
    });
}
</script>
<?php include "../includes/admin_footer.php"; ?>
