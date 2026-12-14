<?php // Tabs at the top of every admin page. Set $admin_tab before including this file. ?>
<h1 class="page-title">Admin</h1>
<div class="tabs">
    <a href="admin.php" class="<?php echo $admin_tab === 'overview' ? 'active' : ''; ?>">Overview</a>
    <a href="admin_users.php" class="<?php echo $admin_tab === 'users' ? 'active' : ''; ?>">Users</a>
    <a href="admin_games.php" class="<?php echo $admin_tab === 'games' ? 'active' : ''; ?>">Games</a>
    <a href="admin_achievements.php" class="<?php echo $admin_tab === 'achievements' ? 'active' : ''; ?>">Achievements</a>
    <a href="admin_announcements.php" class="<?php echo $admin_tab === 'announcements' ? 'active' : ''; ?>">Announcements</a>
</div>
