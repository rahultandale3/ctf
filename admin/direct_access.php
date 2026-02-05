<?php
session_start();
$_SESSION['admin'] = 'Administrator';
header("Location: dashboard.php");
exit();
