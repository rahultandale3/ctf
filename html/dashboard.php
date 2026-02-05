<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            min-height: 100vh;
            color: white;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #00b4db;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #00b4db, #0083b0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-btn {
            padding: 8px 20px;
            background: rgba(255, 50, 50, 0.2);
            border: 1px solid rgba(255, 50, 50, 0.3);
            color: #ff6b6b;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255, 50, 50, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .welcome-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 5px solid #00b4db;
        }
        
        .welcome-box h1 {
            margin-bottom: 10px;
            color: #00b4db;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            border-color: #00b4db;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        
        .card h3 {
            color: #00b4db;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card p {
            color: #a0a0c0;
            line-height: 1.6;
            font-size: 14px;
        }
        
        .hint-box {
            background: rgba(0, 180, 219, 0.1);
            border: 1px solid rgba(0, 180, 219, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-top: 40px;
        }
        
        .hint-box h4 {
            color: #00b4db;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .hint-box code {
            background: rgba(0, 0, 0, 0.3);
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            color: #00ff9d;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    if(!isset($_SESSION['user'])) {
        header("Location: /index.php");
        exit();
    }
    ?>
    
    <nav class="navbar">
        <div class="logo">CYBERCORP</div>
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
            <div>
                <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong><br>
                <small style="color: #a0a0c0;">Employee Access</small>
            </div>
            <a href="?logout=1" class="logout-btn">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-box">
            <h1>👋 Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
            <p>Employee ID: E-<?php echo rand(1000, 9999); ?> | Department: Information Security</p>
        </div>
        
        <div class="dashboard-grid">
            <div class="card">
                <h3>📊 My Profile</h3>
                <p>Update your personal information and security settings.</p>
                <p><small style="color: #666;">Status: Basic user account</small></p>
            </div>
            
            <div class="card">
                <h3>🔐 Access Logs</h3>
                <p>View your recent login history and access attempts.</p>
                <p><small>Last login: Just now</small></p>
            </div>
            
            <div class="card">
                <h3>📁 Documents</h3>
                <p>Access company documents and shared resources.</p>
                <p><small>Permissions: Read-only</small></p>
            </div>
            
            <div class="card">
                <h3>🛡️ Security</h3>
                <p>Configure two-factor authentication and security questions.</p>
                <p><small>2FA: Not enabled</small></p>
            </div>
        </div>
        
        <div class="hint-box">
            <h4>🎯 CTF Challenge Hint</h4>
            <p>This is a limited user dashboard. For full administrative privileges, you need to access the admin portal.</p>
            <p><strong>Hint:</strong> Check standard disclosure files like <code>robots.txt</code> to find hidden administrative interfaces.</p>
            <p><strong>Remember:</strong> Sometimes credentials are reused across different systems.</p>
        </div>
    </div>
</body>
</html>
