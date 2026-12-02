<?php
require_once 'auth.php';

// Logout user
logoutUser();
header('Location: ../index.html', true, 303);
exit;
?>
