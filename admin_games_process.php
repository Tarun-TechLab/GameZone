<?php
require_once 'includes/config.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_games.php');
    exit;
}
check_csrf();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Turn the game on if it is off, or off if it is on
$stmt = $conn->prepare("UPDATE games SET is_active = 1 - is_active WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Read it again to show the right message
$stmt = $conn->prepare("SELECT name, is_active FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if ($game) {
    $_SESSION['success'] = $game['name'] . ' is now turned ' . ($game['is_active'] ? 'on.' : 'off.');
}

header('Location: admin_games.php');
exit;
