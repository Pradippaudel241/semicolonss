<?php
session_start();
require_once 'db_connect.php';

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success_message = $error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error_message = 'Security token mismatch. Please try again.';
    } else {
        // Get and validate form data
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $organization = trim($_POST['organization'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $experience_years = (int)($_POST['experience_years'] ?? 0);
        $craft_specialization = trim($_POST['craft_specialization'] ?? '');
        $reason_for_priority = trim($_POST['reason_for_priority'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        $errors = [];
        
        if (empty($full_name) || strlen($full_name) < 2) {
            $errors[] = 'Full name must be at least 2 characters long.';
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($phone) || !preg_match('/^[+]?[\d\s\-\(\)]{10,}$/', $phone)) {
            $errors[] = 'Please enter a valid phone number.';
        }
        
        if (empty($organization)) {
            $errors[] = 'Organization/Institution name is required.';
        }
        
        if (empty($position)) {
            $errors[] = 'Position/Role is required.';
        }
        
        if ($experience_years < 0 || $experience_years > 100) {
            $errors[] = 'Please enter valid years of experience (0-100).';
        }
        
        if (empty($craft_specialization)) {
            $errors[] = 'Craft specialization is required.';
        }
        
        if (empty($reason_for_priority) || strlen($reason_for_priority) < 50) {
            $errors[] = 'Please provide a detailed reason for priority access (minimum 50 characters).';
        }
        
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }

        // Check if email already exists in either table
        if (empty($errors)) {
            try {
                // Check users table
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'An account with this email already exists in the general users.';
                }
                
                // Check priority_users table
                $stmt = $pdo->prepare("SELECT id FROM priority_users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'A priority application with this email already exists.';
                }
            } catch (PDOException $e) {
                error_log("Email check failed: " . $e->getMessage());
                $errors[] = 'Database error. Please try again later.';
            }
        }

        // Handle file upload (optional documents)
        $uploaded_document = null;
        if (isset($_FILES['supporting_document']) && $_FILES['supporting_document']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            $file_info = pathinfo($_FILES['supporting_document']['name']);
            $file_extension = strtolower($file_info['extension'] ?? '');
            
            if (!in_array($file_extension, $allowed_types)) {
                $errors[] = 'Only PDF, DOC, DOCX, JPG, JPEG, PNG files are allowed.';
            } elseif ($_FILES['supporting_document']['size'] > $max_size) {
                $errors[] = 'File size must be less than 5MB.';
            } else {
                // Generate unique filename
                $uploaded_document = uniqid() . '_' . time() . '.' . $file_extension;
                $upload_path = 'uploads/priority_documents/' . $uploaded_document;
                
                // Create directory if it doesn't exist
                if (!is_dir('uploads/priority_documents/')) {
                    mkdir('uploads/priority_documents/', 0755, true);
                }
                
                if (!move_uploaded_file($_FILES['supporting_document']['tmp_name'], $upload_path)) {
                    $errors[] = 'Failed to upload supporting document.';
                    $uploaded_document = null;
                }
            }
        }

        // If no errors, insert into database
        if (empty($errors)) {
            try {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO priority_users 
                    (full_name, email, phone, organization, position, experience_years, 
                     craft_specialization, reason_for_priority, supporting_document, 
                     password, verification_status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
                ");
                
                $stmt->execute([
                    $full_name, $email, $phone, $organization, $position, 
                    $experience_years, $craft_specialization, $reason_for_priority, 
                    $uploaded_document, $hashed_password
                ]);
                
                $success_message = 'Your priority access application has been submitted successfully! You will receive an email notification once your application is reviewed. This process typically takes 2-3 business days.';
                
                // Log the application
                error_log("Priority application submitted: Email=$email, Organization=$organization");
                
            } catch (PDOException $e) {
                error_log("Priority registration failed: " . $e->getMessage());
                $error_message = 'Registration failed. Please try again later.';
            }
        } else {
            $error_message = implode('<br>', $errors);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Priority Access Application - CraftNepal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .priority-form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .priority-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .priority-header h1 {
            color: #1a202c;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .priority-header p {
            color: #4a5568;
            font-size: 1.1rem;
        }
        .form-section {
            margin-bottom: 2rem;
        }
        .form-section h3 {
            color: #2d3748;
            font-size: 1.3rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .form-row .form-group {
            flex: 1;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #2d3748;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .file-upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            background: #f9fafb;
            transition: border-color 0.3s;
        }
        .file-upload-area:hover {
            border-color: #059669;
        }
        .file-upload-area i {
            font-size: 2rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }
        .priority-benefits {
            background: #f0fdf4;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        .priority-benefits h3 {
            color: #059669;
            margin-bottom: 1rem;
        }
        .priority-benefits ul {
            list-style: none;
            padding: 0;
        }
        .priority-benefits li {
            padding: 0.25rem 0;
            color: #065f46;
        }
        .priority-benefits li:before {
            content: "✓ ";
            color: #059669;
            font-weight: bold;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d1fae5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }
        .submit-section {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }
            .priority-form-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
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
                <li><a href="register.php">Login/Register</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <main style="padding: 2rem 0;">
        <div class="container">
            <div class="priority-form-container">
                <div class="priority-header">
                    <h1><i class="fas fa-star"></i> Priority Access Application</h1>
                    <p>Apply for priority access to exclusive training content and resources</p>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                        <br><br>
                        <a href="register.php" class="btn-primary">Login to Your Account</a>
                        <a href="index.php" class="btn-secondary">Return to Home</a>
                    </div>
                <?php else: ?>

                <div class="priority-benefits">
                    <h3><i class="fas fa-crown"></i> Priority User Benefits</h3>
                    <ul>
                        <li>Free access to all premium training videos</li>
                        <li>Early access to new courses and content</li>
                        <li>Direct communication with master artisans</li>
                        <li>Priority support and assistance</li>
                        <li>Exclusive workshops and events</li>
                        <li>Certificate of completion for courses</li>
                    </ul>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="full_name">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" required 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? '', ENT_QUOTES); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required 
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES); ?>">
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-building"></i> Professional Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="organization">Organization/Institution *</label>
                                <input type="text" id="organization" name="organization" required 
                                       value="<?php echo htmlspecialchars($_POST['organization'] ?? '', ENT_QUOTES); ?>">
                            </div>
                            <div class="form-group">
                                <label for="position">Position/Role *</label>
                                <input type="text" id="position" name="position" required 
                                       value="<?php echo htmlspecialchars($_POST['position'] ?? '', ENT_QUOTES); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="experience_years">Years of Experience *</label>
                                <select id="experience_years" name="experience_years" required>
                                    <option value="">Select experience level</option>
                                    <option value="0" <?php echo ($_POST['experience_years'] ?? '') == '0' ? 'selected' : ''; ?>>Less than 1 year</option>
                                    <option value="1" <?php echo ($_POST['experience_years'] ?? '') == '1' ? 'selected' : ''; ?>>1-2 years</option>
                                    <option value="3" <?php echo ($_POST['experience_years'] ?? '') == '3' ? 'selected' : ''; ?>>3-5 years</option>
                                    <option value="6" <?php echo ($_POST['experience_years'] ?? '') == '6' ? 'selected' : ''; ?>>6-10 years</option>
                                    <option value="11" <?php echo ($_POST['experience_years'] ?? '') == '11' ? 'selected' : ''; ?>>More than 10 years</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="craft_specialization">Craft Specialization *</label>
                                <select id="craft_specialization" name="craft_specialization" required>
                                    <option value="">Select specialization</option>
                                    <option value="basketry" <?php echo ($_POST['craft_specialization'] ?? '') == 'basketry' ? 'selected' : ''; ?>>Basketry</option>
                                    <option value="pottery" <?php echo ($_POST['craft_specialization'] ?? '') == 'pottery' ? 'selected' : ''; ?>>Pottery</option>
                                    <option value="weaving" <?php echo ($_POST['craft_specialization'] ?? '') == 'weaving' ? 'selected' : ''; ?>>Weaving</option>
                                    <option value="woodworking" <?php echo ($_POST['craft_specialization'] ?? '') == 'woodworking' ? 'selected' : ''; ?>>Woodworking</option>
                                    <option value="metalwork" <?php echo ($_POST['craft_specialization'] ?? '') == 'metalwork' ? 'selected' : ''; ?>>Metalwork</option>
                                    <option value="other" <?php echo ($_POST['craft_specialization'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-file-alt"></i> Application Details</h3>
                        <div class="form-group">
                            <label for="reason_for_priority">Why do you need priority access? *</label>
                            <textarea id="reason_for_priority" name="reason_for_priority" required 
                                      placeholder="Please explain your professional background, teaching/research activities, or how you plan to use the training materials. Minimum 50 characters."><?php echo htmlspecialchars($_POST['reason_for_priority'] ?? '', ENT_QUOTES); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="supporting_document">Supporting Document (Optional)</label>
                            <div class="file-upload-area">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Upload certificates, ID card, or other supporting documents</p>
                                <input type="file" id="supporting_document" name="supporting_document" 
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <small>Max file size: 5MB. Formats: PDF, DOC, DOCX, JPG, PNG</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-lock"></i> Account Security</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <input type="password" id="password" name="password" required minlength="8">
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password *</label>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                    </div>

                    <div class="submit-section">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                        <p style="margin-top: 1rem; color: #6b7280; font-size: 0.9rem;">
                            Applications are reviewed within 2-3 business days. You will receive an email notification with the decision.
                        </p>
                    </div>
                </form>

                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Hamburger menu toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // File upload handling
        const fileInput = document.getElementById('supporting_document');
        const uploadArea = document.querySelector('.file-upload-area');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileName = this.files[0].name;
                const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
                uploadArea.innerHTML = `
                    <i class="fas fa-file-check"></i>
                    <p><strong>${fileName}</strong></p>
                    <small>Size: ${fileSize} MB</small>
                `;
                uploadArea.style.borderColor = '#059669';
                uploadArea.style.backgroundColor = '#f0fdf4';
            }
        });

        // Password confirmation validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        function validatePassword() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords don't match");
            } else {
                confirmPassword.setCustomValidity('');
            }
        }

        password.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);
    </script>
</body>
</html>