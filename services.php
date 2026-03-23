<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/get_services.php';

// Get all services
$services = getAllServices();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - FiveOutBound</title>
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
                <li><a href="services.php" class="active">Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="team.php">Our Team</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <a href="contact.php" class="nav-cta">Get Started</a>
        </div>
    </nav>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Our Expertise</span>
                <h1 class="page-title">Comprehensive Business Solutions</h1>
                <p class="page-subtitle">From business process outsourcing to cutting-edge technology, we deliver excellence across every dimension of your operations.</p>
            </div>
        </div>
    </section>

    <!-- Services Sections (Dynamic from Database) -->
    <?php foreach ($services as $index => $service): ?>
    <section id="<?php echo htmlspecialchars($service['slug']); ?>" class="service-detail <?php echo ($index % 2 == 1 ? 'alt-bg' : ''); ?>">
        <div class="container">
            <div class="service-detail-grid <?php echo ($index % 2 == 1 ? 'reverse' : ''); ?>">
                <?php if ($index % 2 == 0): ?>
                <!-- Content first for even indices -->
                <div class="service-detail-content">
                    <span class="service-tag"><?php echo htmlspecialchars($service['tag']); ?></span>
                    <h2><?php echo htmlspecialchars($service['name']); ?></h2>
                    <p class="service-intro">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>
                    <div class="service-benefits">
                        <h3><?php echo htmlspecialchars($service['benefits_heading']); ?></h3>
                        <ul class="benefits-list">
                            <?php foreach ($service['offerings'] as $offering): ?>
                            <li><strong><?php echo htmlspecialchars($offering['title']); ?></strong> - <?php echo htmlspecialchars($offering['desc']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn-primary">Get Started</a>
                </div>
                <!-- Stats second for even indices -->
                <div class="service-detail-visual">
                    <div class="service-stats-card">
                        <?php foreach ($service['stats'] as $stat): ?>
                        <div class="stat-highlight">
                            <div class="stat-number"><?php echo htmlspecialchars($stat['value']); ?></div>
                            <div class="stat-text"><?php echo htmlspecialchars($stat['label']); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php else: ?>
                <!-- Stats first for odd indices -->
                <div class="service-detail-visual">
                    <div class="service-stats-card">
                        <?php foreach ($service['stats'] as $stat): ?>
                        <div class="stat-highlight">
                            <div class="stat-number"><?php echo htmlspecialchars($stat['value']); ?></div>
                            <div class="stat-text"><?php echo htmlspecialchars($stat['label']); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- Content second for odd indices -->
                <div class="service-detail-content">
                    <span class="service-tag"><?php echo htmlspecialchars($service['tag']); ?></span>
                    <h2><?php echo htmlspecialchars($service['name']); ?></h2>
                    <p class="service-intro">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>
                    <div class="service-benefits">
                        <h3><?php echo htmlspecialchars($service['benefits_heading']); ?></h3>
                        <ul class="benefits-list">
                            <?php foreach ($service['offerings'] as $offering): ?>
                            <li><strong><?php echo htmlspecialchars($offering['title']); ?></strong> - <?php echo htmlspecialchars($offering['desc']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn-primary">Get Started</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Get Started?</h2>
                <p>Let's discuss how our services can transform your business operations.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">Schedule Consultation</a>
                    <a href="about.php" class="btn-secondary">Learn More About Us</a>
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
