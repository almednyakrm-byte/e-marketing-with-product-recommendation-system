**edit_orders.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$id = $_GET['id'];

// Validate order ID
if (empty($id) || !is_numeric($id)) {
    header('Location: list_orders.php');
    exit;
}

// Fetch existing order details via AJAX
$js = "
    <script>
        $(document).ready(function() {
            $.get('../backend/orders.php?id=" . $id . "')
                .done(function(data) {
                    $('#order_id').val(data.id);
                    $('#customer_name').val(data.customer_name);
                    $('#order_date').val(data.order_date);
                    $('#total_amount').val(data.total_amount);
                })
                .fail(function() {
                    console.error('Failed to fetch order details');
                });
        });
    </script>
";

// Include header and footer
include 'header.php';
?>

<!-- Edit Order Form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-orange-500 mb-4">Edit Order</h2>
    <form id="edit-order-form" class="space-y-4">
        <div>
            <label for="order_id" class="block text-sm font-medium text-gray-700">Order ID</label>
            <input type="text" id="order_id" name="order_id" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300" readonly>
        </div>
        <div>
            <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name</label>
            <input type="text" id="customer_name" name="customer_name" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300">
        </div>
        <div>
            <label for="order_date" class="block text-sm font-medium text-gray-700">Order Date</label>
            <input type="date" id="order_date" name="order_date" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300">
        </div>
        <div>
            <label for="total_amount" class="block text-sm font-medium text-gray-700">Total Amount</label>
            <input type="number" id="total_amount" name="total_amount" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-yellow-300 focus:border-yellow-300">
        </div>
        <button type="submit" class="w-full px-4 py-2 text-white bg-orange-500 hover:bg-orange-700 rounded-md">Update Order</button>
    </form>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#edit-order-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/orders.php',
                data: $(this).serialize(),
                success: function(data) {
                    console.log('Order updated successfully');
                    window.location.href = 'list_orders.php';
                },
                error: function(xhr, status, error) {
                    console.error('Error updating order:', error);
                }
            });
        });
    });
</script>


**orders.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$id = $_GET['id'];

// Validate order ID
if (empty($id) || !is_numeric($id)) {
    header('Location: list_orders.php');
    exit;
}

// Fetch existing order details
$order = get_order($id);

// Update order details
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $customer_name = $_POST['customer_name'];
    $order_date = $_POST['order_date'];
    $total_amount = $_POST['total_amount'];

    // Update order in database
    update_order($id, $customer_name, $order_date, $total_amount);

    // Output success message
    echo 'Order updated successfully';
} else {
    // Output order details
    echo json_encode($order);
}

// Helper functions
function get_order($id) {
    // Fetch order from database
    // ...
}

function update_order($id, $customer_name, $order_date, $total_amount) {
    // Update order in database
    // ...
}
?>