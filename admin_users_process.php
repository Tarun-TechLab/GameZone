<?php
require_once 'includes/config.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_users.php');
    exit;
}
check_csrf();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

// The admin cannot block, change or delete their own account
if ($id === (int) $admin['id']) {
    $_SESSION['errors'] = ['You cannot change your own account here.'];
    header('Location: admin_users.php');
    exit;
}

// Find the user
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    $_SESSION['errors'] = ['That user does not exist.'];
    header('Location: admin_users.php');
    exit;
}

$name = $user['username'];

if ($action === 'block') {
    $stmt = $conn->prepare("UPDATE users SET status = 'blocked' WHERE id = ?");
    $message = $name . ' has been blocked.';
} elseif ($action === 'unblock') {
    $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
    $message = $name . ' has been unblocked.';
} elseif ($action === 'make_admin') {
    $stmt = $conn->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $message = $name . ' is now an admin.';
} elseif ($action === 'make_player') {
    $stmt = $conn->prepare("UPDATE users SET role = 'player' WHERE id = ?");
    $message = $name . ' is now a player.';
} elseif ($action === 'delete') {
    // Their scores and achievements are deleted too (ON DELETE CASCADE)
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $message = $name . ' has been deleted.';
} else {
    header('Location: admin_users.php');
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();

$_SESSION['success'] = $message;
header('Location: admin_users.php');
exit;
