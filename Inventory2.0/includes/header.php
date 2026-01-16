<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="header">
    <button class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="logo">
        <div class="logo-icon">
            <i class="fas fa-desktop"></i>
        </div>
        <div class="logo-text">
            <h1>DLSJBC Computer Lab</h1>
            <p>CSS Inventory Management System</p>
        </div>
    </div>
    
    <div class="user-info">
        <div class="notification-bell">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">3</span>
        </div>
        
        <div class="user-profile" onclick="toggleDropdown()">
            <div class="user-avatar">
                <?php
                if(isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name'])) {
                    $name_parts = explode(' ', $_SESSION['admin_name']);
                    $initials = '';
                    foreach($name_parts as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                        if(strlen($initials) >= 2) break;
                    }
                    echo $initials;
                } else {
                    echo 'GU';
                }
                ?>
            </div>
            <div class="user-details">
                <p><?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Guest User'; ?></p>
                <p><?php echo isset($_SESSION['admin_role']) ? htmlspecialchars($_SESSION['admin_role']) : 'No Role'; ?></p>
            </div>
            <i class="fas fa-chevron-down"></i>
            
            <div class="user-dropdown-menu" id="userDropdown">
                <a href="?page=profile"><i class="fas fa-user"></i> My Profile</a>
                <a href="?page=settings"><i class="fas fa-cog"></i> Settings</a>
                <div class="dropdown-divider"></div>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</header>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}


window.onclick = function(event) {
    if (!event.target.closest('.user-profile')) {
        const dropdowns = document.getElementsByClassName("user-dropdown-menu");
        for (let i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].classList.contains('show')) {
                dropdowns[i].classList.remove('show');
            }
        }
    }
}
</script>

<style>
.user-profile {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem;
    border-radius: var(--radius);
    transition: var(--transition);
}

.user-profile:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
}

.user-dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background-color: var(--pure-white);
    min-width: 200px;
    box-shadow: var(--shadow-lg);
    border-radius: var(--radius);
    padding: 0.5rem 0;
    margin-top: 0.5rem;
    z-index: 1000;
    border: 1px solid var(--silver-dark);
}

.user-dropdown-menu.show {
    display: block;
    animation: fadeIn 0.2s ease;
}

.user-dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: var(--text-dark);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
}

.user-dropdown-menu a:hover {
    background-color: var(--silver);
    color: var(--primary-green);
}

.user-dropdown-menu a i {
    width: 20px;
    text-align: center;
    color: var(--text-light);
}

.user-dropdown-menu a:hover i {
    color: var(--primary-green);
}

.dropdown-divider {
    height: 1px;
    background-color: var(--silver-dark);
    margin: 0.5rem 0;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>