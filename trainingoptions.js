
        // Hamburger Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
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

        // Course Request Function
        function requestCourse(courseId, courseName, requestType) {
            const formData = new FormData();
            formData.append('request_course', '1');
            formData.append('course_id', courseId);
            formData.append('course_name', courseName);
            formData.append('request_type', requestType);

            fetch('trainingoptions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const successAlert = document.getElementById('successAlert');
                const errorAlert = document.getElementById('errorAlert');
                
                if (data.status === 'success') {
                    successAlert.textContent = data.message;
                    successAlert.style.display = 'block';
                    errorAlert.style.display = 'none';
                    
                    // Scroll to top to show alert
                    window.scrollTo({top: 0, behavior: 'smooth'});
                    
                    // Hide alert after 5 seconds
                    setTimeout(() => {
                        successAlert.style.display = 'none';
                    }, 5000);
                } else {
                    errorAlert.textContent = data.message;
                    errorAlert.style.display = 'block';
                    successAlert.style.display = 'none';
                    
                    // Scroll to top to show alert
                    window.scrollTo({top: 0, behavior: 'smooth'});
                    
                    // Hide alert after 5 seconds
                    setTimeout(() => {
                        errorAlert.style.display = 'none';
                    }, 5000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorAlert = document.getElementById('errorAlert');
                errorAlert.textContent = 'An error occurred. Please try again.';
                errorAlert.style.display = 'block';
                window.scrollTo({top: 0, behavior: 'smooth'});
            });
        }

        // Add animation to course cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.course-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                    }
                });
            });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
 