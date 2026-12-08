<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO advantages (advantage_text, sort_order) VALUES (?,?)');
        $stmt->execute([trim($_POST['advantage_text']), (int)$_POST['sort_order']]);
        $msg = 'Advantage added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE advantages SET advantage_text=?, sort_order=? WHERE id=?');
        $stmt->execute([trim($_POST['advantage_text']), (int)$_POST['sort_order'], (int)$_POST['id']]);
        $msg = 'Advantage updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM advantages WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Advantage deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM advantages WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM advantages ORDER BY sort_order ASC, id ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>The BLF Advantage</h1>
    <p>Manage "The BLF Advantage" list items displayed on the homepage</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Advantage' : 'Add New Advantage' ?></h2>
        <?php if ($edit_item): ?>
            <a href="advantages.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group" style="flex:3">
                    <label>Advantage Text</label>
                    <input type="text" name="advantage_text" class="form-control" value="<?= htmlspecialchars($edit_item['advantage_text'] ?? '') ?>" required>
                </div>
                <div class="form-group" style="flex:1">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_item['sort_order'] ?? '0') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update' : '+ Add Advantage' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>All Advantages (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Advantage Text</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="4" class="text-center text-muted" style="padding:32px">No advantages found.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><?= htmlspecialchars($item['advantage_text']) ?></td>
                            <td><?= $item['sort_order'] ?></td>
                            <td class="actions">
                                <a href="advantages.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this advantage?')">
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
