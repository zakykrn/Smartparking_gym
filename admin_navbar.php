<nav class="admin-navbar">
    <div class="navbar-brand">
        <span class="brand-icon">🚗</span>
        <span class="brand-text">Admin Parkir</span>
    </div>
    <div class="navbar-menu">
        <a href="admin_dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : ''; ?>">
            Dashboard
        </a>
        <a href="admin_data.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin_data.php' ? 'active' : ''; ?>">
            Data Parkir
        </a>
        <a href="admin_settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin_settings.php' ? 'active' : ''; ?>">
            Pengaturan
        </a>
        <div class="nav-user">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
            <a href="admin_logout.php" class="nav-link logout">Logout</a>
        </div>
    </div>
</nav>

