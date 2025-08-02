<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['full_name'])) {
    header('Location: register.php');
    exit;
}

require_once 'db_connect.php';

// Admin check: Hardcoded admin user IDs (replace with actual IDs or add user_type to users table)
$admin_user_ids = [1, 2]; // TODO: Replace with your admin user IDs
$user_id = filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT);
if (!$user_id || !in_array($user_id, $admin_user_ids)) {
    header('Location: admindashboard.php');
    exit;
}

// Verify user exists
try {
    $stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
    if (!$user_data) {
        header('Location: admindashboard.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("User verification failed: " . $e->getMessage());
    die("Sorry, we're experiencing technical difficulties. Please try again later.");
}

// Handle course request status updates
$message = null;
$message_type = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request_status'])) {
    try {
        $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
        $new_status = filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_STRING);

        if ($request_id && in_array($new_status, ['pending', 'approved', 'rejected'])) {
            $stmt = $pdo->prepare("UPDATE course_requests SET status = ?, created_at = NOW() WHERE id = ?");
            $stmt->execute([$new_status, $request_id]);
            $message = "Request status updated successfully";
            $message_type = "success";
        } else {
            throw new Exception("Invalid request ID or status");
        }
    } catch (Exception $e) {
        error_log("Request status update failed: " . $e->getMessage());
        $message = "Error updating request status: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        $message_type = "error";
    }
}

// Handle priority user verification updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_verification_status'])) {
    try {
        $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $new_status = filter_input(INPUT_POST, 'verification_status', FILTER_SANITIZE_STRING);

        if ($user_id && in_array($new_status, ['pending', 'verified', 'rejected'])) {
            $stmt = $pdo->prepare("UPDATE priority_users SET verification_status = ?, created_at = NOW() WHERE id = ?");
            $stmt->execute([$new_status, $user_id]);
            $message = "User verification status updated successfully";
            $message_type = "success";
        } else {
            throw new Exception("Invalid user ID or verification status");
        }
    } catch (Exception $e) {
        error_log("Verification status update failed: " . $e->getMessage());
        $message = "Error updating verification status: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        $message_type = "error";
    }
}

// Fetch statistics
$stats = [
    'total_courses' => 0,
    'total_requests' => 0,
    'pending_requests' => 0,
    'approved_requests' => 0,
    'priority_requests' => 0,
    'priority_users' => 0
];
try {
    // Total courses
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM courses");
    $stats['total_courses'] = $stmt->fetch()['count'];

    // Course requests stats
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_requests,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_requests,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_requests,
            SUM(CASE WHEN request_type = 'priority_request' THEN 1 ELSE 0 END) as priority_requests
        FROM course_requests
    ");
    $stmt->execute();
    $stats = array_merge($stats, $stmt->fetch());

    // Priority users
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM priority_users");
    $stats['priority_users'] = $stmt->fetch()['count'];
} catch (PDOException $e) {
    error_log("Statistics fetch failed: " . $e->getMessage());
    $message = "Error fetching statistics: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $message_type = "error";
}

// Fetch courses
try {
    $stmt = $pdo->prepare("SELECT course_id, course_name, status, location, masters_left, created_at FROM courses ORDER BY created_at DESC");
    $stmt->execute();
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Courses fetch failed: " . $e->getMessage());
    $message = "Error fetching courses: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $message_type = "error";
    $courses = [];
}

// Fetch course requests
try {
    $stmt = $pdo->prepare("
        SELECT cr.id, cr.user_id, cr.user_email, cr.course_id, cr.course_name, cr.request_type, 
               cr.user_category, cr.status, cr.created_at, u.full_name
        FROM course_requests cr
        JOIN users u ON cr.user_id = u.id
        ORDER BY cr.created_at DESC
    ");
    $stmt->execute();
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Requests fetch failed: " . $e->getMessage());
    $message = "Error fetching requests: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $message_type = "error";
    $requests = [];
}

// Fetch priority users
try {
    $stmt = $pdo->prepare("
        SELECT id, full_name, email, phone, location, category, craft_training, verification_status,
               government_id_path, disability_cert_path, minority_doc_path
        FROM priority_users
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $priority_users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Priority users fetch failed: " . $e->getMessage());
    $message = "Error fetching priority users: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $message_type = "error";
    $priority_users = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CraftNepal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #059669;
            --secondary: #10b981;
            --accent: #34d399;
            --text: #1a202c;
            --bg-light: #f7fafc;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text);
            line-height: 1.6;
        }

        .header {
            background: var(--white);
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .stat-card {
            background: var(--white);
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .section {
            background: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .section-header {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.85rem;
        }

        .table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.75rem;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-approved, .status-verified {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        .priority-badge {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: var(--white);
            padding: 0.2rem 0.4rem;
            border-radius: 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .action-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .action-select {
            padding: 0.4rem;
            border: 1px solid var(--border);
            border-radius: 0.25rem;
            font-size: 0.85rem;
        }

        .action-btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.4rem 0.75rem;
            border-radius: 0.25rem;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background 0.2s;
        }

        .action-btn:hover {
            background: var(--secondary);
        }

        .action-btn:disabled {
            background: #d1d5db;
            cursor: not-allowed;
        }

        .alert {
            padding: 0.75rem;
            border-radius: 0.25rem;
            margin: 1rem 0;
            font-size: 0.85rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .btn-back, .btn-add {
            background: var(--primary);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-back:hover, .btn-add:hover {
            background: var(--secondary);
        }

        .doc-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        .doc-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            padding: 1.5rem;
            text-align: center;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table th, .table td {
                padding: 0.5rem;
                font-size: 0.8rem;
            }

            .action-form {
                flex-direction: column;
                gap: 0.25rem;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-hands-helping"></i>
                    CraftNepal Admin
                </div>
                <div class="admin-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <a href="admindashboard.php" class="btn-back">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo htmlspecialchars($message_type, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['total_courses'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Total Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['total_requests'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Total Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['pending_requests'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Pending Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['approved_requests'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Approved Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['priority_requests'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Priority Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($stats['priority_users'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="stat-label">Priority Users</div>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Courses</h2>
                <a href="add_course.php" class="btn-add">Add Course</a>
            </div>
            <?php if (empty($courses)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No courses found.</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Masters Left</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($course['status'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars(ucfirst($course['status']), ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($course['location'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($course['masters_left'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($course['created_at'])); ?></td>
                                <td>
                                    <a href="edit_course.php?id=<?php echo htmlspecialchars($course['course_id'], ENT_QUOTES, 'UTF-8'); ?>" class="doc-link">Edit</a>
                                    <a href="delete_course.php?id=<?php echo htmlspecialchars($course['course_id'], ENT_QUOTES, 'UTF-8'); ?>" class="doc-link" onclick="return confirm('Are you sure?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Course Requests</h2>
            </div>
            <?php if (empty($requests)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No course requests found.</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Course</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($request['full_name'], ENT_QUOTES, 'UTF-8'); ?><br>
                                    <small><?php echo htmlspecialchars($request['user_email'], ENT_QUOTES, 'UTF-8'); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($request['course_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($request['user_category'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($request['status'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars(ucfirst($request['status']), ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($request['request_type'] === 'priority_request'): ?>
                                        <span class="priority-badge">Priority</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                <td>
                                    <form class="action-form" method="POST">
                                        <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <select name="new_status" class="action-select">
                                            <option value="pending" <?php echo $request['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="approved" <?php echo $request['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="rejected" <?php echo $request['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                        <button type="submit" name="update_request_status" class="action-btn">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Priority Users</h2>
            </div>
            <?php if (empty($priority_users)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No priority users found.</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Craft</th>
                            <th>Status</th>
                            <th>Documents</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($priority_users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($user['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($user['craft_training'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($user['verification_status'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars(ucfirst($user['verification_status']), ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['government_id_path']): ?>
                                        <a href="<?php echo htmlspecialchars($user['government_id_path'], ENT_QUOTES, 'UTF-8'); ?>" class="doc-link" target="_blank">ID</a>
                                    <?php endif; ?>
                                    <?php if ($user['disability_cert_path']): ?>
                                        <a href="<?php echo htmlspecialchars($user['disability_cert_path'], ENT_QUOTES, 'UTF-8'); ?>" class="doc-link" target="_blank">Disability</a>
                                    <?php endif; ?>
                                    <?php if ($user['minority_doc_path']): ?>
                                        <a href="<?php echo htmlspecialchars($user['minority_doc_path'], ENT_QUOTES, 'UTF-8'); ?>" class="doc-link" target="_blank">Minority</a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form class="action-form" method="POST">
                                        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <select name="verification_status" class="action-select">
                                            <option value="pending" <?php echo $user['verification_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="verified" <?php echo $user['verification_status'] === 'verified' ? 'selected' : ''; ?>>Verified</option>
                                            <option value="rejected" <?php echo $user['verification_status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                        <button type="submit" name="update_verification_status" class="action-btn">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.querySelectorAll('.action-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('.action-btn');
                button.disabled = true;
                button.textContent = 'Updating...';
                setTimeout(() => {
                    button.disabled = false;
                    button.textContent = 'Update';
                }, 1000);
            });
        });
    </script>
</body>
</html>