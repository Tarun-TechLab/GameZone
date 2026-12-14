<?php
require_once 'includes/config.php';

// Whose profile? Example: player.php?name=Tarun_1326
$name = isset($_GET['name']) ? $_GET['name'] : '';

// Only public details are read: the email and full name stay private
$stmt = $conn->prepare("SELECT u.id, u.username, u.bio, u.created_at, g.name AS favourite_game
                        FROM users u
                        LEFT JOIN games g ON g.id = u.favourite_game_id
                        WHERE u.username = ? AND u.status = 'active'");
$stmt->bind_param("s", $name);
$stmt->execute();
$player = $stmt->get_result()->fetch_assoc();

if ($player) {
    $ranks = get_ranks();
    $total = get_total_score($player['id']);
    $rank = find_rank($total, $ranks);
    $achievements = get_player_achievements($player['id']);
    $counts = get_follow_counts($player['id']);

    // Follow button: only for logged-in players looking at someone else
    $is_me = is_logged_in() && $_SESSION['user_id'] == $player['id'];
    $can_follow = is_logged_in() && !$is_me;
    $following = $can_follow ? is_following($_SESSION['user_id'], $player['id']) : false;

    $page_title = $player['username'];
} else {
    http_response_code(404);
    $page_title = 'Player not found';
}

$active = 'leaderboard';
include 'includes/header.php';
?>

<a href="leaderboard.php" class="back-link">&larr; Leaderboard</a>

<?php if (!$player): ?>

    <h1 class="page-title">Player not found</h1>
    <p class="empty">There is no player with this name.</p>

<?php else: ?>

    <h1 class="page-title">Player profile</h1>

    <div class="profile-card">
        <div class="avatar"><?php echo e(strtoupper(substr($player['username'], 0, 1))); ?></div>
        <div class="profile-info">
            <h2><?php echo e($player['username']); ?></h2>
            <p class="muted">
                Member since <?php echo date('j F Y', strtotime($player['created_at'])); ?>
                &middot; <?php echo followers_text($counts['followers']); ?>
                &middot; <?php echo $counts['following']; ?> following
            </p>
            <?php if ($player['bio'] !== null && $player['bio'] !== ''): ?>
                <p class="bio"><?php echo e($player['bio']); ?></p>
            <?php endif; ?>
            <?php if ($player['favourite_game'] !== null): ?>
                <p class="muted">Favourite game: <strong><?php echo e($player['favourite_game']); ?></strong></p>
            <?php endif; ?>

            <?php if ($is_me): ?>
                <a href="profile.php?tab=edit" class="btn btn-small btn-outline">Edit my profile</a>
            <?php elseif ($can_follow): ?>
                <form action="follow_process.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="name" value="<?php echo e($player['username']); ?>">
                    <?php if ($following): ?>
                        <button type="submit" name="action" value="unfollow" class="btn btn-small btn-outline">Unfollow</button>
                    <?php else: ?>
                        <button type="submit" name="action" value="follow" class="btn btn-small">Follow</button>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
        <div class="profile-rank">
            <?php echo rank_badge($rank); ?>
            <strong class="big-number"><?php echo number_format($total); ?></strong>
            <span class="label">points</span>
        </div>
    </div>

    <?php include 'includes/achievement_list.php'; ?>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
