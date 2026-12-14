<?php
require_once 'includes/config.php';

$admin = require_admin();

// Numbers for the cards
$players = $conn->query("SELECT COUNT(*) AS n FROM users")->fetch_assoc()['n'];
$blocked = $conn->query("SELECT COUNT(*) AS n FROM users WHERE status = 'blocked'")->fetch_assoc()['n'];
$games_on = $conn->query("SELECT COUNT(*) AS n FROM games WHERE is_active = 1")->fetch_assoc()['n'];
$games_all = $conn->query("SELECT COUNT(*) AS n FROM games")->fetch_assoc()['n'];
$played = $conn->query("SELECT COUNT(*) AS n FROM scores")->fetch_assoc()['n'];
$unlocked = $conn->query("SELECT COUNT(*) AS n FROM user_achievements")->fetch_assoc()['n'];

// Check that Python and both scripts work.
// On this board the computer (O) can win on square 5, so a working script prints 5.
$python_version = trim((string) shell_exec(escapeshellarg(PYTHON) . ' --version 2>&1'));
$ttt_output = run_python('ttt_cpu.py', ['XX-OO----', 'hard']);
$cards_output = run_python('shuffle_cards.py');

$ttt_ok = ($ttt_output === '5');
$cards_ok = (count(explode(',', $cards_output)) === 16);

$page_title = 'Admin';
$active = 'admin';
$admin_tab = 'overview';
include 'includes/header.php';
include 'includes/admin_tabs.php';
?>

<div class="stat-grid">
    <div class="stat-card">
        <span class="label">Users</span>
        <strong class="big-number"><?php echo $players; ?></strong>
        <small><?php echo $blocked; ?> blocked</small>
    </div>
    <div class="stat-card">
        <span class="label">Games turned on</span>
        <strong class="big-number"><?php echo $games_on; ?> / <?php echo $games_all; ?></strong>
    </div>
    <div class="stat-card">
        <span class="label">Games played</span>
        <strong class="big-number"><?php echo $played; ?></strong>
    </div>
    <div class="stat-card">
        <span class="label">Achievements unlocked</span>
        <strong class="big-number"><?php echo $unlocked; ?></strong>
    </div>
</div>

<div class="card">
    <h2>Python</h2>
    <div class="scroll-x">
    <table class="table">
        <tr>
            <td>Command</td>
            <td><code><?php echo e(PYTHON); ?></code></td>
            <td><?php echo e($python_version); ?></td>
        </tr>
        <tr>
            <td>Tic-Tac-Toe computer <small class="muted">(python/ttt_cpu.py)</small></td>
            <td><?php echo $ttt_ok ? '<span class="pill pill-on">Working</span>' : '<span class="pill pill-off">Not working</span>'; ?></td>
            <td><?php if (!$ttt_ok): ?><pre><?php echo e($ttt_output); ?></pre><?php endif; ?></td>
        </tr>
        <tr>
            <td>Card shuffle <small class="muted">(python/shuffle_cards.py)</small></td>
            <td><?php echo $cards_ok ? '<span class="pill pill-on">Working</span>' : '<span class="pill pill-off">Not working</span>'; ?></td>
            <td><?php if (!$cards_ok): ?><pre><?php echo e($cards_output); ?></pre><?php endif; ?></td>
        </tr>
    </table>
    </div>
    <?php if (!$ttt_ok || !$cards_ok): ?>
        <p class="muted">Set the PYTHON line in includes/config.php to 'py' or to the full path of python.exe, then reload this page.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
