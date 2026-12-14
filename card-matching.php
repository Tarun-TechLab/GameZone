<?php
require_once 'includes/config.php';

$user = require_login();
$game = require_game('card-matching');

$page_title = 'Card Matching';
$active = 'games';
$page_script = 'card-matching.js';
include 'includes/header.php';
?>

<div class="game-page">
    <a href="dashboard.php" class="back-link">&larr; All games</a>
    <h1 class="page-title">Card Matching</h1>
    <p class="muted"><?php echo e($game['description']); ?></p>

    <div class="game-layout">
        <div id="cards" class="card-grid"></div>

        <div class="game-side">
            <div class="side-card">
                <div class="counters">
                    <div><span class="label">Moves</span><strong id="moves">0</strong></div>
                    <div><span class="label">Pairs</span><strong><span id="pairs">0</span> / 8</strong></div>
                </div>
                <button type="button" class="btn" onclick="newGame()">New game</button>
            </div>

            <p id="status" class="game-status">Shuffling the cards...</p>
            <div id="result" class="result-box" hidden></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
