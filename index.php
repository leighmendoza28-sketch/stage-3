<?php
session_start();
$isLoggedIn = isset($_SESSION['user']) && is_array($_SESSION['user']);
$displayName = $isLoggedIn
    ? trim(($_SESSION['user']['firstname'] ?? '') . ' ' . ($_SESSION['user']['lastname'] ?? ''))
    : '';
$userRole = $isLoggedIn ? ($_SESSION['user']['role'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECHOGUIDE - Stage 1 Sample</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-brand-group">
                <a href="#home" class="nav-logo">
                    <img src="otter.jpg" alt="ECHOGUIDE Logo" class="logo-img">
                    <span class="logo-text">ECHO<span class="logo-accent">GUIDE</span></span>
                </a>
                <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to light theme" title="Switch to light theme">
                    <i class="fas fa-moon" aria-hidden="true"></i>
                </button>
            </div>

            <ul class="nav-menu" id="nav-menu">
                <li class="nav-item">
                    <a href="#home" class="nav-link active">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#features" class="nav-link">Features</a>
                </li>
                <li class="nav-item">
                    <a href="#about" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <a href="#services" class="nav-link">Services</a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">Contact</a>
                </li>
            </ul>

            <div class="nav-actions">
                <?php if ($isLoggedIn): ?>
                    <span class="btn-nav btn-outline nav-user" title="Logged in user">
                        <?php echo htmlspecialchars($displayName !== '' ? $displayName : 'Account'); ?>
                        (<?php echo htmlspecialchars(ucfirst($userRole)); ?>)
                    </span>
                    <a class="btn-nav btn-primary" href="logout.php">Log Out</a>
                <?php else: ?>
                    <a class="btn-nav btn-outline" href="login.php">Log In</a>
                    <a class="btn-nav btn-primary" href="login.php?tab=signup">Get Started</a>
                <?php endif; ?>
            </div>

            <div class="hamburger" id="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-bg-effects">
            <div class="gradient-orb orb-1"></div>
            <div class="gradient-orb orb-2"></div>
            <div class="gradient-orb orb-3"></div>
            <div class="grid-overlay"></div>
        </div>
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="badge-dot"></span>
                    Stage 1 Sample — Now Live
                </div>
                <h1 class="hero-title">
                    SHARE AND COPE WITH
                    <span class="gradient-text">ECHOGUIDE</span>
                </h1>
                <p class="hero-subtitle">
                    A responsive coping mechanism for individuals facing mental health challenges.
                </p>
                <div class="hero-buttons">
                    <button class="btn btn-hero-primary">
                        <i class="fas fa-rocket"></i> Launch Demo
                    </button>
                    <button class="btn btn-hero-secondary">
                        <i class="fas fa-play-circle"></i> Watch Video
                    </button>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number" data-target="10000">0</span><span class="stat-suffix">+</span>
                        <span class="stat-label">Active Users</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat">
                        <span class="stat-number" data-target="5">0</span><span class="stat-suffix">★</span>
                        <span class="stat-label">Rating</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat">
                        <span class="stat-number" data-target="50">0</span><span class="stat-suffix">ms</span>
                        <span class="stat-label">Response Time</span>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="visual-card">
                    <div class="card-glow"></div>
                    <div class="visual-content">
                        <div class="pulse-ring"></div>
                        <div class="pulse-ring ring-2"></div>
                        <div class="pulse-ring ring-3"></div>
                        <i class="fas fa-satellite-dish visual-icon"></i>
                    </div>
                    <div class="visual-data">
                        <div class="data-line">
                            <span class="data-dot active"></span>
                            <span class="data-text">Signal Acquired</span>
                            <span class="data-value">Strong</span>
                        </div>
                        <div class="data-line">
                            <span class="data-dot active"></span>
                            <span class="data-text">Navigation</span>
                            <span class="data-value">Active</span>
                        </div>
                        <div class="data-line">
                            <span class="data-dot pending"></span>
                            <span class="data-text">Safety Bot</span>
                            <span class="data-value">Running</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Features</span>
                <h2 class="section-title">Powerful Capabilities</h2>
                <p class="section-subtitle">Discover What makes you feel safe with ECHOGUIDE</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="feature-title">Safe & Reliable Assistant</h3>
                    <p class="feature-desc">A safe and reliable assistant for safe chat and conversation, designed to support you through every moment.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="feature-title">Fast Response</h3>
                    <p class="feature-desc">Fast responses from admins and immediate help for users whenever they need it most.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h3 class="feature-title">Secure & Private</h3>
                    <p class="feature-desc">End-to-end encryption and zero-knowledge architecture keep your navigation data completely private.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="feature-title">Global Coverage</h3>
                    <p class="feature-desc">Comprehensive mapping data spanning 195+ countries with real-time updates from satellite networks.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-code-branch"></i>
                    </div>
                    <h3 class="feature-title">API Integration</h3>
                    <p class="feature-desc">RESTful APIs and SDKs for seamless integration into your existing applications and workflows.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Analytics Dashboard</h3>
                    <p class="feature-desc">Easy-to-read insights that help you track your progress and well-being over time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="section-container">
            <div class="about-grid">
                <div class="about-visual">
                    <div class="about-image-wrapper">
                        <div class="about-shape shape-1"></div>
                        <div class="about-shape shape-2"></div>
                        <div class="about-card-stack">
                            <div class="about-mini-card card-top">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Locations Tab</span>
                            </div>
                            <div class="about-mini-card card-bottom">
                                <i class="fas fa-microchip"></i>
                                <span>Safety Bot L1</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-content">
                    <span class="section-tag">About Us</span>
                    <h2 class="section-title">Coping and Self Care for Students</h2>
                    <p class="about-text">
                        ECHOGUIDE was created to help students navigate the challenges of mental health, 
                        stress, and everyday pressures. We believe every student deserves a safe space 
                        to share, cope, and grow.
                    </p>
                    <p class="about-text">
                        Through guided self-care tools, peer support, and professional resources, 
                        ECHOGUIDE empowers students to take charge of their well-being and build 
                        healthy coping habits that last a lifetime.
                    </p>
                    <div class="about-highlights">
                        <div class="highlight">
                            <i class="fas fa-check-circle"></i>
                            <span>Founded in Late 2025</span>
                        </div>
                        <div class="highlight">
                            <i class="fas fa-check-circle"></i>
                            <span>5 Team Members</span>
                        </div>
                        <div class="highlight">
                            <i class="fas fa-check-circle"></i>
                            <span>Series A Funded</span>
                        </div>
                        <div class="highlight">
                            <i class="fas fa-check-circle"></i>
                            <span>Maam Chavez Certified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Services</span>
                <h2 class="section-title">What We Offer</h2>
                <p class="section-subtitle">Tailored solutions for every navigation challenge</p>
            </div>
            <div class="services-grid">
                <div class="service-card service-featured">
                    <div class="service-badge">Free</div>
                    <div class="service-icon-wrap">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="service-title">Free Student Account</h3>
                    <p class="service-desc">Get started at no cost — a free account designed for students to access mental health tools, peer support, and self-care resources anytime.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Free forever for students</li>
                        <li><i class="fas fa-check"></i> Peer-to-peer support chat</li>
                        <li><i class="fas fa-check"></i> Self-care activity guides</li>
                        <li><i class="fas fa-check"></i> 24/7 access to resources</li>
                    </ul>
                    <a href="login.php" class="btn btn-service">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="service-title">Admin Account — ₱200/mo</h3>
                    <p class="service-desc">A dedicated admin account with a safe bot assistant to help organize and manage your organization's data efficiently.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Safe bot assistant</li>
                        <li><i class="fas fa-check"></i> Organization data management</li>
                        <li><i class="fas fa-check"></i> Admin dashboard access</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                    </ul>
                    <a href="login.php" class="btn btn-service">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="service-title">Developer API</h3>
                    <p class="service-desc">Powerful APIs and SDKs to embed ECHOGUIDE's navigation intelligence directly into your applications.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> RESTful API</li>
                        <li><i class="fas fa-check"></i> WebSocket streams</li>
                        <li><i class="fas fa-check"></i> SDK libraries</li>
                        <li><i class="fas fa-check"></i> Sandbox environment</li>
                    </ul>
                    <a href="login.php" class="btn btn-service">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="section-container">
            <div class="contact-grid">
                <div class="contact-info">
                    <span class="section-tag">Contact</span>
                    <h2 class="section-title">Get In Touch</h2>
                    <p class="contact-text">Have questions about ECHOGUIDE? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h4>Email</h4>
                                <p>ECHOGUIDE@gmail.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <h4>Phone</h4>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-location-dot"></i></div>
                            <div>
                                <h4>Location</h4>
                                <p>Purok 12 Irisan Baguio City, Philippines</p>
                            </div>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                    </div>
                </div>
                <div class="contact-form-wrapper">
                    <form class="contact-form" id="contact-form">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" placeholder="How can we help?">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Tell us more..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-submit">
                            Send Message <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#home" class="footer-logo">
                        <img src="otter.jpg" alt="ECHOGUIDE Logo" class="logo-img">
                        <span class="logo-text">ECHO<span class="logo-accent">GUIDE</span></span>
                    </a>
                    <p class="footer-desc">Supporting students and teachers through every challenge. Your mental health matters.</p>
                </div>
                <div class="footer-links">
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#services">Pricing</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Changelog</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#about">About</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                        <li><a href="#">GDPR</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 ECHOGUIDE. All rights reserved. Stage 1 Sample.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
