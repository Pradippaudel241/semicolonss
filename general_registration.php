<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF token mismatch']);
        exit;
    }

    $full_name = $_POST['genFullName'] ?? '';
    $email = $_POST['genEmail'] ?? '';
    $phone = $_POST['genPhone'] ?? '';
    $password = password_hash($_POST['genPassword'] ?? '', PASSWORD_DEFAULT);
    $location = $_POST['genLocation'] ?? '';
    $craft_interest = $_POST['genInterest'] ?? '';
    $terms = isset($_POST['genTerms']) ? 1 : 0;

    // Input validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number must be 10 digits']);
        exit;
    }
    if (!$terms) {
        echo json_encode(['status' => 'error', 'message' => 'You must agree to the terms']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, location, craft_interest) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $phone, $password, $location, $craft_interest]);
        echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Registration failed: ' . $e->getMessage()]);
    }
}
?>