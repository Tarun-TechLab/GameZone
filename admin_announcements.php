<?php
require_once 'includes/config.php';

$admin = require_admin();

// Editing an announcement? (admin_announcements.php?edit=2)
$editing = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}

// Values for the form: the announcement being edited, or what was typed before an error, or empty
$form = ['title' => '', 'message' => ''];
if ($editing) {
    $form = $editing;
}
if (isset($_SESSION['form_data'])) {
    $form = $_SESSION['form_data'];
    unset($_SESSION['form_data']);
}

// All announcements, newest first, with the admin who posted each one
$announcements = $conn->query("SELECT a.*, u.username
                               FROM announcements a
                               LEFT JOIN users u ON u.id = a.created_by
                               ORDER BY a.created_at DESC, a.id DESC")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Admin - Announcements';
$active = 'admin';
$admin_tab = 'announcements';
include 'includes/header.php';
include 'includes/admin_tabs.php';
?>

<div class="card">
    <h2><?php echo $editing ? 'Edit announcement' : 'Post an announcement'; ?></h2>

    <form action="admin_announcements_process.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $editing ? 'update' : 'add'; ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo $editing['id']; ?>">
        <?php endif; ?>

        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="100" required value="<?php echo e($form['title']); ?>">

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="3" maxlength="500" required><?php echo e($form['message']); ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn"><?php echo $editing ? 'Save changes' : 'Post announcement'; ?></button>
            <?php if ($editing): ?>
                <a href="admin_announcements.php" class="btn btn-outline">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if (empty($announcements)): ?>
    <p class="empty">No announcements yet.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Posted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($announcements as $a): ?>
                    <tr>
                        <td><strong><?php echo e($a['title']); ?></strong></td>
                        <td><?php echo nl2br(e($a['message'])); ?></td>
                        <td>
                            <?php echo date('j M Y', strtotime($a['created_at'])); ?><br>
                            <small>by <?php echo $a['username'] !== null ? e($a['username']) : 'a deleted user'; ?></small>
                        </td>
                        <td>
                            <span class="pill <?php echo $a['is_active'] ? 'pill-on' : 'pill-off'; ?>">
                                <?php echo $a['is_active'] ? 'Shown' : 'Hidden'; ?>
                            </span>
                        </td>
                        <td>
                            <form action="admin_announcements_process.php" method="POST" class="action-buttons">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                <a href="admin_announcements.php?edit=<?php echo $a['id']; ?>" class="btn btn-small btn-outline">Edit</a>
                                <button type="submit" name="action" value="toggle" class="btn btn-small btn-outline">
                                    <?php echo $a['is_active'] ? 'Hide' : 'Show'; ?>
                                </button>
                                <button type="submit" name="action" value="delete" class="btn btn-small btn-danger"
                                        onclick="return confirm('Delete this announcement?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
