<?php
require_once 'includes/config.php';

$admin = require_admin();

// All games, with how many times each one was played
$games = $conn->query("SELECT g.*, (SELECT COUNT(*) FROM scores WHERE game_id = g.id) AS played
                       FROM games g
                       ORDER BY g.id")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin - Games';
$active = 'admin';
$admin_tab = 'games';
include 'includes/header.php';
include 'includes/admin_tabs.php';
?>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th></th>
                <th>Game</th>
                <th>Description</th>
                <th class="right">Times played</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($games as $g): ?>
                <tr>
                    <td><img src="images/<?php echo e($g['slug']); ?>.svg" alt="" class="table-image"></td>
                    <td><strong><?php echo e($g['name']); ?></strong></td>
                    <td><?php echo e($g['description']); ?></td>
                    <td class="right"><?php echo $g['played']; ?></td>
                    <td>
                        <span class="pill <?php echo $g['is_active'] ? 'pill-on' : 'pill-off'; ?>">
                            <?php echo $g['is_active'] ? 'On' : 'Off'; ?>
                        </span>
                    </td>
                    <td>
                        <form action="admin_games_process.php" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                            <button type="submit" class="btn btn-small btn-outline">
                                <?php echo $g['is_active'] ? 'Turn off' : 'Turn on'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
