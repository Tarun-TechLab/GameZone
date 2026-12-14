<?php
require_once 'includes/config.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_achievements.php');
    exit;
}
check_csrf();

$action = isset($_POST['action']) ? $_POST['action'] : '';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($action === 'add' || $action === 'update') {

    $game_id = isset($_POST['game_id']) ? (int) $_POST['game_id'] : 0;
    $icon = trim(isset($_POST['icon']) ? $_POST['icon'] : '');
    $name = trim(isset($_POST['name']) ? $_POST['name'] : '');
    $description = trim(isset($_POST['description']) ? $_POST['description'] : '');
    $type = isset($_POST['type']) ? $_POST['type'] : '';
    $target = isset($_POST['target']) ? (int) $_POST['target'] : 0;

    $errors = [];

    $stmt = $conn->prepare("SELECT id FROM games WHERE id = ?");
    $stmt->bind_param("i", $game_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $errors[] = 'Please choose a game.';
    }
    if ($icon === '' || mb_strlen($icon) > 10) {
        $errors[] = 'Please enter an icon (an emoji works best).';
    }
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Name must be 1 to 50 characters.';
    }
    if ($description === '' || mb_strlen($description) > 150) {
        $errors[] = 'Description must be 1 to 150 characters.';
    }
    if (!in_array($type, ['wins', 'games', 'score', 'hard_wins'])) {
        $errors[] = 'Please choose what the achievement counts.';
    }
    if ($target < 1 || $target > 100000) {
        $errors[] = 'Target must be a number from 1 to 100000.';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = [
            'game_id' => $game_id, 'icon' => $icon, 'name' => $name,
            'description' => $description, 'type' => $type, 'target' => $target
        ];
        header('Location: admin_achievements.php' . ($action === 'update' ? '?edit=' . $id : ''));
        exit;
    }

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO achievements (game_id, icon, name, description, type, target) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $game_id, $icon, $name, $description, $type, $target);
        $stmt->execute();
        $_SESSION['success'] = 'Achievement "' . $name . '" has been added.';
    } else {
        $stmt = $conn->prepare("UPDATE achievements SET game_id = ?, icon = ?, name = ?, description = ?, type = ?, target = ? WHERE id = ?");
        $stmt->bind_param("issssii", $game_id, $icon, $name, $description, $type, $target, $id);
        $stmt->execute();
        $_SESSION['success'] = 'Achievement "' . $name . '" has been saved.';
    }

} elseif ($action === 'toggle') {

    // Turn the achievement on if it is off, or off if it is on
    $stmt = $conn->prepare("UPDATE achievements SET is_active = 1 - is_active WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Read it again to show the right message
    $stmt = $conn->prepare("SELECT name, is_active FROM achievements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $achievement = $stmt->get_result()->fetch_assoc();
    if ($achievement) {
        $_SESSION['success'] = 'Achievement "' . $achievement['name'] . '" is now turned ' . ($achievement['is_active'] ? 'on.' : 'off.');
    }

} elseif ($action === 'delete') {

    // Players who unlocked it lose it too (ON DELETE CASCADE)
    $stmt = $conn->prepare("DELETE FROM achievements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['success'] = 'The achievement has been deleted.';
}

header('Location: admin_achievements.php');
exit;
