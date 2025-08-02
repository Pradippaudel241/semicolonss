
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
                // Set up navigation dots
                this.navDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => this.goToSlide(index));
                });

                // Start auto-play
                this.startAutoPlay();

                // Pause on hover
                const slider = document.querySelector('.hero-slider');
                slider.addEventListener('mouseenter', () => this.stopAutoPlay());
                slider.addEventListener('mouseleave', () => this.startAutoPlay());
            }

            goToSlide(slideIndex) {
                // Remove active class from current slide and nav dot
                this.slides[this.currentSlide].classList.remove('active');
                this.navDots[this.currentSlide].classList.remove('active');

                // Update current slide
                this.currentSlide = slideIndex;

                // Add active class to new slide and nav dot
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
  