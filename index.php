<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userType = $_SESSION['user_type'] ?? '';
$full_name = $_SESSION['full_name'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CraftNepal - Empowering Artisans, Preserving Heritage</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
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
                <li><a href="#about">About Us</a></li>
                <li><a href="craft.php">Crafts</a></li>
                <li><a href="#training">Training</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><a href="courses.php">View Courses</a></li>
                    <li><a href="#" id="logout">Logout</a></li>
                    <li class="welcome-message">
                      <b>  Welcome back<?php echo htmlspecialchars($full_name); ?>!</b>
                    </li>
                <?php else: ?>
                    <li><a href="register.php">Login|SignUp</a></li>
                <?php endif; ?>
                <li><a href="trainingoptions.php" class="cta-button" style="color: white;">Join Now</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>
    

    

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <?php if ($isLoggedIn): ?>
                        
                    <?php endif; ?>
                    <div class="subtitle">Uniting for Change,</div>
                    <h1>Building a Brighter Future</h1>
                    <p>Join us in creating lasting impact through collaboration, compassion, and action as we preserve Nepal's heritage while empowering artisans.</p>
                    
                  

                    <div class="hero-buttons">
                        <a href="#training" class="btn-primary">What we do</a>
                        <a href="trainingoptions.php" class="btn-secondary">Apply For Training</a>
                       
                    </div>
                </div>

                <div class="hero-slider">
                    <div class="slider-container">
                        <!-- Slide 1 -->
                        <div class="slide active" style="background-image: url('images/thanka.jpg'), linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                            <div class="slide-overlay"></div>
                            <div class="slide-content">
                                <div class="slide-badge">Success Story</div>
                                <div class="slide-title">Maya's Dhaka Weaving Journey</div>
                                <div class="slide-description">From unemployment to earning 35,000 NPR monthly, Maya now preserves her family's 200-year-old tradition while training others.</div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="slide" style="background-image: url('images/bamboo.webp'), linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <div class="slide-overlay"></div>
                            <div class="slide-content">
                                <div class="slide-badge">Community Impact</div>
                                <div class="slide-title">Bamboo Crafts Revolution</div>
                                <div class="slide-description">200+ artisans in Chitwan now create sustainable bamboo products for global eco-conscious markets.</div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="slide" style="background-image: url('images/lokta.webp'), linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                            <div class="slide-overlay"></div>
                            <div class="slide-content">
                                <div class="slide-badge">Heritage Saved</div>
                                <div class="slide-title">Lokta Paper Revival</div>
                                <div class="slide-description">Ancient paper-making techniques from Dolakha now reach 25 countries, providing sustainable income for 47 artisans.</div>
                            </div>
                        </div>

                        <!-- Slide 4 -->
                        <div class="slide" style="background-image: url('images/dhaka.jpg'), linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                            <div class="slide-overlay"></div>
                            <div class="slide-content">
                                <div class="slide-badge">Urgent Action</div>
                                <div class="slide-title">Save Dhaka Weaving</div>
                                <div class="slide-description">Only 12 master weavers remain. Help us preserve this UNESCO-considered heritage craft before it's lost forever.</div>
                            </div>
                        </div>
                    </div>

              

                    <!-- Slider Navigation -->
                    <div class="slider-nav">
                        <div class="nav-dot active" data-slide="0"></div>
                        <div class="nav-dot" data-slide="1"></div>
                        <div class="nav-dot" data-slide="2"></div>
                        <div class="nav-dot" data-slide="3"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    

    <!-- Mission Section -->
    <section class="mission" id="about">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Together For Change: Our Mission</h2>
                <p class="section-subtitle">Bridging tradition with opportunity to create sustainable futures for Nepali artisans</p>
            </div>

            <div class="mission-grid">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Free Training</h3>
                    <p>Providing comprehensive craft training with special focus on minorities and disabled individuals. No barriers, just opportunities.</p>
                </div>

                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Global Market Access</h3>
                    <p>Connecting local artisans directly to international buyers, eliminating middlemen and ensuring fair compensation.</p>
                </div>

                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Cultural Preservation</h3>
                    <p>Saving endangered traditional crafts for future generations while creating sustainable income opportunities.</p>
                </div>
            </div>
        </div>
    </section>


<!-- products for sale -->

    <section class="shop" id="shop">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop Our Artisanal Products</h2>
            <p class="section-subtitle">Support minority female artisans and preserve Nepal's heritage with every purchase</p>
        </div>

        <div class="shop-grid">
            <div class="product-card">
                <div class="product-image">
                    <img src="handicraft/1.jpg" alt="Handwoven Dhaka Scarf" class="product-img">
                    <div class="product-status">Crafted by Maya Tamang</div>
                </div>
                <div class="product-content">
                    <h3>Dhaka Scarf</h3>
                    <p class="product-price">NPR 2,500</p>
<br>
                    <a href="product.php?id=dhaka-scarf" class="btn-secondary">Buy Now</a>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="handicraft/2.webp" alt="Lokta Paper Notebook" class="product-img">
                    <div class="product-status">Crafted by Saraswati Gurung</div>
                </div>
                <div class="product-content">
                    <h3>Lokta Paper Notebook</h3>
                    <p class="product-price">NPR 1,200</p><br>
                    <a href="product.php?id=lokta-notebook" class="btn-secondary">Buy Now</a>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="handicraft/3.webp" alt="Bamboo Woven Basket" class="product-img">
                    <div class="product-status">Crafted by Laxmi Thapa</div>
                </div>
                <div class="product-content">
                    <h3>Bamboo Woven</h3>
                    <p class="product-price">NPR 1,800</p><br>
                    <a href="product.php?id=bamboo-basket" class="btn-secondary">Buy Now</a>
                </div>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <img src="handicraft/4.webp" alt="Mini Thangka Painting" class="product-img">
                    <div class="product-status">Crafted by Tenzin Dolma</div>
                </div>
                <div class="product-content">
                    <h3>Mini Thangka Painting</h3>
                    <p class="product-price">NPR 4,000</p><br>
                     <a href="product.php?id=thangka-painting" class="btn-secondary">Buy Now</a>
                </div>
            </div>
        </div>

        <div class="shop-cta">
            <a href="shop.php" class="btn-secondary">Explore All Products</a>
        </div>
    </div>
</section>

<script>
    // Add hover effects for product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.querySelector('.product-image').style.transform = 'scale(1.05)';
            card.querySelector('.btn-primary').style.backgroundColor = '#f59e0b';
        });
        card.addEventListener('mouseleave', () => {
            card.querySelector('.product-image').style.transform = 'scale(1)';
            card.querySelector('.btn-primary').style.backgroundColor = '#fbbf24';
        });
    });
</script>

<!-- Heritage Crafts -->
    <section class="crafts" id="crafts">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Heritage Crafts In Crisis</h2>
                <p class="section-subtitle">Time-sensitive preservation of Nepal's traditional crafting heritage</p>
            </div>

            <div class="crafts-grid">
                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-critical">Critical</div>
                        <img src="images/a.jpeg" alt="Tharu Basketry" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Tharu Basketry</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Terai, Southern Nepal</p>
                        <div class="craft-masters">
                            <span class="masters-count">Only 10 masters left</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>

                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-critical">Critical</div>
                        <img src="images/b.jpeg" alt="Traditional Woodcarving" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Traditional Woodcarving</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Bhaktapur, Kathmandu Valley</p>
                        <div class="craft-masters">
                            <span class="masters-count">Only 15 masters left</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>

                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-endangered">Endangered</div>
                        <img src="images/lokta.webp" alt="Lokta Paper Making" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Lokta Paper Making</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Dolakha, Central Nepal</p>
                        <div class="craft-masters">
                            <span class="masters-count">47 active artisans</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>

                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-critical">Critical</div>
                        <img src="images/d.jpeg" alt="Pauwa (Paubha) Painting" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Pauwa (Paubha) Painting</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Kathmandu Valley</p>
                        <div class="craft-masters">
                            <span class="masters-count">Only 12 masters left</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>

                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-critical">Critical</div>
                        <img src="images/e.jpeg" alt="Yak Hide Crafting" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Yak Hide Crafting</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Himalayan Region, Nepal</p>
                        <div class="craft-masters">
                            <span class="masters-count">Only 8 masters left</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>

                <div class="craft-card">
                    <div class="craft-image">
                        <div class="craft-status status-critical">Critical</div>
                        <img src="images/f.jpeg" alt="Shamanic Craft Objects" class="craft-img">
                    </div>
                    <div class="craft-content">
                        <h3>Shamanic Craft Objects</h3>
                        <p class="craft-location"><i class="fas fa-map-marker-alt"></i> Eastern Nepal</p>
                        <div class="craft-masters">
                            <span class="masters-count">Only 9 masters left</span>
                            <a href="#" class="learn-more">Learn More →</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <p>✨ Every course you join helps revive a piece of Nepal’s identity.</p>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section class="impact" id="impact">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Real Stories, Real Impact</h2>
                <p class="section-subtitle">Transforming lives through traditional crafts and modern opportunities</p>
            </div>

            <div class="impact-content">
                <div class="impact-story">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="impact-quote">"Before CraftNepal, I was struggling to find work. Now, my Dhaka weaving skills support my entire family, and I'm teaching others to preserve our heritage."</p>
                    <div class="quote-author">Maya Tamang</div>
                    <div class="quote-title">Master Weaver & Trainer</div>
                </div>

                <div class="impact-metrics">
                    <div class="metric">
                        <div class="metric-number">50%</div>
                        <div class="metric-label">Priority Category</div>
                    </div>
                    <div class="metric">
                        <div class="metric-number">20%</div>
                        <div class="metric-label">Disable Priority</div>
                    </div>
                    <div class="metric">
                        <div class="metric-number">20%</div>
                        <div class="metric-label">Minority Priority</div>
                    </div>
                    <div class="metric">
                        <div class="metric-number">10%</div>
                        <div class="metric-label">Female Priority</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Training Program -->
    <section class="training" id="training">
        <div class="container">
            <div class="training-content">
                <h2>Free Training Program</h2>
                <p>Comprehensive skill development with guaranteed market access for quality products</p>

                <div class="training-features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-universal-access"></i>
                        </div>
                        <h3>Inclusive Access</h3>
                        <p>Priority training for minorities and disabled individuals</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3>Hybrid Learning</h3>
                        <p>Online modules combined with hands-on workshops</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Guaranteed Sales</h3>
                        <p>We purchase quality products at fair prices</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Add this modal structure right after the </header> tag in your index.php -->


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
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#crafts">Our Crafts</a></li>
                        <li><a href="#training">Training Program</a></li>
                        <li><a href="#impact">Impact Stories</a></li>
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

        // Photo Slider Functionality
        class HeroSlider {
            constructor() {
                this.slides = document.querySelectorAll('.slide');
                this.navDots = document.querySelectorAll('.nav-dot');
                this.currentSlide = 0;
                this.slideInterval = null;
                
                this.init();
            }

            init() {
                this.navDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => this.goToSlide(index));
                });

                this.startAutoPlay();

                const slider = document.querySelector('.hero-slider');
                slider.addEventListener('mouseenter', () => this.stopAutoPlay());
                slider.addEventListener('mouseleave', () => this.startAutoPlay());
            }

            goToSlide(slideIndex) {
                this.slides[this.currentSlide].classList.remove('active');
                this.navDots[this.currentSlide].classList.remove('active');
                this.currentSlide = slideIndex;
                this.slides[this.currentSlide].classList.add('active');
                this.navDots[this.currentSlide].classList.add('active');
            }

            nextSlide() {
                const nextIndex = (this.currentSlide + 1) % this.slides.length;
                this.goToSlide(nextIndex);
            }

            startAutoPlay() {
                this.slideInterval = setInterval(() => this.nextSlide(), 4000);
            }

            stopAutoPlay() {
                if (this.slideInterval) {
                    clearInterval(this.slideInterval);
                }
            }
        }

        // Animated counters
        const animateCounters = () => {
            const counters = document.querySelectorAll('.stat-number, .metric-number, .counter-number');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = parseInt(counter.textContent.replace(/[^0-9]/g, ''));
                        const increment = target / 50;
                        let current = 0;
                        
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= target) {
                                current = target;
                                clearInterval(timer);
                            }
                            
                            const suffix = counter.textContent.replace(/[0-9]/g, '');
                            counter.textContent = Math.floor(current) + suffix;
                        }, 50);
                        
                        observer.unobserve(counter);
                    }
                });
            });
            
            counters.forEach(counter => observer.observe(counter));
        };

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new HeroSlider();
            animateCounters();
        });

        // Add scroll effect to header
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.backgroundColor = 'white';
                header.style.backdropFilter = 'none';
            }
        });

        const applyBtn = document.getElementById('applyTrainingBtn');
const modal = document.getElementById('trainingModal');
const closeBtn = document.getElementById('closeModal');
const categoryCards = document.querySelectorAll('.category-card');
const descriptions = document.querySelectorAll('.category-description');
const continueBtn = document.getElementById('continueBtn');
const selectedCategorySpan = document.getElementById('selectedCategory');
let selectedCategory = null;

// Open Modal
applyBtn.addEventListener('click', (e) => {
    e.preventDefault();
    modal.style.display = 'flex';
    modal.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
});

// Close Modal
closeBtn.addEventListener('click', () => {
    modal.classList.remove('active');
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling
        resetModal();
    }, 300); // Match animation duration
});

// Close Modal on Overlay Click
modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            resetModal();
        }, 300);
    }
});

// Category Card Click
categoryCards.forEach(card => {
    card.addEventListener('click', () => {
        // Remove active class from all cards
        categoryCards.forEach(c => c.classList.remove('active'));
        // Hide all descriptions
        descriptions.forEach(desc => desc.classList.remove('active'));
        
        // Activate selected card and description
        card.classList.add('active');
        selectedCategory = card.getAttribute('data-category');
        const desc = document.getElementById(`${selectedCategory}Desc`);
        desc.classList.add('active');

        // Update and enable continue button
        selectedCategorySpan.textContent = selectedCategory.charAt(0).toUpperCase() + selectedCategory.slice(1);
        continueBtn.classList.add('active');
        continueBtn.removeAttribute('disabled');
        continueBtn.setAttribute('href', `trainingoptions.php?category=${selectedCategory}`);
    });
});

// Reset Modal State
function resetModal() {
    categoryCards.forEach(card => card.classList.remove('active'));
    descriptions.forEach(desc => desc.classList.remove('active'));
    continueBtn.classList.remove('active');
    continueBtn.setAttribute('disabled', 'true');
    selectedCategorySpan.textContent = '';
    selectedCategory = null;
}
    </script>
</body>
</html>