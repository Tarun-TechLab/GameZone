<?php
require_once 'includes/config.php';

$admin = require_admin();

$games = get_games(false);

// What each type of achievement counts
$types = [
    'wins' => 'Games won',
    'games' => 'Games played',
    'score' => 'Best score in one game',
    'hard_wins' => 'Games won on Hard'
];

// Editing an achievement? (admin_achievements.php?edit=3)
$editing = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM achievements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}

// Values for the form: the achievement being edited, or what was typed before an error, or empty
$form = [
    'game_id' => '', 'icon' => '🏆', 'name' => '', 'description' => '', 'type' => 'wins', 'target' => 1
];
if ($editing) {
    $form = $editing;
}
if (isset($_SESSION['form_data'])) {
    $form = $_SESSION['form_data'];
    unset($_SESSION['form_data']);
}

// All achievements, with how many players have unlocked each one
$achievements = $conn->query("SELECT a.*, g.name AS game_name,
                                     (SELECT COUNT(*) FROM user_achievements WHERE achievement_id = a.id) AS players
                              FROM achievements a
                              JOIN games g ON g.id = a.game_id
                              ORDER BY g.id, a.id")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin - Achievements';
$active = 'admin';
$admin_tab = 'achievements';
include 'includes/header.php';
include 'includes/admin_tabs.php';
?>

<div class="card">
    <h2><?php echo $editing ? 'Edit achievement' : 'Add an achievement'; ?></h2>

    <form action="admin_achievements_process.php" method="POST" class="achievement-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $editing ? 'update' : 'add'; ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo $editing['id']; ?>">
        <?php endif; ?>

        <div>
            <label for="game_id">Game</label>
            <select id="game_id" name="game_id" required>
                <?php foreach ($games as $g): ?>
                    <option value="<?php echo $g['id']; ?>" <?php echo $form['game_id'] == $g['id'] ? 'selected' : ''; ?>>
                        <?php echo e($g['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="icon">Icon</label>
            <input type="text" id="icon" name="icon" maxlength="10" required value="<?php echo e($form['icon']); ?>">
        </div>
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="50" required value="<?php echo e($form['name']); ?>">
        </div>
        <div class="wide">
            <label for="description">Description</label>
            <input type="text" id="description" name="description" maxlength="150" required value="<?php echo e($form['description']); ?>">
        </div>
        <div>
            <label for="type">Counts</label>
            <select id="type" name="type">
                <?php foreach ($types as $value => $label): ?>
                    <option value="<?php echo $value; ?>" <?php echo $form['type'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="target">Target</label>
            <input type="number" id="target" name="target" min="1" max="100000" required value="<?php echo e($form['target']); ?>">
        </div>
        <div class="form-buttons">
            <button type="submit" class="btn"><?php echo $editing ? 'Save changes' : 'Add achievement'; ?></button>
            <?php if ($editing): ?>
                <a href="admin_achievements.php" class="btn btn-outline">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Game</th>
                <th></th>
                <th>Name</th>
                <th>Description</th>
                <th>Goal</th>
                <th class="right">Players</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($achievements as $a): ?>
                <tr>
                    <td><?php echo e($a['game_name']); ?></td>
                    <td class="icon-cell"><?php echo e($a['icon']); ?></td>
                    <td><strong><?php echo e($a['name']); ?></strong></td>
                    <td><?php echo e($a['description']); ?></td>
                    <td><?php echo e($types[$a['type']]); ?>: <?php echo number_format($a['target']); ?></td>
                    <td class="right"><?php echo $a['players']; ?></td>
                    <td>
                        <span class="pill <?php echo $a['is_active'] ? 'pill-on' : 'pill-off'; ?>">
                            <?php echo $a['is_active'] ? 'On' : 'Off'; ?>
                        </span>
                    </td>
                    <td>
                        <form action="admin_achievements_process.php" method="POST" class="action-buttons">
                            <a href="admin_achievements.php?edit=<?php echo $a['id']; ?>" class="btn btn-small btn-outline">Edit</a>
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                            <button type="submit" name="action" value="toggle" class="btn btn-small btn-outline">
                                <?php echo $a['is_active'] ? 'Turn off' : 'Turn on'; ?>
                            </button>
                            <button type="submit" name="action" value="delete" class="btn btn-small btn-danger"
                                    onclick="return confirm('Delete this achievement? Players will lose it too.');">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
