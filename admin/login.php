<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: ' . SITE_URL . '/admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful - use consistent session variable names
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();
                
                header('Location: ' . SITE_URL . '/admin/index.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        } catch (PDOException $e) {
            $error = 'Database error occurred';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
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
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="<?php echo SITE_URL; ?>/assets/images/kokoklogo.png" alt="KOKOK Logo">
                <h3>Admin Panel</h3>
                <p class="mb-0"><?php echo SITE_NAME; ?></p>
            </div>
            <div class="login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['timeout'])): ?>
                    <div class="alert alert-warning" role="alert">
                        <i class="fas fa-clock"></i> Your session has expired. Please login again.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($username ?? ''); ?>" required autofocus>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="button" class="toggle-password input-group-text">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-danger btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="<?php echo SITE_URL; ?>/staff/login.php" class="text-muted">
                        <i class="fas fa-arrow-left"></i> Staff Login
                    </a>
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
