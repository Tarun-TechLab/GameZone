<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$login = trim(isset($_POST['login']) ? $_POST['login'] : '');
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Find the account by username or email
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $login, $login);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// password_verify() checks the typed password against the saved hash
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['errors'] = ['Wrong username or password.'];
    $_SESSION['form_data'] = ['login' => $login];
    header('Location: login.php');
    exit;
}

if ($user['status'] === 'blocked') {
    $_SESSION['errors'] = ['Your account has been blocked. Please contact the admin.'];
    header('Location: login.php');
    exit;
}

// Log in: a new session id, then remember who this is
session_regenerate_id(true);
$_SESSION['logged_in'] = true;
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

header('Location: dashboard.php');
exit;
