<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect(SITE_URL . '/admin/');
    } else {
        redirect(SITE_URL . '/staff/');
    }
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Set session using loginUser function
                loginUser($user['id'], $user['username'], $user['role'], $user['full_name']);
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect(SITE_URL . '/admin/');
                } else {
                    redirect(SITE_URL . '/staff/');
                }
            } else {
                $error = 'Invalid username or password';
            }
        } catch (Exception $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}

$page_title = 'Staff Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 520px;
            width: 100%;
            padding: 20px;
        }
        .login-card {
            background: #2c3e50;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .login-header {
            background: rgba(0,0,0,0.2);
            color: white;
            padding: 40px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .login-header img {
            width: 150px;
            height: auto;
            margin-bottom: 15px;
            background: white;
            padding: 10px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.2);
        }
        .login-header h3 {
            font-weight: 700;
            color: #ecf0f1;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        }
        .login-header p {
            color: #95a5a6;
        }
        .login-body {
            padding: 40px;
            background: #34495e;
        }
        .form-label {
            color: #bdc3c7;
            font-weight: 600;
        }
        .input-group-text {
            background-color: #2c3e50;
            color: #bdc3c7;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 12px 16px;
            font-size: 1.1rem;
        }
        .form-control {
            background-color: #2c3e50;
            border: 1px solid rgba(255,255,255,0.1);
            color: #ecf0f1;
            padding: 12px 16px;
            font-size: 1.1rem;
        }
        .form-control::placeholder {
            color: #7f8c8d;
        }
        .form-control:focus {
            background-color: #2c3e50;
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            color: #ecf0f1;
        }
        .btn-login {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }
        .alert {
            border: 1px solid;
            font-weight: 500;
        }
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.15);
            border-color: #dc3545;
            color: #f5a8b0;
        }
        .alert-warning {
            background-color: rgba(255, 193, 7, 0.15);
            border-color: #ffc107;
            color: #ffd966;
        }
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        /* Hide native browser password reveal button */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
        .toggle-password {
            background-color: #2c3e50;
            border: 1px solid rgba(255,255,255,0.1);
            color: #bdc3c7;
            cursor: pointer;
            padding: 12px 14px;
            font-size: 1.1rem;
            display: flex !important;
            align-items: center;
            justify-content: center;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .toggle-password:hover {
            color: #ecf0f1;
            background-color: #34495e;
        }
        a {
            color: #95a5a6;
            font-weight: 500;
        }
        a:hover {
            color: #ecf0f1;
        }
        .text-muted {
            color: #95a5a6 !important;
        }
        hr {
            border-color: rgba(255,255,255,0.1);
        }
        .default-login {
            background: #2c3e50;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            color: #ecf0f1;
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="<?php echo SITE_URL; ?>/assets/images/kokoklogo.png" alt="KOKOK Logo">
                <h3>Staff Login</h3>
                <p class="mb-0"><?php echo SITE_NAME; ?></p>
            </div>
            
            <div class="login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['timeout'])): ?>
                    <div class="alert alert-warning alert-dismissible fade show">
                        <i class="fas fa-clock"></i>
                        Your session has expired. Please login again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-user"></i> Username
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="username" class="form-control" 
                                   placeholder="Enter your username" required autofocus>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Enter your password" required>
                            <button type="button" class="toggle-password input-group-text">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <small class="text-muted">
                        <i class="fas fa-lock"></i> Staff & Admin access only
                    </small>
                </div>
                
                <div class="text-center mt-3">
                    <small class="default-login">
                        Default Login: <strong>staff</strong> / <strong>password</strong>
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var group = this.closest('.input-group');
                var input = group.querySelector('input[type="password"], input[type="text"]');
                var icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        });
    </script>
</body>
</html>
