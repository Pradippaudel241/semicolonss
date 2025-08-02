<?php
session_start();
require_once 'db_connect.php'; // Assumes database connection with $pdo

// Get user info for display purposes only
$isLoggedIn = isset($_SESSION['user_id']);
$full_name = $_SESSION['full_name'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tharu Basketry Tutorials - CraftNepal</title>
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
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text);
            line-height: 1.6;
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
            width: 100%;
            box-sizing: border-box;
        }

        .video-section {
            padding: 8rem 0;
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

        .video-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .video-card {
            background: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.5s ease forwards;
            position: relative;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .video-card video {
            width: 100%;
            height: 200px;
            border-radius: 12px;
            margin-bottom: 1rem;
            display: none;
        }

        .video-card .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .video-card .play-button:hover {
            background: var(--secondary);
            transform: translate(-50%, -50%) scale(1.1);
        }

        .video-card .play-button i {
            color: var(--white);
            font-size: 1.5rem;
        }

        .video-card.playing video {
            display: block;
        }

        .video-card.playing .play-button {
            display: none;
        }

        .video-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .video-card p {
            font-size: 0.9rem;
            color: #4a5568;
        }

        .btn {
            background: var(--primary);
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: var(--secondary);
        }

        .video-placeholder {
            width: 100%;
            height: 200px;
            background: #e2e8f0;
            border-radius: 12px;
            margin-bottom: 1rem;
            position: relative;
        }

        @keyframes fadeIn {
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
            .video-section {
                padding: 6rem 1rem;
            }

            .video-container {
                grid-template-columns: 1fr;
            }

            .video-card video,
            .video-placeholder {
                height: 180px;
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
                    <b>Welcome back <?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>!</b>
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

    <section class="video-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Tharu Basketry Tutorial Videos</h2>
                <p class="section-subtitle">Master the art of Tharu basketry with our comprehensive video tutorials</p>
            </div>

            <div class="video-container">
                <div class="video-card">
                    <h3>Part 1: Introduction to Tharu Basketry</h3>
                    <p>Learn the history and basic techniques of Tharu basketry.</p>
                    <div class="video-placeholder">
                        <div class="play-button"><i class="fas fa-play"></i></div>
                        <video src="videos/part1.mp4" controls></video>
                    </div>
                </div>
                <div class="video-card">
                    <h3>Part 2: Material Preparation</h3>
                    <p>Understand how to select and prepare materials for weaving.</p>
                    <div class="video-placeholder">
                        <div class="play-button"><i class="fas fa-play"></i></div>
                        <video src="videos/part2.mp4" controls></video>
                    </div>
                </div>
                <div class="video-card">
                    <h3>Part 3: Basic Weaving Techniques</h3>
                    <p>Master the fundamental weaving patterns used in Tharu baskets.</p>
                    <div class="video-placeholder">
                        <div class="play-button"><i class="fas fa-play"></i></div>
                        <video src="videos/part3.mp4" controls></video>
                    </div>
                </div>
                <div class="video-card">
                    <h3>Part 4: Advanced Weaving Patterns</h3>
                    <p>Explore complex patterns to create intricate designs.</p>
                    <div class="video-placeholder">
                        <div class="play-button"><i class="fas fa-play"></i></div>
                        <video src="videos/part4.mp4" controls></video>
                    </div>
                </div>
                <div class="video-card">
                    <h3>Part 5: Finishing and Decoration</h3>
                    <p>Learn techniques to finish and embellish your Tharu baskets.</p>
                    <div class="video-placeholder">
                        <div class="play-button"><i class="fas fa-play"></i></div>
                        <video src="videos/part5.mp4" controls></video>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="trainingoptions.php" class="btn">Back to Training Options</a>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Hamburger menu toggle
            const hamburger = document.getElementById('hamburger');
            const navLinks = document.getElementById('navLinks');
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navLinks.classList.toggle('active');
            });

            // Add staggered animation for video cards
            $('.video-card').each(function(index) {
                $(this).css('animation-delay', `${index * 0.1}s`);
            });

            // Play button click handler
            $('.play-button').click(function() {
                const videoCard = $(this).closest('.video-card');
                const video = videoCard.find('video')[0];
                videoCard.addClass('playing');
                video.play();
            });
        });
    </script>
</body>
</html>