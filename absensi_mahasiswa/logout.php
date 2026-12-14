<?php
session_start();
$_SESSION = array();
session_destroy();

// Arahkan ke file login kamu
header("Location: login.php"); 
exit();
?>