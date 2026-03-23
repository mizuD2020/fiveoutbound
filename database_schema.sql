-- FiveOutBound Database Schema
-- MySQL Database Schema

-- Create Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(255) NOT NULL,
    tagline VARCHAR(255),
    about_short TEXT,
    founded_year YEAR,
    address1 VARCHAR(255),
    address2 VARCHAR(255),
    email_primary VARCHAR(255),
    email_support VARCHAR(255),
    phone_primary VARCHAR(20),
    phone_secondary VARCHAR(20),
    business_hours TEXT,
    stat_clients VARCHAR(50),
    stat_years VARCHAR(50),
    stat_team VARCHAR(50),
    stat_satisfaction VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Team Table
CREATE TABLE IF NOT EXISTS team (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    credentials TEXT,
    icon TEXT,
    bio1 TEXT,
    bio2 TEXT,
    bio3 TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Team Expertise Table
CREATE TABLE IF NOT EXISTS team_expertise (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT NOT NULL,
    expertise_area VARCHAR(255) NOT NULL,
    FOREIGN KEY (team_id) REFERENCES team(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    slug VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    tag VARCHAR(255),
    description TEXT,
    benefits_heading VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Service Offerings Table
CREATE TABLE IF NOT EXISTS service_offerings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Service Stats Table
CREATE TABLE IF NOT EXISTS service_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_id INT NOT NULL,
    value VARCHAR(100) NOT NULL,
    label VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Messages Table (for contact form submissions)
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    service VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    response TEXT,
    responded_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Insert Default Settings
INSERT INTO settings (
    company_name, tagline, about_short, founded_year, address1, address2,
    email_primary, email_support, phone_primary, phone_secondary,
    business_hours, stat_clients, stat_years, stat_team, stat_satisfaction
) VALUES (
    'FiveOutBound',
    'Premium Business Solutions',
    'Premium business solutions for forward-thinking companies worldwide.',
    2010,
    'Baba Chowk, Mulpani, Kathmandu',
    'Bagmati Province, Nepal',
    'info@fiveoutbound.com',
    'support@fiveoutbound.com',
    '+977-1-5432100',
    '+977-9801234567',
    'Sunday - Friday: 9:00 AM - 6:00 PM',
    '500+',
    '15+',
    '50+',
    '99.8%'
);

-- Insert Team Members
INSERT INTO team (name, role, credentials, icon, bio1, bio2, bio3) VALUES
(
    'Avimanyu Shah',
    'Chief Executive Officer',
    'MBA, Harvard Business School • 15+ Years Leadership Experience',
    '👔',
    'Avimanyu founded FiveOutBound in 2010 with a vision to transform the business outsourcing landscape in South Asia. Under his leadership, the company has grown from a team of 5 to over 1,000 professionals serving clients across 25 countries.',
    'With a background in strategic consulting at McKinsey & Company and operational leadership at Fortune 500 companies, he brings a unique blend of strategic thinking and execution excellence.',
    'Avimanyu is passionate about building sustainable businesses, developing talent, and creating value for all stakeholders. He frequently speaks at industry conferences on digital transformation and the future of work.'
),
(
    'Diwash Panta',
    'Chief Technology Officer',
    'MS Computer Science, Stanford • Certified Cloud Architect • 12+ Years Tech Leadership',
    '💻',
    'Diwash leads FiveOutBound''s technology strategy and innovation initiatives. With over 12 years of experience in enterprise technology, he has architected complex IT solutions for clients across healthcare, finance, and e-commerce sectors.',
    'Before joining FiveOutBound, Diwash held senior engineering positions at Google and Amazon, where he led teams building scalable cloud infrastructure and AI-powered applications.',
    'Diwash is committed to fostering a culture of innovation and technical excellence. He has implemented automation tools that improved operational efficiency by 40% and reduced client delivery times significantly.'
),
(
    'Amit Kumar',
    'Chief Operations Officer',
    'Six Sigma Black Belt • PMP Certified • 10+ Years Operations Excellence',
    '📋',
    'Amit oversees all operational aspects of FiveOutBound''s service delivery, ensuring world-class quality and client satisfaction. His systematic approach has resulted in a 99.8% client satisfaction rate.',
    'With a decade of experience in operations management across BPO and manufacturing sectors, Amit has successfully implemented Lean Six Sigma methodologies that transformed operational workflows.',
    'Amit is passionate about continuous improvement and team development. His focus on data-driven decision-making has been instrumental in FiveOutBound''s growth.'
),
(
    'Sarah Chen',
    'Head of Customer Success',
    'Customer Experience Specialist • Quality Champion • 8+ Years Frontline Excellence',
    '⭐',
    'Sarah leads our frontline customer service teams, setting the standard for excellence in client interactions. With 8 years of experience, she has been recognized multiple times for outstanding service delivery.',
    'Starting as a customer service representative, Sarah quickly distinguished herself through exceptional communication skills and genuine care for clients. She now leads teams of 50+ agents.',
    'Sarah has designed training programs that improved first-call resolution rates by 25% and reduced average handle times while increasing customer satisfaction scores.'
);

-- Insert Team Expertise
INSERT INTO team_expertise (team_id, expertise_area) VALUES
(1, 'Strategic Planning & Business Development'),
(1, 'Digital Transformation'),
(1, 'Client Relationship Management'),
(1, 'Organizational Leadership'),
(2, 'Cloud Architecture & Migration'),
(2, 'Cybersecurity & Compliance'),
(2, 'AI & Machine Learning Implementation'),
(2, 'DevOps & Automation'),
(3, 'Process Optimization & Lean Six Sigma'),
(3, 'Quality Management Systems'),
(3, 'Team Building & Training'),
(3, 'SLA & Performance Management'),
(4, 'Customer Experience Management'),
(4, 'Team Leadership & Coaching'),
(4, 'Quality Assurance'),
(4, 'Conflict Resolution');

-- Insert Services
INSERT INTO services (slug, name, tag, description, benefits_heading) VALUES
('bpo', 'BPO Services', 'Business Process Outsourcing', 'Transform your operations with our comprehensive business process outsourcing solutions. We handle the complexity so you can focus on what matters most—growing your business.', 'What We Offer'),
('it', 'IT Services', 'Information Technology', 'Harness the power of technology with our comprehensive IT solutions. From cloud infrastructure to cybersecurity, we deliver cutting-edge services that keep your business ahead.', 'Technical Excellence'),
('kpo', 'KPO Services', 'Knowledge Process Outsourcing', 'Leverage specialized expertise with our knowledge process outsourcing services. We provide high-value research, analysis, and insights that drive strategic decision-making.', 'Strategic Capabilities'),
('rpo', 'RPO Services', 'Recruitment Process Outsourcing', 'Transform your talent acquisition with our comprehensive recruitment process outsourcing. We find, assess, and onboard the right talent to drive your business forward.', 'Talent Solutions'),
('va', 'Virtual Assistant Services', 'Executive Support Solutions', 'Maximize your productivity with dedicated virtual assistant services. Our professional assistants handle administrative tasks so you can focus on high-value activities.', 'Comprehensive Support'),
('callcenter', 'Call Center Services', 'Customer Contact Solutions', 'Deliver exceptional customer experiences with our state-of-the-art call center solutions. Available 24/7 across multiple channels to serve your customers when they need you most.', 'Omnichannel Support');

-- Insert BPO Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(1, 'Customer Support Excellence', 'Multi-channel customer service with industry-leading satisfaction rates', 1),
(1, 'Back Office Operations', 'Efficient data processing, document management, and administrative support', 2),
(1, 'Order Processing', 'Seamless order fulfillment and inventory management solutions', 3),
(1, 'Quality Assurance', 'Rigorous quality control processes ensuring consistent excellence', 4),
(1, 'Transaction Processing', 'Accurate and secure financial transaction handling', 5),
(1, 'Content Moderation', 'Comprehensive content review and management services', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(1, '40%', 'Average Cost Reduction', 1),
(1, '24/7', 'Support Coverage', 2),
(1, '98%', 'SLA Compliance', 3);

-- Insert IT Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(2, 'Custom Software Development', 'Tailored applications built to your exact specifications', 1),
(2, 'Cloud Solutions', 'Scalable cloud migration and management services', 2),
(2, 'Cybersecurity', 'Enterprise-grade security protocols and threat management', 3),
(2, 'Network Infrastructure', 'Robust network design, implementation, and maintenance', 4),
(2, 'IT Support & Helpdesk', '24/7 technical support for your entire organization', 5),
(2, 'DevOps Services', 'Streamlined development and deployment pipelines', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(2, '100+', 'Projects Delivered', 1),
(2, '99.9%', 'Uptime Guarantee', 2),
(2, 'ISO', 'Certified Security', 3);

-- Insert KPO Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(3, 'Market Research', 'Comprehensive market analysis and competitive intelligence', 1),
(3, 'Financial Analytics', 'Advanced financial modeling and forecasting', 2),
(3, 'Business Intelligence', 'Data-driven insights for strategic planning', 3),
(3, 'Legal Process Outsourcing', 'Expert legal research and documentation support', 4),
(3, 'Healthcare Analytics', 'Clinical data analysis and healthcare research', 5),
(3, 'Content Development', 'High-quality content creation and knowledge management', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(3, '200+', 'Research Projects', 1),
(3, '50+', 'Industries Served', 2),
(3, '100%', 'Confidentiality', 3);

-- Insert RPO Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(4, 'End-to-End Recruitment', 'Complete recruitment lifecycle management from sourcing to onboarding', 1),
(4, 'Executive Search', 'Specialized search for senior leadership and C-suite positions', 2),
(4, 'Volume Hiring', 'Efficient solutions for high-volume recruitment needs', 3),
(4, 'Employer Branding', 'Strengthen your employer brand to attract top talent', 4),
(4, 'Assessment & Screening', 'Rigorous candidate evaluation and background verification', 5),
(4, 'HR Analytics', 'Data-driven recruitment metrics and workforce analytics', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(4, '10K+', 'Placements Made', 1),
(4, '30%', 'Time-to-Hire Reduction', 2),
(4, '95%', 'Retention Rate', 3);

-- Insert Virtual Assistant Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(5, 'Executive Assistance', 'High-level administrative and personal support', 1),
(5, 'Calendar Management', 'Efficient scheduling and meeting coordination', 2),
(5, 'Email Management', 'Professional email handling and correspondence', 3),
(5, 'Travel Arrangements', 'Complete travel planning and booking services', 4),
(5, 'Social Media Management', 'Professional social media presence management', 5),
(5, 'Document Preparation', 'Professional document creation and formatting', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(5, '70%', 'Time Saved', 1),
(5, '300+', 'Active Clients', 2),
(5, '4.9/5', 'Client Rating', 3);

-- Insert Call Center Offerings and Stats
INSERT INTO service_offerings (service_id, title, description, display_order) VALUES
(6, 'Inbound Customer Service', 'Professional customer inquiry handling and support', 1),
(6, 'Outbound Sales', 'Strategic lead generation and conversion campaigns', 2),
(6, 'Technical Support', 'Expert troubleshooting and technical assistance', 3),
(6, 'Appointment Setting', 'Efficient scheduling and calendar management', 4),
(6, 'Live Chat Support', 'Real-time customer assistance via chat', 5),
(6, 'Email Support', 'Professional email response management', 6);

INSERT INTO service_stats (service_id, value, label, display_order) VALUES
(6, '1M+', 'Calls Handled Monthly', 1),
(6, '30sec', 'Avg. Response Time', 2),
(6, '96%', 'First Call Resolution', 3);
