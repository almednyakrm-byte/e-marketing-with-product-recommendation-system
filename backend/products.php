<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// Function to check if user is logged in
function isLoggedIn() {
    // Replace with your actual session check
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    // Replace with your actual session check
    return isset($_SESSION['is_admin']);
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $productId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // SQL query structure: Select all products or a single product by ID
    if ($productId) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $productId]);
        $product = $stmt->fetch();
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            exit;
        }
        echo json_encode($product);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM products');
        $stmt->execute();
        $products = $stmt->fetchAll();
        echo json_encode($products);
    }
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input from request body
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_FLOAT);

    // Check for missing fields
    if (!$name || !$description || !$price) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // SQL query structure: Insert new product
    $stmt = $pdo->prepare('INSERT INTO products (name, description, price) VALUES (:name, :description, :price)');
    $stmt->execute([':name' => $name, ':description' => $description, ':price' => $price]);
    $productId = $pdo->lastInsertId();
    http_response_code(201);
    echo json_encode(['id' => $productId, 'name' => $name, 'description' => $description, 'price' => $price]);
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input from request body
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $productId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_FLOAT);

    // Check for missing fields
    if (!$productId || !$name || !$description || !$price) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // SQL query structure: Update existing product
    $stmt = $pdo->prepare('UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id');
    $stmt->execute([':id' => $productId, ':name' => $name, ':description' => $description, ':price' => $price]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }
    http_response_code(200);
    echo json_encode(['id' => $productId, 'name' => $name, 'description' => $description, 'price' => $price]);
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input from request body
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $productId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    // Check for missing fields
    if (!$productId) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // SQL query structure: Delete existing product
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $productId]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }
    http_response_code(204);
    echo json_encode([]);
}

// Set Content-Type header
header('Content-Type: application/json');