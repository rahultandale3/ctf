<?php
session_start();

// Security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// If already logged in, redirect to dashboard
if(isset($_SESSION['admin']) && isset($_SESSION['token'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize inputs
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate inputs
    if(empty($username) || empty($password)) {
        $error = "Username and password are required";
    } elseif(strlen($username) > 50 || strlen($password) > 100) {
        $error = "Invalid input length";
    } else {
        // Database connection
        try {
            $pdo = new PDO(
                'mysql:host=localhost;dbname=admin_portal;charset=utf8mb4',
                'admin_portal_user',
                'SecurePassword123!',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            
            // Prepare SQL statement with parameterized query
            $stmt = $pdo->prepare("SELECT id, username, password_hash, role, last_login FROM admin_users WHERE username = ? AND active = 1 LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if($user && password_verify($password, $user['password_hash'])) {
                // Successful login
                $_SESSION['admin'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ];
                
                // Generate secure session token
                $_SESSION['token'] = bin2hex(random_bytes(32));
                $_SESSION['login_time'] = time();
                $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                
                // Update last login time
                $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW(), login_count = login_count + 1 WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                // Log login attempt
                $logStmt = $pdo->prepare("INSERT INTO login_logs (user_id, ip_address, success) VALUES (?, ?, 1)");
                $logStmt->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);
                
                header("Location: dashboard.php");
                exit();
            } else {
                // Failed login
                $error = "Invalid credentials";
                
                // Log failed attempt
                try {
                    $logStmt = $pdo->prepare("INSERT INTO login_logs (username, ip_address, success, failure_reason) VALUES (?, ?, 0, ?)");
                    $logStmt->execute([$username, $_SERVER['REMOTE_ADDR'], 'invalid_credentials']);
                } catch(Exception $e) {
                    // Silently fail logging
                }
            }
            
            $pdo = null; // Close connection
            
        } catch(PDOException $e) {
            // Generic error message (don't expose DB details)
            error_log("Database error: " . $e->getMessage());
            $error = "System error. Please try again later.";
        }
    }
    
    // Add delay to prevent brute force
    sleep(1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo i {
            font-size: 48px;
            background: linear-gradient(45deg, #7c3aed, #5b21b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }
        
        .logo h1 {
            color: #1f2937;
            font-size: 28px;
            font-weight: 700;
        }
        
        .logo p {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            color: #374151;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
            background: white;
        }
        
        input:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(45deg, #7c3aed, #5b21b6);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
        }
        
        .error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .security-note {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 15px;
            border-radius: 10px;
            margin-top: 30px;
            font-size: 13px;
            color: #065f46;
        }
        
        .security-note h4 {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <h1>Admin Portal</h1>
            <p>Secure Authentication Required</p>
        </div>
        
        <?php if($error): ?>
        <div class="error">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required maxlength="50">
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required maxlength="100">
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        
        <div class="security-note">
            <h4><i class="fas fa-shield-alt"></i> Security Notice</h4>
            <p>All login attempts are logged and monitored. Unauthorized access is prohibited.</p>
        </div>
    </div>
    
    <script>
        // Auto-focus on username field
        document.getElementById('username').focus();
        
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            // Basic client-side validation
            if(username.length > 50 || password.length > 100) {
                e.preventDefault();
                alert('Input too long');
                return false;
            }
            
            // Check for suspicious characters
            const suspiciousPatterns = /[<>'"\\;()]/;
            if(suspiciousPatterns.test(username) || suspiciousPatterns.test(password)) {
                e.preventDefault();
                document.querySelector('.error').innerHTML = 
                    '<i class="fas fa-exclamation-circle"></i> Invalid characters detected';
                document.querySelector('.error').style.display = 'block';
                return false;
            }
            
            // Disable button to prevent double submission
            const submitBtn = document.querySelector('.btn-login');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';
        });
    </script>
</body>
</html>
