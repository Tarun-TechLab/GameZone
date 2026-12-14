<?php
require_once 'includes/config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

// What the user typed last time (if the form came back with errors)
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['form_data']);

$page_title = 'Register';
$active = 'register';
include 'includes/header.php';
?>

<div class="form-card">
    <h1>Create account</h1>

    <form action="register_process.php" method="POST">
        <label for="fullname">Full name</label>
        <input type="text" id="fullname" name="fullname" maxlength="100" required
               value="<?php echo e(isset($form_data['fullname']) ? $form_data['fullname'] : ''); ?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="20" required
               pattern="[A-Za-z0-9_]{3,20}" title="3 to 20 letters, numbers or underscores"
               value="<?php echo e(isset($form_data['username']) ? $form_data['username'] : ''); ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" required
               value="<?php echo e(isset($form_data['email']) ? $form_data['email'] : ''); ?>">

        <label for="password">Password</label>
        <div class="password-box">
            <input type="password" id="password" name="password" minlength="8" required>
            <button type="button" class="show-password" onclick="togglePassword('password', this)" title="Show password">👁️</button>
        </div>
        <small>At least 8 characters, with a letter and a number.</small>

        <label for="confirm_password">Confirm password</label>
        <div class="password-box">
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
            <button type="button" class="show-password" onclick="togglePassword('confirm_password', this)" title="Show password">👁️</button>
        </div>

        <button type="submit" class="btn btn-full">Register</button>
    </form>

    <p class="form-switch">Already have an account? <a href="login.php">Login</a></p>
</div>

<?php include 'includes/footer.php'; ?>
