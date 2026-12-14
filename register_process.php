<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$fullname = trim(isset($_POST['fullname']) ? $_POST['fullname'] : '');
$username = trim(isset($_POST['username']) ? $_POST['username'] : '');
$email = trim(isset($_POST['email']) ? $_POST['email'] : '');
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

$errors = [];

// Check every field
if ($fullname === '' || mb_strlen($fullname) > 100) {
    $errors[] = 'Please enter your full name.';
}
if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
    $errors[] = 'Username must be 3 to 20 letters, numbers or underscores.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors[] = 'Please enter a valid email address.';
}
if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    $errors[] = 'Password must be at least 8 characters, with a letter and a number.';
}
if ($password !== $confirm) {
    $errors[] = 'The two passwords do not match.';
}

// Is the username or email already used?
if (empty($errors)) {
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (strtolower($row['username']) === strtolower($username)) {
            $errors[] = 'This username is already taken.';
        }
        if (strtolower($row['email']) === strtolower($email)) {
            $errors[] = 'An account with this email already exists.';
        }
    }
}

// Go back to the form if something is wrong
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = ['fullname' => $fullname, 'username' => $username, 'email' => $email];
    header('Location: register.php');
    exit;
}

// Save the new player. Only the hash of the password is stored.
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fullname, username, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $username, $email, $hash);
$stmt->execute();

$_SESSION['success'] = 'Your account has been created. You can log in now.';
header('Location: login.php');
exit;
