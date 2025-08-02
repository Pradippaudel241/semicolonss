<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Video Courses - CraftNepal</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(180deg, #f5f9ff 0%, #e6f0fa 100%);
      min-height: 100vh;
      padding-top: 90px;
      padding-bottom: 20px;
      color: #1f2a44;
      line-height: 1.6;
    }

    /* Header */
    header {
      background: #ffffff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
    }

    nav {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      height: 70px;
    }

    .logo {
      display: flex;
      align-items: center;
      font-size: 1.6rem;
      font-weight: 700;
      color: #1f2a44;
    }

    .logo i {
      color: #10b981;
      margin-right: 0.6rem;
      font-size: 1.8rem;
    }

    .nav-links {
      display: flex;
      list-style: none;
      gap: 1.5rem;
      align-items: center;
    }

    .nav-links a {
      text-decoration: none;
      color: #4a5568;
      font-size: 0.95rem;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-links a:hover {
      color: #10b981;
    }

    .cta-button {
      background: #10b981;
      color: #ffffff;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .cta-button:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 4px;
    }

    .hamburger span {
      width: 22px;
      height: 2px;
      background: #1f2a44;
      border-radius: 1px;
      transition: all 0.3s ease;
    }

    .hamburger.active span:nth-child(1) {
      transform: rotate(45deg) translate(4px, 4px);
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
      transform: rotate(-45deg) translate(5px, -5px);
    }

    /* Container */
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 20px;
    }

    .page-header {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      margin-bottom: 2rem;
      text-align: center;
      animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .page-header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #1f2a44;
      margin-bottom: 0.5rem;
    }

    .page-header p {
      font-size: 1.1rem;
      color: #4a5568;
      margin-bottom: 1rem;
    }

    .category-badge {
      display: inline-block;
      background: #10b981;
      color: #ffffff;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      text-transform: capitalize;
    }

    .back-button {
      display: inline-flex;
      align-items: center;
      background: #e5e7eb;
      color: #1f2a44;
      padding: 0.75rem 1.5rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      margin-bottom: 2rem;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .back-button:hover {
      background: #d1d5db;
      transform: translateY(-2px);
    }

    .back-button i {
      margin-right: 0.5rem;
    }

    /* Video Grid */
    .videos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .video-card {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .video-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    }

    .video-thumbnail {
      position: relative;
      width: 100%;
      height: 200px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .video-thumbnail::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1;
    }

    .play-button {
      position: relative;
      z-index: 2;
      width: 60px;
      height: 60px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.3s ease, background 0.3s ease;
    }

    .play-button:hover {
      transform: scale(1.1);
      background: #ffffff;
    }

    .play-button i {
      font-size: 1.5rem;
      color: #10b981;
      margin-left: 3px;
    }

    .video-content {
      padding: 1.5rem;
    }

    .video-title {
      font-size: 1.25rem;
      font-weight: 600;
      color: #1f2a44;
      margin-bottom: 0.5rem;
      line-height: 1.4;
    }

    .video-description {
      color: #4a5568;
      font-size: 0.95rem;
      margin-bottom: 1rem;
      line-height: 1.5;
    }

    .video-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      font-size: 0.9rem;
      color: #6b7280;
    }

    .video-duration {
      background: #f3f4f6;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
    }

    .video-level {
      background: #10b981;
      color: #ffffff;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      font-weight: 500;
    }

    .enroll-button {
      width: 100%;
      background: #10b981;
      color: #ffffff;
      padding: 0.75rem;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .enroll-button:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    .enrolled {
      background: #6b7280;
      cursor: not-allowed;
    }

    .enrolled:hover {
      background: #6b7280;
      transform: none;
    }

    /* No Videos Message */
    .no-videos {
      text-align: center;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
      padding: 3rem;
      margin-top: 2rem;
    }

    .no-videos i {
      font-size: 4rem;
      color: #d1d5db;
      margin-bottom: 1rem;
    }

    .no-videos h3 {
      font-size: 1.5rem;
      color: #1f2a44;
      margin-bottom: 1rem;
    }

    .no-videos p {
      color: #6b7280;
      font-size: 1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      body {
        padding-top: 80px;
      }

      nav {
        height: 60px;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: #ffffff;
        padding: 1rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
      }

      .nav-links.active {
        display: flex;
      }

      .nav-links a {
        padding: 0.5rem 0;
        width: 100%;
        text-align: center;
      }

      .hamburger {
        display: flex;
      }

      .container {
        padding: 0 10px;
      }

      .page-header {
        padding: 1.5rem;
      }

      .page-header h1 {
        font-size: 2rem;
      }

      .videos-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .video-content {
        padding: 1rem;
      }
    }

    @media (max-width: 480px) {
      .page-header h1 {
        font-size: 1.8rem;
      }

      .video-thumbnail {
        height: 180px;
      }

      .video-title {
        font-size: 1.1rem;
      }

      .video-meta {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
      }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <!-- Header -->
  <header>
    <nav>
      <div class="logo">
        <i class="fas fa-hands-helping"></i>
        CraftNepal
      </div>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="craft.php">Crafts</a></li>
        <li><a href="#training">Training</a></li>
        <li><a href="courses.php">View Courses</a></li>
        <li><a href="#" id="logout">Logout</a></li>
        <li><a href="register.php">Login|SignUp</a></li>
        <li><a href="#join" class="cta-button">Join Now</a></li>
      </ul>
      <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </nav>
  </header>

  <div class="container">
    <!-- Page Header -->
    <div class="page-header">
      <h1>Online Video Courses</h1>
      <p>Learn traditional Nepali crafts from expert artisans</p>
      <div class="category-badge" id="categoryBadge">General Category</div>
    </div>

    <!-- Back Button -->
    <a href="javascript:history.back()" class="back-button">
      <i class="fas fa-arrow-left"></i>
      Back to Training Options
    </a>

    <!-- Videos Grid -->
    <div class="videos-grid" id="videosGrid">
      <!-- Videos will be loaded here by JavaScript -->
    </div>

    <!-- No Videos Message -->
    <div class="no-videos" id="noVideos" style="display: none;">
      <i class="fas fa-video-slash"></i>
      <h3>No courses available</h3>
      <p>We're working on adding more video courses for this category. Please check back later!</p>
    </div>
  </div>

  <script>
    // Get category from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category') || 'general';
    
    // Update category badge
    const categoryBadge = document.getElementById('categoryBadge');
    const categoryNames = {
      'general': 'General Category',
      'minors': 'Minority Category',
      'female': 'Female Category',
      'disabled': 'Disable Category'
    };
    categoryBadge.textContent = categoryNames[category] || 'General Category';

    // Sample video data
    const videoData = {
      general: [
        {
          id: 1,
          title: "Traditional Pottery Making",
          description: "Learn the ancient art of pottery making with traditional Nepali techniques. Master the wheel and create beautiful ceramic pieces.",
          duration: "45 min",
          level: "Beginner",
          thumbnail: "pottery",
          enrolled: false
        },
        {
          id: 2,
          title: "Wooden Craft Fundamentals",
          description: "Discover the basics of wood carving and traditional Nepali woodworking techniques passed down through generations.",
          duration: "60 min",
          level: "Intermediate",
          thumbnail: "wood",
          enrolled: false
        },
        {
          id: 3,
          title: "Traditional Weaving Patterns",
          description: "Master the intricate patterns of traditional Nepali weaving and create stunning textiles with authentic techniques.",
          duration: "55 min",
          level: "Advanced",
          thumbnail: "weaving",
          enrolled: true
        }
      ],
      minors: [
        {
          id: 4,
          title: "Basic Craft Skills for Youth",
          description: "An introductory course designed specifically for minority youth to learn traditional crafting skills.",
          duration: "30 min",
          level: "Beginner",
          thumbnail: "youth",
          enrolled: false
        },
        {
          id: 5,
          title: "Cultural Heritage Crafts",
          description: "Explore the rich cultural heritage through traditional crafts specific to minority communities.",
          duration: "40 min",
          level: "Beginner",
          thumbnail: "heritage",
          enrolled: false
        }
      ],
      female: [
        {
          id: 6,
          title: "Women's Handicraft Circle",
          description: "Join our supportive community of women artisans learning traditional Nepali handicrafts together.",
          duration: "50 min",
          level: "Beginner",
          thumbnail: "women",
          enrolled: false
        },
        {
          id: 7,
          title: "Jewelry Making Workshop",
          description: "Learn to create beautiful traditional Nepali jewelry with techniques passed down through generations of women.",
          duration: "65 min",
          level: "Intermediate",
          thumbnail: "jewelry",
          enrolled: false
        },
        {
          id: 8,
          title: "Textile Design & Embroidery",
          description: "Master the art of traditional Nepali embroidery and textile design with intricate patterns and techniques.",
          duration: "70 min",
          level: "Advanced",
          thumbnail: "embroidery",
          enrolled: false
        }
      ],
      disabled: [] // No online courses for disabled category as per original logic
    };

    // Hamburger menu functionality
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      navLinks.classList.toggle('active');
    });

    // Close mobile menu when a link is clicked
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
      });
    });

    // Generate thumbnail gradients
    const thumbnailGradients = {
      pottery: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
      wood: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
      weaving: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
      youth: 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
      heritage: 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
      women: 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
      jewelry: 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
      embroidery: 'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)'
    };

    // Load and display videos
    function loadVideos() {
      const videosGrid = document.getElementById('videosGrid');
      const noVideos = document.getElementById('noVideos');
      const videos = videoData[category] || [];

      if (videos.length === 0) {
        videosGrid.style.display = 'none';
        noVideos.style.display = 'block';
        return;
      }

      videosGrid.innerHTML = '';
      videos.forEach((video, index) => {
        const videoCard = document.createElement('div');
        videoCard.className = 'video-card';
        videoCard.style.animationDelay = `${index * 0.1}s`;

        const gradient = thumbnailGradients[video.thumbnail] || thumbnailGradients.pottery;

        videoCard.innerHTML = `
          <div class="video-thumbnail" style="background: ${gradient}">
            <div class="play-button" onclick="playVideo(${video.id})">
              <i class="fas fa-play"></i>
            </div>
          </div>
          <div class="video-content">
            <h3 class="video-title">${video.title}</h3>
            <p class="video-description">${video.description}</p>
            <div class="video-meta">
              <span class="video-duration">
                <i class="fas fa-clock"></i> ${video.duration}
              </span>
              <span class="video-level">${video.level}</span>
            </div>
            <button class="enroll-button ${video.enrolled ? 'enrolled' : ''}" 
                    onclick="toggleEnrollment(${video.id}, this)" 
                    ${video.enrolled ? 'disabled' : ''}>
              ${video.enrolled ? 'Enrolled' : 'Enroll Now'}
            </button>
          </div>
        `;

        videosGrid.appendChild(videoCard);
      });
    }

    // Play video function
    function playVideo(videoId) {
      alert(`Playing video ${videoId}. In a real implementation, this would open a video player.`);
    }

    // Toggle enrollment
    function toggleEnrollment(videoId, button) {
      if (button.classList.contains('enrolled')) {
        return;
      }

      // Find the video in the data
      const videos = videoData[category];
      const video = videos.find(v => v.id === videoId);
      
      if (video) {
        video.enrolled = true;
        button.textContent = 'Enrolled';
        button.classList.add('enrolled');
        button.disabled = true;
        
        // Show success message
        showNotification('Successfully enrolled in the course!', 'success');
      }
    }

    // Show notification
    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#3b82f6'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1001;
        animation: slideInRight 0.3s ease-out;
      `;
      notification.textContent = message;

      document.body.appendChild(notification);

      setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => {
          document.body.removeChild(notification);
        }, 300);
      }, 3000);
    }

    // Add CSS for notification animations
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
      }
      @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
      }
    `;
    document.head.appendChild(style);

    // Initialize the page
    loadVideos();
  </script>
</body>
</html>