<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg      = '';
$msg_type = '';

/* ── Actions ──────────────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM submissions_join WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $msg      = 'Submission deleted successfully.';
        $msg_type = 'success';
    }
}

/* ── Download CSV ─────────────────────────────────────────── */
if (isset($_GET['export']) && $_GET['export'] === 'csv' && $db_connected) {
    $rows = $pdo->query('SELECT * FROM submissions_join ORDER BY submitted_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="join_submissions_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
    fputcsv($out, ['#', 'Full Name', 'Phone', 'Email', 'Business Name', 'Category', 'Business Age', 'Office Address', 'Date of Birth', 'Other Network', 'Photo Path', 'Submitted At']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['full_name'],
            $r['phone'],
            $r['email']          ?? '',
            $r['business_name'],
            $r['category'],
            $r['business_age']   ?? '',
            $r['office']         ?? '',
            $r['dob']            ?? '',
            $r['other_network']  ?? '',
            $r['photo_path']     ?? '',
            $r['submitted_at'],
        ]);
    }
    fclose($out);
    exit;
}

/* ── Fetch All Submissions ─────────────────────────────────── */
$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM submissions_join ORDER BY submitted_at DESC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h1>Join BLF Submissions</h1>
        <p>All member join applications (<?= count($items) ?> total)</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="?export=csv" class="btn btn-secondary" style="display:inline-flex;align-items:center;gap:8px;font-weight:700;text-decoration:none;">
            Export CSV
        </a>
        <a href="export_join_pdf.php" target="_blank" class="btn btn-secondary" style="display:inline-flex;align-items:center;gap:8px;font-weight:700;text-decoration:none;background-color:#156f50;border-color:#156f50;color:#fff;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            Download PDF
        </a>
    </div>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Business</th>
                    <th>Category</th>
                    <th>Business Age</th>
                    <th>Office</th>
                    <th>DOB</th>
                    <th>Other Network</th>
                    <th>Photo</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="13" class="text-center text-muted" style="padding:32px">No join submissions yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><strong><?= htmlspecialchars($item['full_name']) ?></strong></td>
                            <td><?= htmlspecialchars($item['phone']) ?></td>
                            <td><?= htmlspecialchars($item['email']) ?></td>
                            <td><?= htmlspecialchars($item['business_name']) ?></td>
                            <td><span class="badge badge-yellow"><?= htmlspecialchars($item['category']) ?></span></td>
                            <td><?= htmlspecialchars($item['business_age']) ?></td>
                            <td><?= htmlspecialchars($item['office']) ?></td>
                            <td><?= !empty($item['dob']) ? date('d M Y', strtotime($item['dob'])) : '—' ?></td>
                            <td>
                                <?php if (!empty($item['other_network']) && $item['other_network'] !== 'No'): ?>
                                    <span class="badge badge-blue" style="font-weight:700;" title="<?= htmlspecialchars($item['other_network']) ?>">
                                        <?= htmlspecialchars($item['other_network']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($item['photo_path'])): ?>
                                    <a href="../<?= htmlspecialchars($item['photo_path']) ?>" target="_blank" class="btn btn-secondary btn-xs">View</a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap;"><?= date('d M Y, H:i', strtotime($item['submitted_at'])) ?></td>
                            <td class="actions" style="white-space:nowrap;">
                                <!-- View Detail Button -->
                                <button type="button" class="btn btn-secondary btn-xs"
                                    onclick="openJoinModal(<?= htmlspecialchars(json_encode([
                                        'id'            => $item['id'],
                                        'full_name'     => $item['full_name'],
                                        'phone'         => $item['phone'],
                                        'email'         => $item['email']         ?? '',
                                        'business_name' => $item['business_name'],
                                        'category'      => $item['category'],
                                        'business_age'  => $item['business_age']  ?? '',
                                        'office'        => $item['office']        ?? '',
                                        'dob'           => !empty($item['dob']) ? date('d M Y', strtotime($item['dob'])) : '',
                                        'other_network' => $item['other_network'] ?? '',
                                        'photo'         => $item['photo_path']    ?? '',
                                        'submitted_at'  => date('d M Y, H:i', strtotime($item['submitted_at'])),
                                    ]), ENT_QUOTES) ?>)">
                                    View
                                </button>
                                <!-- Delete Button -->
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this submission?')">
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

<!-- ── Join Detail Modal ─────────────────────────────────── -->
<div id="join-modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(9,31,24,.55);z-index:9000;backdrop-filter:blur(4px);align-items:center;justify-content:center;" onclick="if(event.target===this)closeJoinModal()">
    <div style="background:#fff;border-radius:18px;max-width:620px;width:94%;max-height:88vh;overflow-y:auto;box-shadow:0 30px 80px rgba(9,31,24,.22);position:relative;">
        <!-- Header -->
        <div style="background:linear-gradient(90deg,#091f18,#0f6f50);color:#fff;padding:24px 28px 20px;border-radius:18px 18px 0 0;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;opacity:.7;margin-bottom:4px;">Join BLF Submission</div>
                <h2 id="jm-name" style="margin:0;font-size:22px;color:#fff;"></h2>
            </div>
            <button onclick="closeJoinModal()" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:36px;height:36px;border-radius:50%;font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;">&times;</button>
        </div>

        <!-- Body -->
        <div style="padding:28px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px 24px;">
                <div class="vm-field">
                    <div class="vm-label">Business Name</div>
                    <div class="vm-value" id="jm-business"></div>
                </div>
                <div class="vm-field">
                    <div class="vm-label">Business Category</div>
                    <div class="vm-value" id="jm-category"></div>
                </div>
                <div class="vm-field">
                    <div class="vm-label">Phone Number</div>
                    <div class="vm-value" id="jm-phone"></div>
                </div>
                <div class="vm-field">
                    <div class="vm-label">Email Address</div>
                    <div class="vm-value" id="jm-email"></div>
                </div>
                <div class="vm-field">
                    <div class="vm-label">Years in Business</div>
                    <div class="vm-value" id="jm-business-age"></div>
                </div>
                <div class="vm-field">
                    <div class="vm-label">Date of Birth</div>
                    <div class="vm-value" id="jm-dob"></div>
                </div>
                <div class="vm-field" style="grid-column:1/-1;">
                    <div class="vm-label">Other Networking Group</div>
                    <div class="vm-value" id="jm-network"></div>
                </div>
                <div class="vm-field" style="grid-column:1/-1;">
                    <div class="vm-label">Office Address</div>
                    <div class="vm-value" id="jm-office"></div>
                </div>
            </div>

            <!-- Profile Photo -->
            <div id="jm-photo-wrap" style="margin-top:20px;padding-top:20px;border-top:1px solid #dce8e3;">
                <div class="vm-label" style="margin-bottom:10px;">Profile Photo</div>
                <div id="jm-photo"></div>
            </div>

            <!-- Footer -->
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #dce8e3;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                <span style="font-size:12px;color:#5d6c66;">Submitted: <strong id="jm-date"></strong></span>
                <button onclick="closeJoinModal()" class="btn btn-secondary">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.vm-field { }
.vm-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.07em; color:#5d6c66; margin-bottom:4px; }
.vm-value { font-size:14px; color:#13231e; font-weight:600; word-break:break-word; }
.vm-value:empty::after { content:'—'; color:#aaa; font-weight:400; }
</style>

<script>
function openJoinModal(data) {
    document.getElementById('jm-name').textContent         = data.full_name     || '—';
    document.getElementById('jm-business').textContent     = data.business_name || '—';
    document.getElementById('jm-category').textContent     = data.category      || '—';
    document.getElementById('jm-phone').textContent        = data.phone         || '—';
    document.getElementById('jm-email').textContent        = data.email         || '—';
    document.getElementById('jm-business-age').textContent = data.business_age  || '—';
    document.getElementById('jm-dob').textContent          = data.dob           || '—';
    document.getElementById('jm-network').textContent      = data.other_network || '—';
    document.getElementById('jm-office').textContent       = data.office        || '—';
    document.getElementById('jm-date').textContent         = data.submitted_at  || '—';

    /* Photo */
    var photoWrap = document.getElementById('jm-photo-wrap');
    var photoEl   = document.getElementById('jm-photo');
    if (data.photo) {
        photoWrap.style.display = 'block';
        photoEl.innerHTML = '<a href="../' + data.photo + '" target="_blank">' +
            '<img src="../' + data.photo + '" alt="Profile Photo" style="max-height:200px;border-radius:10px;border:1px solid #dce8e3;" />' +
            '</a>';
    } else {
        photoWrap.style.display = 'none';
    }

    var overlay = document.getElementById('join-modal-overlay');
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeJoinModal() {
    document.getElementById('join-modal-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeJoinModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>
