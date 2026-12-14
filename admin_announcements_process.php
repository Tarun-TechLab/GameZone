<?php
require_once 'includes/config.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_announcements.php');
    exit;
}
check_csrf();

$action = isset($_POST['action']) ? $_POST['action'] : '';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($action === 'add' || $action === 'update') {

    $title = trim(isset($_POST['title']) ? $_POST['title'] : '');
    $message = trim(isset($_POST['message']) ? $_POST['message'] : '');
    $message = str_replace("\r\n", "\n", $message);   // count a new line as one character

    $errors = [];
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title must be 1 to 100 characters.';
    }
    if ($message === '' || mb_strlen($message) > 500) {
        $errors[] = 'Message must be 1 to 500 characters.';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = ['title' => $title, 'message' => $message];
        header('Location: admin_announcements.php' . ($action === 'update' ? '?edit=' . $id : ''));
        exit;
    }

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO announcements (title, message, created_by) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $message, $admin['id']);
        $stmt->execute();
        $_SESSION['success'] = 'Announcement posted. It now shows on the dashboard.';
    } else {
        $stmt = $conn->prepare("UPDATE announcements SET title = ?, message = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $message, $id);
        $stmt->execute();
        $_SESSION['success'] = 'Announcement "' . $title . '" has been saved.';
    }

} elseif ($action === 'toggle') {

    // Show it if it is hidden, or hide it if it is shown
    $stmt = $conn->prepare("UPDATE announcements SET is_active = 1 - is_active WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Read it again to show the right message
    $stmt = $conn->prepare("SELECT title, is_active FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $announcement = $stmt->get_result()->fetch_assoc();
    if ($announcement) {
        $_SESSION['success'] = 'Announcement "' . $announcement['title'] . '" is now ' . ($announcement['is_active'] ? 'shown.' : 'hidden.');
    }

} elseif ($action === 'delete') {

    $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['success'] = 'The announcement has been deleted.';
}

header('Location: admin_announcements.php');
exit;
