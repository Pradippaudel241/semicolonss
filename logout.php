<?php
session_start();

// Clear session data
$_SESSION = [];
session_destroy();

// Clear remember me cookie if it exists
if (isset($_COOKIE['user_id'])) {
    setcookie('user_id', '', time() - 3600, '/');
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'message' => 'Logged out successfully']);
?>