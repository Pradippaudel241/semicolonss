<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userType = $_SESSION['user_type'] ?? '';
$full_name = $_SESSION['full_name'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;
$user_email = $_SESSION['email'] ?? '';

// Database connection
$host = 'localhost';
$dbname = 'craftnepal';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle course request submission (for other courses)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_course'])) {
    if (!$isLoggedIn) {
        $response = ['status' => 'error', 'message' => 'Please login to request a course'];
    } else {
        try {
            $course_id = $_POST['course_id'];
            $course_name = $_POST['course_name'];
            $request_type = $_POST['request_type']; // 'subscribe' or 'priority_request'
            
            // Check if user already has a request for this course
            $check_stmt = $pdo->prepare("SELECT id FROM course_requests WHERE user_id = ? AND course_id = ?");
            $check_stmt->execute([$user_id, $course_id]);
            
            if ($check_stmt->rowCount() > 0) {
                $response = ['status' => 'error', 'message' => 'You have already requested this course'];
            } else {
                // Determine user category
                $user_category = 'general';
                if ($isPriorityUser) {
                    $user_category = 'priority';
                }
                
                $stmt = $pdo->prepare("INSERT INTO course_requests (user_id, user_email, course_id, course_name, request_type, user_category, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
                $stmt->execute([$user_id, $user_email, $course_id, $course_name, $request_type, $user_category]);
                
                $message = ($request_type === 'priority_request') ? 
                    'Your priority request has been submitted for admin review' : 
                    'Successfully subscribed to the course';
                    
                $response = ['status' => 'success', 'message' => $message];
            }
        } catch(PDOException $e) {
            $response = ['status' => 'error', 'message' => 'Database error occurred: ' . $e->getMessage()];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Get user's priority status if logged in
$isPriorityUser = false;
if ($isLoggedIn) {
    try {
        // Check in priority_users table
        $stmt = $pdo->prepare("SELECT verification_status FROM priority_users WHERE id = ? AND verification_status = 'verified'");
        $stmt->execute([$user_id]);
        $priority_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($priority_data) {
            $isPriorityUser = true;
        }
    } catch(PDOException $e) {
        // Handle error silently
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Options - CraftNepal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="trainingoptions.css">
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
                <li><a href="#training">Training</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><a href="courses.php">View Courses</a></li>
                    <li><a href="logout.php" id="logout">Logout</a></li>
                    <li class="welcome-message">
                        <b>Welcome back <?php echo htmlspecialchars($full_name); ?>!</b>
                    </li>
                <?php else: ?>
                    <li><a href="register.php">Login|SignUp</a></li>
                <?php endif; ?>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <section class="training-options">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Heritage Craft Training Programs</h2>
                <p class="section-subtitle">Time-sensitive preservation of Nepal's traditional crafting heritage</p>
                <?php if ($isPriorityUser): ?>
                    <div class="priority-badge" style="position: relative; display: inline-block; margin-top: 15px;">
                        <i class="fas fa-star"></i> Priority Category Member
                    </div>
                <?php endif; ?>
            </div>

            <div class="alert alert-success" id="successAlert"></div>
            <div class="alert alert-error" id="errorAlert"></div>

            <?php if (!$isLoggedIn): ?>
            <div class="login-prompt">
                <h3><i class="fas fa-info-circle"></i> Want to Join Our Training Programs?</h3>
                <p>You can view all available courses below. To subscribe or request priority access, please login to your account.</p>
                <a href="register.php" class="btn-primary">Login / Sign Up</a>
            </div>
            <?php endif; ?>

            <div class="courses-grid">
                <!-- Tharu Basketry -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-critical">Critical</div>
                    <img src="images/a.jpeg" alt="Tharu Basketry" class="course-image">
                    <h3 class="course-title">Tharu Basketry</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Terai, Southern Nepal
                    </div>
                    <div class="masters-count">Only 10 masters left</div>
                    <div class="course-description">
                        Master the ancient art of Tharu basketry using traditional techniques passed down through generations. Learn to create functional and decorative baskets using locally sourced materials.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>3 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts March 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <a href="tharu_basketry.php" class="btn-subscribe btn-primary">
                                <i class="fas fa-plus"></i> View course
                            </a>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(1, 'Tharu Basketry', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="register.php?redirect=tharu_basketry.php" class="btn-subscribe btn-primary">
                                <i class="fas fa-lock"></i> Login to Subscribe
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Traditional Woodcarving -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-critical">Critical</div>
                    <img src="images/b.jpeg" alt="Traditional Woodcarving" class="course-image">
                    <h3 class="course-title">Traditional Woodcarving</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Bhaktapur, Kathmandu Valley
                    </div>
                    <div class="masters-count">Only 15 masters left</div>
                    <div class="course-description">
                        Learn the intricate art of Nepalese woodcarving from master craftsmen. Create decorative panels, religious sculptures, and architectural elements using traditional tools.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>4 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts April 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <button class="btn-subscribe" onclick="requestCourse(2, 'Traditional Woodcarving', 'subscribe')">
                                <i class="fas fa-plus"></i> View course
                            </button>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(2, 'Traditional Woodcarving', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-subscribe btn-disabled" disabled>
                                <i class="fas fa-lock"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Lokta Paper Making -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-endangered">Endangered</div>
                    <img src="images/lokta.webp" alt="Lokta Paper Making" class="course-image">
                    <h3 class="course-title">Lokta Paper Making</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Dolakha, Central Nepal
                    </div>
                    <div class="masters-count">47 active artisans</div>
                    <div class="course-description">
                        Master the sustainable art of Lokta paper making using bark from the Lokta bush. Create high-quality handmade paper for international markets.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>2 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts February 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <button class="btn-subscribe" onclick="requestCourse(3, 'Lokta Paper Making', 'subscribe')">
                                <i class="fas fa-plus"></i> View course
                            </button>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(3, 'Lokta Paper Making', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-subscribe btn-disabled" disabled>
                                <i class="fas fa-lock"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pauwa Painting -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-critical">Critical</div>
                    <img src="images/d.jpeg" alt="Pauwa Painting" class="course-image">
                    <h3 class="course-title">Pauwa (Paubha) Painting</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Kathmandu Valley
                    </div>
                    <div class="masters-count">Only 12 masters left</div>
                    <div class="course-description">
                        Learn the sacred art of Pauwa painting, creating religious and cultural artworks using traditional pigments and techniques on cotton canvas.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>6 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts June 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <button class="btn-subscribe" onclick="requestCourse(4, 'Pauwa (Paubha) Painting', 'subscribe')">
                                <i class="fas fa-plus"></i> View course
                            </button>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(4, 'Pauwa (Paubha) Painting', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-subscribe btn-disabled" disabled>
                                <i class="fas fa-lock"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Yak Hide Crafting -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-critical">Critical</div>
                    <img src="images/e.jpeg" alt="Yak Hide Crafting" class="course-image">
                    <h3 class="course-title">Yak Hide Crafting</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Himalayan Region, Nepal
                    </div>
                    <div class="masters-count">Only 8 masters left</div>
                    <div class="course-description">
                        Master the traditional craft of yak hide processing and product creation. Learn to make bags, ropes, and traditional items used by Himalayan communities.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>3 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts June 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <button class="btn-subscribe" onclick="requestCourse(5, 'Yak Hide Crafting', 'subscribe')">
                                <i class="fas fa-plus"></i> Subscribe
                            </button>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(5, 'Yak Hide Crafting', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-subscribe btn-disabled" disabled>
                                <i class="fas fa-lock"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Shamanic Craft Objects -->
                <div class="course-card">
                    <?php if ($isPriorityUser): ?>
                        <div class="priority-badge">Priority Access</div>
                    <?php endif; ?>
                    <div class="course-status status-critical">Critical</div>
                    <img src="images/f.jpeg" alt="Shamanic Craft Objects" class="course-image">
                    <h3 class="course-title">Shamanic Craft Objects</h3>
                    <div class="course-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Eastern Nepal
                    </div>
                    <div class="masters-count">Only 9 masters left</div>
                    <div class="course-description">
                        Learn to create traditional shamanic tools and ceremonial objects using ancient techniques. Understand the cultural significance and proper crafting methods.
                    </div>
                    <div class="course-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>4 months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Starts July 2025</span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <?php if ($isLoggedIn): ?>
                            <button class="btn-subscribe" onclick="requestCourse(6, 'Shamanic Craft Objects', 'subscribe')">
                                <i class="fas fa-plus"></i> Subscribe
                            </button>
                            <?php if ($isPriorityUser): ?>
                                <button class="btn-priority" onclick="requestCourse(6, 'Shamanic Craft Objects', 'priority_request')">
                                    <i class="fas fa-star"></i> Priority Request
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-subscribe btn-disabled" disabled>
                                <i class="fas fa-lock"></i> Login Required
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="section-footer" style="text-align: center; margin-top: 60px;">
                <p>✨ Every course you join helps revive a piece of Nepal's identity.</p>
                <div style="margin-top: 30px;">
                    <a href="index.php" class="btn-secondary">Back to Home</a>
                </div>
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

        // Logout functionality
        document.getElementById('logout')?.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.href = 'logout.php';
        });

        // Course request handling (for other courses)
        function requestCourse(courseId, courseName, requestType) {
            $.ajax({
                url: 'trainingoptions.php',
                type: 'POST',
                data: {
                    request_course: true,
                    course_id: courseId,
                    course_name: courseName,
                    request_type: requestType
                },
                success: function(response) {
                    const res = JSON.parse(response);
                    if (res.status === 'success') {
                        $('#successAlert').text(res.message).show().delay(3000).fadeOut();
                    } else {
                        $('#errorAlert').text(res.message).show().delay(3000).fadeOut();
                    }
                },
                error: function() {
                    $('#errorAlert').text('An error occurred. Please try again.').show().delay(3000).fadeOut();
                }
            });
        }
    </script>
</body>
</html>