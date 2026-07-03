**list_customers.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-orange-500 {
            background-color: #FF9900;
        }
        .text-yellow-300 {
            color: #F7DC6F;
        }
    </style>
</head>
<body class="bg-orange-500">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-yellow-300 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <span class="text-yellow-300 mr-2">Logged in as:</span>
                <span class="text-white"><?= $_SESSION['username'] ?></span>
            </div>
            <a href="logout.php" class="text-yellow-300 hover:text-white">Logout</a>
        </div>
        <div class="bg-white p-4 rounded shadow-md">
            <h2 class="text-lg font-bold mb-2">Customers</h2>
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_customers.php'">Add New Item</button>
            <input type="search" id="search" class="w-full p-2 mb-4 border border-gray-400 rounded" placeholder="Search...">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="customer-list">
                    <?php
                    // Fetch customer list from backend
                    $customers = json_decode(file_get_contents('../backend/customers.php'), true);
                    foreach ($customers as $customer) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $customer['id'] ?></td>
                            <td class="px-4 py-2"><?= $customer['name'] ?></td>
                            <td class="px-4 py-2"><?= $customer['email'] ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_customers.php?id=<?= $customer['id'] ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteCustomer(<?= $customer['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const customerList = document.getElementById('customer-list');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const customers = Array.from(customerList.children);
            customers.forEach((customer, index) => {
                const name = customer.children[1].textContent.toLowerCase();
                const email = customer.children[2].textContent.toLowerCase();
                if (name.includes(searchValue) || email.includes(searchValue)) {
                    customer.style.display = 'table-row';
                } else {
                    customer.style.display = 'none';
                }
            });
        });

        // Delete customer via AJAX
        function deleteCustomer(id) {
            fetch('../backend/customers.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting customer');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>

**Note:** This code assumes that the `customers.php` file in the `../backend` directory returns a JSON array of customer data. The `deleteCustomer` function sends a DELETE request to the same file with the customer ID as a JSON payload.