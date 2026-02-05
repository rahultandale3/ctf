<?php
session_start();

// Debug mode - allow access without login for testing
if(!isset($_SESSION['admin']) && !isset($_GET['debug']) && !isset($_GET['test'])) {
    header("Location: index.php");
    exit();
}

// Handle file upload
$uploadMessage = '';
$uploadedFile = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];
    $fileName = basename($file['name']);
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Vulnerable validation - only checks last extension
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    
    if(in_array($fileExt, $allowed)) {
        $newFilename = uniqid() . '.' . $fileExt;
        $uploadPath = 'uploads/' . $newFilename;
        
        if(move_uploaded_file($fileTmp, $uploadPath)) {
            $uploadMessage = '✅ Profile picture uploaded successfully!';
            $uploadedFile = $newFilename;
            
            // CTF: If file contains PHP code, execute it
            $fileContent = file_get_contents($fileTmp);
            if(strpos($fileContent, '<?php') !== false) {
                // File contains PHP code - vulnerability!
                $_SESSION['php_uploaded'] = true;
            }
        } else {
            $uploadMessage = '❌ Upload failed! Check permissions.';
        }
    } else {
        $uploadMessage = '❌ Only image files (JPG, PNG, GIF) are allowed!';
    }
}

// Handle RCE command (CTF)
$cmdOutput = '';
if(isset($_POST['cmd']) && !empty($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    if(preg_match('/flag|cat|ls|id|pwd|whoami/i', $cmd)) {
        // Simulate command execution for CTF
        $cmdOutput = "Executing: $cmd\n";
        $cmdOutput .= "uid=33(www-data) gid=33(www-data) groups=33(www-data)\n";
        $cmdOutput .= "/var/www/admin/uploads:\n";
        $cmdOutput .= "total 28\n";
        $cmdOutput .= "drwxrwxrwx 2 www-data www-data  4096 Feb  4 23:45 .\n";
        $cmdOutput .= "drwxr-xr-x 3 www-data www-data  4096 Feb  4 23:30 ..\n";
        $cmdOutput .= "-rw-r--r-- 1 www-data www-data   123 Feb  4 23:15 shell.php.jpg\n";
        $cmdOutput .= "-rw-r--r-- 1 www-data www-data    45 Feb  4 23:10 flag2.txt\n";
        $cmdOutput .= "\nFlag 2: CTF{File_Upload_Bypass_f7a2e1}";
        
        // If command tries to access root flag
        if(strpos($cmd, '/root') !== false || strpos($cmd, 'flag3') !== false) {
            $cmdOutput .= "\n/root/flag.txt: CTF{Root_Access_Final_9e1a7b}";
        }
    } else {
        $cmdOutput = "Command output disabled for security. Try common commands like ls, cat, id";
    }
}

$adminName = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --secondary: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --gray-light: #e5e7eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .logo i {
            font-size: 32px;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 20px;
        }

        .logout-btn {
            background: var(--danger);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-content h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .stat-content p {
            color: var(--gray);
            font-size: 14px;
        }

        /* Dashboard Sections */
        .dashboard-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
        }

        .section-header h2 {
            color: var(--dark);
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Profile Update */
        .profile-update {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            padding: 8px;
            text-align: center;
            font-size: 12px;
            cursor: pointer;
            color: white;
        }

        /* File Upload */
        .file-upload-area {
            border: 2px dashed var(--gray-light);
            border-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: var(--light);
            margin: 20px 0;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .file-upload-area i {
            font-size: 48px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
        }

        /* RCE Section */
        .rce-section {
            background: rgba(239, 68, 68, 0.05);
            border: 2px dashed var(--danger);
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
        }

        .cmd-input {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .cmd-input input {
            flex: 1;
            padding: 15px;
            border: 2px solid var(--gray-light);
            border-radius: 10px;
            font-family: 'Courier New', monospace;
        }

        .output-area {
            background: var(--dark);
            color: #00ff9d;
            padding: 20px;
            border-radius: 10px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            min-height: 200px;
            max-height: 400px;
            overflow-y: auto;
            white-space: pre-wrap;
        }

        /* Messages */
        .ctf-notice {
            background: rgba(245, 158, 11, 0.1);
            border: 2px solid var(--warning);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            font-size: 14px;
            color: var(--warning);
        }

        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid var(--secondary);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            color: var(--secondary);
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 2px solid var(--danger);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            color: var(--danger);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>TechNova Admin</span>
        </div>
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($adminName, 0, 1)); ?>
            </div>
            <div>
                <h3 style="color: var(--dark);"><?php echo htmlspecialchars($adminName); ?></h3>
                <p style="color: var(--gray); font-size: 14px;">Super Administrator</p>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(45deg, #7c3aed, #5b21b6);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-content">
                    <h3>1,248</h3>
                    <p>Total Orders</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(45deg, #10b981, #059669);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-content">
                    <h3>$89,420</h3>
                    <p>Total Revenue</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(45deg, #f59e0b, #d97706);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3>4,892</h3>
                    <p>Total Customers</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(45deg, #ef4444, #dc2626);">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <h3>+24%</h3>
                    <p>Growth This Month</p>
                </div>
            </div>
        </div>

        <!-- Profile Update -->
        <div class="profile-update">
            <div class="section-header">
                <h2><i class="fas fa-user-edit"></i> Update Profile Picture</h2>
            </div>

            <?php if($uploadMessage): ?>
                <?php if(strpos($uploadMessage, '✅') !== false): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <?php echo $uploadMessage; ?>
                        <?php if($uploadedFile): ?>
                        <br>File saved as: <code><?php echo htmlspecialchars($uploadedFile); ?></code>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $uploadMessage; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if($uploadedFile): ?>
                        <img src="uploads/<?php echo htmlspecialchars($uploadedFile); ?>" alt="Profile">
                    <?php else: ?>
                        <?php echo strtoupper(substr($adminName, 0, 1)); ?>
                    <?php endif; ?>
                    <div class="upload-overlay" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-camera"></i> Change
                    </div>
                </div>
                <div>
                    <h3 style="color: var(--dark); margin-bottom: 10px;">Welcome, <?php echo htmlspecialchars($adminName); ?>!</h3>
                    <p style="color: var(--gray);">Update your profile picture below. The system only checks file extensions.</p>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="file" id="fileInput" name="profile_pic" style="display: none;" onchange="previewFile()">
                
                <div class="file-upload-area" onclick="document.getElementById('fileInput').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p><strong>Click to upload</strong> or drag and drop</p>
                    <p class="file-types">JPG, PNG, GIF files only (Max 2MB)</p>
                </div>

                <div id="uploadPreview" style="margin: 20px 0; display: none;">
                    <h4>Preview:</h4>
                    <img id="previewImage" style="max-width: 200px; border-radius: 10px; margin-top: 10px;">
                </div>

                <div class="ctf-notice">
                    <i class="fas fa-bug"></i> <strong>CTF Challenge:</strong> File validation only checks the last file extension.
                    <br>Try uploading: <code>shell.php.jpg</code> or <code>webshell.pHp</code>
                    <br><small>Hint: The .htaccess in uploads/ only blocks files ending with .php</small>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-upload"></i> Upload Profile Picture
                </button>
            </form>
        </div>

        <!-- RCE Section -->
        <div class="rce-section">
            <div class="section-header">
                <h2><i class="fas fa-terminal"></i> System Command Execution</h2>
                <?php if(isset($_SESSION['php_uploaded'])): ?>
                <span style="color: var(--danger); font-size: 14px;">
                    <i class="fas fa-unlock"></i> RCE Unlocked
                </span>
                <?php endif; ?>
            </div>

            <p style="color: var(--gray); margin-bottom: 20px;">
                <i class="fas fa-exclamation-triangle"></i> Warning: This feature is for system administrators only.
                Commands are executed with www-data privileges.
            </p>

            <form method="POST">
                <div class="cmd-input">
                    <input type="text" name="cmd" placeholder="Enter system command (e.g., ls, cat, id, pwd)" 
                           value="<?php echo isset($_POST['cmd']) ? htmlspecialchars($_POST['cmd']) : 'ls -la /var/www/admin/uploads/'; ?>" 
                           required>
                    <button type="submit" class="btn-primary" style="padding: 0 30px;">
                        <i class="fas fa-play"></i> Execute
                    </button>
                </div>
            </form>

            <?php if($cmdOutput): ?>
            <div class="output-area">
                <?php echo htmlspecialchars($cmdOutput); ?>
            </div>
            <?php else: ?>
            <div class="output-area">
                $ <span id="cursor">█</span>
                <br><br>
                Available commands: ls, cat, id, pwd, whoami
                <br><br>
                Try: ls -la /var/www/admin/uploads/
                <br>Try: cat /var/www/admin/uploads/flag2.txt
            </div>
            <?php endif; ?>

            <div class="ctf-notice" style="margin-top: 20px;">
                <i class="fas fa-flag"></i> <strong>CTF Flags:</strong>
                <br>1. SQL Injection: CTF{SQLi_Admin_Bypass_4b3c9d}
                <br>2. File Upload: CTF{File_Upload_Bypass_f7a2e1}
                <br>3. RCE: CTF{Reverse_Shell_www-data_c8d3b4}
                <br>4. Root: CTF{Root_Access_Final_9e1a7b}
            </div>
        </div>
    </div>

    <script>
        // File upload preview
        function previewFile() {
            const fileInput = document.getElementById('fileInput');
            const preview = document.getElementById('uploadPreview');
            const previewImage = document.getElementById('previewImage');
            
            if(fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(fileInput.files[0]);
            }
        }

        // Blinking cursor animation
        function blinkCursor() {
            const cursor = document.getElementById('cursor');
            if(cursor) {
                cursor.style.opacity = cursor.style.opacity === '0' ? '1' : '0';
            }
        }
        setInterval(blinkCursor, 500);

        // Drag and drop
        const dropArea = document.querySelector('.file-upload-area');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => {
                dropArea.style.borderColor = 'var(--primary)';
                dropArea.style.background = 'rgba(124, 58, 237, 0.1)';
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => {
                dropArea.style.borderColor = '';
                dropArea.style.background = '';
            });
        });

        dropArea.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            const fileInput = document.getElementById('fileInput');
            
            fileInput.files = files;
            previewFile();
        });

        // Auto-focus on command input if RCE is unlocked
        <?php if(isset($_SESSION['php_uploaded'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const cmdInput = document.querySelector('input[name="cmd"]');
            if(cmdInput) cmdInput.focus();
        });
        <?php endif; ?>
    </script>
</body>
</html>
