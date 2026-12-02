<?php
require_once 'backend/auth.php';
requireRole(['admin']);

// Redirect to admin dashboard
header('Location: admin_dashboard.php');
exit;
?>
