<?php
require_once 'includes/config.php';

$user = require_login();
$game = require_game('tic-tac-toe');

$page_title = 'Tic-Tac-Toe';
$active = 'games';
$page_script = 'tic-tac-toe.js';
include 'includes/header.php';
?>

<div class="game-page">
    <a href="dashboard.php" class="back-link">&larr; All games</a>
    <h1 class="page-title">Tic-Tac-Toe</h1>
    <p class="muted"><?php echo e($game['description']); ?></p>

    <div class="game-layout">
        <div class="ttt-board">
            <?php for ($i = 0; $i < 9; $i++): ?>
                <button type="button" class="ttt-cell" id="cell-<?php echo $i; ?>" onclick="playerMove(<?php echo $i; ?>)"></button>
            <?php endfor; ?>
        </div>

        <div class="game-side">
            <div class="side-card">
                <label for="level">Level</label>
                <select id="level" onchange="newGame()">
                    <option value="easy">Easy (50 points)</option>
                    <option value="medium" selected>Medium (100 points)</option>
                    <option value="hard">Hard (200 points)</option>
                </select>
                <button type="button" class="btn" onclick="newGame()">New game</button>
            </div>

            <p id="status" class="game-status">Your turn. You are X.</p>
            <p id="note" class="game-note"></p>
            <div id="result" class="result-box" hidden></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
