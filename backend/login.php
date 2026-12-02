<?php
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !verifyCSRFToken($token)) {
        header('Location: ../login.php?error=' . urlencode('Please sign in again.'), true, 303);
        exit;
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!$email || !$password || !$role) {
        header('Location: ../login.php?error=' . urlencode('All fields are required.'), true, 303);
        exit;
    }

    try {
        require 'db_connect.php';
        // Find user with PDO
        $stmt = $pdo->prepare('SELECT id, username, email, password, role, department_id FROM users WHERE email = ? AND role = ?');
        $stmt->execute([$email, $role]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            header('Location: ../login.php?error=' . urlencode('Invalid email, password, or role.'), true, 303);
            exit;
        }

        // Login user and create session
        loginUser($user);

        // Redirect to appropriate dashboard
        switch ($user['role']) {
            case 'student':
                header('Location: ../student_dashboard.php', true, 303);
                break;
            case 'admin':
                header('Location: ../admin_dashboard.php', true, 303);
                break;
            case 'department':
                header('Location: ../department_dashboard.php', true, 303);
                break;
            default:
                header('Location: ../index.html', true, 303);
        }
        exit;

    } catch (PDOException $e) {
        header('Location: ../login.php?error=' . urlencode('Database error. Please try again.'), true, 303);
        exit;
    }
} else {
    header('Location: ../login.php');
    exit;
}
