<?php
require_once 'includes/config.php';

$user = require_login();

// Which tab to show: overview (default) or edit
$tab = (isset($_GET['tab']) && $_GET['tab'] === 'edit') ? 'edit' : 'overview';

// Rank
$ranks = get_ranks();
$total = get_total_score($user['id']);
$rank = find_rank($total, $ranks);
$next = find_next_rank($total, $ranks);

$achievements = get_player_achievements($user['id']);
$counts = get_follow_counts($user['id']);

// All games, for the "Favourite game" list, and the name of the player's favourite game
$all_games = get_games(false);
$favourite = null;
foreach ($all_games as $g) {
    if ($g['id'] == $user['favourite_game_id']) {
        $favourite = $g['name'];
    }
}

$page_title = 'Profile';
$active = 'profile';
include 'includes/header.php';
?>

<h1 class="page-title">My profile</h1>

<div class="tabs">
    <a href="profile.php" class="<?php echo $tab === 'overview' ? 'active' : ''; ?>">Overview</a>
    <a href="profile.php?tab=edit" class="<?php echo $tab === 'edit' ? 'active' : ''; ?>">Edit profile</a>
</div>

<?php if ($tab === 'overview'): ?>

    <div class="profile-card">
        <div class="avatar"><?php echo e(strtoupper(substr($user['username'], 0, 1))); ?></div>
        <div class="profile-info">
            <h2><?php echo e($user['fullname']); ?></h2>
            <p class="muted">@<?php echo e($user['username']); ?> &middot; <?php echo e($user['email']); ?></p>
            <p class="muted">
                Member since <?php echo date('j F Y', strtotime($user['created_at'])); ?>
                &middot; <?php echo followers_text($counts['followers']); ?>
                &middot; <?php echo $counts['following']; ?> following
            </p>
            <?php if ($user['bio'] !== null && $user['bio'] !== ''): ?>
                <p class="bio"><?php echo e($user['bio']); ?></p>
            <?php endif; ?>
            <?php if ($favourite !== null): ?>
                <p class="muted">Favourite game: <strong><?php echo e($favourite); ?></strong></p>
            <?php endif; ?>
            <a href="player.php?name=<?php echo urlencode($user['username']); ?>" class="btn btn-small btn-outline">See my public profile</a>
        </div>
        <div class="profile-rank">
            <?php echo rank_badge($rank); ?>
            <strong class="big-number"><?php echo number_format($total); ?></strong>
            <span class="label">points</span>
        </div>
    </div>

    <div class="rank-progress card">
        <?php if ($next): ?>
            <?php $percent = round(($total - $rank['min_score']) / ($next['min_score'] - $rank['min_score']) * 100); ?>
            <span class="label"><?php echo number_format($next['min_score'] - $total); ?> points to <?php echo e($next['name']); ?></span>
            <div class="progress"><div style="width: <?php echo $percent; ?>%"></div></div>
        <?php else: ?>
            <span class="label">You have reached the highest rank.</span>
            <div class="progress"><div style="width: 100%"></div></div>
        <?php endif; ?>
    </div>

    <?php include 'includes/achievement_list.php'; ?>

<?php else: ?>

    <div class="form-row">
        <div class="form-card">
            <h2>Edit profile</h2>
            <form action="profile_process.php" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="update_details">

                <label for="username">Username</label>
                <input type="text" id="username" value="<?php echo e($user['username']); ?>" disabled>

                <label for="fullname">Full name</label>
                <input type="text" id="fullname" name="fullname" maxlength="100" required value="<?php echo e($user['fullname']); ?>">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" required value="<?php echo e($user['email']); ?>">

                <label for="bio">About me</label>
                <textarea id="bio" name="bio" rows="3" maxlength="150"><?php echo e($user['bio']); ?></textarea>
                <small>Up to 150 characters. Shown on your public profile.</small>

                <label for="favourite_game_id">Favourite game</label>
                <select id="favourite_game_id" name="favourite_game_id">
                    <option value="0">None</option>
                    <?php foreach ($all_games as $g): ?>
                        <option value="<?php echo $g['id']; ?>" <?php echo $g['id'] == $user['favourite_game_id'] ? 'selected' : ''; ?>>
                            <?php echo e($g['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-full">Save changes</button>
            </form>
        </div>

        <div class="form-column">
            <div class="form-card">
                <h2>Change password</h2>
                <form action="profile_process.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="change_password">

                    <label for="current_password">Current password</label>
                    <div class="password-box">
                        <input type="password" id="current_password" name="current_password" required>
                        <button type="button" class="show-password" onclick="togglePassword('current_password', this)" title="Show password">👁️</button>
                    </div>

                    <label for="new_password">New password</label>
                    <div class="password-box">
                        <input type="password" id="new_password" name="new_password" minlength="8" required>
                        <button type="button" class="show-password" onclick="togglePassword('new_password', this)" title="Show password">👁️</button>
                    </div>
                    <small>At least 8 characters, with a letter and a number.</small>

                    <label for="confirm_password">Confirm new password</label>
                    <div class="password-box">
                        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
                        <button type="button" class="show-password" onclick="togglePassword('confirm_password', this)" title="Show password">👁️</button>
                    </div>

                    <button type="submit" class="btn btn-full">Change password</button>
                </form>
            </div>

            <div class="form-card danger-card">
                <h2>Delete account</h2>
                <p class="muted">Your points, achievements and follows are deleted too. This cannot be undone.</p>
                <form action="profile_process.php" method="POST" onsubmit="return confirm('Delete your account? This cannot be undone.');">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete_account">

                    <label for="delete_password">Your password</label>
                    <div class="password-box">
                        <input type="password" id="delete_password" name="password" required>
                        <button type="button" class="show-password" onclick="togglePassword('delete_password', this)" title="Show password">👁️</button>
                    </div>

                    <button type="submit" class="btn btn-danger btn-full">Delete my account</button>
                </form>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
