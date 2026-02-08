<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy session cookie
if(ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to index.php instead of admin.php
header("Location: index.php?message=logged_out");  // Changed from admin.php to index.php
exit();
?>
