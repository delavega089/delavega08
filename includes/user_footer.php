

<script>
function loadCartCount() {
    $.getJSON("/ecommerce/user/cart_count.php", function(data) {
        $("#cart-count").text(data.count);
    });
}

// load on page start
$(document).ready(function(){
    loadCartCount();
});

// add to cart
$(document).on("click", ".addToCart", function(){

    let btn = $(this);
    let id = btn.data("id");

    btn.prop("disabled", true).text("Adding...");

    $.ajax({
        url: "cart_add.php",
        type: "POST",
        data: {id: id},
        dataType: "json",
        success: function(data){

            if(data.status === "success"){
                btn.text("Added ✔");

                // ✅ THIS IS THE FIX
                loadCartCount();
            }
            else if(data.status === "out_of_stock"){
                btn.text("Out of Stock");
            }
            else if(data.status === "max_stock"){
                alert("Maximum stock reached");
                btn.prop("disabled", false).text("Add to Cart");
            }
        },
        error: function(){
            btn.prop("disabled", false).text("Add to Cart");
        }
    });
});
</script>

<script>
$(document).on("click", ".plusQty, .minusQty", function(){

    let id = $(this).data("id");
    let action = $(this).hasClass("plusQty") ? "plus" : "minus";

    $.ajax({
        url: "/ecommerce/user/cart_update.php",
        type: "POST",
        data: {id: id, action: action},
        dataType: "json",

        success: function(res){

            console.log("Response:", res);

            if(res.status === "success"){

                // REMOVE ITEM
                if(res.quantity === 0){

                    $("#row-" + id).remove();

                    // check if cart is empty
                    if($("#cart-table tbody tr").length === 0){
                        $("#cart-container").html(`
                            <div class="alert alert-warning">
                                Your cart is empty
                            </div>
                        `);
                    }

                    location.reload(); // safest fix
                    return;
                }

                // UPDATE QUANTITY
                $("#qty-" + id).text(res.quantity);

                location.reload(); // keep totals correct
            }

            else if(res.status === "max_stock"){
                alert("⚠️ Maximum stock reached!");
            }

            else if(res.status === "out_of_stock"){
                alert("❌ Product is out of stock!");
            }

        },

        error: function(xhr){
            console.log("AJAX ERROR:", xhr.responseText);
        }
    });
});

$(document).on("click", ".removeItem", function(){

    let id = $(this).data("id");

    $.ajax({
        url: "cart_remove.php",
        type: "POST",
        data: {id: id},
        dataType: "json",
        success: function(data){
            if(data.status === "success"){
                location.reload();
            }
        }
    });
});
</script>

<!-- IMPORTANT: Bootstrap JS (MISSING BEFORE) -->

</body>
</html>