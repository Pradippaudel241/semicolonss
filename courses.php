<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: register.php');
    exit;
}

$userId = $_SESSION['user_id'];
$userType = $_SESSION['user_type'];

// Fetch enrolled craft for priority users
$enrolledCraft = null;
if ($userType === 'priority') {
    $stmt = $pdo->prepare("SELECT craft_training FROM priority_users WHERE id = ?");
    $stmt->execute([$userId]);
    $priorityUser = $stmt->fetch();
    $enrolledCraft = $priorityUser['craft_training'] ?? null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CraftNepal - Courses</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <div class="logo">
                <i class="fas fa-hands-helping"></i>
                CraftNepal
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#about">About Us</a></li>
                <li><a href="index.php#crafts">Crafts</a></li>
                <li><a href="index.php#training">Training</a></li>
                <li><a href="courses.php">View Courses</a></li>
                <li><a href="#" id="logout">Logout</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Courses Section -->
    <section class="courses">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Available Courses</h2>
                <p class="section-subtitle">Explore our training programs to enhance your craft skills</p>
            </div>

            <?php if ($userType === 'priority' && $enrolledCraft): ?>
                <div class="enrolled-course">
                    <h3>Your Enrolled Course</h3>
                    <p>You are enrolled in: <strong><?php echo htmlspecialchars($enrolledCraft); ?></strong></p>
                    <p>Contact our team at <a href="mailto:info@craftnepal.org">info@craftnepal.org</a> for course materials and schedules.</p>
                </div>
            <?php endif; ?>

            <div class="courses-grid">
                <div class="course-card">
                    <h3>Dhaka Weaving</h3>
                    <p>Learn traditional geometric patterns with hands-on training. Limited spots available.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
                <div class="course-card">
                    <h3>Lokta Paper Making</h3>
                    <p>Master the ancient art of crafting durable paper from Lokta bark.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
                <div class="course-card">
                    <h3>Bamboo Crafts</h3>
                    <p>Create sustainable products for global markets with modern design techniques.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
                <div class="course-card">
                    <h3>Traditional Pottery</h3>
                    <p>Develop skills in traditional pottery with expert guidance.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
                <div class="course-card">
                    <h3>Wood Carving</h3>
                    <p>Learn intricate wood carving techniques to create heritage-inspired art.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
                <div class="course-card">
                    <h3>Traditional Metalwork</h3>
                    <p>Craft detailed metal pieces with traditional Nepali techniques.</p>
                    <a href="#" class="btn-primary">Enroll Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CraftNepal</h3>
                    <p>Empowering artisans through traditional crafts and modern opportunities. Preserving Nepal's heritage for future generations.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php#about">About Us</a></li>
                        <li><a href="index.php#crafts">Our Crafts</a></li>
                        <li><a href="index.php#training">Training Program</a></li>
                        <li><a href="index.php#impact">Impact Stories</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Programs</h3>
                    <ul>
                        <li><a href="#">Artisan Training</a></li>
                        <li><a href="#">Market Access</a></li>
                        <li><a href="#">Cultural Preservation</a></li>
                        <li><a href="#">Community Support</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <ul>
                        <li><a href="mailto:info@craftnepal.org">info@craftnepal.org</a></li>
                        <li><a href="tel:+977-1-4444444">+977-1-4444444</a></li>
                        <li><a href="#">Kathmandu, Nepal</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 CraftNepal. All rights reserved. Empowering artisans, preserving heritage.</p>
            </div>
        </div>
    </footer>

    <script>
        // Hamburger Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });

        // Logout Functionality
        const logoutLink = document.getElementById('logout');
        if (logoutLink) {
            logoutLink.addEventListener('click', (e) => {
                e.preventDefault();
                fetch('logout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = 'index.php';
                    }
                })
                .catch(error => console.error('Logout error:', error));
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>