<?php
require_once 'auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/save_message.php';
require_once __DIR__ . '/../functions/get_services.php';
require_once __DIR__ . '/../functions/get_team.php';
require_once __DIR__ . '/../functions/get_settings.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Handle message operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete_message') {
        $msg_id = intval($_POST['message_id'] ?? 0);
        if ($msg_id > 0 && deleteMessage($msg_id)) {
            $delete_success = true;
        }
    }
    
    if ($action === 'mark_read') {
        $msg_id = intval($_POST['message_id'] ?? 0);
        if ($msg_id > 0) {
            markMessageAsRead($msg_id);
        }
    }
}

// Get statistics
$unread_count = getUnreadMessageCount();
$total_messages = getMessageCount();
$services = getAllServices();
$team = getAllTeamMembers();
$settings = getSettings();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – FiveOutBound</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: #0f1419;
            color: #e0e0e0;
        }
        
        .dashboard-wrapper {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            background: #1a1f2e;
            border-right: 1px solid #2a2f3e;
            padding: 2rem 0;
            overflow-y: auto;
        }
        
        .sidebar-logo {
            padding: 0 1.5rem 2rem;
            text-align: center;
            border-bottom: 1px solid #2a2f3e;
            margin-bottom: 2rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: #d4af37;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin: 0.25rem 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
            color: #a0a0a0;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }
        
        .sidebar-menu a:hover {
            background: rgba(212, 175, 55, 0.1);
            color: #d4af37;
            border-right: 3px solid #d4af37;
        }
        
        .sidebar-menu a.active {
            background: rgba(212, 175, 55, 0.15);
            color: #d4af37;
            border-right: 3px solid #d4af37;
            font-weight: 600;
        }
        
        .menu-divider {
            height: 1px;
            background: #2a2f3e;
            margin: 1rem 0;
        }
        
        .menu-label {
            padding: 0.75rem 1.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #666;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        /* Main Content */
        .main-content {
            display: flex;
            flex-direction: column;
        }
        
        .topbar {
            background: #1a1f2e;
            border-bottom: 1px solid #2a2f3e;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .topbar h1 {
            font-size: 1.8rem;
            color: #fff;
            font-weight: 700;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .logout-btn {
            padding: 0.5rem 1.5rem;
            background: #d32f2f;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s;
            font-size: 0.9rem;
        }
        
        .logout-btn:hover {
            background: #b71c1c;
        }
        
        .content {
            padding: 2rem;
            flex: 1;
            overflow-y: auto;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #1a1f2e 0%, #232a3d 100%);
            border: 1px solid #2a2f3e;
            padding: 1.5rem;
            border-radius: 12px;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            border-color: #d4af37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #d4af37;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #a0a0a0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Card */
        .card {
            background: linear-gradient(135deg, #1a1f2e 0%, #232a3d 100%);
            border: 1px solid #2a2f3e;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .card h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
            font-weight: 700;
        }
        
        .card h3 {
            font-size: 1.2rem;
            margin: 1.5rem 0 1rem;
            color: #d4af37;
            font-weight: 600;
        }
        
        /* Table */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table thead {
            background: rgba(212, 175, 55, 0.05);
            border-bottom: 2px solid #2a2f3e;
        }
        
        .table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #d4af37;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #2a2f3e;
            color: #e0e0e0;
        }
        
        .table tbody tr:hover {
            background: rgba(212, 175, 55, 0.05);
        }
        
        .badge {
            display: inline-block;
            padding: 0.35rem 0.9rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-unread {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }
        
        .badge-read {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background: #d4af37;
            color: #1a1f2e;
        }
        
        .btn-primary:hover {
            background: #e5bf47;
        }
        
        .btn-danger {
            background: #d32f2f;
            color: white;
        }
        
        .btn-danger:hover {
            background: #b71c1c;
        }
        
        .btn-small {
            padding: 0.35rem 0.8rem;
            font-size: 0.8rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .empty-state p {
            font-size: 1rem;
            color: #a0a0a0;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: #1a1f2e;
            border: 1px solid #2a2f3e;
            border-radius: 12px;
            padding: 2rem;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            width: 90%;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
        }
        
        .modal-close {
            font-size: 2rem;
            cursor: pointer;
            color: #666;
            background: none;
            border: none;
            line-height: 1;
        }
        
        .modal-close:hover {
            color: #d4af37;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #d4af37;
        }
        
        .form-group p {
            color: #e0e0e0;
            line-height: 1.6;
            white-space: pre-wrap;
        }
        
        /* Alert */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }
        
        .alert-error {
            background: rgba(211, 47, 47, 0.1);
            border-color: #d32f2f;
            color: #ff6b6b;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a1f2e;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #2a2f3e;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #3a3f4e;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">◆ FiveOutBound Admin</div>
            
            <ul class="sidebar-menu">
                <li><a href="dashboard.php?page=dashboard" class="<?php echo $page === 'dashboard' ? 'active' : ''; ?>">📊 Dashboard</a></li>
                <li><a href="dashboard.php?page=messages" class="<?php echo $page === 'messages' ? 'active' : ''; ?>">💬 Messages</a></li>
                
                <div class="menu-divider"></div>
                <div class="menu-label">Content Management</div>
                
                <li><a href="dashboard.php?page=team" class="<?php echo $page === 'team' ? 'active' : ''; ?>">👥 Team Members</a></li>
                <li><a href="dashboard.php?page=services" class="<?php echo $page === 'services' ? 'active' : ''; ?>">🚀 Services</a></li>
                <li><a href="dashboard.php?page=settings" class="<?php echo $page === 'settings' ? 'active' : ''; ?>">⚙️ Settings</a></li>
                
                <div class="menu-divider"></div>
                <div class="menu-label">Account</div>
                
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <h1><?php 
                    $titles = [
                        'dashboard' => '📊 Dashboard',
                        'messages' => '💬 Messages',
                        'team' => '👥 Team Members',
                        'services' => '🚀 Services',
                        'settings' => '⚙️ Settings'
                    ];
                    echo isset($titles[$page]) ? $titles[$page] : 'Dashboard';
                ?></h1>
                <div class="topbar-right">
                    <span style="color: #a0a0a0;">👤 Admin</span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <!-- Dashboard Home -->
                <?php if ($page === 'dashboard'): ?>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">📨</div>
                            <div class="stat-value"><?php echo $unread_count; ?></div>
                            <div class="stat-label">Unread Messages</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">💬</div>
                            <div class="stat-value"><?php echo $total_messages; ?></div>
                            <div class="stat-label">Total Messages</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">🚀</div>
                            <div class="stat-value"><?php echo count($services); ?></div>
                            <div class="stat-label">Services</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">👥</div>
                            <div class="stat-value"><?php echo count($team); ?></div>
                            <div class="stat-label">Team Members</div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h2>Recent Contact Submissions</h2>
                        <?php 
                        $recent_messages = getAllMessages(5, 0);
                        if (count($recent_messages) > 0):
                        ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_messages as $msg): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['service']); ?></td>
                                        <td><?php echo htmlspecialchars(date('M d, Y', strtotime($msg['created_at']))); ?></td>
                                        <td><span class="badge <?php echo ($msg['status'] === 'unread' ? 'badge-unread' : 'badge-read'); ?>"><?php echo htmlspecialchars($msg['status']); ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p style="text-align: center; margin-top: 1.5rem;"><a href="dashboard.php?page=messages" style="color: #d4af37; text-decoration: none; font-weight: 600;">View all messages →</a></p>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>📬 No messages yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                
                <!-- Messages Page -->
                <?php elseif ($page === 'messages'): ?>
                    <div class="card">
                        <?php 
                        $all_messages = getAllMessages(50, 0);
                        if (count($all_messages) > 0):
                        ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_messages as $msg): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['service']); ?></td>
                                        <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($msg['created_at']))); ?></td>
                                        <td><span class="badge <?php echo ($msg['status'] === 'unread' ? 'badge-unread' : 'badge-read'); ?>"><?php echo htmlspecialchars($msg['status']); ?></span></td>
                                        <td>
                                            <button class="btn btn-primary btn-small" onclick="viewMessage(<?php echo $msg['id']; ?>)">View</button>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_message">
                                                <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Delete this message?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>📬 No messages received yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                
                <!-- Team Page -->
                <?php elseif ($page === 'team'): ?>
                    <div class="card">
                        <?php foreach ($team as $member): ?>
                        <div style="padding: 1.5rem; border: 1px solid #2a2f3e; border-radius: 8px; margin-bottom: 1.5rem; background: rgba(0,0,0,0.2);">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h3><?php echo htmlspecialchars($member['name']); ?></h3>
                                    <p style="color: #a0a0a0; font-size: 0.95rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($member['role']); ?></p>
                                    <p style="font-size: 0.9rem; color: #888;"><?php echo htmlspecialchars($member['credentials']); ?></p>
                                </div>
                                <span style="font-size: 2.5rem;"><?php echo htmlspecialchars($member['icon']); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                
                <!-- Services Page -->
                <?php elseif ($page === 'services'): ?>
                    <div class="card">
                        <?php foreach ($services as $service): ?>
                        <div style="padding: 1.5rem; border: 1px solid #2a2f3e; border-radius: 8px; margin-bottom: 1.5rem; background: rgba(0,0,0,0.2);">
                            <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                            <p style="color: #d4af37; font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($service['tag']); ?></p>
                            <p style="color: #a0a0a0; margin-bottom: 1rem;"><?php echo htmlspecialchars(substr($service['description'], 0, 150) . '...'); ?></p>
                            <strong style="color: #d4af37;">Offerings:</strong>
                            <ul style="margin-left: 1rem; margin-top: 0.5rem;">
                                <?php foreach (array_slice($service['offerings'], 0, 3) as $offering): ?>
                                <li style="color: #a0a0a0; font-size: 0.9rem;">• <?php echo htmlspecialchars($offering['title']); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endforeach; ?>
                    </div>
                
                <!-- Settings Page -->
                <?php elseif ($page === 'settings'): ?>
                    <div class="card">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                            <div>
                                <h3>Company Information</h3>
                                <p><strong style="color: #d4af37;">Name:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['company_name']); ?></span></p>
                                <p style="margin-top: 1rem;"><strong style="color: #d4af37;">Founded:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['founded_year']); ?></span></p>
                                <p style="margin-top: 1rem;"><strong style="color: #d4af37;">Location:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['address1']); ?><br><?php echo htmlspecialchars($settings['address2']); ?></span></p>
                            </div>
                            <div>
                                <h3>Contact Details</h3>
                                <p><strong style="color: #d4af37;">Email:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['email_primary']); ?></span></p>
                                <p style="margin-top: 1rem;"><strong style="color: #d4af37;">Phone:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['phone_primary']); ?></span></p>
                                <p style="margin-top: 1rem;"><strong style="color: #d4af37;">Hours:</strong><br><span style="color: #a0a0a0;"><?php echo htmlspecialchars($settings['business_hours']); ?></span></p>
                            </div>
                        </div>
                    </div>
                
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Message Details</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="messageDetails"></div>
        </div>
    </div>
    
    <script>
        function viewMessage(messageId) {
            fetch('api.php?action=get_message&id=' + messageId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const msg = data.data;
                        const html = `
                            <div class="form-group">
                                <label>From:</label>
                                <p>${escapeHtml(msg.first_name + ' ' + msg.last_name)}</p>
                            </div>
                            <div class="form-group">
                                <label>Email:</label>
                                <p><a href="mailto:${escapeHtml(msg.email)}" style="color: #d4af37;">${escapeHtml(msg.email)}</a></p>
                            </div>
                            <div class="form-group">
                                <label>Phone:</label>
                                <p>${escapeHtml(msg.phone || 'Not provided')}</p>
                            </div>
                            <div class="form-group">
                                <label>Service:</label>
                                <p>${escapeHtml(msg.service)}</p>
                            </div>
                            <div class="form-group">
                                <label>Date:</label>
                                <p>${escapeHtml(msg.created_at)}</p>
                            </div>
                            <div class="form-group">
                                <label>Message:</label>
                                <p style="border: 1px solid #2a2f3e; padding: 1rem; border-radius: 6px; background: rgba(0,0,0,0.2);">${escapeHtml(msg.message)}</p>
                            </div>
                        `;
                        document.getElementById('messageDetails').innerHTML = html;
                        document.getElementById('messageModal').classList.add('active');
                        
                        // Mark as read
                        if (msg.status === 'unread') {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.innerHTML = '<input type="hidden" name="action" value="mark_read"><input type="hidden" name="message_id" value="' + messageId + '">';
                            form.style.display = 'none';
                            document.body.appendChild(form);
                            form.submit();
                        }
                    }
                });
        }
        
        function closeModal() {
            document.getElementById('messageModal').classList.remove('active');
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, m => map[m]);
        }
        
        // Close modal when clicking outside
        document.getElementById('messageModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>

