<?php
require_once 'includes/config.php';

$user = require_login();
$games = get_games();

// The player's rank
$ranks = get_ranks();
$total = get_total_score($user['id']);
$rank = find_rank($total, $ranks);
$next = find_next_rank($total, $ranks);

// Newest announcements from the admin (at most 3)
$announcements = $conn->query("SELECT title, message, created_at FROM announcements
                               WHERE is_active = 1
                               ORDER BY created_at DESC, id DESC
                               LIMIT 3")->fetch_all(MYSQLI_ASSOC);

// Daily bonus: can the player claim it today?
$bonus_claimed = bonus_claimed_today($user['id']);

// Players this player follows, with their total points (games + daily bonus)
$stmt = $conn->prepare("SELECT u.username,
                               (SELECT COALESCE(SUM(score), 0) FROM scores WHERE user_id = u.id)
                             + (SELECT COALESCE(SUM(points), 0) FROM daily_bonus WHERE user_id = u.id) AS points
                        FROM follows f
                        JOIN users u ON u.id = f.following_id
                        WHERE f.follower_id = ? AND u.status = 'active'
                        ORDER BY points DESC, u.username");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$following = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = 'Games';
$active = 'games';
include 'includes/header.php';
?>

<?php foreach ($announcements as $news): ?>
    <div class="announcement">
        <span class="announcement-icon">📢</span>
        <div>
            <strong><?php echo e($news['title']); ?></strong>
            <span class="muted">&middot; <?php echo date('j M Y', strtotime($news['created_at'])); ?></span>
            <p><?php echo nl2br(e($news['message'])); ?></p>
        </div>
    </div>
<?php endforeach; ?>

<p class="welcome">Welcome back, <strong><?php echo e($user['username']); ?></strong></p>
<h1 class="page-title">Choose a game</h1>

<?php if (empty($games)): ?>
    <p class="empty">No games are available right now.</p>
<?php else: ?>
    <div class="game-grid">
        <?php foreach ($games as $game): ?>
            <a href="<?php echo e($game['slug']); ?>.php" class="game-card game-card-link">
                <img src="images/<?php echo e($game['slug']); ?>.svg" alt="<?php echo e($game['name']); ?>">
                <div class="game-card-body">
                    <h3><?php echo e($game['name']); ?></h3>
                    <p><?php echo e($game['description']); ?></p>
                    <span class="btn btn-small">Play</span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="rank-box">
    <div>
        <span class="label">Your rank</span>
        <?php echo rank_badge($rank); ?>
    </div>
    <div>
        <span class="label">Total score</span>
        <strong class="big-number"><?php echo number_format($total); ?></strong>
    </div>
    <div class="rank-progress">
        <?php if ($next): ?>
            <?php $percent = round(($total - $rank['min_score']) / ($next['min_score'] - $rank['min_score']) * 100); ?>
            <span class="label"><?php echo number_format($next['min_score'] - $total); ?> points to <?php echo e($next['name']); ?></span>
            <div class="progress"><div style="width: <?php echo $percent; ?>%"></div></div>
        <?php else: ?>
            <span class="label">You have reached the highest rank.</span>
            <div class="progress"><div style="width: 100%"></div></div>
        <?php endif; ?>
    </div>
    <div class="bonus">
        <?php if ($bonus_claimed): ?>
            <span class="bonus-done">&#10003; Daily bonus claimed</span>
            <small>Come back tomorrow</small>
        <?php else: ?>
            <form action="bonus_process.php" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn">Claim daily bonus +<?php echo DAILY_BONUS; ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>

<h2 class="section-title">Following</h2>
<?php if (empty($following)): ?>
    <p class="empty">You are not following anyone yet. <a href="leaderboard.php">Find players on the leaderboard</a></p>
<?php else: ?>
    <div class="follow-grid">
        <?php foreach ($following as $f): ?>
            <a href="player.php?name=<?php echo urlencode($f['username']); ?>" class="follow-card">
                <span class="avatar avatar-small"><?php echo e(strtoupper(substr($f['username'], 0, 1))); ?></span>
                <span>
                    <span class="follow-name"><?php echo e($f['username']); ?></span>
                    <?php echo rank_badge(find_rank($f['points'], $ranks)); ?>
                    <span class="follow-points"><?php echo number_format($f['points']); ?> points</span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
