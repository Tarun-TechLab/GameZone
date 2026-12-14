<?php
// Saves a finished game.
// The game page sends: game, level, result (win or loss) and, for some games,
// the number of tries or moves. The points are worked out here, not in the browser.
require_once 'includes/config.php';
header('Content-Type: application/json');

$user = current_user();
if ($user === null) {
    echo json_encode(['ok' => false, 'message' => 'Please log in again to save your score.']);
    exit;
}

$game = get_game(isset($_POST['game']) ? $_POST['game'] : '');
if ($game === null || $game['is_active'] != 1) {
    echo json_encode(['ok' => false, 'message' => 'This game is turned off, so the score was not saved.']);
    exit;
}

$level = isset($_POST['level']) ? $_POST['level'] : '';
$result = isset($_POST['result']) ? $_POST['result'] : '';

// Points for a win on each level (Tic-Tac-Toe and Number Guessing)
$level_points = ['easy' => 50, 'medium' => 100, 'hard' => 200];

$score = -1;   // stays -1 if the data is not valid

if ($game['slug'] === 'tic-tac-toe') {

    if (isset($level_points[$level]) && ($result === 'win' || $result === 'loss')) {
        $score = ($result === 'win') ? $level_points[$level] : 0;
    }

} elseif ($game['slug'] === 'number-guessing') {

    // Tries allowed on each level (the same numbers are in js/number-guessing.js)
    $max_tries = ['easy' => 6, 'medium' => 7, 'hard' => 7];
    $tries = isset($_POST['tries']) ? (int) $_POST['tries'] : 0;

    if (isset($level_points[$level])) {
        if ($result === 'win' && $tries >= 1 && $tries <= $max_tries[$level]) {
            // Level points + 10 for every try that was not needed
            $score = $level_points[$level] + ($max_tries[$level] - $tries) * 10;
        } elseif ($result === 'loss' && $tries === $max_tries[$level]) {
            $score = 0;
        }
    }

} elseif ($game['slug'] === 'card-matching') {

    $moves = isset($_POST['moves']) ? (int) $_POST['moves'] : 0;

    // 8 moves is a perfect game (300 points). Every extra move costs 10 points, but a game is worth at least 50.
    if ($level === 'none' && $result === 'win' && $moves >= 8 && $moves <= 500) {
        $score = max(50, 300 - ($moves - 8) * 10);
    }
}

if ($score < 0) {
    echo json_encode(['ok' => false, 'message' => 'The game data was not valid, so the score was not saved.']);
    exit;
}

$total_before = get_total_score($user['id']);

// Save the game
$stmt = $conn->prepare("INSERT INTO scores (user_id, game_id, level, result, score) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iissi", $user['id'], $game['id'], $level, $result, $score);
$stmt->execute();

// New achievements and the new rank
$new_achievements = check_achievements($user['id'], $game['id']);

$total = $total_before + $score;
$ranks = get_ranks();
$old_rank = find_rank($total_before, $ranks);
$rank = find_rank($total, $ranks);

echo json_encode([
    'ok' => true,
    'score' => $score,
    'total' => $total,
    'rank' => $rank['name'],
    'rank_up' => $rank['id'] != $old_rank['id'],
    'achievements' => $new_achievements
]);
