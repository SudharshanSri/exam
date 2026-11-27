<?php
session_start();
// FIX: Unset all session variables before destroying
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
?>
