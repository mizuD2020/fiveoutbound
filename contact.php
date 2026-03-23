<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FiveOutBound</title>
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
                <li><a href="team.php">Our Team</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
            <a href="contact.php" class="nav-cta">Get Started</a>
        </div>
    </nav>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Get In Touch</span>
                <h1 class="page-title">Let's Start a Conversation</h1>
                <p class="page-subtitle">Whether you have a question, need a quote, or want to discuss a project, our team is here to help.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-main">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <h2>Send Us a Message</h2>
                    <p class="form-intro">Fill out the form below and we'll get back to you within 24 hours.</p>

                    <!-- Success / Error messages -->
                    <div id="formSuccess" style="display:none; background:#d1fae5; border:1px solid #6ee7b7; color:#065f46; padding:16px 20px; border-radius:10px; margin-bottom:20px; font-size:14px;">
                        ✅ Thank you! Your message has been received. We'll get back to you within 24 hours.
                    </div>
                    <div id="formError" style="display:none; background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:16px 20px; border-radius:10px; margin-bottom:20px; font-size:14px;">
                        ❌ There was an error sending your message. Please try again or contact us directly.
                    </div>

                    <form class="premium-contact-form" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company">
                        </div>
                        <div class="form-group">
                            <label for="service">Service Interest *</label>
                            <select id="service" name="service" required>
                                <option value="">Select a service</option>
                                <option value="bpo">BPO Services</option>
                                <option value="it">IT Services</option>
                                <option value="kpo">KPO Services</option>
                                <option value="rpo">RPO Services</option>
                                <option value="va">Virtual Assistant</option>
                                <option value="callcenter">Call Center</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="budget">Estimated Budget</label>
                            <select id="budget" name="budget">
                                <option value="">Select budget range</option>
                                <option value="under10k">Under $10,000</option>
                                <option value="10k-25k">$10,000 - $25,000</option>
                                <option value="25k-50k">$25,000 - $50,000</option>
                                <option value="50k-100k">$50,000 - $100,000</option>
                                <option value="over100k">Over $100,000</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary full-width" id="submitBtn">Send Message</button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-wrapper">
                    <div class="contact-info-card">
                        <h3>Contact Information</h3>
                        <p>We're here to answer your questions and discuss how we can help your business succeed.</p>
                        
                        <div class="contact-detail">
                            <div class="contact-detail-icon">📍</div>
                            <div class="contact-detail-content">
                                <h4>Office Address</h4>
                                <p>FiveOutBound Business Center<br>
                                Baba Chowk, Mulpani, Kathmandu<br>
                                Bagmati Province, Nepal</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">📧</div>
                            <div class="contact-detail-content">
                                <h4>Email Us</h4>
                                <p><a href="mailto:info@fiveoutbound.com">info@fiveoutbound.com</a><br>
                                <a href="mailto:support@fiveoutbound.com">support@fiveoutbound.com</a></p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">📞</div>
                            <div class="contact-detail-content">
                                <h4>Call Us</h4>
                                <p><a href="tel:+97715432100">+977-1-5432100</a><br>
                                <a href="tel:+9779801234567">+977-9801234567</a></p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">🕒</div>
                            <div class="contact-detail-content">
                                <h4>Business Hours</h4>
                                <p>Sunday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="quick-links-card">
                        <h4>Quick Links</h4>
                        <ul class="quick-links">
                            <li><a href="services.php">View All Services</a></li>
                            <li><a href="about.php">About FiveOutBound</a></li>
                            <li><a href="team.php">Meet Our Team</a></li>
                            <li><a href="#">Schedule a Call</a></li>
                            <li><a href="#">Request a Quote</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="map-placeholder">
                <div class="map-content">
                    <div class="map-icon">📍</div>
                    <h3>Visit Our Office</h3>
                    <p>FiveOutBound Business Center<br>Baba Chowk, Mulpani, Kathmandu, Nepal</p>
                    <a href="https://maps.app.goo.gl/EgWWbRHjFwsPvr3T6?g_st=aw" target="_blank" class="btn-secondary">Get Directions</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">FAQs</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3>What industries do you serve?</h3>
                    <p>We serve clients across diverse industries including healthcare, finance, technology, e-commerce, telecommunications, and professional services. Our flexible solutions adapt to your specific industry requirements.</p>
                </div>
                <div class="faq-item">
                    <h3>How quickly can you start a project?</h3>
                    <p>We can typically begin projects within 1-2 weeks of signing an agreement. For urgent needs, we offer expedited onboarding that can have your project up and running in as little as 3-5 business days.</p>
                </div>
                <div class="faq-item">
                    <h3>What are your pricing models?</h3>
                    <p>We offer flexible pricing including per-hour, per-transaction, and dedicated team models. Each engagement is customized to your specific needs and budget. Contact us for a detailed quote.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you provide 24/7 support?</h3>
                    <p>Yes, we offer round-the-clock support for our clients. We have teams working across multiple time zones to ensure someone is always available when you need assistance.</p>
                </div>
                <div class="faq-item">
                    <h3>How do you ensure data security?</h3>
                    <p>We maintain ISO 27001, SOC 2 Type II certifications and follow bank-grade security protocols. All data is encrypted, access is strictly controlled, and we conduct regular security audits.</p>
                </div>
                <div class="faq-item">
                    <h3>Can you scale services as we grow?</h3>
                    <p>Absolutely. Our infrastructure is designed for seamless scalability. Whether you need to scale up during peak seasons or expand services as your business grows, we adapt to your needs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Get Started?</h2>
                <p>Let's discuss how FiveOutBound can help transform your business operations.</p>
                <div class="cta-buttons">
                    <a href="tel:+97715432100" class="btn-primary">Call Now: +977-1-5432100</a>
                    <a href="services.php" class="btn-secondary">View Services</a>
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
    <script>
    // Contact Form — submit to admin API
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('submitBtn');
        btn.textContent = 'Sending…';
        btn.disabled = true;

        const data = {
            firstName: document.getElementById('firstName').value,
            lastName:  document.getElementById('lastName').value,
            email:     document.getElementById('email').value,
            phone:     document.getElementById('phone').value,
            company:   document.getElementById('company').value,
            service:   document.getElementById('service').value,
            budget:    document.getElementById('budget').value,
            message:   document.getElementById('message').value
        };

        try {
            // Path to admin API — adjust if admin folder is elsewhere
            const res = await fetch('admin/api.php?action=submit_contact', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById('formSuccess').style.display = 'block';
                document.getElementById('formError').style.display = 'none';
                document.getElementById('contactForm').reset();
            } else {
                throw new Error(result.error || 'Failed');
            }
        } catch (err) {
            document.getElementById('formError').style.display = 'block';
            document.getElementById('formSuccess').style.display = 'none';
        } finally {
            btn.textContent = 'Send Message';
            btn.disabled = false;
        }
    });
    </script>
</body>
</html>