<?php
require_once 'includes/config.php';

$games = get_games();
$ranks = get_ranks();

$page_title = 'Home';
$active = 'home';
include 'includes/header.php';
?>

<section class="hero">
    <h1>Play. Score. <span>Rank up.</span></h1>
    <p>Three classic games in one place. Every game you finish adds points to your account, from Noob all the way to Legend.</p>
    <div class="hero-buttons">
        <?php if (is_logged_in()): ?>
            <a href="dashboard.php" class="btn">Play now</a>
        <?php else: ?>
            <a href="register.php" class="btn">Create account</a>
            <a href="login.php" class="btn btn-outline">Login</a>
        <?php endif; ?>
    </div>
</section>

<h2 class="section-title">Games</h2>
<div class="game-grid">
    <?php foreach ($games as $game): ?>
        <div class="game-card">
            <img src="images/<?php echo e($game['slug']); ?>.svg" alt="<?php echo e($game['name']); ?>">
            <div class="game-card-body">
                <h3><?php echo e($game['name']); ?></h3>
                <p><?php echo e($game['description']); ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="section-title">Ranks</h2>
<div class="rank-ladder">
    <?php foreach ($ranks as $rank): ?>
        <div class="rank-step">
            <?php echo rank_badge($rank); ?>
            <span><?php echo number_format($rank['min_score']); ?>+ points</span>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
