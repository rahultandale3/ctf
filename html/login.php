<?php
session_start();

// Database connection - TRY DIFFERENT PASSWORD OPTIONS
$host = 'localhost';
$dbname = 'ctf_db';
$username = 'root';
$password = ''; // Try empty first

// Try common MySQL passwords if empty doesn't work
$password_options = ['', 'root', 'password', '123456', 'admin'];

// Initialize variables
$login_error = '';
$login_success = '';
$signup_error = '';
$signup_success = '';
$debug_info = '';
$conn = null;

// Try to connect with different password options
foreach ($password_options as $try_password) {
    try {
        $conn = new mysqli($host, $username, $try_password, $dbname);
        
        if (!$conn->connect_error) {
            $debug_info .= "Connected to database with password: " . ($try_password ? "'$try_password'" : "(empty)") . "<br>";
            $password = $try_password; // Save the working password
            break;
        }
    } catch (Exception $e) {
        // Continue to next password
        continue;
    }
}

// If still not connected, try without database first
if (!$conn || $conn->connect_error) {
    try {
        $conn = new mysqli($host, $username, '');
        if (!$conn->connect_error) {
            $debug_info .= "Connected to MySQL server without database<br>";
            
            // Create database if it doesn't exist
            if (!$conn->select_db($dbname)) {
                $debug_info .= "Database '$dbname' not found, creating it...<br>";
                if ($conn->query("CREATE DATABASE IF NOT EXISTS $dbname")) {
                    $debug_info .= "Database '$dbname' created successfully<br>";
                    $conn->select_db($dbname);
                } else {
                    $debug_info .= "Failed to create database: " . $conn->error . "<br>";
                }
            }
        }
    } catch (Exception $e) {
        $debug_info .= "Failed to connect: " . $e->getMessage() . "<br>";
    }
}

if ($conn && !$conn->connect_error) {
    try {
        // Check if users table exists, if not create it
        $table_check = $conn->query("SHOW TABLES LIKE 'users'");
        if ($table_check->num_rows == 0) {
            $create_table_sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                full_name VARCHAR(100),
                address TEXT,
                phone VARCHAR(20),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_admin BOOLEAN DEFAULT FALSE
            )";
            
            if ($conn->query($create_table_sql)) {
                $debug_info .= "Users table created successfully<br>";
                
                // Add test users
                $hashed_pass = password_hash('password123', PASSWORD_DEFAULT);
                $test_users = [
                    "('admin', 'admin@technova.com', '$hashed_pass', 'Admin User', '123 Tech Street', '555-123-4567', TRUE)",
                    "('john', 'john@ctf.com', '033836b6cedd9a857d82681aafadbc19', 'John Doe', '456 Main St', '555-987-6543', FALSE)",
                    "('sarah', 'sarah@ctf.com', 'fa83a80d26f217c505b2e3435b6cbb3a', 'Sarah Smith', '789 Oak Ave', '555-456-7890', FALSE)",
                    "('flag_user', 'flag@site.htb', 'FLAG{SQLi_Master_2024}', 'Flag User', 'CTF Lane', '555-FLAG-CTF', TRUE)"
                ];
                
                $insert_sql = "INSERT INTO users (username, email, password, full_name, address, phone, is_admin) VALUES " . implode(', ', $test_users);
                if ($conn->query($insert_sql)) {
                    $debug_info .= "Test users created successfully<br>";
                } else {
                    $debug_info .= "Error creating test users: " . $conn->error . "<br>";
                }
            } else {
                $debug_info .= "Error creating table: " . $conn->error . "<br>";
            }
        } else {
            $debug_info .= "Users table already exists<br>";
        }
        
        // Handle SIGNUP form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
            $signup_fullname = trim($_POST['fullname']);
            $signup_email = trim($_POST['email']);
            $signup_username = trim($_POST['username']);
            $signup_password = $_POST['password'];
            $signup_address = trim($_POST['address']);
            $signup_phone = trim($_POST['phone']);
            
            // Basic validation
            if (empty($signup_fullname) || empty($signup_email) || empty($signup_username) || empty($signup_password)) {
                $signup_error = "Please fill all required fields!";
            } elseif (!filter_var($signup_email, FILTER_VALIDATE_EMAIL)) {
                $signup_error = "Invalid email format!";
            } elseif (strlen($signup_password) < 6) {
                $signup_error = "Password must be at least 6 characters!";
            } else {
                // Check if username or email already exists
                $check_sql = "SELECT * FROM users WHERE username = ? OR email = ?";
                $stmt = $conn->prepare($check_sql);
                $stmt->bind_param("ss", $signup_username, $signup_email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $signup_error = "Username or email already exists!";
                } else {
                    // Hash password and insert user
                    $hashed_password = password_hash($signup_password, PASSWORD_DEFAULT);
                    $insert_sql = "INSERT INTO users (username, email, password, full_name, address, phone) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($insert_sql);
                    $stmt->bind_param("ssssss", $signup_username, $signup_email, $hashed_password, $signup_fullname, $signup_address, $signup_phone);
                    
                    if ($stmt->execute()) {
                        $last_id = $stmt->insert_id;
                        $signup_success = "Account created successfully! User ID: $last_id";
                        
                        // Verify insertion
                        $verify_sql = "SELECT * FROM users WHERE id = $last_id";
                        $verify_result = $conn->query($verify_sql);
                        if ($verify_result && $verify_result->num_rows > 0) {
                            $debug_info .= "User verified in database: " . htmlspecialchars($signup_username) . "<br>";
                        }
                        
                        // Clear form
                        $_POST = array();
                    } else {
                        $signup_error = "Error creating account: " . $conn->error;
                    }
                }
                if (isset($stmt)) $stmt->close();
            }
        }
        
        // Handle LOGIN form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $login_username = trim($_POST['username']);
            $login_password = $_POST['password'];
            
            // VULNERABLE SQL QUERY - Intentionally vulnerable for CTF
            $sql = "SELECT * FROM users WHERE username = '$login_username' OR email = '$login_username'";
            
            $debug_info .= "Login query: " . htmlspecialchars($sql) . "<br>";
            
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                
                // Check password
                if (password_verify($login_password, $row['password']) || 
                    $login_password === $row['password'] || 
                    md5($login_password) === $row['password']) {
                    
                    // Store user info in session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['full_name'] = $row['full_name'];
                    $_SESSION['is_admin'] = $row['is_admin'];
                    
                    // Redirect to dashboard
                    header("Location: dashboard.php");
                    exit();
                    
                } else {
                    $login_error = "Invalid password!";
                }
            } else {
                $login_error = "Invalid username or email!";
            }
        }
        
        // DEBUG: Show all users in database
        if (isset($_GET['debug']) && $_GET['debug'] == '1') {
            $debug_result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id");
            if ($debug_result) {
                $debug_info .= "<br><strong>All users in database:</strong><br>";
                $debug_info .= "<table border='1' style='border-collapse: collapse; margin: 10px 0; font-size: 12px;'>";
                $debug_info .= "<tr><th>ID</th><th>Username</th><th>Email</th><th>Created At</th></tr>";
                while ($user = $debug_result->fetch_assoc()) {
                    $debug_info .= "<tr>";
                    $debug_info .= "<td>" . htmlspecialchars($user['id']) . "</td>";
                    $debug_info .= "<td>" . htmlspecialchars($user['username']) . "</td>";
                    $debug_info .= "<td>" . htmlspecialchars($user['email']) . "</td>";
                    $debug_info .= "<td>" . htmlspecialchars($user['created_at']) . "</td>";
                    $debug_info .= "</tr>";
                }
                $debug_info .= "</table>";
                $debug_info .= "Total users: " . $debug_result->num_rows . "<br>";
            }
        }
        
    } catch (Exception $e) {
        $debug_info .= "Database operation error: " . $e->getMessage() . "<br>";
    }
} else {
    $debug_info .= "<span style='color: red;'><strong>ERROR:</strong> Cannot connect to database!</span><br>";
    $debug_info .= "Tried passwords: " . implode(', ', array_map(function($p) { return $p ? "'$p'" : '(empty)'; }, $password_options)) . "<br>";
    $debug_info .= "Last error: " . ($conn ? $conn->connect_error : 'No connection') . "<br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TechNova</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* (Keep all the CSS styles from previous version - they remain the same) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --accent: #f59e0b;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --success: #10b981;
            --danger: #ef4444;
        }

        body {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            min-height: 600px;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin-bottom: 40px;
            text-decoration: none;
        }

        .logo i {
            color: var(--accent);
        }

        .welcome-text h1 {
            font-size: 36px;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .features-list {
            list-style: none;
            margin-top: 30px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .features-list i {
            color: var(--accent);
            font-size: 18px;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            margin-top: 30px;
            font-weight: 500;
            opacity: 0.9;
            transition: opacity 0.3s;
        }

        .back-home:hover {
            opacity: 1;
        }

        .form-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--gray);
        }

        .tab-btn.active {
            background: var(--primary);
            color: white;
        }

        .tab-btn:hover:not(.active) {
            background: #f1f5f9;
        }

        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-title {
            font-size: 24px;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .form-subtitle {
            color: var(--gray);
            margin-bottom: 25px;
            font-size: 15px;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
        }

        .form-group input {
            padding: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .auth-btn {
            background: var(--primary);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
            width: 100%;
        }

        .auth-btn:hover {
            background: var(--secondary);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            color: var(--gray);
            font-size: 14px;
        }

        .form-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
            display: none;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .debug-panel {
            background: #1f2937;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
            display: <?= (isset($_GET['debug']) && $_GET['debug'] == '1') ? 'block' : 'none' ?>;
        }

        .debug-toggle {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: var(--dark);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            z-index: 1000;
        }

        .db-fix-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--danger);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            z-index: 1000;
        }

        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
            }
            
            .login-left, .login-right {
                padding: 40px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .login-left, .login-right {
                padding: 30px 20px;
            }
            
            .welcome-text h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <!-- Debug Toggle Button -->
    <button class="debug-toggle" onclick="toggleDebug()">
        <i class="fas fa-bug"></i> Debug
    </button>

    <!-- Database Fix Button -->
    <button class="db-fix-btn" onclick="showDbFixGuide()">
        <i class="fas fa-database"></i> Fix DB Connection
    </button>

    <!-- Toast Notification -->
    <?php if ($signup_success): ?>
    <div id="successToast" class="toast">
        <i class="fas fa-check-circle"></i> <?= $signup_success ?>
    </div>
    <?php endif; ?>

    <div class="login-container">
        <!-- Left Side: Welcome -->
        <div class="login-left">
            <a href="index.php" class="logo">
                <i class="fas fa-laptop"></i>
                <span>TechNova</span>
            </a>
            
            <div class="welcome-text">
                <h1>Welcome Back!</h1>
                <p>Sign in to access your account, manage orders, and explore exclusive member benefits. New to TechNova? Create an account to get started.</p>
            </div>
            
            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Track your orders</li>
                <li><i class="fas fa-check-circle"></i> Save payment methods</li>
                <li><i class="fas fa-check-circle"></i> Exclusive member deals</li>
                <li><i class="fas fa-check-circle"></i> Faster checkout</li>
                <li><i class="fas fa-check-circle"></i> 24/7 customer support</li>
            </ul>
            
            <a href="index.php" class="back-home">
                <i class="fas fa-arrow-left"></i> Back to Homepage
            </a>
        </div>

        <!-- Right Side: Forms -->
        <div class="login-right">
            <!-- Database Connection Warning -->
            <?php if (!$conn || $conn->connect_error): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                <strong>Database Connection Issue!</strong><br>
                The system cannot connect to MySQL database. Signup functionality will not work.<br>
                <small>Click "Fix DB Connection" button for solutions.</small>
            </div>
            <?php endif; ?>

            <!-- Tabs -->
            <div class="form-tabs">
                <button class="tab-btn active" onclick="showTab('login')">Sign In</button>
                <button class="tab-btn" onclick="showTab('signup')">Sign Up</button>
            </div>

            <!-- Login Form -->
            <div id="login-form" class="form-container active">
                <h2 class="form-title">Sign In to Your Account</h2>
                <p class="form-subtitle">Enter your credentials to access your account</p>
                
                <?php if ($login_error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $login_error ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($signup_success && !isset($_POST['login'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $signup_success ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form">
                    <input type="hidden" name="login" value="1">
                    
                    <div class="form-group">
                        <label for="login_username">Username or Email</label>
                        <input type="text" id="login_username" name="username" 
                               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                               placeholder="Enter your username or email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <input type="password" id="login_password" name="password" 
                               placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="auth-btn">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                    
                    <div class="form-footer">
                        <p>Don't have an account? <a href="#" onclick="showTab('signup')">Sign up here</a></p>
                        <p><a href="#" onclick="alert('Password reset feature coming soon!')">Forgot your password?</a></p>
                    </div>
                </form>
            </div>

            <!-- Signup Form -->
            <div id="signup-form" class="form-container">
                <h2 class="form-title">Create New Account</h2>
                <p class="form-subtitle">Join our community of tech enthusiasts</p>
                
                <?php if ($signup_error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $signup_error ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($signup_success && isset($_POST['signup'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $signup_success ?>
                        <br><br>
                        <strong>Database Insertion Verified!</strong><br>
                        Your account has been successfully created in the database.<br>
                        You can now login with your credentials.
                    </div>
                <?php endif; ?>
                
                <?php if (!$conn || $conn->connect_error): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Signup Currently Unavailable</strong><br>
                    Database connection is not established. Please fix MySQL connection first.<br>
                    <small>See debug panel or click "Fix DB Connection" button for help.</small>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form" id="signupForm">
                    <input type="hidden" name="signup" value="1">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fullname">Full Name *</label>
                            <input type="text" id="fullname" name="fullname" 
                                   value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>"
                                   placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                                   placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" 
                                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                                   placeholder="Choose a username" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" 
                                   placeholder="Min. 6 characters" required>
                            <small style="color: var(--gray); margin-top: 5px;">Password must be at least 6 characters long</small>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
                                   placeholder="Optional">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Shipping Address</label>
                            <input type="text" id="address" name="address" 
                                   value="<?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?>"
                                   placeholder="Optional">
                        </div>
                    </div>
                    
                    <button type="submit" class="auth-btn" <?= (!$conn || $conn->connect_error) ? 'disabled' : '' ?>>
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                    
                    <div class="form-footer">
                        <p>Already have an account? <a href="#" onclick="showTab('login')">Sign in here</a></p>
                    </div>
                </form>
            </div>
            
            <!-- Debug Panel -->
            <div class="debug-panel" id="debugPanel">
                <strong>Debug Information:</strong><br>
                <?= $debug_info ?>
                <?php if (empty($debug_info)): ?>
                    No debug information available.<br>
                    Add ?debug=1 to URL to see database info.
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Database Fix Guide Modal -->
    <div id="dbFixModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 10px; max-width: 800px; max-height: 80vh; overflow-y: auto;">
            <h2 style="color: var(--danger); margin-bottom: 20px;">
                <i class="fas fa-database"></i> Fix MySQL Database Connection
            </h2>
            
            <h3>Option 1: Check if MySQL is running</h3>
            <pre style="background: #f3f4f6; padding: 10px; border-radius: 5px; margin: 10px 0;">
sudo systemctl status mysql
# or
sudo systemctl status mariadb
            </pre>
            
            <h3>Option 2: Start MySQL service</h3>
            <pre style="background: #f3f4f6; padding: 10px; border-radius: 5px; margin: 10px 0;">
sudo systemctl start mysql
# or
sudo systemctl start mariadb
            </pre>
            
            <h3>Option 3: Reset MySQL root password</h3>
            <pre style="background: #f3f4f6; padding: 10px; border-radius: 5px; margin: 10px 0;">
# Stop MySQL
sudo systemctl stop mysql

# Start MySQL without password checking
sudo mysqld_safe --skip-grant-tables &

# Connect to MySQL
mysql -u root

# In MySQL, reset password:
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED BY '';
# or set password to 'root'
ALTER USER 'root'@'localhost' IDENTIFIED BY 'root';

# Exit and restart MySQL
EXIT;
sudo systemctl restart mysql
            </pre>
            
            <h3>Option 4: Create database manually</h3>
            <pre style="background: #f3f4f6; padding: 10px; border-radius: 5px; margin: 10px 0;">
mysql -u root -p
# Enter your password when prompted

# Create database
CREATE DATABASE IF NOT EXISTS ctf_db;

# Use the database
USE ctf_db;

# Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin BOOLEAN DEFAULT FALSE
);

# Add test users
INSERT INTO users (username, email, password, full_name, address, phone, is_admin) VALUES 
('admin', 'admin@technova.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', '123 Tech Street', '555-123-4567', TRUE),
('john', 'john@ctf.com', '033836b6cedd9a857d82681aafadbc19', 'John Doe', '456 Main St', '555-987-6543', FALSE),
('sarah', 'sarah@ctf.com', 'fa83a80d26f217c505b2e3435b6cbb3a', 'Sarah Smith', '789 Oak Ave', '555-456-7890', FALSE),
('flag_user', 'flag@site.htb', 'FLAG{SQLi_Master_2024}', 'Flag User', 'CTF Lane', '555-FLAG-CTF', TRUE);
            </pre>
            
            <h3>Option 5: Test MySQL connection</h3>
            <pre style="background: #f3f4f6; padding: 10px; border-radius: 5px; margin: 10px 0;">
# Test connection with empty password
mysql -u root

# Test connection with 'root' password
mysql -u root -proot

# Test connection with 'password' password
mysql -u root -ppassword
            </pre>
            
            <div style="text-align: center; margin-top: 20px;">
                <button onclick="document.getElementById('dbFixModal').style.display='none'" style="background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        // Show toast notification for successful signup
        <?php if ($signup_success): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('successToast');
            if (toast) {
                toast.style.display = 'block';
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 5000);
            }
            
            setTimeout(() => {
                showTab('login');
            }, 100);
        });
        <?php endif; ?>

        // Tab switching function
        function showTab(tabName) {
            document.querySelectorAll('.form-container').forEach(form => {
                form.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-btn').forEach(button => {
                button.classList.remove('active');
            });
            
            document.getElementById(tabName + '-form').classList.add('active');
            
            document.querySelectorAll('.tab-btn').forEach(button => {
                if (button.textContent.toLowerCase().includes(tabName === 'login' ? 'sign in' : 'sign up')) {
                    button.classList.add('active');
                }
            });
            
            document.getElementById(tabName + '-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            return false;
        }

        // Form validation for signup
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            
            let errors = [];
            
            if (password.length < 6) {
                errors.push('Password must be at least 6 characters long!');
            }
            
            if (username.length < 3) {
                errors.push('Username must be at least 3 characters long!');
            }
            
            if (!email.includes('@') || !email.includes('.')) {
                errors.push('Please enter a valid email address!');
            }
            
            if (errors.length > 0) {
                e.preventDefault();
                alert('Please fix the following errors:\n\n' + errors.join('\n'));
                return false;
            }
            
            return true;
        });

        // Toggle debug panel
        function toggleDebug() {
            const debugPanel = document.getElementById('debugPanel');
            if (debugPanel.style.display === 'none' || debugPanel.style.display === '') {
                debugPanel.style.display = 'block';
                const url = new URL(window.location.href);
                url.searchParams.set('debug', '1');
                window.location.href = url.toString();
            } else {
                debugPanel.style.display = 'none';
                const url = new URL(window.location.href);
                url.searchParams.delete('debug');
                window.location.href = url.toString();
            }
        }

        // Show database fix guide
        function showDbFixGuide() {
            document.getElementById('dbFixModal').style.display = 'flex';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('dbFixModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Test credentials suggestion
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            if (loginForm) {
                const testCreds = document.createElement('div');
                testCreds.style.marginTop = '20px';
                testCreds.style.padding = '15px';
                testCreds.style.background = '#f8fafc';
                testCreds.style.borderRadius = '8px';
                testCreds.style.fontSize = '14px';
                testCreds.style.color = 'var(--gray)';
                testCreds.innerHTML = `
                    <strong><i class="fas fa-lightbulb"></i> Test Credentials:</strong><br>
                    • <strong>john</strong> / <strong>password123</strong><br>
                    • <strong>sarah</strong> / <strong>password123</strong><br>
                    • <strong>admin</strong> / <strong>password123</strong><br>
                    • <strong>flag_user</strong> / <strong>FLAG{SQLi_Master_2024}</strong> (CTF Flag)
                `;
                loginForm.querySelector('.form-footer').before(testCreds);
            }
        });

        // Auto-check for database connection
        <?php if (!$conn || $conn->connect_error): ?>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                alert('⚠️ Database connection failed!\n\nClick "Fix DB Connection" button in bottom-right corner for solutions.');
            }, 1000);
        });
        <?php endif; ?>
    </script>
</body>
</html>
