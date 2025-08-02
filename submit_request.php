<?php
header('Content-Type: application/json');
session_start();

// Database connection
$host = 'localhost';
$dbname = 'craftnepal';
$username = 'root'; // Replace with your DB username
$password = ''; // Replace with your DB password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Handle file uploads
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$governmentIdPath = $disabilityCertPath = $minorityDocPath = null;

if (!empty($_FILES['government_id']['name'])) {
    $governmentIdPath = $uploadDir . basename($_FILES['government_id']['name']);
    move_uploaded_file($_FILES['government_id']['tmp_name'], $governmentIdPath);
}

if (!empty($_FILES['disability_cert']['name'])) {
    $disabilityCertPath = $uploadDir . basename($_FILES['disability_cert']['name']);
    move_uploaded_file($_FILES['disability_cert']['tmp_name'], $disabilityCertPath);
}

if (!empty($_FILES['minority_doc']['name'])) {
    $minorityDocPath = $uploadDir . basename($_FILES['minority_doc']['name']);
    move_uploaded_file($_FILES['minority_doc']['tmp_name'], $minorityDocPath);
}

// Insert into priority_users
try {
    $stmt = $pdo->prepare("INSERT INTO priority_users (full_name, email, phone, password, location, category, craft_training, reason, government_id_path, disability_cert_path, minority_doc_path) VALUES (:full_name, :email, :phone, :password, :location, :category, :craft_training, :reason, :government_id_path, :disability_cert_path, :minority_doc_path)");
    $stmt->execute([
        ':full_name' => $_POST['full_name'],
        ':email' => $_POST['email'],
        ':phone' => $_POST['phone'],
        ':password' => password_hash('default_password', PASSWORD_BCRYPT), // Temporary password
        ':location' => $_POST['location'],
        ':category' => $_POST['category'],
        ':craft_training' => $_POST['course_id'], // Store course_id as craft_training
        ':reason' => $_POST['reason'],
        ':government_id_path' => $governmentIdPath,
        ':disability_cert_path' => $disabilityCertPath,
        ':minority_doc_path' => $minorityDocPath
    ]);
    echo json_encode(['status' => 'success', 'message' => 'Request submitted successfully']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to submit request: ' . $e->getMessage()]);
}
?>