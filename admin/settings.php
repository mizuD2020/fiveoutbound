<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings – FiveOutBound Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1>Site Settings</h1>
            <p>Manage company information, contact details, and site-wide content.</p>
        </div>

        <div class="settings-grid">
            <!-- Company Info -->
            <div class="section-card">
                <div class="section-card-header"><h2>Company Information</h2></div>
                <form id="companyForm" class="settings-form">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" id="companyName">
                    </div>
                    <div class="form-group">
                        <label>Tagline</label>
                        <input type="text" name="tagline" id="tagline">
                    </div>
                    <div class="form-group">
                        <label>About (short)</label>
                        <textarea name="about_short" id="aboutShort" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Founded Year</label>
                        <input type="number" name="founded_year" id="foundedYear" min="2000" max="2030">
                    </div>
                    <button type="submit" class="btn-primary">Save Company Info</button>
                </form>
            </div>

            <!-- Contact Details -->
            <div class="section-card">
                <div class="section-card-header"><h2>Contact Details</h2></div>
                <form id="contactForm" class="settings-form">
                    <div class="form-group">
                        <label>Address Line 1</label>
                        <input type="text" name="address1" id="address1">
                    </div>
                    <div class="form-group">
                        <label>Address Line 2</label>
                        <input type="text" name="address2" id="address2">
                    </div>
                    <div class="form-group">
                        <label>Primary Email</label>
                        <input type="email" name="email_primary" id="emailPrimary">
                    </div>
                    <div class="form-group">
                        <label>Support Email</label>
                        <input type="email" name="email_support" id="emailSupport">
                    </div>
                    <div class="form-group">
                        <label>Primary Phone</label>
                        <input type="text" name="phone_primary" id="phonePrimary">
                    </div>
                    <div class="form-group">
                        <label>Secondary Phone</label>
                        <input type="text" name="phone_secondary" id="phoneSecondary">
                    </div>
                    <div class="form-group">
                        <label>Business Hours</label>
                        <input type="text" name="business_hours" id="businessHours">
                    </div>
                    <button type="submit" class="btn-primary">Save Contact Info</button>
                </form>
            </div>

            <!-- Stats -->
            <div class="section-card">
                <div class="section-card-header"><h2>Homepage Stats</h2></div>
                <form id="statsForm" class="settings-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Clients (e.g. 500+)</label>
                            <input type="text" name="stat_clients" id="statClients">
                        </div>
                        <div class="form-group">
                            <label>Years Experience</label>
                            <input type="text" name="stat_years" id="statYears">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Team Size</label>
                            <input type="text" name="stat_team" id="statTeam">
                        </div>
                        <div class="form-group">
                            <label>Satisfaction Rate</label>
                            <input type="text" name="stat_satisfaction" id="statSatisfaction">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">Save Stats</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="section-card">
                <div class="section-card-header"><h2>Change Admin Password</h2></div>
                <form id="passwordForm" class="settings-form">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" id="currentPassword" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" id="newPassword" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirmPassword" required>
                    </div>
                    <button type="submit" class="btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="toast" class="toast"></div>
<script src="admin.js"></script>
<script>
document.addEventListener('DOMContentLoaded', loadSettings);

function loadSettings() {
    fetch('api.php?action=get_settings')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.settings;
                setVal('companyName', s.company_name);
                setVal('tagline', s.tagline);
                setVal('aboutShort', s.about_short);
                setVal('foundedYear', s.founded_year);
                setVal('address1', s.address1);
                setVal('address2', s.address2);
                setVal('emailPrimary', s.email_primary);
                setVal('emailSupport', s.email_support);
                setVal('phonePrimary', s.phone_primary);
                setVal('phoneSecondary', s.phone_secondary);
                setVal('businessHours', s.business_hours);
                setVal('statClients', s.stat_clients);
                setVal('statYears', s.stat_years);
                setVal('statTeam', s.stat_team);
                setVal('statSatisfaction', s.stat_satisfaction);
            }
        });
}

function setVal(id, val) {
    const el = document.getElementById(id);
    if (el) el.value = val || '';
}

function saveForm(formId, fields) {
    const payload = {};
    fields.forEach(f => {
        const el = document.getElementById(f.id);
        if (el) payload[f.key] = el.value;
    });
    return fetch('api.php?action=update_settings', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
    }).then(r => r.json());
}

document.getElementById('companyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveForm('companyForm', [
        {id:'companyName', key:'company_name'},
        {id:'tagline', key:'tagline'},
        {id:'aboutShort', key:'about_short'},
        {id:'foundedYear', key:'founded_year'}
    ]).then(d => showToast(d.success ? 'Company info saved!' : 'Error', !d.success));
});

document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveForm('contactForm', [
        {id:'address1', key:'address1'},
        {id:'address2', key:'address2'},
        {id:'emailPrimary', key:'email_primary'},
        {id:'emailSupport', key:'email_support'},
        {id:'phonePrimary', key:'phone_primary'},
        {id:'phoneSecondary', key:'phone_secondary'},
        {id:'businessHours', key:'business_hours'}
    ]).then(d => showToast(d.success ? 'Contact info saved!' : 'Error', !d.success));
});

document.getElementById('statsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveForm('statsForm', [
        {id:'statClients', key:'stat_clients'},
        {id:'statYears', key:'stat_years'},
        {id:'statTeam', key:'stat_team'},
        {id:'statSatisfaction', key:'stat_satisfaction'}
    ]).then(d => showToast(d.success ? 'Stats saved!' : 'Error', !d.success));
});

document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const np = document.getElementById('newPassword').value;
    const cp = document.getElementById('confirmPassword').value;
    if (np !== cp) { showToast('Passwords do not match!', true); return; }
    fetch('api.php?action=change_password', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            current_password: document.getElementById('currentPassword').value,
            new_password: np
        })
    }).then(r => r.json()).then(d => {
        showToast(d.success ? 'Password updated!' : (d.error || 'Error'), !d.success);
        if (d.success) document.getElementById('passwordForm').reset();
    });
});
</script>
</body>
</html>
