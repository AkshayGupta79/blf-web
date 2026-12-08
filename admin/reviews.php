<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'toggle_status') {
        try {
            // Find current status
            $stmt = $pdo->prepare('SELECT status FROM member_reviews WHERE id = ?');
            $stmt->execute([$id]);
            $current_status = $stmt->fetchColumn();
            
            $new_status = ($current_status === 'visible') ? 'hidden' : 'visible';
            
            $stmt = $pdo->prepare('UPDATE member_reviews SET status = ? WHERE id = ?');
            $stmt->execute([$new_status, $id]);
            
            $msg = "Review visibility updated to '{$new_status}'.";
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Error updating status: " . $e->getMessage();
            $msg_type = 'danger';
        }
    }

    if ($action === 'delete') {
        try {
            // First fetch the picture path so we can delete the image file if it exists
            $stmt = $pdo->prepare('SELECT picture_path FROM member_reviews WHERE id = ?');
            $stmt->execute([$id]);
            $pic = $stmt->fetchColumn();
            
            if ($pic && file_exists('../' . $pic)) {
                @unlink('../' . $pic); // Delete physical image file
            }
            
            $stmt = $pdo->prepare('DELETE FROM member_reviews WHERE id = ?');
            $stmt->execute([$id]);
            
            $msg = 'Review deleted successfully.';
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Error deleting review: " . $e->getMessage();
            $msg_type = 'danger';
        }
    }
}

$items = [];
if ($db_connected) {
    try {
        $items = $pdo->query('SELECT * FROM member_reviews ORDER BY submitted_at DESC')->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to fetch reviews: " . $e->getMessage());
    }
}

require_once 'includes/header.php';
?>

<style>
.review-avatar-cell {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid var(--border);
}
.review-avatar-cell-fallback {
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
.member-details-box {
    display: grid;
    line-height: 1.3;
}
.member-details-box strong {
    color: var(--text-primary);
}
.member-details-box span {
    font-size: 11px;
    color: var(--text-secondary);
}
.review-msg-text {
    max-width: 380px;
    white-space: pre-wrap;
    font-style: italic;
    color: var(--text-secondary);
    font-size: 13px;
    line-height: 1.4;
}
</style>

<div class="page-header">
    <h1>Member Reviews</h1>
    <p>Manage testimonials submitted by members. Control their visibility on the homepage or remove them.</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>All Submitted Reviews (<?= count($items) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Photo</th>
                    <th>Member Details</th>
                    <th>Group</th>
                    <th>Review Message</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding: 32px;">No member reviews found. Go to the homepage to submit some!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <?php if ($item['picture_path']): ?>
                                    <img src="<?= htmlspecialchars(resolve_image_url($item['picture_path'], '../')) ?>" class="review-avatar-cell" alt="">
                                <?php else: ?>
                                    <?php
                                    $words = explode(' ', trim($item['member_name']));
                                    $initials = '';
                                    if (count($words) > 0) {
                                        $initials .= strtoupper(substr($words[0], 0, 1));
                                        if (count($words) > 1) {
                                            $initials .= strtoupper(substr($words[count($words)-1], 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2) ?: 'M';
                                    ?>
                                    <div class="review-avatar-cell-fallback"><?= $initials ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="member-details-box">
                                    <strong><?= htmlspecialchars($item['member_name']) ?></strong>
                                    <span><?= htmlspecialchars($item['business_name']) ?></span>
                                    <span><?= htmlspecialchars($item['business_category']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-blue"><?= htmlspecialchars($item['group_name']) ?></span>
                            </td>
                            <td>
                                <div class="review-msg-text">"<?= htmlspecialchars($item['review_message']) ?>"</div>
                            </td>
                            <td>
                                <?php if ($item['status'] === 'visible'): ?>
                                    <span class="badge badge-success">Visible</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary" style="background-color:#6c757d; color:#fff;">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:12px; color:var(--text-secondary);">
                                <?= date('M j, Y g:i A', strtotime($item['submitted_at'])) ?>
                            </td>
                            <td class="actions">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <?php if ($item['status'] === 'visible'): ?>
                                        <button type="submit" class="btn btn-secondary btn-xs">🙈 Hide</button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-success btn-xs" style="background-color: var(--green); border-color:var(--green);">👁️ Show</button>
                                    <?php endif; ?>
                                </form>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to permanently remove this review?')">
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
