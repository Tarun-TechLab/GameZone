<?php
// Functions used by many pages. config.php includes this file.

// Makes text safe to print inside HTML (stops HTML and JavaScript injection).
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// ---------------------------------------------------------------- Login

function is_logged_in()
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function is_admin()
{
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

// Returns the logged-in user's row from the database.
// Returns null if nobody is logged in, or the account was blocked or deleted.
function current_user()
{
    global $conn;

    if (!is_logged_in()) {
        return null;
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND status = 'active'");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    return $user ? $user : null;
}

// Put this at the top of every page that needs a logged-in player.
function require_login()
{
    $user = current_user();

    if ($user === null) {
        $_SESSION = [];
        $_SESSION['errors'] = ['Please log in to continue.'];
        header('Location: login.php');
        exit;
    }

    $_SESSION['role'] = $user['role'];   // keeps the menu up to date if the admin changed the role
    return $user;
}

// Put this at the top of every admin page.
function require_admin()
{
    $user = require_login();

    if ($user['role'] !== 'admin') {
        header('Location: dashboard.php');
        exit;
    }
    return $user;
}

// ---------------------------------------------------------------- Forms

// A secret token that is added to every form of a logged-in user.
// The _process.php file checks it, so another website cannot send our forms.
function csrf_field()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

function check_csrf()
{
    if (!isset($_POST['token'], $_SESSION['token']) || !hash_equals($_SESSION['token'], $_POST['token'])) {
        die('This form has expired. Please go back, refresh the page and try again.');
    }
}

// Shows the success message or the list of errors saved by a _process.php file.
function show_messages()
{
    if (!empty($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . e($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }

    if (!empty($_SESSION['errors'])) {
        echo '<div class="alert alert-error"><ul>';
        foreach ($_SESSION['errors'] as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
        unset($_SESSION['errors']);
    }
}

// ---------------------------------------------------------------- Games

// All games (only the ones that are turned on, unless $only_active is false)
function get_games($only_active = true)
{
    global $conn;

    $sql = "SELECT * FROM games";
    if ($only_active) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY id";

    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// One game, found by its slug, for example 'tic-tac-toe'
function get_game($slug)
{
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM games WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $game = $stmt->get_result()->fetch_assoc();

    return $game ? $game : null;
}

// Used at the top of each game page: sends the player back if the game is turned off.
function require_game($slug)
{
    $game = get_game($slug);

    if ($game === null || $game['is_active'] != 1) {
        $_SESSION['errors'] = ['This game is turned off at the moment.'];
        header('Location: dashboard.php');
        exit;
    }
    return $game;
}

// ---------------------------------------------------------------- Scores and ranks

// A player's total points = points from games + points from daily bonuses
function get_total_score($user_id)
{
    global $conn;

    $stmt = $conn->prepare("SELECT (SELECT COALESCE(SUM(score), 0) FROM scores WHERE user_id = ?)
                                 + (SELECT COALESCE(SUM(points), 0) FROM daily_bonus WHERE user_id = ?) AS total");
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();

    return (int) $stmt->get_result()->fetch_assoc()['total'];
}

// Points a player gets for the daily bonus
define('DAILY_BONUS', 25);

// Has the player already claimed today's daily bonus?
function bonus_claimed_today($user_id)
{
    global $conn;

    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT user_id FROM daily_bonus WHERE user_id = ? AND claimed_on = ?");
    $stmt->bind_param("is", $user_id, $today);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}

// All ranks, lowest first: Noob, Rookie, Pro, Master, Legend
function get_ranks()
{
    global $conn;
    return $conn->query("SELECT * FROM ranks ORDER BY min_score")->fetch_all(MYSQLI_ASSOC);
}

// The rank for a total score. Example: 1200 points = Pro
function find_rank($total, $ranks)
{
    $rank = $ranks[0];
    foreach ($ranks as $r) {
        if ($total >= $r['min_score']) {
            $rank = $r;
        }
    }
    return $rank;
}

// The next rank to reach, or null when the player is already a Legend
function find_next_rank($total, $ranks)
{
    foreach ($ranks as $r) {
        if ($r['min_score'] > $total) {
            return $r;
        }
    }
    return null;
}

// A coloured label with the rank name
function rank_badge($rank)
{
    return '<span class="rank-badge" style="--rank-color: ' . e($rank['color']) . '">' . e($rank['name']) . '</span>';
}

// ---------------------------------------------------------------- Following

// Does $follower_id follow $following_id?
function is_following($follower_id, $following_id)
{
    global $conn;

    $stmt = $conn->prepare("SELECT follower_id FROM follows WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $follower_id, $following_id);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}

// How many players follow this player, and how many this player follows (blocked players are not counted)
function get_follow_counts($user_id)
{
    global $conn;

    $stmt = $conn->prepare("SELECT
            (SELECT COUNT(*) FROM follows f JOIN users u ON u.id = f.follower_id
             WHERE f.following_id = ? AND u.status = 'active') AS followers,
            (SELECT COUNT(*) FROM follows f JOIN users u ON u.id = f.following_id
             WHERE f.follower_id = ? AND u.status = 'active') AS following");
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

// "1 follower", "3 followers"
function followers_text($count)
{
    return $count . ($count == 1 ? ' follower' : ' followers');
}

// ---------------------------------------------------------------- Achievements

// Every achievement that is turned on, grouped by game, with the date the player
// unlocked it (unlocked_at is NULL while it is still locked).
// Example: $achievements['Tic-Tac-Toe'] = [ [name => 'First Win', ...], ... ]
function get_player_achievements($user_id)
{
    global $conn;

    $stmt = $conn->prepare("SELECT a.*, g.name AS game_name, ua.unlocked_at
                            FROM achievements a
                            JOIN games g ON g.id = a.game_id
                            LEFT JOIN user_achievements ua ON ua.achievement_id = a.id AND ua.user_id = ?
                            WHERE a.is_active = 1
                            ORDER BY g.id, a.id");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $achievements = [];
    while ($row = $result->fetch_assoc()) {
        $achievements[$row['game_name']][] = $row;
    }
    return $achievements;
}

// After a game is saved: gives the player every achievement of that game
// they have now earned, and returns the new ones so the game page can show them.
function check_achievements($user_id, $game_id)
{
    global $conn;

    // The player's numbers for this game
    $stmt = $conn->prepare("SELECT COUNT(*) AS games,
                                   SUM(result = 'win') AS wins,
                                   SUM(result = 'win' AND level = 'hard') AS hard_wins,
                                   MAX(score) AS score
                            FROM scores
                            WHERE user_id = ? AND game_id = ?");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
    $numbers = $stmt->get_result()->fetch_assoc();

    // Achievements of this game that the player does not have yet
    $stmt = $conn->prepare("SELECT * FROM achievements
                            WHERE game_id = ? AND is_active = 1
                            AND id NOT IN (SELECT achievement_id FROM user_achievements WHERE user_id = ?)");
    $stmt->bind_param("ii", $game_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $new = [];
    while ($achievement = $result->fetch_assoc()) {
        $type = $achievement['type'];   // wins, games, score or hard_wins

        if ((int) $numbers[$type] >= (int) $achievement['target']) {
            $insert = $conn->prepare("INSERT IGNORE INTO user_achievements (user_id, achievement_id) VALUES (?, ?)");
            $insert->bind_param("ii", $user_id, $achievement['id']);
            $insert->execute();

            $new[] = ['icon' => $achievement['icon'], 'name' => $achievement['name']];
        }
    }
    return $new;
}

// ---------------------------------------------------------------- Python

// Runs one of the scripts in the python folder and returns what it printed.
// Example: run_python('ttt_cpu.py', ['XX-OO----', 'hard']) returns "5"
function run_python($script, $arguments = [])
{
    $command = escapeshellarg(PYTHON) . ' ' . escapeshellarg(dirname(__DIR__) . '/python/' . $script);

    foreach ($arguments as $argument) {
        $command .= ' ' . escapeshellarg($argument);
    }

    $output = shell_exec($command . ' 2>&1');
    return trim((string) $output);
}
