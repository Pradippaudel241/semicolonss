<?php
session_start();

// Database connection settings
$host = 'localhost';
$dbname = 'your_database_name'; // Replace with your database name
$username = 'your_username'; // Replace with your database username
$password = 'your_password'; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if the request is POST and CSRF token is valid
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    // Sanitize and validate input
    $full_name = filter_input(INPUT_POST, 'specFullName', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'specEmail', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'specPhone', FILTER_SANITIZE_STRING);
    $password = password_hash(filter_input(INPUT_POST, 'specPassword', FILTER_SANITIZE_STRING), PASSWORD_DEFAULT);
    $location = filter_input(INPUT_POST, 'specLocation', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'specCategory', FILTER_SANITIZE_STRING);
    $craft_training = filter_input(INPUT_POST, 'specCraft', FILTER_SANITIZE_STRING);
    $reason = filter_input(INPUT_POST, 'specReason', FILTER_SANITIZE_STRING);
    $verification_status = 'pending';

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($location) || empty($category) || empty($craft_training) || empty($reason)) {
        die(json_encode(['status' => 'error', 'message' => 'All required fields must be filled.']));
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die(json_encode(['status' => 'error', 'message' => 'Invalid email format.']));
    }

    // Handle file uploads
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $government_id_path = null;
    $disability_cert_path = null;
    $minority_doc_path = null;

    // Process government ID (required)
    if (isset($_FILES['specGovernmentId']) && $_FILES['specGovernmentId']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['specGovernmentId'];
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
            $government_id_path = $upload_dir . uniqid() . '_' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $government_id_path);
        } else {
            die(json_encode(['status' => 'error', 'message' => 'Invalid government ID file or size exceeds 5MB.']));
        }
    } else {
        die(json_encode(['status' => 'error', 'message' => 'Government ID is required.']));
    }

    // Process disability certificate (optional)
    if (isset($_FILES['specDisabilityCert']) && $_FILES['specDisabilityCert']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['specDisabilityCert'];
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
            $disability_cert_path = $upload_dir . uniqid() . '_' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $disability_cert_path);
        } else {
            die(json_encode(['status' => 'error', 'message' => 'Invalid disability certificate file or size exceeds 5MB.']));
        }
    }

    // Process minority documentation (optional)
    if (isset($_FILES['specMinorityDoc']) && $_FILES['specMinorityDoc']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['specMinorityDoc'];
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
            $minority_doc_path = $upload_dir . uniqid() . '_' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $minority_doc_path);
        } else {
            die(json_encode(['status' => 'error', 'message' => 'Invalid minority documentation file or size exceeds 5MB.']));
        }
    }

    // Insert data into the database
    try {
        $stmt = $pdo->prepare("
            INSERT INTO priority_users (
                full_name, email, phone, password, location, category, craft_training, reason,
                government_id_path, disability_cert_path, minority_doc_path, verification_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $full_name,
            $email,
            $phone,
            $password,
            $location,
            $category,
            $craft_training,
            $reason,
            $government_id_path,
            $disability_cert_path,
            $minority_doc_path,
            $verification_status
        ]);

        // Return success response
        echo json_encode(['status' => 'success', 'message' => 'Priority registration submitted successfully. You will be contacted within 48 hours for verification.']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry error
            die(json_encode(['status' => 'error', 'message' => 'Email already registered.']));
        }
        die(json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]));
    }
} else {
    die(json_encode(['status' => 'error', 'message' => 'Invalid request or CSRF token mismatch.']));
}
?>