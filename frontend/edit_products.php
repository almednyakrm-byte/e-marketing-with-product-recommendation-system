**edit_products.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get product ID from URL
$id = $_GET['id'];

// Fetch product details via AJAX
$js = "
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: '../backend/products.php?id=" . $id . "',
            success: function(data) {
                $('#product_name').val(data.product_name);
                $('#product_description').val(data.product_description);
                $('#product_price').val(data.product_price);
            }
        });
    });
";

// Include JavaScript code
echo '<script>' . $js . '</script>';

?>

<!-- Edit Product Form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-orange-500 mb-4">Edit Product</h2>
    <form id="edit-product-form" class="space-y-4">
        <div>
            <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
            <input type="text" id="product_name" name="product_name" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300">
        </div>
        <div>
            <label for="product_description" class="block text-sm font-medium text-gray-700">Product Description</label>
            <textarea id="product_description" name="product_description" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300"></textarea>
        </div>
        <div>
            <label for="product_price" class="block text-sm font-medium text-gray-700">Product Price</label>
            <input type="number" id="product_price" name="product_price" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300">
        </div>
        <button type="submit" class="w-full px-4 py-2 text-white bg-orange-500 hover:bg-orange-700 rounded-md">Save Changes</button>
    </form>
</div>

<!-- JavaScript code for form submission -->
<script>
    $(document).ready(function() {
        $('#edit-product-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/products.php',
                data: $(this).serialize() + '&id=' + <?= $id ?>,
                success: function() {
                    window.location.href = 'list_products.php';
                }
            });
        });
    });
</script>


**products.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    exit;
}

// Get product ID from URL
$id = $_GET['id'];

// Fetch product details from database
$product = get_product($id);

// Update product details
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $product_name = $_POST['product_name'];
    $product_description = $_POST['product_description'];
    $product_price = $_POST['product_price'];

    update_product($id, $product_name, $product_description, $product_price);
    header('Location: list_products.php');
    exit;
}

// Function to get product details from database
function get_product($id) {
    // Database connection code here
    // ...
    return $product;
}

// Function to update product details in database
function update_product($id, $product_name, $product_description, $product_price) {
    // Database connection code here
    // ...
}
?>