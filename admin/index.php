<?php
session_start();

// If already logged in, redirect to dashboard
if(isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // VULNERABLE: SQL Injection here
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Debug mode
    if(isset($_GET['debug'])) {
        echo "<!-- Debug: Username: $username, Password: $password -->";
    }
    
    // CTF: Accept any SQL injection
    // Check for common SQL injection patterns
    $sqlInjectionPatterns = [
        "' OR '1'='1",
        "' OR '1'='1' --",
        "' OR 1=1 --",
        "admin' --",
        "' OR 'a'='a",
        "' OR 1=1 LIMIT 1 --"
    ];
    
    $isSQLi = false;
    foreach($sqlInjectionPatterns as $pattern) {
        if(stripos($username, $pattern) !== false) {
            $isSQLi = true;
            break;
        }
    }
    
    if($isSQLi) {
        // SQL Injection successful
        $_SESSION['admin'] = $username;
        $_SESSION['login_time'] = time();
        header("Location: dashboard.php");
        exit();
    } elseif($username === 'admin' && $password === 'password123') {
        // Default credentials (for testing)
        $_SESSION['admin'] = 'admin';
        $_SESSION['login_time'] = time();
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TechNova</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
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
        
        .hint {
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.3);
            padding: 15px;
            border-radius: 10px;
            margin-top: 30px;
            font-size: 13px;
            color: #92400e;
        }
        
        .hint h4 {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .debug-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .debug-link a {
            color: #6b7280;
            text-decoration: none;
            font-size: 13px;
        }
        
        .debug-link a:hover {
            color: #7c3aed;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <h1>Admin Portal</h1>
            <p>TechNova Internal Systems</p>
        </div>
        
        <?php if($error): ?>
        <div class="error">
            <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Username</label>
                <input type="text" id="username" name="username" placeholder="Enter admin username" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        
        <div class="hint">
            <h4><i class="fas fa-lightbulb"></i> CTF Hint</h4>
            <p>This login form is vulnerable to SQL Injection. Try common payloads like:</p>
            <p><code>' OR '1'='1</code> (username) - leave password empty or anything</p>
            <p><code>admin'--</code> (username) - password doesn't matter</p>
            <p>Debug mode available: Add <code>?debug=1</code> to URL</p>
        </div>
        
        <div class="debug-link">
            <a href="?debug=1">Enable Debug Mode</a>
        </div>
        
        <!-- Test login for quick access -->
        <div style="margin-top: 20px; font-size: 12px; color: #666; text-align: center;">
            <p>Test credentials: admin / password123</p>
            <p>Or use SQLi: ' OR '1'='1 (any password)</p>
        </div>
    </div>
    
    <script>
        // Auto-focus on username field
        document.getElementById('username').focus();
        
        // Show debug info if in URL
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('debug')) {
            document.querySelector('.hint').innerHTML += 
                '<p style="margin-top:10px;color:#7c3aed;"><strong>Debug:</strong> SQL Injection patterns detected: <code>\' OR \'1\'=\'1</code>, <code>\' OR 1=1 --</code>, etc.</p>';
        }
        
        // Auto-fill SQLi payload for testing
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.has('test')) {
                document.getElementById('username').value = "' OR '1'='1";
                document.getElementById('password').value = "test";
            }
        });
    </script>
</body>
</html>
