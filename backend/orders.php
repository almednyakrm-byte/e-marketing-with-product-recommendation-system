<?php

// Import database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array('/orders', 'getOrders'),
    'POST' => array('/orders', 'createOrder'),
    'GET' => array('/orders/{id}', 'getOrder'),
    'PUT' => array('/orders/{id}', 'updateOrder'),
    'DELETE' => array('/orders/{id}', 'deleteOrder')
);

// Route the request
$method = $_SERVER['REQUEST_METHOD'];
$route = explode('/', $_SERVER['PATH_INFO']);
array_shift($route); // Remove empty string
array_shift($route); // Remove 'orders'

if (isset($route[0]) && isset($routes[$method])) {
    $action = $routes[$method][1];
    $id = isset($route[0]) ? $route[0] : null;

    // Call the action function
    $result = $action($id, $input);
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Output the result
http_response_code($result['status']);
header('Content-Type: application/json');
echo json_encode($result['data']);

// Action functions
function getOrders($id = null, $input = null) {
    global $pdo;

    // Validate and sanitize input
    if ($id !== null) {
        $id = (int) $id;
    }

    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM orders');
    $stmt->execute();

    // Fetch data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output
    return array('status' => 200, 'data' => $data);
}

function createOrder($id = null, $input = null) {
    global $pdo;

    // Validate and sanitize input
    if (!isset($input['customer_id']) || !isset($input['order_date']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    $customer_id = (int) $input['customer_id'];
    $order_date = date('Y-m-d', strtotime($input['order_date']));
    $total = (float) $input['total'];

    // SQL query
    $stmt = $pdo->prepare('INSERT INTO orders (customer_id, order_date, total) VALUES (:customer_id, :order_date, :total)');
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':order_date', $order_date);
    $stmt->bindParam(':total', $total);
    $stmt->execute();

    // Output
    return array('status' => 201, 'data' => array('message' => 'Order created successfully'));
}

function getOrder($id = null, $input = null) {
    global $pdo;

    // Validate and sanitize input
    if ($id === null) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    $id = (int) $id;

    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch data
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Output
    if ($data) {
        return array('status' => 200, 'data' => $data);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Order not found'));
        exit;
    }
}

function updateOrder($id = null, $input = null) {
    global $pdo;

    // Validate and sanitize input
    if ($id === null || !isset($input['customer_id']) || !isset($input['order_date']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    $id = (int) $id;
    $customer_id = (int) $input['customer_id'];
    $order_date = date('Y-m-d', strtotime($input['order_date']));
    $total = (float) $input['total'];

    // SQL query
    $stmt = $pdo->prepare('UPDATE orders SET customer_id = :customer_id, order_date = :order_date, total = :total WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':order_date', $order_date);
    $stmt->bindParam(':total', $total);
    $stmt->execute();

    // Output
    return array('status' => 200, 'data' => array('message' => 'Order updated successfully'));
}

function deleteOrder($id = null, $input = null) {
    global $pdo;

    // Validate and sanitize input
    if ($id === null) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    $id = (int) $id;

    // SQL query
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output
    return array('status' => 200, 'data' => array('message' => 'Order deleted successfully'));
}

?>