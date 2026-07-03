**list_products.php**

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
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-orange-500 {
            background-color: #FF9900;
        }
        .text-yellow-300 {
            color: #F7DC6F;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 mt-4 bg-orange-500 rounded-md">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-yellow-300 hover:text-orange-500">Back to Index</a>
            <div class="flex items-center">
                <p class="text-yellow-300 mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-yellow-300 hover:text-orange-500">Logout</a>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_products.php'">Add New Item</button>
            <div class="flex justify-end mt-2">
                <input type="search" id="search" class="w-full px-4 py-2 rounded" placeholder="Search...">
            </div>
        </div>
        <div class="mt-4">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="products-list">
                    <!-- Products list will be populated here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const productsList = document.getElementById('products-list');

        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const products = Array.from(productsList.children);
            products.forEach((product, index) => {
                const productName = product.children[1].textContent.toLowerCase();
                if (productName.includes(searchQuery)) {
                    product.style.display = 'table-row';
                } else {
                    product.style.display = 'none';
                }
            });
        });

        // Fetch products list from backend
        fetch('../backend/products.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(product => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${product.id}</td>
                        <td class="px-4 py-2">${product.name}</td>
                        <td class="px-4 py-2">
                            <a href="edit_products.php?id=${product.id}" class="text-yellow-300 hover:text-orange-500">Edit</a>
                            <button class="text-yellow-300 hover:text-orange-500" onclick="deleteProduct(${product.id})">Delete</button>
                        </td>
                    `;
                    productsList.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Delete product
        function deleteProduct(id) {
            fetch('../backend/products.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product deleted successfully!');
                    window.location.reload();
                } else {
                    alert('Error deleting product!');
                }
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>


**products.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get products list
$query = "SELECT * FROM products";
$result = $conn->query($query);

$products = array();
while ($row = $result->fetch_assoc()) {
    $products[] = array(
        'id' => $row['id'],
        'name' => $row['name']
    );
}

// Output products list as JSON
header('Content-Type: application/json');
echo json_encode($products);

// Delete product
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $query = "DELETE FROM products WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

$conn->close();
?>