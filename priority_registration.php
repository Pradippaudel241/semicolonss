<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF token mismatch']);
        exit;
    }

    $full_name = $_POST['specFullName'] ?? '';
    $email = $_POST['specEmail'] ?? '';
    $phone = $_POST['specPhone'] ?? '';
    $password = password_hash($_POST['specPassword'] ?? '', PASSWORD_DEFAULT);
    $location = $_POST['specLocation'] ?? '';
    $category = $_POST['specCategory'] ?? '';
    $craft_training = $_POST['specCraft'] ?? '';
    $reason = $_POST['specReason'] ?? '';
    $verification = isset($_POST['specVerification']) ? 1 : 0;
    $terms = isset($_POST['specTerms']) ? 1 : 0;

    // Input validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number must be 10 digits']);
        exit;
    }
    if (!$verification || !$terms) {
        echo json_encode(['status' => 'error', 'message' => 'You must agree to verification and terms']);
        exit;
    }

    // File upload handling
    $upload_dir = 'uploads/';
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5MB

    // Government ID (required)
    if (!isset($_FILES['specGovernmentId']) || $_FILES['specGovernmentId']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'Government ID is required']);
        exit;
    }

    $gov_id = $_FILES['specGovernmentId'];
    if (!in_array($gov_id['type'], $allowed_types) || $gov_id['size'] > $max_size) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Government ID file. Must be PDF, JPG, or PNG and less than 5MB']);
        exit;
    }

    $gov_id_filename = uniqid() . '_' . basename($gov_id['name']);
    $gov_id_path = $upload_dir . $gov_id_filename;
    if (!move_uploaded_file($gov_id['tmp_name'], $gov_id_path)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload Government ID']);
        exit;
    }

    // Disability Certificate (optional)
    $disability_cert_path = null;
    if (isset($_FILES['specDisabilityCert']) && $_FILES['specDisabilityCert']['error'] === UPLOAD_ERR_OK) {
        $disability_cert = $_FILES['specDisabilityCert'];
        if (in_array($disability_cert['type'], $allowed_types) && $disability_cert['size'] <= $max_size) {
            $disability_cert_filename = uniqid() . '_' . basename($disability_cert['name']);
            $disability_cert_path = $upload_dir . $disability_cert_filename;
            move_uploaded_file($disability_cert['tmp_name'], $disability_cert_path);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Disability Certificate file']);
            exit;
        }
    }

    // Minority Documentation (optional)
    $minority_doc_path = null;
    if (isset($_FILES['specMinorityDoc']) && $_FILES['specMinorityDoc']['error'] === UPLOAD_ERR_OK) {
        $minority_doc = $_FILES['specMinorityDoc'];
        if (in_array($minority_doc['type'], $allowed_types) && $minority_doc['size'] <= $max_size) {
            $minority_doc_filename = uniqid() . '_' . basename($minority_doc['name']);
            $minority_doc_path = $upload_dir . $minority_doc_filename;
            move_uploaded_file($minority_doc['tmp_name'], $minority_doc_path);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Minority Documentation file']);
            exit;
        }
    }

    // Insert into database
    try {
        $stmt = $pdo->prepare("INSERT INTO priority_users (full_name, email, phone, password, location, category, craft_training, reason, government_id_path, disability_cert_path, minority_doc_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $phone, $password, $location, $category, $craft_training, $reason, $gov_id_path, $disability_cert_path, $minority_doc_path]);
        echo json_encode(['status' => 'success', 'message' => 'Priority registration submitted. You will be contacted for verification.']);
    } catch (PDOException $e) {
        // Clean up uploaded files on failure
        if (file_exists($gov_id_path)) unlink($gov_id_path);
        if ($disability_cert_path && file_exists($disability_cert_path)) unlink($disability_cert_path);
        if ($minority_doc_path && file_exists($minority_doc_path)) unlink($minority_doc_path);
        echo json_encode(['status' => 'error', 'message' => 'Registration failed: ' . $e->getMessage()]);
    }
}
?>