<?php
// Top part of every page.
// Before including it, a page can set:
//   $page_title  text for the browser tab
//   $active      which menu link to highlight: home, games, leaderboard, profile or admin
$page_title = isset($page_title) ? $page_title : 'GameZone';
$active = isset($active) ? $active : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> | GameZone</title>
    <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <a href="<?php echo is_logged_in() ? 'dashboard.php' : 'index.php'; ?>" class="logo">Game<span>Zone</span></a>

    <nav class="menu">
        <?php if (is_logged_in()): ?>
            <a href="dashboard.php" class="<?php echo $active === 'games' ? 'active' : ''; ?>">Games</a>
            <a href="leaderboard.php" class="<?php echo $active === 'leaderboard' ? 'active' : ''; ?>">Leaderboard</a>
            <a href="profile.php" class="<?php echo $active === 'profile' ? 'active' : ''; ?>">Profile</a>
            <?php if (is_admin()): ?>
                <a href="admin.php" class="<?php echo $active === 'admin' ? 'active' : ''; ?>">Admin</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-small btn-outline">Logout</a>
        <?php else: ?>
            <a href="index.php" class="<?php echo $active === 'home' ? 'active' : ''; ?>">Home</a>
            <a href="leaderboard.php" class="<?php echo $active === 'leaderboard' ? 'active' : ''; ?>">Leaderboard</a>
            <a href="login.php" class="<?php echo $active === 'login' ? 'active' : ''; ?>">Login</a>
            <a href="register.php" class="btn btn-small">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
<?php show_messages(); ?>
