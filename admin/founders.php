<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;
$upload_dir = '../assets/uploads/founders/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    // Handle image upload
    $image_url = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed)) {
            $filename = 'founder_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image_url = 'assets/uploads/founders/' . $filename;
            }
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO founders (name, role, image_url, bio, sort_order) VALUES (?,?,?,?,?)');
        $stmt->execute([trim($_POST['name']), trim($_POST['role']), $image_url, trim($_POST['bio'] ?? '') ?: null, (int)$_POST['sort_order']]);
        $msg = 'Founder added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE founders SET name=?, role=?, image_url=?, bio=?, sort_order=? WHERE id=?');
        $stmt->execute([trim($_POST['name']), trim($_POST['role']), $image_url, trim($_POST['bio'] ?? '') ?: null, (int)$_POST['sort_order'], (int)$_POST['id']]);
        $msg = 'Founder updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM founders WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Founder deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM founders WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM founders ORDER BY sort_order ASC, id ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Our Founders</h1>
    <p>Manage BLF founding members</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Founder' : 'Add New Founder' ?></h2>
        <?php if ($edit_item): ?>
            <a href="founders.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_item['image_url'] ?? '') ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($edit_item['role'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_item['sort_order'] ?? '0') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Bio / Description (Optional - Who they are & expectations)</label>
                <textarea name="bio" class="form-control" rows="3" placeholder="Describe who they are and what they expect from the group..."><?= htmlspecialchars($edit_item['bio'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Photo</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <?php if (!empty($edit_item['image_url'])): ?>
                    <img src="<?= htmlspecialchars(resolve_image_url($edit_item['image_url'], '../')) ?>" class="image-preview" alt="Current photo">
                    <span class="form-text">Current: <?= htmlspecialchars($edit_item['image_url']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Founder' : '+ Add Founder' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>All Founders (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Photo</th><th>Name</th><th>Role</th><th>Bio</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted" style="padding:32px">No founders found.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td>
                                <?php if ($item['image_url']): ?>
                                    <img src="<?= htmlspecialchars(resolve_image_url($item['image_url'], '../')) ?>" class="image-preview" alt="">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                            <td><?= htmlspecialchars($item['role']) ?></td>
                            <td class="truncate" title="<?= htmlspecialchars($item['bio'] ?? '') ?>"><?= htmlspecialchars($item['bio'] ?? '—') ?></td>
                            <td><?= $item['sort_order'] ?></td>
                            <td class="actions">
                                <a href="founders.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this founder?')">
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
