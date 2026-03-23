<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Management – FiveOutBound Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1>Team Management</h1>
            <p>Update team member profiles displayed on the public website.</p>
            <button onclick="openAddModal()" class="btn-primary">+ Add Member</button>
        </div>

        <div id="teamGrid" class="team-admin-grid">
            <div class="table-loading">Loading team data...</div>
        </div>
    </div>
</div>

<!-- Edit/Add Modal -->
<div id="memberModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="modalTitle">Edit Team Member</h2>
            <button onclick="closeModal()" class="modal-close">✕</button>
        </div>
        <form id="memberForm" class="modal-form">
            <input type="hidden" id="memberId" name="id">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="memberName" name="name" required>
                </div>
                <div class="form-group">
                    <label>Role / Title *</label>
                    <input type="text" id="memberRole" name="role" required>
                </div>
            </div>
            <div class="form-group">
                <label>Credentials</label>
                <input type="text" id="memberCredentials" name="credentials" placeholder="e.g. MBA, Harvard • 15+ Years Experience">
            </div>
            <div class="form-group">
                <label>Bio (first paragraph)</label>
                <textarea id="memberBio1" name="bio1" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Bio (second paragraph)</label>
                <textarea id="memberBio2" name="bio2" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Bio (third paragraph)</label>
                <textarea id="memberBio3" name="bio3" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Areas of Expertise (comma-separated)</label>
                <input type="text" id="memberExpertise" name="expertise" placeholder="Strategic Planning, Innovation, Leadership">
            </div>
            <div class="form-group">
                <label>Icon / Emoji</label>
                <input type="text" id="memberIcon" name="icon" placeholder="👔" maxlength="4">
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Save Member</button>
            </div>
        </form>
    </div>
</div>

<div id="toast" class="toast"></div>
<script src="admin.js"></script>
<script>
let teamData = [];

document.addEventListener('DOMContentLoaded', loadTeam);

function loadTeam() {
    fetch('api.php?action=get_team')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                teamData = data.team;
                renderTeam();
            }
        });
}

function renderTeam() {
    const grid = document.getElementById('teamGrid');
    if (!teamData.length) {
        grid.innerHTML = '<div class="table-empty">No team members yet.</div>';
        return;
    }
    grid.innerHTML = teamData.map(m => `
        <div class="team-admin-card">
            <div class="team-admin-icon">${escHtml(m.icon || '👤')}</div>
            <div class="team-admin-info">
                <div class="team-admin-role">${escHtml(m.role)}</div>
                <h3>${escHtml(m.name)}</h3>
                <p class="team-admin-credentials">${escHtml(m.credentials || '')}</p>
                <p class="team-admin-bio">${escHtml((m.bio1 || '').substring(0, 100))}...</p>
            </div>
            <div class="team-admin-actions">
                <button onclick='openEditModal(${JSON.stringify(m)})' class="btn-sm btn-outline">Edit</button>
                <button onclick="deleteMember(${m.id})" class="btn-sm btn-danger">Delete</button>
            </div>
        </div>
    `).join('');
}

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Team Member';
    document.getElementById('memberForm').reset();
    document.getElementById('memberId').value = '';
    document.getElementById('memberModal').style.display = 'flex';
}

function openEditModal(member) {
    document.getElementById('modalTitle').textContent = 'Edit Team Member';
    document.getElementById('memberId').value = member.id;
    document.getElementById('memberName').value = member.name || '';
    document.getElementById('memberRole').value = member.role || '';
    document.getElementById('memberCredentials').value = member.credentials || '';
    document.getElementById('memberBio1').value = member.bio1 || '';
    document.getElementById('memberBio2').value = member.bio2 || '';
    document.getElementById('memberBio3').value = member.bio3 || '';
    document.getElementById('memberExpertise').value = (member.expertise || []).join(', ');
    document.getElementById('memberIcon').value = member.icon || '';
    document.getElementById('memberModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('memberModal').style.display = 'none';
}

document.getElementById('memberForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('memberId').value;
    const payload = {
        id: id ? parseInt(id) : null,
        name: document.getElementById('memberName').value,
        role: document.getElementById('memberRole').value,
        credentials: document.getElementById('memberCredentials').value,
        bio1: document.getElementById('memberBio1').value,
        bio2: document.getElementById('memberBio2').value,
        bio3: document.getElementById('memberBio3').value,
        expertise: document.getElementById('memberExpertise').value.split(',').map(s => s.trim()).filter(Boolean),
        icon: document.getElementById('memberIcon').value,
    };
    const action = id ? 'update_team_member' : 'add_team_member';
    fetch('api.php?action=' + action, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
    }).then(r => r.json()).then(data => {
        if (data.success) {
            closeModal();
            loadTeam();
            showToast('Team member saved!');
        } else {
            showToast('Error: ' + data.error, true);
        }
    });
});

function deleteMember(id) {
    if (!confirm('Delete this team member?')) return;
    fetch('api.php?action=delete_team_member', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
    }).then(() => { loadTeam(); showToast('Member deleted.'); });
}

function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}
</script>
</body>
</html>
