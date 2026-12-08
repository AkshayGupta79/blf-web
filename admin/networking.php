<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    // Format tip number to have leading zero if numeric
    $tip_number = trim($_POST['tip_number'] ?? '');
    if (is_numeric($tip_number)) {
        $tip_number = sprintf("%02d", $tip_number);
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO networking_tips (tip_number, title, description, sort_order) VALUES (?,?,?,?)');
        $stmt->execute([
            $tip_number,
            trim($_POST['title']),
            trim($_POST['description']),
            (int)$_POST['sort_order']
        ]);
        $msg = 'Networking tip added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE networking_tips SET tip_number=?, title=?, description=?, sort_order=? WHERE id=?');
        $stmt->execute([
            $tip_number,
            trim($_POST['title']),
            trim($_POST['description']),
            (int)$_POST['sort_order'],
            (int)$_POST['id']
        ]);
        $msg = 'Networking tip updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM networking_tips WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Networking tip deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM networking_tips WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM networking_tips ORDER BY sort_order ASC, tip_number ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Networking Tips</h1>
    <p>Manage networking tips content</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Tip' : 'Add New Tip' ?></h2>
        <?php if ($edit_item): ?>
            <a href="networking.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Tip Number</label>
                    <input type="text" name="tip_number" class="form-control" value="<?= htmlspecialchars($edit_item['tip_number'] ?? '01') ?>" placeholder="e.g. 05" required>
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit_item['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_item['sort_order'] ?? '0') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= htmlspecialchars($edit_item['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Tip' : '+ Add Tip' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>All Networking Tips (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Tip</th><th>Title</th><th>Description</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted" style="padding:32px">No networking tips found.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><span class="badge badge-blue">#<?= $item['tip_number'] ?></span></td>
                            <td><strong><?= htmlspecialchars($item['title']) ?></strong></td>
                            <td class="truncate"><?= htmlspecialchars($item['description']) ?></td>
                            <td><?= $item['sort_order'] ?></td>
                            <td class="actions">
                                <a href="networking.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this tip?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
