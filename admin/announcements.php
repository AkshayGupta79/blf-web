<?php
/*
 * admin/announcements.php — Admin dashboard to manage Top Announcement Ticker Bar
 */
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // --- ADD / EDIT ---
    if ($action === 'add' || $action === 'edit') {
        $message_text = trim($_POST['message_text'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);

        if (!$message_text) {
            $msg = 'Please enter the message text.';
            $msg_type = 'danger';
        } else {
            if ($action === 'add') {
                try {
                    $stmt = $pdo->prepare('INSERT INTO announcements (message_text, sort_order) VALUES (?, ?)');
                    $stmt->execute([$message_text, $sort_order]);
                    $msg = 'Announcement added successfully!';
                    $msg_type = 'success';
                } catch (PDOException $e) {
                    $msg = 'Failed to add announcement: ' . $e->getMessage();
                    $msg_type = 'danger';
                }
            } else { // edit
                try {
                    $stmt = $pdo->prepare('UPDATE announcements SET message_text = ?, sort_order = ? WHERE id = ?');
                    $stmt->execute([$message_text, $sort_order, $id]);
                    $msg = 'Announcement updated successfully!';
                    $msg_type = 'success';
                } catch (PDOException $e) {
                    $msg = 'Failed to update announcement: ' . $e->getMessage();
                    $msg_type = 'danger';
                }
            }
        }
    }

    // --- TOGGLE VISIBILITY ---
    if ($action === 'toggle_visibility') {
        try {
            $stmt = $pdo->prepare('SELECT is_visible FROM announcements WHERE id = ?');
            $stmt->execute([$id]);
            $current = $stmt->fetchColumn();
            
            $new_val = ($current == 1) ? 0 : 1;
            
            $stmt = $pdo->prepare('UPDATE announcements SET is_visible = ? WHERE id = ?');
            $stmt->execute([$new_val, $id]);
            
            $msg = 'Announcement visibility updated.';
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = 'Error updating visibility: ' . $e->getMessage();
            $msg_type = 'danger';
        }
    }

    // --- DELETE ---
    if ($action === 'delete') {
        try {
            $stmt = $pdo->prepare('DELETE FROM announcements WHERE id = ?');
            $stmt->execute([$id]);
            
            $msg = 'Announcement deleted.';
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = 'Error deleting announcement: ' . $e->getMessage();
            $msg_type = 'danger';
        }
    }
}

// Fetch announcement for editing if requested
$edit_item = null;
if (isset($_GET['edit']) && $db_connected) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch announcements list
$items = [];
if ($db_connected) {
    try {
        $items = $pdo->query('SELECT * FROM announcements ORDER BY sort_order ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to fetch announcements: " . $e->getMessage());
    }
}

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Top Announcements Ticker</h1>
    <p>Manage the dynamic, single-line marquee scrolling at the top of the homepage.</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ADD / EDIT FORM -->
<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? '📝 Edit Announcement' : '➕ Add Announcement' ?></h2>
        <?php if ($edit_item): ?>
            <a href="announcements.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group" style="flex: 4;">
                    <label>Announcement Text *</label>
                    <input type="text" name="message_text" class="form-control" value="<?= htmlspecialchars($edit_item['message_text'] ?? '') ?>" required placeholder="e.g. Join our network to grow your business!">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_item['sort_order'] ?? '0') ?>" placeholder="e.g. 0, 1">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px;">
                <?= $edit_item ? '✓ Update Alert' : '+ Add Announcement' ?>
            </button>
        </form>
    </div>
</div>

<!-- LIST TABLE -->
<div class="card">
    <div class="card-header">
        <h2>All Announcements (<?= count($items) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Announcement Message</th>
                    <th>Sort Order</th>
                    <th>Visibility</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding: 32px;">No announcements found. Add one above to get started!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($item['message_text']) ?></strong>
                            </td>
                            <td><?= $item['sort_order'] ?></td>
                            <td>
                                <?php if ($item['is_visible'] == 1): ?>
                                    <span class="badge badge-success">Visible</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary" style="background-color:#6c757d; color:#fff;">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="toggle_visibility">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <?php if ($item['is_visible'] == 1): ?>
                                        <button type="submit" class="btn btn-secondary btn-xs">🙈 Hide</button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-success btn-xs" style="background-color: var(--green); border-color:var(--green);">👁️ Show</button>
                                    <?php endif; ?>
                                </form>
                                <a href="announcements.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">📝 Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to permanently delete this announcement?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">🗑️ Delete</button>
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
