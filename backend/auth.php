<?php
// Start the session to handle user authentication
session_start();

// Import the database connection
require_once 'db.php';

// Check if the request method is GET or POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check the current session status
    if (isset($_SESSION['user_id'])) {
        // User is logged in, return the user ID
        echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    } else {
        // User is not logged in, return a not logged in status
        echo json_encode(['status' => 'not_logged_in']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the action parameter
    if (isset($_POST['action'])) {
        // Handle login action
        if ($_POST['action'] === 'login') {
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the SQL query to retrieve the user data
                $stmt = $db->prepare('SELECT user_id, password FROM users WHERE username = ?');
                $stmt->bind_param('s', $_POST['username']);
                $stmt->execute();
                $result = $stmt->get_result();
                $user_data = $result->fetch_assoc();

                // Check if the user exists and the password is correct
                if ($user_data && password_verify($_POST['password'], $user_data['password'])) {
                    // Login successful, set the session variables
                    $_SESSION['user_id'] = $user_data['user_id'];
                    echo json_encode(['status' => 'login_success']);
                } else {
                    // Login failed, return an error message
                    echo json_encode(['status' => 'login_failed', 'error' => 'Invalid username or password']);
                }
            } else {
                // Missing fields, return an error message
                echo json_encode(['status' => 'login_failed', 'error' => 'Please fill in all fields']);
            }
        } 
        // Handle register action
        elseif ($_POST['action'] === 'register') {
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Check if the username and email are valid
                if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && preg_match('/^[a-zA-Z0-9_]+$/', $_POST['username'])) {
                    // Prepare the SQL query to check if the username or email already exists
                    $stmt = $db->prepare('SELECT user_id FROM users WHERE username = ? OR email = ?');
                    $stmt->bind_param('ss', $_POST['username'], $_POST['email']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $existing_user = $result->fetch_assoc();

                    // Check if the username or email already exists
                    if ($existing_user) {
                        // Username or email already exists, return an error message
                        echo json_encode(['status' => 'register_failed', 'error' => 'Username or email already exists']);
                    } else {
                        // Prepare the SQL query to insert the new user data
                        $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                        $stmt->bind_param('sss', $_POST['username'], $_POST['email'], $password_hash);
                        $stmt->execute();

                        // Check if the user was inserted successfully
                        if ($stmt->affected_rows === 1) {
                            // Registration successful, set the session variables
                            $_SESSION['user_id'] = $db->insert_id;
                            echo json_encode(['status' => 'register_success']);
                        } else {
                            // Registration failed, return an error message
                            echo json_encode(['status' => 'register_failed', 'error' => 'Failed to register user']);
                        }
                    }
                } else {
                    // Invalid username or email, return an error message
                    echo json_encode(['status' => 'register_failed', 'error' => 'Invalid username or email']);
                }
            } else {
                // Missing fields, return an error message
                echo json_encode(['status' => 'register_failed', 'error' => 'Please fill in all fields']);
            }
        } 
        // Handle logout action
        elseif ($_POST['action'] === 'logout') {
            // Unset the session variables and destroy the session
            unset($_SESSION['user_id']);
            session_destroy();
            echo json_encode(['status' => 'logout_success']);
        }
    }
}