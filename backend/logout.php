<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || !verifyCSRFToken($token)) {
    http_response_code(403);
    exit('This sign-out form has expired. Reload the page to continue.');
}

logoutUser();
$destination = isset($_POST['return_to_login']) ? '../login.php' : '../index.html';
header('Location: ' . $destination, true, 303);
exit;
?>
