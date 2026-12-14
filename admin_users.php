<?php
require_once 'includes/config.php';

$admin = require_admin();

// All users with their total points (games + daily bonus)
$users = $conn->query("SELECT u.*,
                              (SELECT COALESCE(SUM(score), 0) FROM scores WHERE user_id = u.id)
                            + (SELECT COALESCE(SUM(points), 0) FROM daily_bonus WHERE user_id = u.id) AS total
                       FROM users u
                       ORDER BY u.id")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin - Users';
$active = 'admin';
$admin_tab = 'users';
include 'includes/header.php';
include 'includes/admin_tabs.php';
?>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th class="right">Points</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><strong><?php echo e($u['username']); ?></strong></td>
                    <td><?php echo e($u['fullname']); ?></td>
                    <td><?php echo e($u['email']); ?></td>
                    <td><span class="pill <?php echo $u['role'] === 'admin' ? 'pill-admin' : ''; ?>"><?php echo ucfirst($u['role']); ?></span></td>
                    <td><span class="pill <?php echo $u['status'] === 'active' ? 'pill-on' : 'pill-off'; ?>"><?php echo ucfirst($u['status']); ?></span></td>
                    <td class="right"><?php echo number_format($u['total']); ?></td>
                    <td><?php echo date('j M Y', strtotime($u['created_at'])); ?></td>
                    <td>
                        <?php if ($u['id'] == $admin['id']): ?>
                            <span class="muted">This is you</span>
                        <?php else: ?>
                            <form action="admin_users_process.php" method="POST" class="action-buttons">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                <?php if ($u['status'] === 'active'): ?>
                                    <button type="submit" name="action" value="block" class="btn btn-small btn-outline">Block</button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="unblock" class="btn btn-small btn-outline">Unblock</button>
                                <?php endif; ?>

                                <?php if ($u['role'] === 'player'): ?>
                                    <button type="submit" name="action" value="make_admin" class="btn btn-small btn-outline">Make admin</button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="make_player" class="btn btn-small btn-outline">Make player</button>
                                <?php endif; ?>

                                <button type="submit" name="action" value="delete" class="btn btn-small btn-danger"
                                        onclick="return confirm('Delete <?php echo e($u['username']); ?> and all of their scores?');">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
