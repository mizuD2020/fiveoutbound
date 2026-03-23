<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/get_team.php';

// Get all team members
$teamMembers = getAllTeamMembers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team - FiveOutBound</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="main-nav">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">◆</span>
                <span class="logo-text">FiveOutBound</span>
            </a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="team.php" class="active">Our Team</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <a href="contact.php" class="nav-cta">Get Started</a>
        </div>
    </nav>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Meet Our Leadership</span>
                <h1 class="page-title">Exceptional People, Exceptional Results</h1>
                <p class="page-subtitle">Our leadership team brings decades of combined experience, unwavering dedication, and a shared vision of excellence.</p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-showcase">
        <div class="container">
            <?php foreach ($teamMembers as $index => $member): ?>
            <!-- Team Member -->
            <div class="team-member-detail <?php echo ($index % 2 == 1 ? 'reverse' : ''); ?>">
                <div class="team-member-image">
                    <div class="member-photo">
                        <div class="photo-icon"><?php echo htmlspecialchars($member['icon']); ?></div>
                    </div>
                </div>
                <div class="team-member-info">
                    <div class="member-role"><?php echo htmlspecialchars($member['role']); ?></div>
                    <h2 class="member-name"><?php echo htmlspecialchars($member['name']); ?></h2>
                    <div class="member-credentials">
                        <?php echo htmlspecialchars($member['credentials']); ?>
                    </div>
                    <div class="member-bio">
                        <p><?php echo htmlspecialchars($member['bio1']); ?></p>
                        <p><?php echo htmlspecialchars($member['bio2']); ?></p>
                        <p><?php echo htmlspecialchars($member['bio3']); ?></p>
                    </div>
                    <div class="member-specialties">
                        <h4>Areas of Expertise</h4>
                        <ul>
                            <?php foreach ($member['expertise'] as $expertise): ?>
                            <li><?php echo htmlspecialchars($expertise); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Supporting Team Section -->
    <section class="supporting-team">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Our Extended Team</span>
                <h2 class="section-title">Supporting Excellence</h2>
                <p class="section-description">Behind our leadership is a dedicated team of professionals committed to your success</p>
            </div>
            <div class="support-team-grid">
                <div class="support-member">
                    <div class="support-icon">👨‍💼</div>
                    <h4>Client Success Managers</h4>
                    <p>Dedicated professionals ensuring your satisfaction and growth</p>
                </div>
                <div class="support-member">
                    <div class="support-icon">👩‍💻</div>
                    <h4>Technical Experts</h4>
                    <p>Specialized engineers and developers solving complex challenges</p>
                </div>
                <div class="support-member">
                    <div class="support-icon">📊</div>
                    <h4>Quality Analysts</h4>
                    <p>Ensuring every deliverable meets our exacting standards</p>
                </div>
                <div class="support-member">
                    <div class="support-icon">🎯</div>
                    <h4>Project Managers</h4>
                    <p>Coordinating seamless execution of your initiatives</p>
                </div>
                <div class="support-member">
                    <div class="support-icon">👥</div>
                    <h4>HR & Training Team</h4>
                    <p>Developing talent and fostering continuous growth</p>
                </div>
                <div class="support-member">
                    <div class="support-icon">🔒</div>
                    <h4>Security & Compliance</h4>
                    <p>Protecting your data with industry-leading protocols</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Team CTA -->
    <section class="join-team-cta">
        <div class="container">
            <div class="join-content">
                <h2>Join Our Team</h2>
                <p>We're always looking for talented individuals who share our passion for excellence. Explore career opportunities at FiveOutBound and be part of something extraordinary.</p>
                <a href="#" class="btn-primary">View Open Positions</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Let's Work Together</h2>
                <p>Connect with our team to discuss how we can help transform your business.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">Get In Touch</a>
                    <a href="services.php" class="btn-secondary">Explore Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <span class="logo-icon">◆</span>
                        <span class="logo-text">FiveOutBound</span>
                    </div>
                    <p class="footer-description">
                        Premium business solutions for forward-thinking companies worldwide.
                    </p>
                </div>
                <div class="footer-col">
                    <h4>Services</h4>
                    <ul class="footer-links">
                        <li><a href="services.php#bpo">BPO Services</a></li>
                        <li><a href="services.php#it">IT Services</a></li>
                        <li><a href="services.php#kpo">KPO Services</a></li>
                        <li><a href="services.php#rpo">RPO Services</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul class="footer-links">
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="team.php">Our Team</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul class="footer-links">
                        <li>Baba Chowk, Mulpani, Kathmandu</li>
                        <li>Bagmati Province, Nepal</li>
                        <li>info@fiveoutbound.com</li>
                        <li>+977-1-5432100</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 FiveOutBound. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="styles.js"></script>
</body>
</html>
