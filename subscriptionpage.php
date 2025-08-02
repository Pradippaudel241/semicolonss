<?php
session_start();
require_once 'db_connect.php'; // Assumes database connection with $pdo

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$user_email = $_SESSION['email'] ?? '';

if (!$isLoggedIn) {
    $_SESSION['redirect_after_login'] = 'subscriptionpage.php';
    header('Location: register.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription - CraftNepal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary: #059669;
            --secondary: #10b981;
            --accent: #34d399;
            --text: #1a202c;
            --bg-light: #f7fafc;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text);
            line-height: 1.6;
        }

        .subscription-container {
            padding: 8rem 0;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #4a5568;
            margin-bottom: 2rem;
        }

        .course-options {
            display: flex;
            gap: 2rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .course-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .course-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 1rem;
        }

        .course-card p {
            color: #4a5568;
            margin-bottom: 1.5rem;
        }

        .course-card .btn {
            background: var(--primary);
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .course-card .btn:hover {
            background: var(--secondary);
        }

        .payment-section {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: none;
            animation: slideIn 0.5s ease forwards;
        }

        .payment-section.active {
            display: block;
        }

        .payment-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .payment-header img {
            width: 50px;
            height: auto;
        }

        .payment-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
        }

        .payment-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .payment-form input {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
        }

        .payment-form .btn {
            background: var(--primary);
            color: var(--white);
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .payment-form .btn:hover {
            background: var(--secondary);
        }

        .alert {
            padding: 1rem;
            margin-top: 1rem;
            border-radius: 8px;
            text-align: center;
            display: none;
        }

        .alert-success {
            background: #d1fae5;
            color: var(--primary);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .course-options {
                flex-direction: column;
                align-items: center;
            }

            .course-card {
                max-width: 100%;
            }

            .subscription-container {
                padding: 6rem 1rem;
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
                <li><a href="logout.php">Logout</a></li>
                <?php if ($isLoggedIn): ?>
                <li class="welcome-message">
                    <b>Welcome back <?php echo htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?>!</b>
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

    <section class="subscription-container">
        <div class="section-header">
            <h2 class="section-title">Choose Your Subscription</h2>
            <p class="section-subtitle">Select your preferred learning mode for Tharu Basketry Training</p>
        </div>

        <div class="course-options">
            <div class="course-card" data-type="online">
                <h3>Online Course</h3>
                <p>Learn at your own pace with our comprehensive online video tutorials and resources.</p>
                <a href="#" class="btn">Select Online Course</a>
            </div>
            <div class="course-card" data-type="offline">
                <h3>Offline Course</h3>
                <p>Join our immersive in-person workshops with expert artisans for hands-on learning.</p>
                <a href="#" class="btn">Select Offline Course</a>
            </div>
        </div>

        <div class="payment-section" id="online-payment">
            <div class="payment-header">
                <img src="images/esewalogo.png" alt="eSewa Logo" onerror="this.src='https://via.placeholder.com/50?text=eSewa';">
                <h3>Online Course Payment</h3>
            </div>
            <form class="payment-form">
                <input type="text" placeholder="eSewa ID" required>
                <input type="number" placeholder="Amount (NPR)" value="1000" readonly>
                <button type="button" class="btn" onclick="showSuccess('online')">Pay Now</button>
            </form>
        </div>

        <div class="payment-section" id="offline-payment">
            <div class="payment-header">
                <img src="images/esewalogo.png" alt="eSewa Logo" onerror="this.src='https://via.placeholder.com/50?text=eSewa';">
                <h3>Offline Course Payment</h3>
            </div>
            <form class="payment-form">
                <input type="text" placeholder="eSewa ID" required>
                <input type="number" placeholder="Amount (NPR)" value="1500" readonly>
                <button type="button" class="btn" onclick="showSuccess('offline')">Pay Now</button>
                <button type="button" class="btn" onclick="showSuccess('offline')">Cash Payment</button>
            </form>
            <div class="alert alert-success" id="offline-success">
                You will be notified on your Gmail account within 24 hours with location details and start time.
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.course-card').click(function() {
                const type = $(this).data('type');
                $('.payment-section').removeClass('active');
                $(`#${type}-payment`).addClass('active');
            });

            // Hamburger menu toggle
            const hamburger = document.getElementById('hamburger');
            const navLinks = document.getElementById('navLinks');
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navLinks.classList.toggle('active');
            });
        });

        function showSuccess(type) {
            if (type === 'offline') {
                $('#offline-success').fadeIn();
            } else {
                alert('Payment successful for online course!');
                window.location.href = 'videosection.php';
            }
        }
    </script>
</body>
</html>