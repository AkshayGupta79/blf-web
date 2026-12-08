<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;
$upload_dir = '../assets/uploads/team/';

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
            $filename = 'team_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image_url = 'assets/uploads/team/' . $filename;
            }
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO team_members (name, role, tag, team_type, image_url, bio, sort_order) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([
            trim($_POST['name']),
            trim($_POST['role']),
            'Leadership Team',
            'leadership', // Implicitly Leadership Team
            $image_url,
            trim($_POST['bio'] ?? '') ?: null,
            (int)$_POST['sort_order']
        ]);
        $msg = 'Leadership Team member added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE team_members SET name=?, role=?, tag=?, image_url=?, bio=?, sort_order=? WHERE id=? AND team_type="leadership"');
        $stmt->execute([
            trim($_POST['name']),
            trim($_POST['role']),
            'Leadership Team',
            $image_url,
            trim($_POST['bio'] ?? '') ?: null,
            (int)$_POST['sort_order'],
            (int)$_POST['id']
        ]);
        $msg = 'Leadership Team member updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM team_members WHERE id = ? AND team_type="leadership"');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Leadership Team member deleted.';
        $msg_type = 'success';
    }
}

if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM team_members WHERE id = ? AND team_type="leadership"');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM team_members WHERE team_type="leadership" ORDER BY sort_order ASC, id ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Leadership Team</h1>
    <p>Manage members of the BLF Leadership Team</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Leadership Team Member' : 'Add New Leadership Team Member' ?></h2>
        <?php if ($edit_item): ?>
            <a href="leadership_team.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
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
                <div class="form-group" style="flex: 2;">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Role</label>
                    <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($edit_item['role'] ?? '') ?>" placeholder="e.g. President, Vice President">
                </div>
                <div class="form-group" style="flex: 1;">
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

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Member' : '+ Add Member' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Leadership Team Members (<?= count($items) ?>)</h2></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>#</th><th>Photo</th><th>Name</th><th>Role</th><th>Tag</th><th>Bio</th><th>Order</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="7" class="text-center text-muted" style="padding:32px">No leadership team members found.</td></tr>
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
                            <td><?= htmlspecialchars($item['tag']) ?></td>
                            <td class="truncate" title="<?= htmlspecialchars($item['bio'] ?? '') ?>"><?= htmlspecialchars($item['bio'] ?? '—') ?></td>
                            <td><?= $item['sort_order'] ?></td>
                            <td class="actions">
                                <a href="leadership_team.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this team member?')">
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
