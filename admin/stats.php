<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_connected) {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_stats') {
        $stats = $_POST['stats'] ?? [];
        try {
            $stmt = $pdo->prepare('UPDATE page_contents SET content_value = ? WHERE content_key = ?');
            foreach ($stats as $key => $value) {
                $stmt->execute([trim($value), $key]);
            }
            $msg = 'Homepage statistics updated successfully!';
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = 'Error updating statistics: ' . $e->getMessage();
            $msg_type = 'danger';
        }
    }
}

$items = [];
if ($db_connected) {
    try {
        // Fetches all stats settings including side columns and kickers
        $stmt = $pdo->prepare("SELECT * FROM page_contents WHERE content_key LIKE 'home_stat_%' ORDER BY content_key ASC");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $items[$row['content_key']] = $row;
        }
    } catch (PDOException $e) {
        $msg = 'Error fetching statistics: ' . $e->getMessage();
        $msg_type = 'danger';
    }
}

$stat_value = function($key) use ($items) {
    return $items[$key]['content_value'] ?? '';
};

require_once 'includes/header.php';
?>

<div class="page-header">
    <h1>Homepage Statistics</h1>
    <p>Manage the section title, side descriptive panels, and the four statistics counter cards displayed on the homepage</p>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (empty($items)): ?>
    <div class="alert alert-warning">
        ⚠️ No statistics content entries found in page_contents table. 
        Please make sure you have run the database setup/SQL migration query in phpMyAdmin.
    </div>
<?php else: ?>
    <form method="POST">
        <input type="hidden" name="action" value="update_stats">

        <!-- Section Headings -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>📝</span> Section Headings
                </h2>
            </div>
            <div class="card-body" style="padding: 20px; display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600; margin-bottom: 6px; display: block;">Section Kicker (Eyebrow)</label>
                    <input type="text" name="stats[home_stats_kicker]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stats_kicker')) ?>" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 600; margin-bottom: 6px; display: block;">Section Title</label>
                    <input type="text" name="stats[home_stats_title]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stats_title')) ?>" required>
                </div>
            </div>
        </div>

        <!-- Side Informational Texts -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>↔️</span> Side Informational Texts
                </h2>
            </div>
            <div class="card-body" style="padding: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <!-- Left Side Content -->
                <div style="border-right: 1px solid var(--border); padding-right: 20px;">
                    <h3 style="font-size: 14px; font-weight: 700; margin-top: 0; margin-bottom: 12px; color: var(--green);">Left Side Column</h3>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Left Heading</label>
                        <input type="text" name="stats[home_stats_left_title]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stats_left_title')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Left Description Text</label>
                        <textarea name="stats[home_stats_left_text]" class="form-control" rows="3" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stats_left_text')) ?></textarea>
                    </div>
                </div>
                <!-- Right Side Content -->
                <div>
                    <h3 style="font-size: 14px; font-weight: 700; margin-top: 0; margin-bottom: 12px; color: var(--green);">Right Side Column</h3>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Right Heading</label>
                        <input type="text" name="stats[home_stats_right_title]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stats_right_title')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Right Description Text</label>
                        <textarea name="stats[home_stats_right_text]" class="form-control" rows="3" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stats_right_text')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Individual Stat Cards Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 24px; margin-bottom: 24px;">
            <!-- Card 1 -->
            <div class="card">
                <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                    <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>👥</span> Card 1: Active Leaders
                    </h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Target Number</label>
                        <input type="number" name="stats[home_stat_1_number]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_1_number')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Display Label</label>
                        <input type="text" name="stats[home_stat_1_label]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_1_label')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Suffix (e.g. +, %)</label>
                        <input type="text" name="stats[home_stat_1_suffix]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_1_suffix')) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Card Description</label>
                        <textarea name="stats[home_stat_1_description]" class="form-control" rows="2" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stat_1_description')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="card">
                <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                    <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>✔️</span> Card 2: Vetted Referrals
                    </h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Target Number</label>
                        <input type="number" name="stats[home_stat_2_number]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_2_number')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Display Label</label>
                        <input type="text" name="stats[home_stat_2_label]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_2_label')) ?>" required>
                    </div>
                    <div class="form-row-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600; margin-bottom: 6px; display: block;">Suffix</label>
                            <input type="text" name="stats[home_stat_2_suffix]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_2_suffix')) ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600; margin-bottom: 6px; display: block;">Animation Step Value</label>
                            <input type="number" name="stats[home_stat_2_step]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_2_step')) ?>" required>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Card Description</label>
                        <textarea name="stats[home_stat_2_description]" class="form-control" rows="2" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stat_2_description')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="card">
                <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                    <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>🔄</span> Card 3: Non-Profit Reinvestment
                    </h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Target Number</label>
                        <input type="number" name="stats[home_stat_3_number]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_3_number')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Display Label</label>
                        <input type="text" name="stats[home_stat_3_label]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_3_label')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Suffix (e.g. +, %)</label>
                        <input type="text" name="stats[home_stat_3_suffix]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_3_suffix')) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Card Description</label>
                        <textarea name="stats[home_stat_3_description]" class="form-control" rows="2" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stat_3_description')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="card">
                <div class="card-header" style="background: var(--bg-table-hover); border-bottom: 1px solid var(--border);">
                    <h2 style="font-size: 16px; font-weight: 700; color: var(--green); margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>🛡️</span> Card 4: Audited Transparency
                    </h2>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Target Number</label>
                        <input type="number" name="stats[home_stat_4_number]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_4_number')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Display Label</label>
                        <input type="text" name="stats[home_stat_4_label]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_4_label')) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Suffix (e.g. +, %)</label>
                        <input type="text" name="stats[home_stat_4_suffix]" class="form-control" value="<?= htmlspecialchars($stat_value('home_stat_4_suffix')) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 600; margin-bottom: 6px; display: block;">Card Description</label>
                        <textarea name="stats[home_stat_4_description]" class="form-control" rows="2" style="resize: vertical;" required><?= htmlspecialchars($stat_value('home_stat_4_description')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions" style="text-align: right; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-weight: 600; cursor: pointer;">✓ Save All Stats Changes</button>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>