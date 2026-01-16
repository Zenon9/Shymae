<?php
session_start();
require_once 'db.php'; 


if(isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_POST['admin_id'] ?? '';
    $password = $_POST['password'] ?? '';
    

    $errors = [];
    
    if(empty($admin_id)) {
        $errors[] = "Admin ID is required";
    }
    
    if(empty($password)) {
        $errors[] = "Password is required";
    }
    
    if(empty($errors)) {
$stmt = $pdo->prepare("SELECT * FROM admin WHERE admin_id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if($admin && password_verify($password, $admin['password'])) {

    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['logged_in'] = true;
            
            header('Location: index.php?page=dashboard');
            exit();
        } else {
            $errors[] = "Invalid Admin ID or Password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DLSJBC CSS Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/colors.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/images/logo.png">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-branding">
                <div class="auth-logo">
                    <div class="auth-logo-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <div class="auth-logo-text">
                        <h1>DLSJBC CSS</h1>
                        <p>Computer Lab Inventory System</p>
                    </div>
                </div>
                
                <div class="auth-features">
                    <div class="feature-item">
                        <i class="fas fa-laptop"></i>
                        <h3>Equipment Tracking</h3>
                        <p>Monitor all lab equipment in real-time</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-tools"></i>
                        <h3>Maintenance Management</h3>
                        <p>Schedule and track equipment maintenance</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <h3>Analytics Dashboard</h3>
                        <p>Get insights with comprehensive reports</p>
                    </div>
                </div>
                
                <div class="auth-quote">
                    <p>"Efficient management of computer lab resources for enhanced learning experience."</p>
                </div>
            </div>
            <div class="auth-form-container">
                <div class="auth-form-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to your account to continue</p>
                </div>
                
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $errors[0]; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['registered']) && $_GET['registered'] == 'success'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        Registration successful! Please login.
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        You have been successfully logged out.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form">
                    <div class="form-group">
                        <label for="admin_id" class="form-label">
                            <i class="fas fa-user"></i> Admin ID
                        </label>
                        <input 
                            type="text" 
                            id="admin_id" 
                            name="admin_id" 
                            class="form-control" 
                            placeholder="Enter your Admin ID"
                            value="<?php echo htmlspecialchars($_POST['admin_id'] ?? ''); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-input">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-control" 
                                placeholder="Enter your password"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group remember-forgot">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p>Don't have an account? <a href="register.php">Contact Administrator</a></p>
                    <p class="copyright">© 2024 DLSJBC CSS. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if(passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        document.querySelector('.auth-form').addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>