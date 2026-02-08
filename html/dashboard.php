<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'ctf_db';
$username = 'root';
$password = '';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Get user details
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = '$user_id'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        session_destroy();
        header("Location: login.php");
        exit();
    }
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    $user = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TechNova</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            background-color: #f3f4f6;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header */
        .dashboard-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo i {
            color: var(--accent);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .logout-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        /* Dashboard Content */
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(50%, -50%);
        }

        .welcome-section h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-section p {
            opacity: 0.9;
            font-size: 16px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-size: 18px;
            color: var(--dark);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            background: #e0f2fe;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray);
            font-weight: 500;
        }

        .info-value {
            color: var(--dark);
            font-weight: 600;
        }

        .flag-section {
            background: #fef3c7;
            border: 2px solid var(--accent);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin-top: 30px;
        }

        .flag-section h3 {
            color: #92400e;
            margin-bottom: 15px;
            font-size: 20px;
        }

        .flag-code {
            background: #1f2937;
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 18px;
            margin: 20px 0;
            letter-spacing: 1px;
        }

        .admin-badge {
            background: var(--success);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .action-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .action-btn:hover {
            background: var(--secondary);
        }

        .action-btn.secondary {
            background: #6b7280;
        }

        .action-btn.secondary:hover {
            background: #4b5563;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .user-menu {
                flex-direction: column;
                gap: 10px;
                align-items: flex-end;
            }
            
            .welcome-section h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="dashboard-header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-laptop"></i>
                <span>TechNova</span>
            </a>
            
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['full_name'] ?: $user['username'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></div>
                        <div style="font-size: 14px; color: var(--gray);">Member since <?= date('M Y', strtotime($user['created_at'])) ?></div>
                    </div>
                </div>
                
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <main class="dashboard-container">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <h1>Welcome back, <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?>!</h1>
            <p>Manage your account, track orders, and explore exclusive member benefits.</p>
            <?php if ($user['is_admin']): ?>
                <div class="admin-badge">
                    <i class="fas fa-crown"></i> ADMINISTRATOR
                </div>
            <?php endif; ?>
        </section>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Profile Information -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-user-circle"></i> Profile Information</h3>
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?= htmlspecialchars($user['username']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value"><?= htmlspecialchars($user['full_name'] ?: 'Not set') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><?= htmlspecialchars($user['phone'] ?: 'Not set') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Member Since:</span>
                        <span class="info-value"><?= date('F j, Y', strtotime($user['created_at'])) ?></span>
                    </div>
                </div>
            </div>

            <!-- Account Security -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-shield-alt"></i> Account Security</h3>
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Account Status:</span>
                        <span class="info-value" style="color: var(--success);">
                            <i class="fas fa-check-circle"></i> Active
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Login:</span>
                        <span class="info-value">Just now</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Password Strength:</span>
                        <span class="info-value">
                            <?php if (strlen($user['password']) > 20): ?>
                                <span style="color: var(--success);">Strong</span>
                            <?php elseif (strlen($user['password']) > 10): ?>
                                <span style="color: var(--accent);">Medium</span>
                            <?php else: ?>
                                <span style="color: var(--danger);">Weak</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                
                <div class="quick-actions">
                    <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                    <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                        <i class="fas fa-envelope"></i> Update Email
                    </button>
                </div>
            </div>
        </div>

        <!-- Shipping Information -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-map-marker-alt"></i> Shipping Address</h3>
                <div class="card-icon">
                    <i class="fas fa-home"></i>
                </div>
            </div>
            
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Primary Address:</span>
                    <span class="info-value">
                        <?= $user['address'] ? nl2br(htmlspecialchars($user['address'])) : 'No address set' ?>
                    </span>
                </div>
            </div>
            
            <div class="quick-actions">
                <button class="action-btn" onclick="alert('Feature coming soon!')">
                    <i class="fas fa-edit"></i> Edit Address
                </button>
                <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                    <i class="fas fa-plus"></i> Add New Address
                </button>
            </div>
        </div>

        <!-- CTF FLAG Section (Only shows for flag_user or when flag is found) -->
        <?php if ($user['password'] === 'FLAG{SQLi_Master_2024}' || $user['username'] === 'flag_user'): ?>
        <div class="flag-section">
            <h3><i class="fas fa-flag"></i> CONGRATULATIONS!</h3>
            <p>You have successfully exploited the SQL injection vulnerability!</p>
            
            <div class="flag-code">
                FLAG{SQLi_Master_2024}
            </div>
            
            <p>This flag was hidden in the database and accessible through SQL injection.</p>
            <p><small>Vulnerable query: <code>SELECT * FROM users WHERE username = '[input]' OR email = '[input]'</code></small></p>
        </div>
        <?php elseif ($user['is_admin']): ?>
        <div class="flag-section" style="background: #e0f2fe; border-color: var(--primary);">
            <h3><i class="fas fa-shield-alt"></i> Admin Panel Access</h3>
            <p>As an administrator, you have access to special features.</p>
            <div class="quick-actions">
                <button class="action-btn" onclick="alert('Admin feature coming soon!')">
                    <i class="fas fa-cogs"></i> System Settings
                </button>
                <button class="action-btn" onclick="alert('Admin feature coming soon!')">
                    <i class="fas fa-users"></i> Manage Users
                </button>
                <button class="action-btn" onclick="alert('Admin feature coming soon!')">
                    <i class="fas fa-chart-bar"></i> View Analytics
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div class="card-icon">
                    <i class="fas fa-rocket"></i>
                </div>
            </div>
            
            <div class="quick-actions">
                <a href="index.php" class="action-btn">
                    <i class="fas fa-shopping-cart"></i> Continue Shopping
                </a>
                <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                    <i class="fas fa-box"></i> Order History
                </button>
                <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                    <i class="fas fa-heart"></i> Wishlist
                </button>
                <button class="action-btn secondary" onclick="alert('Feature coming soon!')">
                    <i class="fas fa-cog"></i> Account Settings
                </button>
            </div>
        </div>
    </main>

    <script>
        // Simple animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on load
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
