<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF token mismatch']);
        exit;
    }

    $email = $_POST['loginEmail'] ?? '';
    $password = $_POST['loginPassword'] ?? '';

    // Input validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }

    // Check in users table first
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set all required session variables for general users
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_type'] = 'general';
        
        // Log successful login for debugging
        error_log("General user logged in: ID=" . $user['id'] . ", Email=" . $user['email'] . ", Name=" . $user['full_name']);
        
        echo json_encode(['status' => 'success', 'message' => 'Login successful']);
        exit;
    }

    // Check in priority_users table
    $stmt = $pdo->prepare("SELECT * FROM priority_users WHERE email = ?");
    $stmt->execute([$email]);
    $priority_user = $stmt->fetch();

    if ($priority_user && password_verify($password, $priority_user['password'])) {
        // Set all required session variables for priority users
        $_SESSION['user_id'] = $priority_user['id'];
        $_SESSION['email'] = $priority_user['email'];
        $_SESSION['full_name'] = $priority_user['full_name'];
        $_SESSION['user_type'] = 'priority';
        
        // Log successful login for debugging
        error_log("Priority user logged in: ID=" . $priority_user['id'] . ", Email=" . $priority_user['email'] . ", Name=" . $priority_user['full_name']);
        
        echo json_encode(['status' => 'success', 'message' => 'Login successful']);
        exit;
    }

    // Log failed login attempt
    error_log("Failed login attempt for email: " . $email);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
}
?>