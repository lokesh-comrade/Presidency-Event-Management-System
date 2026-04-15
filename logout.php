<?php
session_start();
session_destroy();

// Redirect to home page instead of login
header("Location: index.php");
exit();
?>