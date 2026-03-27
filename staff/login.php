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
            background: linear-gradient(135deg, #F4E04D 0%, #FFD700 100%);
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
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            border: 4px solid #8B4513;
        }
        .login-header {
            background: linear-gradient(135deg, #DC143C 0%, #B91326 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .login-header img {
            width: 150px;
            height: auto;
            margin-bottom: 15px;
            background: white;
            padding: 10px;
            border-radius: 50%;
            border: 3px solid #F4E04D;
        }
        .login-header h3 {
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .login-body {
            padding: 40px;
            background: linear-gradient(to bottom, #FFF8DC, #FFFACD);
        }
        .form-label {
            color: #8B4513;
            font-weight: 600;
        }
        .input-group-text {
            background-color: #DC143C;
            color: white;
            border: 2px solid #8B4513;
            padding: 12px 16px;
            font-size: 1.1rem;
        }
        .form-control {
            border: 2px solid #F4E04D;
            padding: 12px 16px;
            font-size: 1.1rem;
        }
        .form-control:focus {
            border-color: #DC143C;
            box-shadow: 0 0 0 0.2rem rgba(220, 20, 60, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #DC143C 0%, #B91326 100%);
            border: 3px solid #8B4513;
            color: white;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #B91326 0%, #A01120 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 20, 60, 0.3);
        }
        .alert {
            border: 2px solid;
            font-weight: 500;
        }
        .alert-danger {
            background-color: #FFE5E5;
            border-color: #DC143C;
            color: #8B0000;
        }
        .alert-warning {
            background-color: #FFF8E1;
            border-color: #FFA500;
            color: #8B4513;
        }
        /* Hide native browser password reveal button */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
        .toggle-password {
            background-color: #DC143C;
            border: 2px solid #8B4513;
            color: white;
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
            background-color: #B91326;
            color: white;
        }
        a {
            color: #8B4513;
            font-weight: 600;
        }
        a:hover {
            color: #DC143C;
        }
        .default-login {
            background: white;
            padding: 10px;
            border-radius: 8px;
            border: 2px solid #F4E04D;
            color: #8B4513;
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
