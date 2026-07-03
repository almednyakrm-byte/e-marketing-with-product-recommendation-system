**list_orders.php**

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
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .orange-500 {
            color: #FF9900;
        }
        .yellow-300 {
            color: #F7DC6F;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <a href="index.php" class="text-orange-500 hover:text-orange-700">Back to Dashboard</a>
            <div class="flex items-center">
                <span class="text-yellow-300 mr-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="text-orange-500 hover:text-orange-700">Logout</a>
            </div>
        </div>
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Orders</h1>
            <a href="create_orders.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500" placeholder="Search...">
            <button id="search-btn" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="orders-table">
                <!-- Table records will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const tableBody = document.getElementById('orders-table');

        searchBtn.addEventListener('click', () => {
            const searchTerm = searchInput.value.trim();
            fetch('../backend/orders.php?search=' + searchTerm)
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = '';
                    data.forEach(item => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2">${item.id}</td>
                            <td class="px-4 py-2">${item.name}</td>
                            <td class="px-4 py-2">${item.email}</td>
                            <td class="px-4 py-2">
                                <a href="edit_orders.php?id=${item.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteOrder(${item.id})">Delete</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                });
        });

        function deleteOrder(id) {
            if (confirm('Are you sure you want to delete this order?')) {
                fetch('../backend/orders.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Order deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting order!');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        fetch('../backend/orders.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(item => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${item.id}</td>
                        <td class="px-4 py-2">${item.name}</td>
                        <td class="px-4 py-2">${item.email}</td>
                        <td class="px-4 py-2">
                            <a href="edit_orders.php?id=${item.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                            <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteOrder(${item.id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    </script>
</body>
</html>

**orders.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $query = "SELECT * FROM orders WHERE name LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%'";
} else {
    $query = "SELECT * FROM orders";
}

$result = $conn->query($query);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// JSON response
header('Content-Type: application/json');
echo json_encode($data);

// Delete query
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM orders WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}
?>