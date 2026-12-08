<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_all') {
        $keys = $_POST['content_key'] ?? [];
        $values = $_POST['content_value'] ?? [];

        foreach ($keys as $i => $key) {
            $stmt = $pdo->prepare('UPDATE page_contents SET content_value = ? WHERE content_key = ?');
            $stmt->execute([trim($values[$i] ?? ''), $key]);
        }
        $msg = 'About content updated successfully!';
        $msg_type = 'success';
    }
}

$items = [];
if ($db_connected) {
    $stmt = $pdo->prepare("SELECT * FROM page_contents WHERE content_key LIKE 'about_%' ORDER BY content_key ASC");
    $stmt->execute();
    $items = $stmt->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>About Page Content</h1>
    <p>Edit the about page content sections</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (empty($items)): ?>
    <div class="alert alert-info">ℹ️ No about content entries found in page_contents table. Add entries with content_key starting with "about_".</div>
<?php else: ?>
    <div class="card">
        <div class="card-header">
            <h2>About Page Content</h2>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="update_all">

                <?php foreach ($items as $item): ?>
                    <div class="form-group">
                        <label><?= htmlspecialchars($item['description'] ?: $item['content_key']) ?></label>
                        <small class="form-text" style="margin-bottom:6px;display:block">Key: <?= htmlspecialchars($item['content_key']) ?></small>
                        <input type="hidden" name="content_key[]" value="<?= htmlspecialchars($item['content_key']) ?>">
                        <?php if (strlen($item['content_value']) > 100): ?>
                            <textarea name="content_value[]" class="form-control" rows="4"><?= htmlspecialchars($item['content_value']) ?></textarea>
                        <?php else: ?>
                            <input type="text" name="content_value[]" class="form-control" value="<?= htmlspecialchars($item['content_value']) ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary">✓ Save All Changes</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
