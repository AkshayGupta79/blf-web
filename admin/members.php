<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action  = $_POST['action'] ?? '';
    $section = $_POST['section'] ?? '';

    // --- CRITERIA ---
    if ($section === 'criteria') {
        if ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO exclusive_members_criteria (title, description, icon_svg, sort_order) VALUES (?,?,?,?)');
            $stmt->execute([trim($_POST['title']), trim($_POST['description']), trim($_POST['icon_svg']), (int)$_POST['sort_order']]);
            $msg = 'Criteria added!'; $msg_type = 'success';
        }
        if ($action === 'edit') {
            $stmt = $pdo->prepare('UPDATE exclusive_members_criteria SET title=?, description=?, icon_svg=?, sort_order=? WHERE id=?');
            $stmt->execute([trim($_POST['title']), trim($_POST['description']), trim($_POST['icon_svg']), (int)$_POST['sort_order'], (int)$_POST['id']]);
            $msg = 'Criteria updated!'; $msg_type = 'success';
        }
        if ($action === 'delete') {
            $pdo->prepare('DELETE FROM exclusive_members_criteria WHERE id=?')->execute([(int)$_POST['id']]);
            $msg = 'Criteria deleted.'; $msg_type = 'success';
        }
    }

    // --- INFO ---
    if ($section === 'info') {
        if ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO exclusive_members_info (title, description, icon_svg, sort_order) VALUES (?,?,?,?)');
            $stmt->execute([trim($_POST['title']), trim($_POST['description']), trim($_POST['icon_svg']), (int)$_POST['sort_order']]);
            $msg = 'Info item added!'; $msg_type = 'success';
        }
        if ($action === 'edit') {
            $stmt = $pdo->prepare('UPDATE exclusive_members_info SET title=?, description=?, icon_svg=?, sort_order=? WHERE id=?');
            $stmt->execute([trim($_POST['title']), trim($_POST['description']), trim($_POST['icon_svg']), (int)$_POST['sort_order'], (int)$_POST['id']]);
            $msg = 'Info item updated!'; $msg_type = 'success';
        }
        if ($action === 'delete') {
            $pdo->prepare('DELETE FROM exclusive_members_info WHERE id=?')->execute([(int)$_POST['id']]);
            $msg = 'Info item deleted.'; $msg_type = 'success';
        }
    }

    // --- CHECKLIST ---
    if ($section === 'checklist') {
        if ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO exclusive_members_checklist (text, sort_order) VALUES (?,?)');
            $stmt->execute([trim($_POST['text']), (int)$_POST['sort_order']]);
            $msg = 'Checklist item added!'; $msg_type = 'success';
        }
        if ($action === 'edit') {
            $stmt = $pdo->prepare('UPDATE exclusive_members_checklist SET text=?, sort_order=? WHERE id=?');
            $stmt->execute([trim($_POST['text']), (int)$_POST['sort_order'], (int)$_POST['id']]);
            $msg = 'Checklist item updated!'; $msg_type = 'success';
        }
        if ($action === 'delete') {
            $pdo->prepare('DELETE FROM exclusive_members_checklist WHERE id=?')->execute([(int)$_POST['id']]);
            $msg = 'Checklist item deleted.'; $msg_type = 'success';
        }
    }
}

// Load edit items
$edit_criteria  = null;
$edit_info      = null;
$edit_checklist = null;

if (isset($_GET['edit_criteria']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM exclusive_members_criteria WHERE id=?');
    $stmt->execute([(int)$_GET['edit_criteria']]);
    $edit_criteria = $stmt->fetch();
}
if (isset($_GET['edit_info']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM exclusive_members_info WHERE id=?');
    $stmt->execute([(int)$_GET['edit_info']]);
    $edit_info = $stmt->fetch();
}
if (isset($_GET['edit_checklist']) && $db_connected) {
    $stmt = $pdo->prepare('SELECT * FROM exclusive_members_checklist WHERE id=?');
    $stmt->execute([(int)$_GET['edit_checklist']]);
    $edit_checklist = $stmt->fetch();
}

// Fetch all data
$criteria  = $db_connected ? $pdo->query('SELECT * FROM exclusive_members_criteria ORDER BY sort_order ASC')->fetchAll() : [];
$info      = $db_connected ? $pdo->query('SELECT * FROM exclusive_members_info ORDER BY sort_order ASC')->fetchAll() : [];
$checklist = $db_connected ? $pdo->query('SELECT * FROM exclusive_members_checklist ORDER BY sort_order ASC')->fetchAll() : [];

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Exclusive Members</h1>
    <p>Manage membership criteria, info cards, and checklist items</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ===================== CRITERIA SECTION ===================== -->
<h2 class="section-title">💎 Membership Criteria</h2>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_criteria ? 'Edit Criteria' : 'Add New Criteria' ?></h2>
        <?php if ($edit_criteria): ?>
            <a href="members.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="section" value="criteria">
            <input type="hidden" name="action" value="<?= $edit_criteria ? 'edit' : 'add' ?>">
            <?php if ($edit_criteria): ?>
                <input type="hidden" name="id" value="<?= $edit_criteria['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit_criteria['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_criteria['sort_order'] ?? '0') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= htmlspecialchars($edit_criteria['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Icon SVG</label>
                <textarea name="icon_svg" class="form-control" rows="2" placeholder="Paste SVG code here"><?= htmlspecialchars($edit_criteria['icon_svg'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><?= $edit_criteria ? '✓ Update' : '+ Add' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>#</th><th>Title</th><th>Description</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if (empty($criteria)): ?>
                    <tr><td colspan="5" class="text-center text-muted" style="padding:24px">No criteria found.</td></tr>
                <?php else: ?>
                    <?php foreach ($criteria as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><strong><?= htmlspecialchars($c['title']) ?></strong></td>
                            <td class="truncate"><?= htmlspecialchars($c['description']) ?></td>
                            <td><?= $c['sort_order'] ?></td>
                            <td class="actions">
                                <a href="members.php?edit_criteria=<?= $c['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                                    <input type="hidden" name="section" value="criteria">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===================== INFO SECTION ===================== -->
<h2 class="section-title">ℹ️ Members Info</h2>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_info ? 'Edit Info Item' : 'Add New Info Item' ?></h2>
        <?php if ($edit_info): ?>
            <a href="members.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="section" value="info">
            <input type="hidden" name="action" value="<?= $edit_info ? 'edit' : 'add' ?>">
            <?php if ($edit_info): ?>
                <input type="hidden" name="id" value="<?= $edit_info['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit_info['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_info['sort_order'] ?? '0') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= htmlspecialchars($edit_info['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Icon SVG</label>
                <textarea name="icon_svg" class="form-control" rows="2" placeholder="Paste SVG code here"><?= htmlspecialchars($edit_info['icon_svg'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><?= $edit_info ? '✓ Update' : '+ Add' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>#</th><th>Title</th><th>Description</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if (empty($info)): ?>
                    <tr><td colspan="5" class="text-center text-muted" style="padding:24px">No info items found.</td></tr>
                <?php else: ?>
                    <?php foreach ($info as $i): ?>
                        <tr>
                            <td><?= $i['id'] ?></td>
                            <td><strong><?= htmlspecialchars($i['title']) ?></strong></td>
                            <td class="truncate"><?= htmlspecialchars($i['description']) ?></td>
                            <td><?= $i['sort_order'] ?></td>
                            <td class="actions">
                                <a href="members.php?edit_info=<?= $i['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                                    <input type="hidden" name="section" value="info">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $i['id'] ?>">
                                    <button class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===================== CHECKLIST SECTION ===================== -->
<h2 class="section-title">✅ Members Checklist</h2>

<div class="card">
    <div class="card-header">
        <h2><?= $edit_checklist ? 'Edit Checklist Item' : 'Add New Checklist Item' ?></h2>
        <?php if ($edit_checklist): ?>
            <a href="members.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="section" value="checklist">
            <input type="hidden" name="action" value="<?= $edit_checklist ? 'edit' : 'add' ?>">
            <?php if ($edit_checklist): ?>
                <input type="hidden" name="id" value="<?= $edit_checklist['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group" style="flex:3">
                    <label>Text</label>
                    <input type="text" name="text" class="form-control" value="<?= htmlspecialchars($edit_checklist['text'] ?? '') ?>" required>
                </div>
                <div class="form-group" style="flex:1">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_checklist['sort_order'] ?? '0') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><?= $edit_checklist ? '✓ Update' : '+ Add' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>#</th><th>Text</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if (empty($checklist)): ?>
                    <tr><td colspan="4" class="text-center text-muted" style="padding:24px">No checklist items found.</td></tr>
                <?php else: ?>
                    <?php foreach ($checklist as $cl): ?>
                        <tr>
                            <td><?= $cl['id'] ?></td>
                            <td><?= htmlspecialchars($cl['text']) ?></td>
                            <td><?= $cl['sort_order'] ?></td>
                            <td class="actions">
                                <a href="members.php?edit_checklist=<?= $cl['id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                                    <input type="hidden" name="section" value="checklist">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $cl['id'] ?>">
                                    <button class="btn btn-danger btn-xs">Delete</button>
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
