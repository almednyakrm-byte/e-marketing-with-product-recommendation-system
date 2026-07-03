<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق تسويق إلكتروني مع نظام توصية منتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-orange-500 text-white">
        <h1 class="text-3xl font-bold">تطبيق تسويق إلكتروني مع نظام توصية منتجات</h1>
        <button class="bg-yellow-300 hover:bg-yellow-400 text-black font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم في التطبيق</h2>
            <div class="flex justify-between items-center mb-4">
                <div class="bg-orange-500 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي المنتجات</h3>
                    <p id="product-count" class="text-lg"></p>
                </div>
                <div class="bg-orange-500 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي الطلبات</h3>
                    <p id="order-count" class="text-lg"></p>
                </div>
                <div class="bg-orange-500 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي العملاء</h3>
                    <p id="customer-count" class="text-lg"></p>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded" onclick="location.href='products.php'">إدارة المنتجات</button>
                <button class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded" onclick="location.href='orders.php'">إدارة الطلبات</button>
                <button class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded" onclick="location.href='customers.php'">إدارة العملاء</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via API calls
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('product-count').textContent = data.productCount;
                document.getElementById('order-count').textContent = data.orderCount;
                document.getElementById('customer-count').textContent = data.customerCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a glassmorphism card layout with a premium design. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via API calls from the backend files.