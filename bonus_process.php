<?php
require_once 'includes/config.php';

$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
check_csrf();

$today = date('Y-m-d');
$points = DAILY_BONUS;
$total_before = get_total_score($user['id']);

// The primary key (user_id, claimed_on) allows only one row per player per day,
// so INSERT IGNORE adds nothing if today's bonus was already claimed.
$stmt = $conn->prepare("INSERT IGNORE INTO daily_bonus (user_id, claimed_on, points) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $user['id'], $today, $points);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    $message = 'You got your daily bonus of ' . $points . ' points!';

    // Did the bonus move the player up a rank?
    $ranks = get_ranks();
    $old_rank = find_rank($total_before, $ranks);
    $new_rank = find_rank($total_before + $points, $ranks);
    if ($new_rank['id'] != $old_rank['id']) {
        $message .= ' Rank up: you are now ' . $new_rank['name'] . '.';
    }

    $_SESSION['success'] = $message;
} else {
    $_SESSION['errors'] = ['You have already claimed today\'s bonus. Come back tomorrow!'];
}

header('Location: dashboard.php');
exit;
