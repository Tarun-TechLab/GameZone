<?php
require_once 'includes/config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['form_data']);

$page_title = 'Login';
$active = 'login';
include 'includes/header.php';
?>

<div class="form-card">
    <h1>Login</h1>

    <form action="login_process.php" method="POST">
        <label for="login">Username or email</label>
        <input type="text" id="login" name="login" required
               value="<?php echo e(isset($form_data['login']) ? $form_data['login'] : ''); ?>">

        <label for="password">Password</label>
        <div class="password-box">
            <input type="password" id="password" name="password" required>
            <button type="button" class="show-password" onclick="togglePassword('password', this)" title="Show password">👁️</button>
        </div>

        <button type="submit" class="btn btn-full">Login</button>
    </form>

    <p class="form-switch">New to GameZone? <a href="register.php">Create an account</a></p>
</div>

<?php include 'includes/footer.php'; ?>
