<nav class="sidebar">
    <ul class="sidebar-menu">
        <li class="menu-section">
            <div class="menu-section-title">Dashboard</div>
            <a href="?page=dashboard" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Overview</span>
            </a>
        </li>
        
        <li class="menu-section">
            <div class="menu-section-title">Components</div>
            <a href="?page=components" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'components') ? 'active' : ''; ?>">
                <i class="fas fa-microchip"></i>
                <span>All Components</span>
                <span class="menu-badge">45</span>
            </a>
            <a href="?page=inventory" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'inventory') ? 'active' : ''; ?>">
                <i class="fas fa-boxes"></i>
                <span>Inventory</span>
            </a>
            <a href="?page=categories" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'categories') ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>
        </li>
        
        <li class="menu-section">
            <div class="menu-section-title">Stock Management</div>
            <a href="?page=add-stock" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'add-stock') ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle"></i>
                <span>Add Stock</span>
            </a>
            <a href="?page=remove-stock" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'remove-stock') ? 'active' : ''; ?>">
                <i class="fas fa-minus-circle"></i>
                <span>Remove Stock</span>
            </a>
        </li>
        
        <li class="menu-section">
            <div class="menu-section-title">Management</div>
            <a href="?page=suppliers" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'suppliers') ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i>
                <span>Suppliers</span>
            </a>
            <a href="?page=maintenance" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'maintenance') ? 'active' : ''; ?>">
                <i class="fas fa-tools"></i>
                <span>Maintenance</span>
                <span class="menu-badge">5</span>
            </a>
            <a href="?page=reports" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'reports') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Reports</span>
            </a>
        </li>
        
        <li class="menu-section">
            <div class="menu-section-title">Account</div>
            <a href="?page=login" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'login') ? 'active' : ''; ?>">
                <i class="fas fa-sign-in-alt"></i>
                <span>Login</span>
            </a>
            <a href="?page=register" class="menu-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'register') ? 'active' : ''; ?>">
                <i class="fas fa-user-plus"></i>
                <span>Register</span>
            </a>
        </li>
    </ul>
</nav>