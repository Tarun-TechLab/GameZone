<?php
require_once 'includes/config.php';

$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: profile.php');
    exit;
}
check_csrf();

$action = isset($_POST['action']) ? $_POST['action'] : '';
$errors = [];

if ($action === 'update_details') {

    $fullname = trim(isset($_POST['fullname']) ? $_POST['fullname'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $bio = trim(isset($_POST['bio']) ? $_POST['bio'] : '');
    $bio = str_replace(["\r\n", "\n", "\r"], ' ', $bio);   // keep "About me" on one line
    $favourite = isset($_POST['favourite_game_id']) ? (int) $_POST['favourite_game_id'] : 0;

    if ($fullname === '' || mb_strlen($fullname) > 100) {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (mb_strlen($bio) > 150) {
        $errors[] = 'About me can be at most 150 characters.';
    }

    // 0 means "None"; any other number must be a real game
    if ($favourite !== 0) {
        $stmt = $conn->prepare("SELECT id FROM games WHERE id = ?");
        $stmt->bind_param("i", $favourite);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $errors[] = 'Please choose a favourite game from the list.';
        }
    }

    // The email must not belong to another account
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user['id']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Another account already uses this email.';
        }
    }

    if (empty($errors)) {
        // An empty "About me" or "None" is saved as NULL
        $bio_value = ($bio === '') ? null : $bio;
        $favourite_value = ($favourite === 0) ? null : $favourite;

        $stmt = $conn->prepare("UPDATE users SET fullname = ?, email = ?, bio = ?, favourite_game_id = ? WHERE id = ?");
        $stmt->bind_param("sssii", $fullname, $email, $bio_value, $favourite_value, $user['id']);
        $stmt->execute();
        $_SESSION['success'] = 'Your profile has been updated.';
    }

} elseif ($action === 'change_password') {

    $current = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (!password_verify($current, $user['password'])) {
        $errors[] = 'Your current password is not correct.';
    }
    if (strlen($new) < 8 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) {
        $errors[] = 'New password must be at least 8 characters, with a letter and a number.';
    }
    if ($new !== $confirm) {
        $errors[] = 'The two new passwords do not match.';
    }

    if (empty($errors)) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $user['id']);
        $stmt->execute();
        $_SESSION['success'] = 'Your password has been changed.';
    }

} elseif ($action === 'delete_account') {

    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!password_verify($password, $user['password'])) {
        $errors[] = 'The password is not correct, so your account was not deleted.';
    } elseif ($user['role'] === 'admin') {
        // The website must always keep at least one admin
        $admins = $conn->query("SELECT COUNT(*) AS n FROM users WHERE role = 'admin' AND status = 'active'")->fetch_assoc()['n'];
        if ($admins <= 1) {
            $errors[] = 'You are the only admin. Make another player an admin before deleting your account.';
        }
    }

    if (empty($errors)) {
        // Scores, achievements, follows and daily bonuses are deleted too (ON DELETE CASCADE)
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();

        // Log out and go to the home page
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['success'] = 'Your account has been deleted.';
        header('Location: index.php');
        exit;
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
}

header('Location: profile.php?tab=edit');
exit;
