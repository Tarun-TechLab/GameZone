<?php
// Shows a player's achievements, grouped by game.
// Used by profile.php and player.php. Before including it, set:
//   $achievements = get_player_achievements($user_id);

// Count all achievements and the unlocked ones
$count = 0;
$unlocked = 0;
foreach ($achievements as $list) {
    foreach ($list as $a) {
        $count++;
        if ($a['unlocked_at'] !== null) {
            $unlocked++;
        }
    }
}
?>
<h2 class="section-title">Achievements <span class="muted">(<?php echo $unlocked; ?> of <?php echo $count; ?>)</span></h2>

<?php foreach ($achievements as $game_name => $list): ?>
    <h3 class="game-heading"><?php echo e($game_name); ?></h3>
    <div class="achievement-grid">
        <?php foreach ($list as $a): ?>
            <div class="achievement <?php echo $a['unlocked_at'] === null ? 'locked' : ''; ?>">
                <span class="achievement-icon"><?php echo e($a['icon']); ?></span>
                <div>
                    <strong><?php echo e($a['name']); ?></strong>
                    <p><?php echo e($a['description']); ?></p>
                    <small>
                        <?php if ($a['unlocked_at'] === null): ?>
                            Locked
                        <?php else: ?>
                            Unlocked on <?php echo date('j M Y', strtotime($a['unlocked_at'])); ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
