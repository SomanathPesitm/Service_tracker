<?php
require_once 'backend/auth.php';
requireRole(['department']);

// Redirect to department dashboard
header('Location: department_dashboard.php');
exit;
?>
