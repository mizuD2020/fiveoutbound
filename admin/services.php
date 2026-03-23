<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management – FiveOutBound Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1>Services Manager</h1>
            <p>Edit service titles, descriptions, and offerings. Changes reflect on the public website.</p>
            <button onclick="openAddServiceModal()" class="btn-primary">+ Add Service</button>
        </div>

        <div id="servicesList" class="services-admin-list">
            <div class="table-loading">Loading services...</div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="serviceModal" class="modal-overlay" style="display:none;">
    <div class="modal-box modal-box-lg">
        <div class="modal-header">
            <h2 id="serviceModalTitle">Edit Service</h2>
            <button onclick="closeModal()" class="modal-close">✕</button>
        </div>
        <form id="serviceForm" class="modal-form">
            <input type="hidden" id="serviceId" name="id">
            <div class="form-row">
                <div class="form-group">
                    <label>Service Name *</label>
                    <input type="text" id="serviceName" name="name" required>
                </div>
                <div class="form-group">
                    <label>Tag Label</label>
                    <input type="text" id="serviceTag" name="tag" placeholder="e.g. Business Process Outsourcing">
                </div>
            </div>
            <div class="form-group">
                <label>Short Description *</label>
                <textarea id="serviceDesc" name="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Section Heading (e.g. "What We Offer")</label>
                <input type="text" id="serviceBenefitsHeading" name="benefits_heading">
            </div>
            <div class="form-group">
                <label>Offerings (one per line, format: Title - Description)</label>
                <textarea id="serviceOfferings" name="offerings" rows="8" placeholder="Customer Support Excellence - Multi-channel customer service&#10;Back Office Operations - Efficient data processing"></textarea>
            </div>
            <div class="form-group">
                <label>Stats (format: value|label, one per line, max 3)</label>
                <textarea id="serviceStats" name="stats" rows="3" placeholder="40%|Average Cost Reduction&#10;24/7|Support Coverage&#10;98%|SLA Compliance"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div id="toast" class="toast"></div>
<script src="admin.js"></script>
<script>
let servicesData = [];

document.addEventListener('DOMContentLoaded', loadServices);

function loadServices() {
    fetch('api.php?action=get_services')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                servicesData = data.services;
                renderServices();
            }
        });
}

function renderServices() {
    const list = document.getElementById('servicesList');
    if (!servicesData.length) {
        list.innerHTML = '<div class="table-empty">No services found.</div>';
        return;
    }
    list.innerHTML = servicesData.map(s => `
        <div class="service-admin-card">
            <div class="service-admin-info">
                <span class="service-admin-tag">${escHtml(s.tag || '')}</span>
                <h3>${escHtml(s.name)}</h3>
                <p>${escHtml((s.description || '').substring(0, 120))}...</p>
                <div class="service-admin-stats">
                    ${(s.stats || []).map(st => `<span class="stat-pill">${escHtml(st.value)} <em>${escHtml(st.label)}</em></span>`).join('')}
                </div>
            </div>
            <button onclick='openEditModal(${JSON.stringify(s)})' class="btn-sm btn-outline">Edit</button>
            <button onclick="deleteService(${s.id})" class="btn-sm btn-danger">Delete</button>
        </div>
    `).join('');
}

function openEditModal(service) {
    document.getElementById('serviceModalTitle').textContent = 'Edit: ' + service.name;
    document.getElementById('serviceId').value = service.id;
    document.getElementById('serviceName').value = service.name || '';
    document.getElementById('serviceTag').value = service.tag || '';
    document.getElementById('serviceDesc').value = service.description || '';
    document.getElementById('serviceBenefitsHeading').value = service.benefits_heading || '';
    document.getElementById('serviceOfferings').value = (service.offerings || []).map(o => o.title + ' - ' + o.desc).join('\n');
    document.getElementById('serviceStats').value = (service.stats || []).map(st => st.value + '|' + st.label).join('\n');
    document.getElementById('serviceModal').style.display = 'flex';
}

function openAddServiceModal() {
    document.getElementById('serviceModalTitle').textContent = 'Add New Service';
    document.getElementById('serviceId').value = '';
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('serviceModal').style.display = 'none';
}

document.getElementById('serviceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const serviceId = document.getElementById('serviceId').value;
    const offeringsRaw = document.getElementById('serviceOfferings').value.trim().split('\n').filter(Boolean);
    const statsRaw = document.getElementById('serviceStats').value.trim().split('\n').filter(Boolean);

    const payload = {
        id: serviceId ? parseInt(serviceId) : null,
        name: document.getElementById('serviceName').value,
        tag: document.getElementById('serviceTag').value,
        description: document.getElementById('serviceDesc').value,
        benefits_heading: document.getElementById('serviceBenefitsHeading').value,
        offerings: offeringsRaw.map(line => {
            const idx = line.indexOf(' - ');
            return idx > -1 ? { title: line.substring(0, idx), desc: line.substring(idx + 3) } : { title: line, desc: '' };
        }),
        stats: statsRaw.map(line => {
            const [value, ...rest] = line.split('|');
            return { value: value.trim(), label: rest.join('|').trim() };
        }).slice(0, 3)
    };

    const action = serviceId ? 'update_service' : 'add_service';
    
    fetch('api.php?action=' + action, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
    }).then(r => r.json()).then(data => {
        if (data.success) {
            closeModal();
            loadServices();
            showToast(serviceId ? 'Service updated!' : 'Service added!');
        } else {
            showToast('Error: ' + (data.error || 'Failed to save service'), true);
        }
    }).catch(err => {
        showToast('Error: ' + err.message, true);
    });
});

function deleteService(id) {
    if (!confirm('Delete this service? This action cannot be undone.')) return;
    fetch('api.php?action=delete_service', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
    }).then(r => r.json()).then(data => {
        if (data.success) {
            loadServices();
            showToast('Service deleted.');
        } else {
            showToast('Error: ' + (data.error || 'Failed to delete service'), true);
        }
    });
}

function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}
</script>
</body>
</html>
