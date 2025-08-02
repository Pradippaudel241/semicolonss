<?php
session_start();
require_once 'db_connect.php'; // Provides $pdo with utf8mb4 charset

// Use the same pattern as index.php
$isLoggedIn = isset($_SESSION['user_id']);
$userType = $_SESSION['user_type'] ?? '';
$full_name = $_SESSION['full_name'] ?? '';
$user_email = $_SESSION['email'] ?? '';

// Debug logging (remove after fixing)
error_log("Session check - isLoggedIn: " . ($isLoggedIn ? 'YES' : 'NO'));
error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
error_log("Session email: " . ($_SESSION['email'] ?? 'NOT SET'));
error_log("Session full_name: " . ($_SESSION['full_name'] ?? 'NOT SET'));

// Check if user is logged in - use same logic as index.php
if (!$isLoggedIn) {
    error_log("User not logged in - redirecting to register.php");
    $_SESSION['redirect_after_login'] = 'tharu_basketry.php';
    header('Location: register.php');
    exit;
}

// Additional validation - ensure we have required data
if (empty($_SESSION['user_id']) || empty($_SESSION['email'])) {
    error_log("Session data incomplete - destroying session");
    session_destroy();
    header('Location: register.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Initialize variables
$isPriorityUser = false;
$success_message = $error_message = '';
$course_id = 1; // Tharu Basketry course_id from courses table
$course_name = '';

// Fetch course details
try {
    $stmt = $pdo->prepare("SELECT course_name FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    if ($course) {
        $course_name = htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8');
    } else {
        $error_message = "Course not found.";
    }
} catch (PDOException $e) {
    error_log("Course fetch failed: " . $e->getMessage());
    $error_message = "Unable to load course details. Please try again later.";
}

// Check if user is a verified priority user (using email)
if (!$error_message && !empty($user_email)) {
    try {
        $stmt = $pdo->prepare("SELECT verification_status FROM priority_users WHERE email = ? AND verification_status = 'verified'");
        $stmt->execute([$user_email]);
        $isPriorityUser = $stmt->rowCount() > 0;
        error_log("Priority user check - isPriorityUser: " . ($isPriorityUser ? 'YES' : 'NO'));
    } catch (PDOException $e) {
        error_log("Priority check failed: " . $e->getMessage());
        $error_message = "Unable to verify priority status. Please try again later.";
    }
}

// Record subscription attempt in course_requests
if (!$error_message) {
    try {
        $user_category = $isPriorityUser ? 'priority' : 'general';

        // Check if user already requested this course
        $check_stmt = $pdo->prepare("SELECT id FROM course_requests WHERE user_id = ? AND course_id = ?");
        $check_stmt->execute([$user_id, $course_id]);

        if ($check_stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("
                INSERT INTO course_requests 
                (user_id, user_email, course_id, course_name, request_type, user_category, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->execute([$user_id, $user_email, $course_id, $course_name, 'subscribe', $user_category]);
            $success_message = "Your subscription request for $course_name has been submitted!";
        } else {
           
        }
    } catch (PDOException $e) {
        error_log("Course request failed: " . $e->getMessage());
        $error_message = "Unable to process your request. Please try again later.";
    }
}

// Sanitize full_name for display
$display_name = htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tharu Basketry Training - CraftNepal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .training-content { padding: 10rem 0; }
        .video-container { margin: 2rem 0; display: flex; flex-direction: column; gap: 1.5rem; }
        .video-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 1.5rem; }
        .video-card iframe { width: 100%; height: 400px; border: none; border-radius: 12px; }
        .payment-prompt { background: #f0fdf4; padding: 2rem; border-radius: 16px; text-align: center; border-left: 4px solid #059669; }
        .payment-prompt h3 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c; }
        .payment-prompt p { font-size: 1rem; color: #4a5568; margin-bottom: 2rem; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 8px; text-align: center; }
        .alert-success { background: #d1fae5; color: #059669; display: block; }
        .alert-error { background: #fee2e2; color: #dc2626; display: block; }
    </style>
</head>
<body>
    <header>
        <nav class="container">
            <div class="logo">
                <i class="fas fa-hands-helping"></i>
                CraftNepal
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#about">About Us</a></li>
                <li><a href="craft.php">Crafts</a></li>
                <li><a href="trainingoptions.php">Training</a></li>
                <li><a href="courses.php">View Courses</a></li>
                <li><a href="logout.php">Logout</a></li>
                <?php if ($isLoggedIn): ?>
                <li class="welcome-message">
                    <b>Welcome back <?php echo $display_name; ?>!</b>
                </li>
                <?php endif; ?>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <section class="training-content">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Tharu Basketry Training</h2>
                <p class="section-subtitle">Learn the ancient art of Tharu basketry from master artisans</p>
                <?php if ($isPriorityUser): ?>
                    <div class="priority-badge" style="position: relative; display: inline-block; margin-top: 15px;">
                        <i class="fas fa-star"></i> Priority Category Member
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($isPriorityUser && !$error_message): ?>
                <div class="video-container">
                    <div class="video-card">
                        <h3 class="course-title">Introduction to Tharu Basketry</h3>
                        <p>Learn the basics of Tharu basketry techniques.</p>
                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_1" allowfullscreen></iframe> <!-- Replace VIDEO_ID_1 -->
                    </div>
                    <div class="video-card">
                        <h3 class="course-title">Advanced Weaving Patterns</h3>
                        <p>Master complex patterns used in traditional Tharu baskets.</p>
                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_2" allowfullscreen></iframe> <!-- Replace VIDEO_ID_2 -->
                    </div>
                </div>
            <?php elseif (!$error_message): ?>
                <div class="payment-prompt">
                    <h3>Unlock Tharu Basketry Training Videos</h3>
                    <p>General users can access the full Tharu Basketry training videos by subscribing to our premium plan. Priority users get free access upon verification.</p>
                     <a href="subscriptionpage.php" class="btn-secondary">Apply for General Access</a>
                    <a href="priority_register.php" class="btn-secondary">Apply for Priority Access</a>
                </div>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="trainingoptions.php" class="btn-secondary">Back to Training Options</a>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Hamburger menu toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });
    </script>
</body>
</html>