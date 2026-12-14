<?php
require_once 'includes/config.php';

$games = get_games();
$ranks = get_ranks();

// Which list to show: all games, or one game (leaderboard.php?game=tic-tac-toe)
$game = null;
if (isset($_GET['game'])) {
    $game = get_game($_GET['game']);
}

if ($game) {
    // Points from one game only
    $stmt = $conn->prepare("SELECT u.id, u.username, SUM(s.score) AS points
                            FROM scores s
                            JOIN users u ON u.id = s.user_id
                            WHERE u.status = 'active' AND s.game_id = ?
                            GROUP BY u.id, u.username
                            HAVING points > 0
                            ORDER BY points DESC, u.username
                            LIMIT 50");
    $stmt->bind_param("i", $game['id']);
    $stmt->execute();
    $players = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    // Total points: all games + daily bonuses
    $players = $conn->query("SELECT u.id, u.username,
                                    (SELECT COALESCE(SUM(score), 0) FROM scores WHERE user_id = u.id)
                                  + (SELECT COALESCE(SUM(points), 0) FROM daily_bonus WHERE user_id = u.id) AS points
                             FROM users u
                             WHERE u.status = 'active'
                             HAVING points > 0
                             ORDER BY points DESC, u.username
                             LIMIT 50")->fetch_all(MYSQLI_ASSOC);
}

$medals = [1 => '🥇', 2 => '🥈', 3 => '🥉'];
$my_id = is_logged_in() ? $_SESSION['user_id'] : 0;

$page_title = 'Leaderboard';
$active = 'leaderboard';
include 'includes/header.php';
?>

<h1 class="page-title">Leaderboard</h1>

<div class="tabs">
    <a href="leaderboard.php" class="<?php echo $game === null ? 'active' : ''; ?>">All games</a>
    <?php foreach ($games as $g): ?>
        <a href="leaderboard.php?game=<?php echo e($g['slug']); ?>"
           class="<?php echo ($game && $game['id'] == $g['id']) ? 'active' : ''; ?>"><?php echo e($g['name']); ?></a>
    <?php endforeach; ?>
</div>

<?php if (empty($players)): ?>
    <p class="empty">No scores yet. Be the first to play!</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table leaderboard">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Player</th>
                    <?php if ($game === null): ?><th>Rank</th><?php endif; ?>
                    <th class="right">Points</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($players as $i => $player): ?>
                    <?php $position = $i + 1; ?>
                    <tr class="<?php echo $player['id'] == $my_id ? 'me' : ''; ?>">
                        <td class="position"><?php echo isset($medals[$position]) ? $medals[$position] : $position; ?></td>
                        <td>
                            <a href="player.php?name=<?php echo urlencode($player['username']); ?>" class="player-link"><?php echo e($player['username']); ?></a>
                        </td>
                        <?php if ($game === null): ?>
                            <td><?php echo rank_badge(find_rank($player['points'], $ranks)); ?></td>
                        <?php endif; ?>
                        <td class="right"><strong><?php echo number_format($player['points']); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
