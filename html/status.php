<?php
echo "<h1>System Status</h1>";
echo "Apache: " . (function_exists('apache_get_version') ? apache_get_version() : "N/A") . "<br>";
echo "PHP: " . phpversion() . "<br>";
echo "MySQL: ";
$conn = @new mysqli("localhost", "ctf_user", "ctf_pass", "ctf_db");
echo $conn->connect_error ? "Error: " . $conn->connect_error : "Connected!";
echo "<br>Site: http://" . $_SERVER['HTTP_HOST'];
?>
