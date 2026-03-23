<?php
require_once 'auth.php';
$viewId = isset($_GET['view']) ? (int)$_GET['view'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages – FiveOutBound Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1>Contact Messages</h1>
            <p>All submissions from your website contact form.</p>
        </div>

        <!-- Filters -->
        <div class="filters-bar">
            <input type="text" id="searchInput" placeholder="Search by name, email, message..." class="filter-input">
            <select id="filterService" class="filter-select">
                <option value="">All Services</option>
                <option value="bpo">BPO</option>
                <option value="it">IT</option>
                <option value="kpo">KPO</option>
                <option value="rpo">RPO</option>
                <option value="va">Virtual Assistant</option>
                <option value="callcenter">Call Center</option>
                <option value="other">Other</option>
            </select>
            <select id="filterStatus" class="filter-select">
                <option value="">All Status</option>
                <option value="unread">Unread</option>
                <option value="read">Read</option>
            </select>
            <button onclick="exportCSV()" class="btn-export">⬇ Export CSV</button>
        </div>

        <div class="messages-layout" id="messagesLayout">
            <!-- Messages List -->
            <div class="messages-list-panel" id="messagesListPanel">
                <div id="messagesList">
                    <div class="table-loading">Loading messages...</div>
                </div>
            </div>

            <!-- Message Detail -->
            <div class="message-detail-panel" id="messageDetailPanel" style="display:none;">
                <div class="detail-header">
                    <button onclick="closeDetail()" class="btn-back">← Back</button>
                    <div class="detail-actions">
                        <button onclick="markCurrentRead()" class="btn-sm btn-outline" id="btnMarkRead">Mark as Read</button>
                        <button onclick="deleteCurrentMessage()" class="btn-sm btn-danger">Delete</button>
                    </div>
                </div>
                <div id="messageDetailContent"></div>
            </div>
        </div>
    </div>
</div>

<script src="admin.js"></script>
<script>
let allMessages = [];
let currentMessageId = null;

document.addEventListener('DOMContentLoaded', function() {
    loadMessages();
    document.getElementById('searchInput').addEventListener('input', renderList);
    document.getElementById('filterService').addEventListener('change', renderList);
    document.getElementById('filterStatus').addEventListener('change', renderList);
    <?php if ($viewId): ?>
    // Auto-open message from URL param
    setTimeout(() => openMessage(<?= $viewId ?>), 500);
    <?php endif; ?>
});

function loadMessages() {
    fetch('api.php?action=get_messages')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                allMessages = data.messages;
                renderList();
            }
        })
        .catch(() => {
            document.getElementById('messagesList').innerHTML = '<div class="table-empty">Failed to load messages.</div>';
        });
}

function renderList() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const service = document.getElementById('filterService').value;
    const status = document.getElementById('filterStatus').value;

    let filtered = allMessages.filter(m => {
        const matchSearch = !search ||
            (m.first_name + ' ' + m.last_name).toLowerCase().includes(search) ||
            m.email.toLowerCase().includes(search) ||
            (m.message || '').toLowerCase().includes(search);
        const matchService = !service || m.service === service;
        const matchStatus = !status || (status === 'unread' ? !m.is_read : m.is_read);
        return matchSearch && matchService && matchStatus;
    });

    const container = document.getElementById('messagesList');
    if (filtered.length === 0) {
        container.innerHTML = '<div class="table-empty">No messages match your filters.</div>';
        return;
    }

    container.innerHTML = filtered.map(m => `
        <div class="message-row ${m.is_read ? '' : 'unread'} ${currentMessageId === m.id ? 'active' : ''}" onclick="openMessage(${m.id})">
            <div class="message-row-top">
                <span class="message-sender">${escHtml(m.first_name + ' ' + m.last_name)}</span>
                <span class="message-date">${formatDate(m.submitted_at)}</span>
            </div>
            <div class="message-row-sub">
                <span class="message-email">${escHtml(m.email)}</span>
                <span class="badge badge-sm">${escHtml(m.service || '—')}</span>
            </div>
            <div class="message-preview">${escHtml((m.message || '').substring(0, 80))}${m.message?.length > 80 ? '…' : ''}</div>
            ${!m.is_read ? '<span class="unread-dot"></span>' : ''}
        </div>
    `).join('');
}

function openMessage(id) {
    currentMessageId = id;
    const m = allMessages.find(msg => msg.id === id);
    if (!m) return;

    // Mark as read via API
    if (!m.is_read) {
        fetch('api.php?action=mark_read', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        }).then(() => {
            m.is_read = true;
            renderList();
        });
    }

    document.getElementById('btnMarkRead').textContent = m.is_read ? 'Mark as Unread' : 'Mark as Read';

    const detail = document.getElementById('messageDetailContent');
    detail.innerHTML = `
        <div class="message-detail-card">
            <div class="detail-meta">
                <div class="detail-field"><span class="detail-label">From</span><span class="detail-val">${escHtml(m.first_name + ' ' + m.last_name)}</span></div>
                <div class="detail-field"><span class="detail-label">Email</span><a href="mailto:${escHtml(m.email)}" class="detail-val link">${escHtml(m.email)}</a></div>
                ${m.phone ? `<div class="detail-field"><span class="detail-label">Phone</span><a href="tel:${escHtml(m.phone)}" class="detail-val link">${escHtml(m.phone)}</a></div>` : ''}
                ${m.company ? `<div class="detail-field"><span class="detail-label">Company</span><span class="detail-val">${escHtml(m.company)}</span></div>` : ''}
                <div class="detail-field"><span class="detail-label">Service</span><span class="badge">${escHtml(m.service || '—')}</span></div>
                ${m.budget ? `<div class="detail-field"><span class="detail-label">Budget</span><span class="detail-val">${escHtml(m.budget)}</span></div>` : ''}
                <div class="detail-field"><span class="detail-label">Submitted</span><span class="detail-val">${formatDateFull(m.submitted_at)}</span></div>
            </div>
            <div class="detail-message">
                <div class="detail-label">Message</div>
                <div class="detail-message-body">${escHtml(m.message || '')}</div>
            </div>
            <div class="detail-reply">
                <a href="mailto:${escHtml(m.email)}?subject=Re: Your inquiry with FiveOutBound&body=Dear ${escHtml(m.first_name)},%0D%0A%0D%0AThank you for contacting FiveOutBound.%0D%0A%0D%0A" class="btn-primary">Reply via Email</a>
            </div>
        </div>
    `;

    document.getElementById('messageDetailPanel').style.display = 'block';
    document.getElementById('messagesLayout').classList.add('detail-open');
    renderList();
}

function closeDetail() {
    currentMessageId = null;
    document.getElementById('messageDetailPanel').style.display = 'none';
    document.getElementById('messagesLayout').classList.remove('detail-open');
    renderList();
}

function markCurrentRead() {
    if (!currentMessageId) return;
    const m = allMessages.find(msg => msg.id === currentMessageId);
    const newStatus = !m.is_read;
    fetch('api.php?action=mark_read', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: currentMessageId, value: newStatus})
    }).then(() => {
        m.is_read = newStatus;
        document.getElementById('btnMarkRead').textContent = newStatus ? 'Mark as Unread' : 'Mark as Read';
        renderList();
    });
}

function deleteCurrentMessage() {
    if (!currentMessageId || !confirm('Delete this message?')) return;
    fetch('api.php?action=delete_message', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: currentMessageId})
    }).then(() => {
        allMessages = allMessages.filter(m => m.id !== currentMessageId);
        closeDetail();
    });
}

function exportCSV() {
    const headers = ['ID','First Name','Last Name','Email','Phone','Company','Service','Budget','Message','Submitted'];
    const rows = allMessages.map(m => [
        m.id, m.first_name, m.last_name, m.email, m.phone||'', m.company||'', m.service||'', m.budget||'', (m.message||'').replace(/\n/g,' '), m.submitted_at
    ].map(v => `"${String(v).replace(/"/g,'""')}"`).join(','));
    const csv = [headers.join(','), ...rows].join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv], {type:'text/csv'}));
    a.download = 'fiveoutbound_messages.csv';
    a.click();
}

function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}

function formatDate(str) {
    if (!str) return '—';
    return new Date(str).toLocaleDateString('en-US', {month:'short', day:'numeric'});
}

function formatDateFull(str) {
    if (!str) return '—';
    return new Date(str).toLocaleString('en-US', {month:'long', day:'numeric', year:'numeric', hour:'2-digit', minute:'2-digit'});
}
</script>
</body>
</html>
