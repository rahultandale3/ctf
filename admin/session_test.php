<?php
session_start();
echo "Session ID: " . session_id() . "<br>";
echo "Session status: " . session_status() . "<br>";

if(isset($_GET['set'])) {
    $_SESSION['test'] = 'working';
    echo "Session set!<br>";
}

if(isset($_SESSION['test'])) {
    echo "Session data: " . $_SESSION['test'] . "<br>";
    echo "✅ Sessions are working!";
} else {
    echo "❌ Sessions not working";
}
?>
