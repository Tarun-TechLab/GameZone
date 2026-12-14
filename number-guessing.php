<?php
require_once 'includes/config.php';

$user = require_login();
$game = require_game('number-guessing');

$page_title = 'Number Guessing';
$active = 'games';
$page_script = 'number-guessing.js';
include 'includes/header.php';
?>

<div class="game-page">
    <a href="dashboard.php" class="back-link">&larr; All games</a>
    <h1 class="page-title">Number Guessing</h1>
    <p class="muted"><?php echo e($game['description']); ?></p>

    <div class="game-layout">
        <div class="guess-box">
            <p id="range" class="guess-range">I am thinking of a number between 1 and 50.</p>

            <form class="guess-form" onsubmit="checkGuess(); return false;" novalidate>
                <input type="number" id="guess" min="1" max="50" placeholder="Your guess" autocomplete="off">
                <button type="submit" class="btn" id="guess-button">Guess</button>
            </form>

            <p id="message" class="game-status">Make your first guess.</p>
            <p class="muted">Tries left: <strong id="tries">7</strong></p>
            <div id="previous" class="previous-guesses"></div>
        </div>

        <div class="game-side">
            <div class="side-card">
                <label for="level">Level</label>
                <select id="level" onchange="newGame()">
                    <option value="easy">Easy (1 to 20, 6 tries)</option>
                    <option value="medium" selected>Medium (1 to 50, 7 tries)</option>
                    <option value="hard">Hard (1 to 100, 7 tries)</option>
                </select>
                <button type="button" class="btn" onclick="newGame()">New game</button>
            </div>

            <div id="result" class="result-box" hidden></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
