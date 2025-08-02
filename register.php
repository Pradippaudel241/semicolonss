<?php
session_start();
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>s
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CraftNepal - Authentication</title>
  <!-- Bootstrap 5.3.0 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6.4.0 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="registercss.css"> 
</head>
<body>
    <header>
        <nav class="container">
            <div class="logo">
                <i class="fas fa-hands-helping"></i>
                CraftNepal
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#crafts">Crafts</a></li>
                <li><a href="#training">Training</a></li>
                <li><a href="register.php">Login|SignUp</a></li>
                <li><a href="#register" class="cta-button">Join Now</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>
    <div class="auth-container">
        <!-- Brand Header -->
        <div class="brand-header">
            <div class="brand-logo">
                <i class="fas fa-hands-helping"></i>
            </div>
            <h1 class="brand-title">CraftNepal</h1>
            <p class="brand-subtitle">Empowering Artisans • Preserving Heritage</p>
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step active" id="step-1"></div>
            <div class="step" id="step-2"></div>
            <div class="step" id="step-3"></div>
        </div>

        <div class="form-container">
            <!-- Error/Success Message Placeholder -->
            <div id="form-message" class="alert d-none" role="alert"></div>

            <!-- Login Form -->
            <div id="login-section" class="form-section active">
                <div class="section-header">
                    <h2 class="section-title">Welcome Back</h2>
                    <p class="section-subtitle">Continue your artisan journey</p>
                </div>
                
                <form id="loginForm" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="loginEmail" name="loginEmail" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="loginPassword" name="loginPassword" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>

                <div class="toggle-links">
                    <p>New to CraftNepal? <a href="#" id="show-registration-choice">Create an account</a></p>
                </div>
            </div>

            <!-- Registration Choice -->
            <div id="registration-choice" class="form-section">
                <div class="section-header">
                    <h2 class="section-title">Join CraftNepal</h2>
                    <p class="section-subtitle">Choose your registration type</p>
                </div>

                <div class="special-registration-notice">
                    <h4><i class="fas fa-heart"></i> Free Training Available</h4>
                    <p>Special priority registration for minorities and people with disabilities</p>
                </div>

                <button type="button" class="btn-secondary" id="show-special-registration">
                    <i class="fas fa-accessibility"></i> Priority Registration
                    <small style="display: block; font-size: 0.8rem; opacity: 0.9;">For minorities & people with disabilities</small>
                </button>

                <button type="button" class="btn-outline" id="show-general-registration">
                    <i class="fas fa-user-plus"></i> General Registration
                </button>

                <div class="toggle-links">
                    <p>Already have an account? <a href="#" id="back-to-login">Sign in</a></p>
                </div>
            </div>

            <!-- General Registration -->
            <div id="general-registration" class="form-section">
                <div class="section-header">
                    <h2 class="section-title">General Registration</h2>
                    <p class="section-subtitle">Join our artisan community</p>
                </div>

                <form id="generalRegForm" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group has-label">
                        <label for="genFullName">Full Name *</label>
                        <i class="fas fa-user"></i>
                        <input type="text" id="genFullName" name="genFullName" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="genEmail">Email Address *</label>
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="genEmail" name="genEmail" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="genPhone">Phone Number *</label>
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="genPhone" name="genPhone" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="genPassword">Password *</label>
                        <i class="fas fa-lock"></i>
                        <input type="password" id="genPassword" name="genPassword" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="genLocation">District/Location *</label>
                        <i class="fas fa-map-marker-alt"></i>
                        <select id="genLocation" name="genLocation" required>
                            <option value="">Select your district</option>
                            <option value="kathmandu">Kathmandu</option>
                            <option value="lalitpur">Lalitpur</option>
                            <option value="bhaktapur">Bhaktapur</option>
                            <option value="chitwan">Chitwan</option>
                            <option value="pokhara">Pokhara</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group has-label">
                        <label for="genInterest">Craft Interest</label>
                        <i class="fas fa-palette"></i>
                        <select id="genInterest" name="genInterest">
                            <option value="">Select your interest</option>
                            <option value="dhaka-weaving">Dhaka Weaving</option>
                            <option value="lokta-paper">Lokta Paper Making</option>
                            <option value="bamboo-crafts">Bamboo Crafts</option>
                            <option value="pottery">Traditional Pottery</option>
                            <option value="woodcarving">Wood Carving</option>
                            <option value="metalwork">Traditional Metalwork</option>
                        </select>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="genTerms" name="genTerms" required>
                        <label for="genTerms">I agree to the Terms of Service and Privacy Policy</label>
                    </div>

                    <button type="submit" class="btn-primary">Create Account</button>
                </form>

                <div class="toggle-links">
                    <p><a href="#" id="back-to-choice-from-general">← Back to registration options</a></p>
                </div>
            </div>

            <!-- Special Registration -->
            <div id="special-registration" class="form-section">
                <div class="section-header">
                    <h2 class="section-title">Priority Registration</h2>
                    <p class="section-subtitle">Free training for minorities & people with disabilities</p>
                </div>

                <div class="verification-requirements">
                    <h5><i class="fas fa-info-circle"></i> Verification Required</h5>
                    <ul>
                        <li>Government ID or citizenship certificate</li>
                        <li>Disability certificate (if applicable)</li>
                        <li>Minority status documentation (if applicable)</li>
                        <li>Contact information for verification</li>
                    </ul>
                </div>

                <form id="specialRegForm" method="POST" enctype="multipart/form-data" action="process_priority_registration.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group has-label">
                        <label for="specFullName">Full Name *</label>
                        <i class="fas fa-user"></i>
                        <input type="text" id="specFullName" name="specFullName" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="specEmail">Email Address *</label>
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="specEmail" name="specEmail" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="specPhone">Phone Number *</label>
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="specPhone" name="specPhone" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="specPassword">Password *</label>
                        <i class="fas fa-lock"></i>
                        <input type="password" id="specPassword" name="specPassword" required>
                    </div>

                    <div class="form-group has-label">
                        <label for="specLocation">District/Location *</label>
                        <i class="fas fa-map-marker-alt"></i>
                        <select id="specLocation" name="specLocation" required>
                            <option value="">Select your district</option>
                            <option value="kathmandu">Kathmandu</option>
                            <option value="lalitpur">Lalitpur</option>
                            <option value="bhaktapur">Bhaktapur</option>
                            <option value="chitwan">Chitwan</option>
                            <option value="pokhara">Pokhara</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group has-label">
                        <label for="specCategory">Category *</label>
                        <i class="fas fa-users"></i>
                        <select id="specCategory" name="specCategory" required>
                            <option value="">Select category</option>
                            <option value="disability-physical">Physical Disability</option>
                            <option value="disability-visual">Visual Impairment</option>
                            <option value="disability-hearing">Hearing Impairment</option>
                            <option value="disability-intellectual">Intellectual Disability</option>
                            <option value="minority-dalit">Dalit Community</option>
                            <option value="minority-janajati">Janajati Community</option>
                            <option value="minority-madhesi">Madhesi Community</option>
                            <option value="minority-muslim">Muslim Community</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group has-label">
                        <label for="specCraft">Preferred Craft Training *</label>
                        <i class="fas fa-hands"></i>
                        <select id="specCraft" name="specCraft" required>
                            <option value="">Select training program</option>
                            <option value="dhaka-weaving">Dhaka Weaving (12 masters left)</option>
                            <option value="lokta-paper">Lokta Paper Making</option>
                            <option value="bamboo-crafts">Bamboo Crafts</option>
                            <option value="pottery">Traditional Pottery</option>
                            <option value="basic-skills">Basic Crafting Skills</option>
                        </select>
                    </div>

                    <div class="form-group has-label">
                        <label for="specGovernmentId">Government ID or Citizenship Certificate *</label>
                        <i class="fas fa-id-card"></i>
                        <input type="file" id="specGovernmentId" name="specGovernmentId" accept=".pdf,.jpg,.png" required>
                        <small class="form-text text-muted">Upload a PDF, JPG, or PNG file (max 5MB)</small>
                    </div>

                    <div class="form-group has-label">
                        <label for="specDisabilityCert">Disability Certificate (if applicable)</label>
                        <i class="fas fa-file-medical"></i>
                        <input type="file" id="specDisabilityCert" name="specDisabilityCert" accept=".pdf,.jpg,.png">
                        <small class="form-text text-muted">Upload a PDF, JPG, or PNG file (max 5MB)</small>
                    </div>

                    <div class="form-group has-label">
                        <label for="specMinorityDoc">Minority Status Documentation (if applicable)</label>
                        <i class="fas fa-file-alt"></i>
                        <input type="file" id="specMinorityDoc" name="specMinorityDoc" accept=".pdf,.jpg,.png">
                        <small class="form-text text-muted">Upload a PDF, JPG, or PNG file (max 5MB)</small>
                    </div>

                    <div class="form-group has-label">
                        <label for="specReason">Why do you want to join? *</label>
                        <i class="fas fa-comment"></i>
                        <textarea id="specReason" name="specReason" rows="3" placeholder="Tell us about your interest in traditional crafts and how this training will help you..." required></textarea>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="specVerification" name="specVerification" required>
                        <label for="specVerification">I understand that my application will be verified and I will be contacted within 48 hours for document verification</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="specTerms" name="specTerms" required>
                        <label for="specTerms">I agree to the Terms of Service and Privacy Policy</label>
                    </div>

                    <button type="submit" class="btn-secondary">Submit Priority Application</button>
                </form>

                <div class="toggle-links">
                    <p><a href="#" id="back-to-choice-from-special">← Back to registration options</a></p>
                </div>
            </div>
        </div>
    </div>
    <script src="registerjs.js"></script>
</body>
</html>