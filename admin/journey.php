<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    // Format step number to have leading zero if numeric
    $step_number = trim($_POST['step_number'] ?? '');
    if (is_numeric($step_number)) {
        $step_number = sprintf("%02d", $step_number);
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO journey_steps (step_number, title, description, sort_order) VALUES (?,?,?,?)');
        $stmt->execute([
            $step_number,
            trim($_POST['title']),
            trim($_POST['description']),
            (int)$_POST['sort_order']
        ]);
        $msg = 'Journey step added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE journey_steps SET step_number=?, title=?, description=?, sort_order=? WHERE id=?');
        $stmt->execute([
            $step_number,
            trim($_POST['title']),
            trim($_POST['description']),
            (int)$_POST['sort_order'],
            (int)$_POST['id']
        ]);
        $msg = 'Journey step updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM journey_steps WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Journey step deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM journey_steps WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM journey_steps ORDER BY sort_order ASC, step_number ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>How BLF Works</h1>
    <p>Manage the "How BLF Works" timeline steps on the homepage</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Step' : 'Add New Step' ?></h2>
        <?php if ($edit_item): ?>
            <a href="journey.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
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
                    <label>Step Number</label>
                    <input type="text" name="step_number" class="form-control" value="<?= htmlspecialchars($edit_item['step_number'] ?? '01') ?>" placeholder="e.g. 05" required>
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

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Step' : '+ Add Step' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>All Journey Steps (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Step</th><th>Title</th><th>Description</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted" style="padding:32px">No journey steps found.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><span class="badge badge-green"><?= $item['step_number'] ?></span></td>
                            <td><strong><?= htmlspecialchars($item['title']) ?></strong></td>
                            <td class="truncate"><?= htmlspecialchars($item['description']) ?></td>
                            <td><?= $item['sort_order'] ?></td>
                            <td class="actions">
                                <a href="journey.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this step?')">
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
