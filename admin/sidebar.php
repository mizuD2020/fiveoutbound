<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <span class="logo-icon">◆</span>
        <span class="logo-text">FiveOutBound</span>
        <span class="sidebar-sub">Admin</span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="messages.php" class="nav-item <?= $currentPage === 'messages' ? 'active' : '' ?>">
            <span class="nav-icon">📬</span> Messages
            <?php
            // Load unread count from JSON
            $messagesFile = __DIR__ . '/data/messages.json';
            if (file_exists($messagesFile)) {
                $msgs = json_decode(file_get_contents($messagesFile), true) ?? [];
                $unread = count(array_filter($msgs, fn($m) => !$m['is_read']));
                if ($unread > 0) echo "<span class='nav-badge'>$unread</span>";
            }
            ?>
        </a>
        <a href="team.php" class="nav-item <?= $currentPage === 'team' ? 'active' : '' ?>">
            <span class="nav-icon">👥</span> Team
        </a>
        <a href="services.php" class="nav-item <?= $currentPage === 'services' ? 'active' : '' ?>">
            <span class="nav-icon">⚙️</span> Services
        </a>
        <a href="settings.php" class="nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <span class="nav-icon">🔧</span> Settings
        </a>
        <div class="nav-divider"></div>
        <a href="../index.php" target="_blank" class="nav-item">
            <span class="nav-icon">🌐</span> View Site
        </a>
        <a href="logout.php" class="nav-item nav-logout">
            <span class="nav-icon">🚪</span> Logout
        </a>
    </nav>
</aside>
