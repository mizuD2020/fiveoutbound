<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/get_settings.php';

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - FiveOutBound</title>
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
                <li><a href="about.php" class="active">About Us</a></li>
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
                <span class="page-tag">Our Story</span>
                <h1 class="page-title">Building the Future of Business Excellence</h1>
                <p class="page-subtitle">For over 15 years, FiveOutBound has been partnering with visionary companies to deliver exceptional business solutions that drive growth and success.</p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            
            <div class="mission-grid">
                <div class="mission-content">
                    <span class="section-tag">Our Mission</span>
                    <h2 class="section-title">Empowering Business Through Excellence</h2>
                    <p class="mission-text">
                        At FiveOutBound, we believe that every business deserves access to world-class services that enable growth, efficiency, and innovation. Our mission is to be the trusted partner that transforms operations and unlocks potential for companies across the globe.
                    </p>
                    <p class="mission-text">
                        Founded in 2010, we've grown from a small team with a big vision to a leading provider of BPO, IT, and knowledge services. Our commitment to excellence, innovation, and client success has remained unwavering throughout our journey.
                    </p>
                </div>
                <div class="mission-visual">
                    <div class="values-grid">
                        <div class="value-card">
                            <div class="value-icon">⭐</div>
                            <h3>Excellence</h3>
                            <p>Pursuing the highest standards in everything we do</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">🤝</div>
                            <h3>Integrity</h3>
                            <p>Building trust through transparency and honesty</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">🚀</div>
                            <h3>Innovation</h3>
                            <p>Embracing change and driving progress</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">❤️</div>
                            <h3>Partnership</h3>
                            <p>Your success is our success</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Journey Section -->
    <section class="journey-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Our Journey</span>
                <h2 class="section-title">Milestones of Excellence</h2>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2010</div>
                    <div class="timeline-content">
                        <h3>Foundation</h3>
                        <p>FiveOutBound was founded with a vision to revolutionize business process outsourcing in South Asia.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2013</div>
                    <div class="timeline-content">
                        <h3>Expansion</h3>
                        <p>Expanded services to include comprehensive IT solutions and achieved ISO 27001 certification.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2016</div>
                    <div class="timeline-content">
                        <h3>Global Recognition</h3>
                        <p>Received the Excellence in Outsourcing Award and began serving Fortune 500 clients.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2019</div>
                    <div class="timeline-content">
                        <h3>Innovation Hub</h3>
                        <p>Launched our innovation center focused on AI, automation, and advanced analytics.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2022</div>
                    <div class="timeline-content">
                        <h3>Growth Milestone</h3>
                        <p>Surpassed 500 active clients and expanded team to over 1,000 professionals.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2026</div>
                    <div class="timeline-content">
                        <h3>Future Forward</h3>
                        <p>Continuing to lead the industry with cutting-edge solutions and unmatched client service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="about-why-choose">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">The FiveOutBound Difference</span>
                <h2 class="section-title">Why Leading Companies Trust Us</h2>
            </div>
            <div class="why-grid">
                <div class="why-card">
                    <div class="why-number">01</div>
                    <h3>Proven Excellence</h3>
                    <p>Over 15 years of consistently delivering exceptional results across diverse industries and business challenges.</p>
                </div>
                <div class="why-card">
                    <div class="why-number">02</div>
                    <h3>Expert Team</h3>
                    <p>Our team of 1,000+ professionals brings deep expertise, industry knowledge, and unwavering commitment.</p>
                </div>
                <div class="why-card">
                    <div class="why-number">03</div>
                    <h3>Security First</h3>
                    <p>Bank-grade security protocols and compliance with international standards including ISO 27001 and SOC 2.</p>
                </div>
                <div class="why-card">
                    <div class="why-number">04</div>
                    <h3>Scalable Solutions</h3>
                    <p>Flexible services that grow with your business, from startup to enterprise scale.</p>
                </div>
                <div class="why-card">
                    <div class="why-number">05</div>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock availability with dedicated account managers for seamless service delivery.</p>
                </div>
                <div class="why-card">
                    <div class="why-number">06</div>
                    <h3>Innovation Driven</h3>
                    <p>Continuously investing in cutting-edge technology, automation, and process improvements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications -->
    <section class="certifications-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Quality Assured</span>
                <h2 class="section-title">Certifications & Compliance</h2>
                <p class="section-description">We maintain the highest standards of quality, security, and compliance</p>
            </div>
            <div class="certifications-grid">
                <div class="cert-badge">
                    <div class="cert-icon">🏆</div>
                    <h4>ISO 27001</h4>
                    <p>Information Security</p>
                </div>
                <div class="cert-badge">
                    <div class="cert-icon">✓</div>
                    <h4>ISO 9001</h4>
                    <p>Quality Management</p>
                </div>
                <div class="cert-badge">
                    <div class="cert-icon">🔒</div>
                    <h4>SOC 2 Type II</h4>
                    <p>Data Security</p>
                </div>
                <div class="cert-badge">
                    <div class="cert-icon">🌐</div>
                    <h4>GDPR Compliant</h4>
                    <p>Data Privacy</p>
                </div>
                <div class="cert-badge">
                    <div class="cert-icon">⚡</div>
                    <h4>HIPAA Compliant</h4>
                    <p>Healthcare Standards</p>
                </div>
                <div class="cert-badge">
                    <div class="cert-icon">💼</div>
                    <h4>PCI DSS</h4>
                    <p>Payment Security</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Partner With Excellence</h2>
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
    
    <!-- Edit Mission Modal -->
    <div id="missionEditModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Edit Mission</h2>
                <button onclick="closeModal('missionEditModal')" class="modal-close">✕</button>
            </div>
            <form id="missionEditForm" class="modal-form">
                <div class="form-group">
                    <label>About Short (Company tagline/description)</label>
                    <textarea id="editAboutShort" rows="4"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeModal('missionEditModal')" class="btn-outline">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openEditModal(section) {
            if (section === 'mission') {
                // Load current settings
                fetch('admin/api.php?action=get_settings')
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('editAboutShort').value = data.settings.about_short || '';
                        }
                    });
                document.getElementById('missionEditModal').style.display = 'flex';
            }
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        document.getElementById('missionEditForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const payload = {
                about_short: document.getElementById('editAboutShort').value
            };
            
            fetch('admin/api.php?action=update_settings', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    closeModal('missionEditModal');
                    location.reload();
                    showToast('Mission updated!');
                } else {
                    showToast('Error: ' + data.error, true);
                }
            });
        });
    </script>
</body>
</html>
