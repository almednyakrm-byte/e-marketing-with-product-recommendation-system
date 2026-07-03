<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if the user is an admin
if ($method === 'PUT' || $method === 'DELETE') {
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Get the request body
$body = json_decode(file_get_contents('php://input'), true);

// Validate the request body
if ($method === 'POST') {
    if (!isset($body['name']) || !isset($body['email']) || !isset($body['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
}

// Process the request
if ($method === 'GET') {
    // Get all customers
    $stmt = $pdo->prepare('SELECT * FROM customers');
    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($customers);
} elseif ($method === 'POST') {
    // Create a new customer
    $name = $pdo->quote($body['name']);
    $email = $pdo->quote($body['email']);
    $phone = $pdo->quote($body['phone']);
    $stmt = $pdo->prepare('INSERT INTO customers (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(['message' => 'Customer created successfully']);
} elseif ($method === 'GET') {
    // Get a customer by ID
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($customer) {
        echo json_encode($customer);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Customer not found']);
    }
} elseif ($method === 'PUT') {
    // Update a customer
    $id = $_GET['id'];
    $name = $pdo->quote($body['name']);
    $email = $pdo->quote($body['email']);
    $phone = $pdo->quote($body['phone']);
    $stmt = $pdo->prepare('UPDATE customers SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(['message' => 'Customer updated successfully']);
} elseif ($method === 'DELETE') {
    // Delete a customer
    $id = $_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM customers WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(['message' => 'Customer deleted successfully']);
}

// Set the Content-Type header
header('Content-Type: application/json');