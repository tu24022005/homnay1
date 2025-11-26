<?php
session_start();

unset($_SESSION['user_id']);
unset($_SESSION['admin_id']);
unset($_SESSION['employee_id']);

session_destroy();

// Quay về login chung
header('location: ../login.php');
exit;
?>
