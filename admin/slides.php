<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';
$edit_item = null;
$upload_dir = '../assets/uploads/slides/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    // Handle image upload
    $image_url = $_POST['image_url'] ?? '';
    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed)) {
            $filename = 'slide_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $filename)) {
                $image_url = 'assets/uploads/slides/' . $filename;
            }
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('INSERT INTO home_slides (eyebrow, title, description, image_url, button_text_1, button_link_1, button_text_2, button_link_2, sort_order) VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            trim($_POST['eyebrow']),
            trim($_POST['title']),
            trim($_POST['description']),
            $image_url,
            trim($_POST['button_text_1']),
            trim($_POST['button_link_1']),
            trim($_POST['button_text_2']),
            trim($_POST['button_link_2']),
            (int)$_POST['sort_order']
        ]);
        $msg = 'Slide added successfully!';
        $msg_type = 'success';
    }

    if ($action === 'edit') {
        $stmt = $pdo->prepare('UPDATE home_slides SET eyebrow=?, title=?, description=?, image_url=?, button_text_1=?, button_link_1=?, button_text_2=?, button_link_2=?, sort_order=? WHERE id=?');
        $stmt->execute([
            trim($_POST['eyebrow']),
            trim($_POST['title']),
            trim($_POST['description']),
            $image_url,
            trim($_POST['button_text_1']),
            trim($_POST['button_link_1']),
            trim($_POST['button_text_2']),
            trim($_POST['button_link_2']),
            (int)$_POST['sort_order'],
            (int)$_POST['id']
        ]);
        $msg = 'Slide updated successfully!';
        $msg_type = 'success';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM home_slides WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg = 'Slide deleted.';
        $msg_type = 'success';
    }
}

// Load edit item
if (isset($_GET['edit']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM home_slides WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

// Fetch all slides
$slides = [];
if ($db_connected) {
    $slides = $pdo->query('SELECT * FROM home_slides ORDER BY sort_order ASC, id ASC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Hero Slider (Home)</h1>
    <p>Manage the hero slider on the homepage</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? 'Edit Slide' : 'Add New Slide' ?></h2>
        <?php if ($edit_item): ?>
            <a href="slides.php" class="btn btn-secondary btn-sm">✕ Cancel Edit</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Eyebrow</label>
                    <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($edit_item['eyebrow'] ?? '') ?>">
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

            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label>Image URL (Remote link or existing path)</label>
                    <input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($edit_item['image_url'] ?? '') ?>" placeholder="e.g. https://images.unsplash.com/... or assets/uploads/slides/image.jpg">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Or Upload Local Image</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                </div>
            </div>
            <?php if (!empty($edit_item['image_url'])): ?>
                <div class="form-group">
                    <label style="display:block">Current Slider Image Preview</label>
                    <img src="<?= htmlspecialchars(resolve_image_url($edit_item['image_url'], '../')) ?>" class="image-preview" alt="Current slider image" style="max-height: 120px; border-radius: var(--radius-sm); border: 1px solid var(--line); margin-top: 6px;">
                </div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Button 1 Text</label>
                    <input type="text" name="button_text_1" class="form-control" value="<?= htmlspecialchars($edit_item['button_text_1'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Button 1 Link</label>
                    <input type="text" name="button_link_1" class="form-control" value="<?= htmlspecialchars($edit_item['button_link_1'] ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Button 2 Text</label>
                    <input type="text" name="button_text_2" class="form-control" value="<?= htmlspecialchars($edit_item['button_text_2'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Button 2 Link</label>
                    <input type="text" name="button_link_2" class="form-control" value="<?= htmlspecialchars($edit_item['button_link_2'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><?= $edit_item ? '✓ Update Slide' : '+ Add Slide' ?></button>
        </form>
    </div>
</div>

<!-- Slides Table -->
<div class="card">
    <div class="card-header">
        <h2>All Slides (<?= count($slides) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Eyebrow</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($slides)): ?>
                    <tr><td colspan="7" class="text-center text-muted" style="padding:32px">No slides found.</td></tr>
                <?php else: ?>
                    <?php foreach ($slides as $s): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['eyebrow']) ?></td>
                            <td><strong><?= htmlspecialchars($s['title']) ?></strong></td>
                            <td class="truncate"><?= htmlspecialchars($s['description']) ?></td>
                            <td class="truncate"><?= htmlspecialchars($s['image_url']) ?></td>
                            <td><?= $s['sort_order'] ?></td>
                            <td class="actions">
                                <a href="slides.php?edit=<?= $s['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this slide?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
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
