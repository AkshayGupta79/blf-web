<?php
/*
 * admin/exclusive_members.php — Admin CRUD dashboard for Exclusive Members Directory list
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
        $member_name = trim($_POST['member_name'] ?? '');
        $business_name = trim($_POST['business_name'] ?? '');
        $business_category = trim($_POST['business_category'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);

        if (!$member_name || !$business_name || !$business_category || !$message) {
            $msg = 'Please fill in all required fields.';
            $msg_type = 'danger';
        } else {
            // Handle image upload
            $picture_path = null;
            if (isset($_FILES['member_picture']) && $_FILES['member_picture']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['member_picture']['tmp_name'];
                $fileName = $_FILES['member_picture']['name'];
                $fileSize = $_FILES['member_picture']['size'];
                
                // Validate size (max 5MB)
                if ($fileSize > 5 * 1024 * 1024) {
                    $msg = 'Image size must be less than 5MB.';
                    $msg_type = 'danger';
                } else {
                    $fileNameCmps = explode(".", $fileName);
                    $fileExtension = strtolower(end($fileNameCmps));
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                    
                    if (in_array($fileExtension, $allowedExtensions)) {
                        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                        $uploadFileDir = '../assets/uploads/exclusive_members/';
                        $dest_path = $uploadFileDir . $newFileName;
                        
                        if (move_uploaded_file($fileTmpPath, $dest_path)) {
                            $picture_path = 'assets/uploads/exclusive_members/' . $newFileName;
                        } else {
                            $msg = 'Error moving uploaded file.';
                            $msg_type = 'danger';
                        }
                    } else {
                        $msg = 'Supported formats are: JPG, PNG, WEBP.';
                        $msg_type = 'danger';
                    }
                }
            }

            if ($msg_type !== 'danger') {
                if ($action === 'add') {
                    try {
                        $stmt = $pdo->prepare('INSERT INTO exclusive_members_list (member_name, business_name, business_category, message, picture_path, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
                        $stmt->execute([$member_name, $business_name, $business_category, $message, $picture_path, $sort_order]);
                        $msg = 'Member added to directory successfully!';
                        $msg_type = 'success';
                    } catch (PDOException $e) {
                        $msg = 'Failed to add member: ' . $e->getMessage();
                        $msg_type = 'danger';
                    }
                } else { // edit
                    try {
                        if ($picture_path) {
                            // Fetch old picture to delete
                            $stmt = $pdo->prepare('SELECT picture_path FROM exclusive_members_list WHERE id = ?');
                            $stmt->execute([$id]);
                            $old_pic = $stmt->fetchColumn();
                            if ($old_pic && file_exists('../' . $old_pic)) {
                                @unlink('../' . $old_pic);
                            }
                            
                            $stmt = $pdo->prepare('UPDATE exclusive_members_list SET member_name = ?, business_name = ?, business_category = ?, message = ?, picture_path = ?, sort_order = ? WHERE id = ?');
                            $stmt->execute([$member_name, $business_name, $business_category, $message, $picture_path, $sort_order, $id]);
                        } else {
                            $stmt = $pdo->prepare('UPDATE exclusive_members_list SET member_name = ?, business_name = ?, business_category = ?, message = ?, sort_order = ? WHERE id = ?');
                            $stmt->execute([$member_name, $business_name, $business_category, $message, $sort_order, $id]);
                        }
                        $msg = 'Member details updated successfully!';
                        $msg_type = 'success';
                    } catch (PDOException $e) {
                        $msg = 'Failed to update member: ' . $e->getMessage();
                        $msg_type = 'danger';
                    }
                }
            }
        }
    }

    // --- TOGGLE VISIBILITY ---
    if ($action === 'toggle_visibility') {
        try {
            $stmt = $pdo->prepare('SELECT is_visible FROM exclusive_members_list WHERE id = ?');
            $stmt->execute([$id]);
            $current = $stmt->fetchColumn();
            
            $new_val = ($current == 1) ? 0 : 1;
            
            $stmt = $pdo->prepare('UPDATE exclusive_members_list SET is_visible = ? WHERE id = ?');
            $stmt->execute([$new_val, $id]);
            
            $msg = "Member visibility updated.";
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Error updating visibility: " . $e->getMessage();
            $msg_type = 'danger';
        }
    }

    // --- DELETE ---
    if ($action === 'delete') {
        try {
            // Delete image file first
            $stmt = $pdo->prepare('SELECT picture_path FROM exclusive_members_list WHERE id = ?');
            $stmt->execute([$id]);
            $pic = $stmt->fetchColumn();
            
            if ($pic && file_exists('../' . $pic)) {
                @unlink('../' . $pic);
            }
            
            $stmt = $pdo->prepare('DELETE FROM exclusive_members_list WHERE id = ?');
            $stmt->execute([$id]);
            
            $msg = 'Member removed from directory.';
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Error deleting member: " . $e->getMessage();
            $msg_type = 'danger';
        }
    }
}

// Fetch member for editing if requested
$edit_item = null;
if (isset($_GET['edit']) && $db_connected) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM exclusive_members_list WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch directory list
$items = [];
if ($db_connected) {
    try {
        $items = $pdo->query('SELECT * FROM exclusive_members_list ORDER BY sort_order ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to fetch directory: " . $e->getMessage());
    }
}

require_once 'includes/header.php';
?>

<style>
.avatar-cell {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid var(--border);
}
.avatar-cell-fallback {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--green-dark), var(--green-deep));
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    border: 1px solid var(--border);
}
.details-box {
    display: grid;
    line-height: 1.3;
}
.details-box strong {
    color: var(--text-primary);
}
.details-box span {
    font-size: 11px;
    color: var(--text-secondary);
}
.message-cell {
    max-width: 320px;
    white-space: pre-wrap;
    font-style: italic;
    color: var(--text-secondary);
    font-size: 13px;
    line-height: 1.4;
}
.file-preview {
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.file-preview img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--green);
}
</style>

<div class="page-header">
    <h1>Members Directory</h1>
    <p>Manage the dynamic exclusive members moving line scrolling on the Exclusive Members page.</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ADD / EDIT FORM -->
<div class="card">
    <div class="card-header">
        <h2><?= $edit_item ? '📝 Edit Member Details' : '➕ Add New Member' ?></h2>
        <?php if ($edit_item): ?>
            <a href="exclusive_members.php" class="btn btn-secondary btn-sm">✕ Cancel</a>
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
                    <label>Member Full Name *</label>
                    <input type="text" name="member_name" class="form-control" value="<?= htmlspecialchars($edit_item['member_name'] ?? '') ?>" required placeholder="e.g. Amit Sharma">
                </div>
                <div class="form-group">
                    <label>Business Name *</label>
                    <input type="text" name="business_name" class="form-control" value="<?= htmlspecialchars($edit_item['business_name'] ?? '') ?>" required placeholder="e.g. ABC Technologies">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Business Category *</label>
                    <input type="text" name="business_category" class="form-control" value="<?= htmlspecialchars($edit_item['business_category'] ?? '') ?>" required placeholder="e.g. Web Design, Steel Manufacturing">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($edit_item['sort_order'] ?? '0') ?>" placeholder="e.g. 0, 1, 2">
                </div>
            </div>

            <div class="form-group">
                <label>Attraction Message * (Short message to promote their business)</label>
                <textarea name="message" class="form-control" rows="3" required placeholder="Describe what makes this business special or who they are looking to connect with..."><?= htmlspecialchars($edit_item['message'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Profile Picture (Optional)</label>
                <input type="file" name="member_picture" class="form-control" accept="image/*">
                <?php if ($edit_item && $edit_item['picture_path']): ?>
                    <div class="file-preview">
                        <img src="<?= htmlspecialchars(resolve_image_url($edit_item['picture_path'], '../')) ?>" alt="">
                        <span style="font-size: 12px; color: var(--text-secondary);">Current Picture</span>
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px;">
                <?= $edit_item ? '✓ Update Details' : '+ Add to Directory' ?>
            </button>
        </form>
    </div>
</div>

<!-- MEMBERS TABLE -->
<div class="card">
    <div class="card-header">
        <h2>Members in Directory (<?= count($items) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Photo</th>
                    <th>Member Details</th>
                    <th>Attraction Message</th>
                    <th>Sort Order</th>
                    <th>Visibility</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 32px;">No exclusive members found in directory. Use the form above to add members!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <?php if ($item['picture_path']): ?>
                                    <img src="<?= htmlspecialchars(resolve_image_url($item['picture_path'], '../')) ?>" class="avatar-cell" alt="">
                                <?php else: ?>
                                    <?php
                                    $words = preg_split("/\s+/", trim($item['member_name']));
                                    $initials = '';
                                    if (count($words) > 0) {
                                        $initials .= strtoupper(substr($words[0], 0, 1));
                                        if (count($words) > 1) {
                                            $initials .= strtoupper(substr($words[count($words)-1], 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2) ?: 'M';
                                    ?>
                                    <div class="avatar-cell-fallback"><?= $initials ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="details-box">
                                    <strong><?= htmlspecialchars($item['member_name']) ?></strong>
                                    <span><?= htmlspecialchars($item['business_name']) ?></span>
                                    <span style="color:var(--green); font-weight:700; font-size:11px;"><?= htmlspecialchars($item['business_category']) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="message-cell">"<?= htmlspecialchars($item['message']) ?>"</div>
                            </td>
                            <td>
                                <?= $item['sort_order'] ?>
                            </td>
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
                                <a href="exclusive_members.php?edit=<?= $item['id'] ?>" class="btn btn-secondary btn-xs">📝 Edit</a>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to permanently remove this member from the directory?')">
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
