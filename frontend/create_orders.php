**create_orders.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Create New Order</h2>
        <form id="create-order-form">
            <div class="mb-4">
                <label for="customer_name" class="block text-sm font-bold text-gray-700">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-orange-500 focus:ring-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="order_date" class="block text-sm font-bold text-gray-700">Order Date:</label>
                <input type="date" id="order_date" name="order_date" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-orange-500 focus:ring-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="order_total" class="block text-sm font-bold text-gray-700">Order Total:</label>
                <input type="number" id="order_total" name="order_total" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-orange-500 focus:ring-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-sm font-bold text-gray-700">Status:</label>
                <select id="status" name="status" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-lg focus:border-orange-500 focus:ring-orange-500" required>
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                </select>
            </div>
            <button type="submit" class="bg-yellow-300 hover:bg-yellow-400 text-orange-500 font-bold py-2 px-4 rounded-lg">Create Order</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-order-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/orders.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_orders.php';
                    } else {
                        alert('Error creating order');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**orders.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['customer_name']) && isset($_POST['order_date']) && isset($_POST['order_total']) && isset($_POST['status'])) {
    // Insert data into orders table
    $customer_name = $_POST['customer_name'];
    $order_date = $_POST['order_date'];
    $order_total = $_POST['order_total'];
    $status = $_POST['status'];

    $query = "INSERT INTO orders (customer_name, order_date, order_total, status) VALUES ('$customer_name', '$order_date', '$order_total', '$status')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating order';
    }
}
?>