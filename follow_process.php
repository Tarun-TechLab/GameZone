<?php
require_once 'includes/config.php';

$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leaderboard.php');
    exit;
}
check_csrf();

$name = isset($_POST['name']) ? $_POST['name'] : '';
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Find the player to follow or unfollow
$stmt = $conn->prepare("SELECT id, username FROM users WHERE username = ? AND status = 'active'");
$stmt->bind_param("s", $name);
$stmt->execute();
$player = $stmt->get_result()->fetch_assoc();

if (!$player) {
    $_SESSION['errors'] = ['That player does not exist.'];
    header('Location: leaderboard.php');
    exit;
}

$back = 'player.php?name=' . urlencode($player['username']);

if ($player['id'] == $user['id']) {
    $_SESSION['errors'] = ['You cannot follow yourself.'];
    header('Location: ' . $back);
    exit;
}

if ($action === 'follow') {
    // INSERT IGNORE: nothing happens if you already follow this player
    $stmt = $conn->prepare("INSERT IGNORE INTO follows (follower_id, following_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user['id'], $player['id']);
    $stmt->execute();
    $_SESSION['success'] = 'You are now following ' . $player['username'] . '.';
} elseif ($action === 'unfollow') {
    $stmt = $conn->prepare("DELETE FROM follows WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $user['id'], $player['id']);
    $stmt->execute();
    $_SESSION['success'] = 'You are no longer following ' . $player['username'] . '.';
}

header('Location: ' . $back);
exit;
