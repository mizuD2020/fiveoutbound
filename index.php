<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/get_settings.php';
require_once __DIR__ . '/functions/check_admin.php';

// Get settings for stats
$settings = getSettings();
$isAdmin = isAdminLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FiveOutBound - Premium Business Solutions</title>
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="team.php">Our Team</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <a href="contact.php" class="nav-cta">Get Started</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-home">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge">Premium Business Solutions</div>
            <h1 class="hero-title">
                Elevate Your Business<br>
                <span class="gradient-text">Beyond Boundaries</span>
            </h1>
            <p class="hero-subtitle">
                We partner with visionary companies to deliver exceptional BPO, IT, and knowledge services that drive unprecedented growth and success.
            </p>
            <div class="hero-buttons">
                <a href="services.php" class="btn-primary">Explore Services</a>
                <a href="contact.php" class="btn-secondary">Schedule Consultation</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <span>Scroll to explore</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <?php if ($isAdmin): ?>
            <button class="edit-section-btn" onclick="openEditModal('stats')">✎ Edit Stats</button>
            <?php endif; ?>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?php echo htmlspecialchars($settings['stat_clients'] ?? '500+'); ?></div>
                    <div class="stat-label">Satisfied Clients</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo htmlspecialchars($settings['stat_years'] ?? '15+'); ?></div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo htmlspecialchars($settings['stat_team'] ?? '50+'); ?></div>
                    <div class="stat-label">Expert Team Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo htmlspecialchars($settings['stat_satisfaction'] ?? '99.8%'); ?></div>
                    <div class="stat-label">Client Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="services-preview">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Our Expertise</span>
                <h2 class="section-title">Comprehensive Business Solutions</h2>
                <p class="section-description">
                    From business process outsourcing to cutting-edge IT services, we deliver excellence across every touchpoint of your operations.
                </p>
            </div>
            <div class="services-preview-grid">
                <div class="service-preview-card">
                    <div class="service-icon">📞</div>
                    <h3>BPO Services</h3>
                    <p>Streamline operations with our world-class business process outsourcing solutions.</p>
                    <a href="services.php#bpo" class="service-link">Learn More →</a>
                </div>
                <div class="service-preview-card">
                    <div class="service-icon">💻</div>
                    <h3>IT Services</h3>
                    <p>Transform your digital infrastructure with cutting-edge technology solutions.</p>
                    <a href="services.php#it" class="service-link">Learn More →</a>
                </div>
                <div class="service-preview-card">
                    <div class="service-icon">📊</div>
                    <h3>KPO Services</h3>
                    <p>Leverage specialized knowledge for data-driven business intelligence.</p>
                    <a href="services.php#kpo" class="service-link">Learn More →</a>
                </div>
            </div>
            <div class="text-center">
                <a href="services.php" class="btn-primary">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose">
        <div class="container">
            <div class="why-choose-content">
                <div class="why-choose-text">
                    <span class="section-tag">Excellence Defined</span>
                    <h2 class="section-title">Why Leading Companies Choose FiveOutBound</h2>
                    <div class="features-list">
                        <div class="feature-item">
                            <div class="feature-icon">✦</div>
                            <div class="feature-content">
                                <h4>Proven Track Record</h4>
                                <p>Over 15 years delivering exceptional results for Fortune 500 companies and innovative startups alike.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✦</div>
                            <div class="feature-content">
                                <h4>Global Standards, Local Excellence</h4>
                                <p>International quality certifications combined with deep understanding of local markets.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✦</div>
                            <div class="feature-content">
                                <h4>Security First Approach</h4>
                                <p>Bank-grade data security and compliance with international standards including ISO 27001.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">✦</div>
                            <div class="feature-content">
                                <h4>24/7 Dedicated Support</h4>
                                <p>Round-the-clock availability with dedicated account managers for your peace of mind.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="why-choose-visual">
                    <div class="visual-card">
                        <div class="visual-icon">🏆</div>
                        <h3>Award-Winning Service</h3>
                        <p>Recognized globally for excellence in outsourcing and IT services</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Methods -->
    <section class="payment-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Flexible Payments</span>
                <h2 class="section-title">Multiple Payment Options</h2>
                <p class="section-description">We accept all major payment methods for your convenience</p>
            </div>
            <div class="payment-grid">
                <div class="payment-card">
                    <div class="payment-icon">💳</div>
                    <h4>VISA</h4>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">💰</div>
                    <h4>eSewa</h4>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">📱</div>
                    <h4>Khalti</h4>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">☎️</div>
                    <h4>Fonepay</h4>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">🏦</div>
                    <h4>Bank Transfer</h4>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">💼</div>
                    <h4>Corporate Billing</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Business?</h2>
                <p>Join hundreds of companies that trust FiveOutBound for their critical business operations.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">Start Your Journey</a>
                    <a href="team.php" class="btn-secondary">Meet Our Team</a>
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
    <script src="admin/admin.js"></script>
    
    <!-- Edit Stats Modal -->
    <div id="statsEditModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Edit Homepage Stats</h2>
                <button onclick="closeModal('statsEditModal')" class="modal-close">✕</button>
            </div>
            <form id="statsEditForm" class="modal-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Satisfied Clients</label>
                        <input type="text" id="editStatClients" value="<?php echo htmlspecialchars($settings['stat_clients'] ?? '500+'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Years Experience</label>
                        <input type="text" id="editStatYears" value="<?php echo htmlspecialchars($settings['stat_years'] ?? '15+'); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Expert Team Members</label>
                        <input type="text" id="editStatTeam" value="<?php echo htmlspecialchars($settings['stat_team'] ?? '50+'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Client Satisfaction</label>
                        <input type="text" id="editStatSatisfaction" value="<?php echo htmlspecialchars($settings['stat_satisfaction'] ?? '99.8%'); ?>">
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeModal('statsEditModal')" class="btn-outline">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openEditModal(section) {
            if (section === 'stats') {
                document.getElementById('statsEditModal').style.display = 'flex';
            }
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        document.getElementById('statsEditForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const payload = {
                stat_clients: document.getElementById('editStatClients').value,
                stat_years: document.getElementById('editStatYears').value,
                stat_team: document.getElementById('editStatTeam').value,
                stat_satisfaction: document.getElementById('editStatSatisfaction').value
            };
            
            fetch('admin/api.php?action=update_settings', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    closeModal('statsEditModal');
                    location.reload();
                    showToast('Stats updated!');
                } else {
                    showToast('Error: ' + data.error, true);
                }
            });
        });
    </script>
</body>
</html>
