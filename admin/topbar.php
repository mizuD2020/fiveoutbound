<header class="admin-topbar">
    <button class="sidebar-toggle" onclick="document.querySelector('.admin-sidebar').classList.toggle('open')">☰</button>
    <div class="topbar-right">
        <div class="topbar-user">
            <span class="user-avatar">👤</span>
            <span class="user-name"><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span>
        </div>
        <a href="logout.php" class="topbar-logout">Logout</a>
    </div>
</header>
