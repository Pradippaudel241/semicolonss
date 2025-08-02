document.addEventListener('DOMContentLoaded', () => {
    // Initialize elements
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    const loginSection = document.getElementById('login-section');
    const registrationChoice = document.getElementById('registration-choice');
    const generalRegistration = document.getElementById('general-registration');
    const specialRegistration = document.getElementById('special-registration');
    const showRegChoice = document.getElementById('show-registration-choice');
    const showSpecialReg = document.getElementById('show-special-registration');
    const showGeneralReg = document.getElementById('show-general-registration');
    const backToLogin = document.getElementById('back-to-login');
    const backToChoiceFromGeneral = document.getElementById('back-to-choice-from-general');
    const backToChoiceFromSpecial = document.getElementById('back-to-choice-from-special');
    const steps = {
        step1: document.getElementById('step-1'),
        step2: document.getElementById('step-2'),
        step3: document.getElementById('step-3')
    };
    const loginForm = document.getElementById('loginForm');
    const generalRegForm = document.getElementById('generalRegForm');
    const specialRegForm = document.getElementById('specialRegForm');
    const formMessage = document.getElementById('form-message');

    // Get CSRF token from hidden input
    const csrfToken = document.querySelector('input[name="csrf_token"]').value;

    // Mobile menu toggle
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

    // Navigation event listeners
    if (showRegChoice) {
        showRegChoice.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('registration-choice');
            updateProgress(2);
        });
    }
    if (showSpecialReg) {
        showSpecialReg.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('special-registration');
            updateProgress(3);
        });
    }
    if (showGeneralReg) {
        showGeneralReg.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('general-registration');
            updateProgress(3);
        });
    }
    if (backToLogin) {
        backToLogin.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('login-section');
            updateProgress(1);
        });
    }
    if (backToChoiceFromGeneral) {
        backToChoiceFromGeneral.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('registration-choice');
            updateProgress(2);
        });
    }
    if (backToChoiceFromSpecial) {
        backToChoiceFromSpecial.addEventListener('click', (e) => {
            e.preventDefault();
            showSection('registration-choice');
            updateProgress(2);
        });
    }

    // Form submissions
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    if (generalRegForm) {
        generalRegForm.addEventListener('submit', handleGeneralRegistration);
    }
    if (specialRegForm) {
        specialRegForm.addEventListener('submit', handleSpecialRegistration);
    }

    // Real-time validation
    setupRealTimeValidation();

    // Functions
    function showSection(sectionId) {
        const sections = document.querySelectorAll('.form-section');
        sections.forEach(section => section.classList.remove('active'));
        const targetSection = document.getElementById(sectionId);
        if (targetSection) targetSection.classList.add('active');
    }

    function updateProgress(step) {
        Object.values(steps).forEach(stepEl => {
            if (stepEl) stepEl.classList.remove('active');
        });
        const currentStep = steps[`step${step}`];
        if (currentStep) currentStep.classList.add('active');
    }

    function handleLogin(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;

        if (!email || !password) {
            showMessage('Please fill in all fields', 'danger');
            return;
        }

        const submitBtn = e.target.querySelector('button[type="submit"]');
        setButtonLoading(submitBtn, true);

        const formData = new FormData();
        formData.append('loginEmail', email);
        formData.append('loginPassword', password);
        formData.append('csrf_token', csrfToken);

        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showMessage(data.message, data.status === 'success' ? 'success' : 'danger');
            if (data.status === 'success') {
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1500);
            }
        })
        .catch(error => {
            console.error('Login error:', error);
            showMessage('Login failed. Please try again.', 'danger');
        })
        .finally(() => {
            setButtonLoading(submitBtn, false);
        });
    }

    function handleGeneralRegistration(e) {
        e.preventDefault();
        if (!validateGeneralForm()) return;

        const formData = new FormData(generalRegForm);
        const submitBtn = e.target.querySelector('button[type="submit"]');
        setButtonLoading(submitBtn, true);

        fetch('general_registration.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showMessage(data.message, data.status === 'success' ? 'success' : 'danger');
            if (data.status === 'success') {
                setTimeout(() => {
                    showSection('login-section');
                    updateProgress(1);
                }, 2000);
            }
        })
        .catch(error => {
            console.error('General registration error:', error);
            showMessage('Registration failed. Please try again.', 'danger');
        })
        .finally(() => {
            setButtonLoading(submitBtn, false);
        });
    }

    function handleSpecialRegistration(e) {
        e.preventDefault();
        if (!validateSpecialForm()) return;

        const formData = new FormData(specialRegForm);
        const submitBtn = e.target.querySelector('button[type="submit"]');
        setButtonLoading(submitBtn, true);

        fetch('priority_registration.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showMessage(data.message, data.status === 'success' ? 'success' : 'danger');
            if (data.status === 'success') {
                setTimeout(() => {
                    showSection('login-section');
                    updateProgress(1);
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Priority registration error:', error);
            showMessage('Registration failed. Please try again.', 'danger');
        })
        .finally(() => {
            setButtonLoading(submitBtn, false);
        });
    }

    function validateGeneralForm() {
        const fullName = document.getElementById('genFullName').value.trim();
        const email = document.getElementById('genEmail').value.trim();
        const phone = document.getElementById('genPhone').value.trim();
        const password = document.getElementById('genPassword').value;
        const district = document.getElementById('genLocation').value;
        const terms = document.getElementById('genTerms').checked;

        if (fullName.length < 2) {
            showMessage('Full name must be at least 2 characters long', 'danger');
            return false;
        }
        if (!isValidEmail(email)) {
            showMessage('Please enter a valid email address', 'danger');
            return false;
        }
        if (!isValidPhone(phone)) {
            showMessage('Please enter a valid phone number', 'danger');
            return false;
        }
        if (!isStrongPassword(password)) {
            showMessage('Password must be at least 8 characters with uppercase, lowercase, number, and special character', 'danger');
            return false;
        }
        if (!district) {
            showMessage('Please select your district', 'danger');
            return false;
        }
        if (!terms) {
            showMessage('You must accept the terms and conditions', 'danger');
            return false;
        }
        return true;
    }

    function validateSpecialForm() {
        const reason = document.getElementById('specReason').value.trim();
        const verification = document.getElementById('specVerification').checked;
        const govId = document.getElementById('specGovernmentId');

        if (!validateGeneralForm()) return false;

        if (reason.length < 20) {
            showMessage('Please provide a detailed reason (minimum 20 characters)', 'danger');
            return false;
        }
        if (!verification) {
            showMessage('You must accept the verification process', 'danger');
            return false;
        }
        if (!govId.files.length) {
            showMessage('Please upload a government ID', 'danger');
            return false;
        }
        return true;
    }

    function setupRealTimeValidation() {
        const emailInputs = document.querySelectorAll('input[type="email"]');
        emailInputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && !isValidEmail(this.value)) {
                    this.style.borderColor = '#dc3545';
                    showFieldError(this, 'Invalid email format');
                } else {
                    this.style.borderColor = '';
                    clearFieldError(this);
                }
            });
        });

        const passwordInputs = document.querySelectorAll('input[type="password"]');
        passwordInputs.forEach(input => {
            input.addEventListener('input', function() {
                const strength = getPasswordStrength(this.value);
                showPasswordStrength(this, strength);
            });
        });

        const phoneInputs = document.querySelectorAll('input[type="tel"]');
        phoneInputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && !isValidPhone(this.value)) {
                    this.style.borderColor = '#dc3545';
                    showFieldError(this, 'Invalid phone number format');
                } else {
                    this.style.borderColor = '';
                    clearFieldError(this);
                }
            });
        });

        const fileInputs = [document.getElementById('specGovernmentId'), document.getElementById('specDisabilityCert'), document.getElementById('specMinorityDoc')];
        fileInputs.forEach(input => {
            if (input) {
                input.addEventListener('change', function() {
                    if (this.files.length) {
                        const file = this.files[0];
                        if (!['application/pdf', 'image/jpeg', 'image/png'].includes(file.type) || file.size > 5 * 1024 * 1024) {
                            this.style.borderColor = '#dc3545';
                            showFieldError(this, 'Please upload a valid PDF, JPG, or PNG file under 5MB');
                        } else {
                            this.style.borderColor = '';
                            clearFieldError(this);
                        }
                    }
                });
            }
        });
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        const phoneRegex = /^(\+977|0)?[0-9]{10}$/;
        return phoneRegex.test(phone.replace(/\s/g, ''));
    }

    function isStrongPassword(password) {
        const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        return strongRegex.test(password);
    }

    function getPasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[@$!%*?&]/.test(password)) score++;
        return score;
    }

    function showPasswordStrength(input, strength) {
        let indicator = input.parentElement.querySelector('.password-strength');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.className = 'password-strength';
            input.parentElement.appendChild(indicator);
        }
        const strengthTexts = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
        const strengthColors = ['#dc3545', '#fd7e14', '#ffc107', '#28a745', '#198754'];
        if (input.value) {
            indicator.textContent = `Password Strength: ${strengthTexts[strength - 1] || 'Very Weak'}`;
            indicator.style.color = strengthColors[strength - 1] || '#dc3545';
            indicator.style.fontSize = '0.8rem';
            indicator.style.marginTop = '5px';
        } else {
            indicator.textContent = '';
        }
    }

    function showMessage(message, type) {
        if (formMessage) {
            formMessage.textContent = message;
            formMessage.classList.remove('d-none', 'alert-success', 'alert-danger');
            formMessage.classList.add(`alert-${type}`);
            setTimeout(() => {
                formMessage.classList.add('d-none');
            }, 5000);
        }
    }

    function showFieldError(input, message) {
        let error = input.parentElement.querySelector('.error-message');
        if (!error) {
            error = document.createElement('div');
            error.className = 'error-message';
            input.parentElement.appendChild(error);
        }
        error.textContent = message;
        error.style.color = '#dc3545';
        error.style.fontSize = '0.8rem';
        error.style.marginTop = '5px';
    }

    function clearFieldError(input) {
        const error = input.parentElement.querySelector('.error-message');
        if (error) error.remove();
    }

    function setButtonLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        } else {
            button.disabled = false;
            button.innerHTML = button.classList.contains('btn-primary') ? 
                '<i class="fas fa-sign-in-alt"></i> Sign In' : 
                button.classList.contains('btn-secondary') ? 
                'Submit Priority Application' : 'Create Account';
        }
    }
});