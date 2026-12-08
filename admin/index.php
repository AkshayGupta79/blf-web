<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$counts = [];
$tables = [
    'home_slides'            => 'Slides',
    'blogs'                  => 'Blog Posts',
    'submissions_join'       => 'Join Submissions',
    'submissions_visitor'    => 'Visitor Submissions',
    'team_members'           => 'Team Members',
    'founders'               => 'Founders',
    'member_reviews'         => 'Member Reviews',
    'exclusive_members_list' => 'Members Directory',
    'announcements'          => 'Top Announcements',
];

if ($db_connected) {
    foreach ($tables as $table => $label) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $counts[$table] = $stmt->fetchColumn();
    }
    
    // Fetch pending reviews count
    $stmt = $pdo->query("SELECT COUNT(*) FROM member_reviews WHERE status = 'hidden'");
    $pending_reviews_count = $stmt->fetchColumn();
    
    // Fetch recent Join applications
    $recent_joins = $pdo->query("SELECT id, full_name, category, business_name, submitted_at FROM submissions_join ORDER BY submitted_at DESC LIMIT 5")->fetchAll();
    
    // Fetch recent Visitor registrations
    $recent_visitors = $pdo->query("SELECT id, full_name, category, business_name, submitted_at FROM submissions_visitor ORDER BY submitted_at DESC LIMIT 5")->fetchAll();
} else {
    $pending_reviews_count = 0;
    $recent_joins = [];
    $recent_visitors = [];
}

require_once 'includes/header.php';
?>

<style>
.welcome-banner {
    background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-dark) 100%);
    color: #ffffff;
    border-radius: var(--radius);
    padding: 32px;
    margin-bottom: 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: var(--shadow);
    border: none;
}
.welcome-banner h1 {
    color: #ffffff;
    font-size: 28px;
    margin-bottom: 8px;
    font-weight: 700;
}
.welcome-banner p {
    color: rgba(255, 255, 255, 0.85);
    margin-bottom: 0;
    font-size: 15px;
}
.welcome-banner .banner-date {
    background: rgba(255, 255, 255, 0.12);
    padding: 8px 16px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    text-align: right;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    flex-shrink: 0;
    margin-left: 20px;
}

.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}
.kpi-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all var(--transition);
    box-shadow: var(--shadow-sm);
}
.kpi-card:hover {
    transform: translateY(-3px);
    border-color: var(--green);
    box-shadow: var(--shadow);
}
.kpi-icon-wrapper {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    background: var(--bg-body);
    flex-shrink: 0;
}
.kpi-card.kpi-join .kpi-icon-wrapper { background: rgba(25, 118, 210, 0.1); color: #1976d2; }
.kpi-card.kpi-visitor .kpi-icon-wrapper { background: rgba(245, 124, 0, 0.1); color: #f57c00; }
.kpi-card.kpi-blog .kpi-icon-wrapper { background: rgba(36, 153, 111, 0.1); color: var(--green); }
.kpi-card.kpi-team .kpi-icon-wrapper { background: rgba(103, 58, 183, 0.1); color: #673ab7; }

.kpi-details {
    flex-grow: 1;
}
.kpi-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.2;
}
.kpi-label {
    font-size: 13px;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.dashboard-layout {
    display: grid;
    grid-template-columns: 2.2fr 1fr;
    gap: 32px;
}

.recent-table-card {
    margin-bottom: 24px;
}
.recent-table-card:last-child {
    margin-bottom: 0;
}

.dashboard-action-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
.action-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 18px 12px;
    text-align: center;
    transition: all var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}
.action-card:hover {
    border-color: var(--green);
    background: var(--bg-table-hover);
    transform: translateY(-2px);
}
.action-card span {
    font-size: 24px;
}
.action-card h3 {
    font-size: 12.5px;
    font-weight: 700;
    margin: 0;
    color: var(--text-primary);
}

.system-status-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.system-status-item {
    display: flex;
    justify-content: space-between;
    font-size: 13.5px;
    padding-bottom: 8px;
    border-bottom: 1px dashed var(--border);
}
.system-status-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.system-status-label {
    color: var(--text-secondary);
    font-weight: 500;
}
.system-status-value {
    color: var(--text-primary);
    font-weight: 600;
}

@media (max-width: 1024px) {
    .dashboard-layout {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 600px) {
    .welcome-banner {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        padding: 24px;
    }
    .welcome-banner .banner-date {
        margin-left: 0;
        text-align: left;
        width: 100%;
    }
}
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div>
        <h1>Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>!</h1>
        <p>Control the dynamic content and view user applications for the Business Leaders Forum website.</p>
    </div>
    <div class="banner-date">
        📅 <?= date('l, F j, Y') ?><br>
        ⏱️ Server Time: <?= date('h:i A') ?>
    </div>
</div>

<?php if (!$db_connected): ?>
    <div class="alert alert-error" style="margin-bottom: 32px;">⚠️ Database connection failed. Dashboard stats and listings are unavailable.</div>
<?php endif; ?>

<!-- KPIs Summary Cards -->
<div class="kpi-grid">
    <div class="kpi-card kpi-join">
        <div class="kpi-icon-wrapper">📩</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['submissions_join'] ?? 0 ?></div>
            <div class="kpi-label">Join BLF Submissions</div>
        </div>
    </div>
    <div class="kpi-card kpi-visitor">
        <div class="kpi-icon-wrapper">🎟️</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['submissions_visitor'] ?? 0 ?></div>
            <div class="kpi-label">Visitor Pass Submissions</div>
        </div>
    </div>
    <div class="kpi-card kpi-blog">
        <div class="kpi-icon-wrapper">📝</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['blogs'] ?? 0 ?></div>
            <div class="kpi-label">Total Blogs</div>
        </div>
    </div>
    <div class="kpi-card kpi-team">
        <div class="kpi-icon-wrapper">🏢</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['team_members'] ?? 0 ?></div>
            <div class="kpi-label">Team Members</div>
        </div>
    </div>
    <div class="kpi-card" style="border-color: rgba(179, 143, 79, 0.2); position: relative;">
        <div class="kpi-icon-wrapper" style="background: rgba(179, 143, 79, 0.1); color: #b38f4f;">💬</div>
        <div class="kpi-details">
            <div class="kpi-value" style="display: flex; align-items: center; justify-content: space-between;">
                <span><?= $counts['member_reviews'] ?? 0 ?></span>
                <?php if ($pending_reviews_count > 0): ?>
                    <span style="font-size: 11px; background: #dc3545; color: #fff; padding: 3px 8px; border-radius: 6px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;"><?= $pending_reviews_count ?> Pending</span>
                <?php endif; ?>
            </div>
            <div class="kpi-label">Member Reviews</div>
        </div>
    </div>
    <div class="kpi-card" style="border-color: rgba(36, 153, 111, 0.2);">
        <div class="kpi-icon-wrapper" style="background: rgba(36, 153, 111, 0.1); color: var(--green);">📇</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['exclusive_members_list'] ?? 0 ?></div>
            <div class="kpi-label">Members Directory</div>
        </div>
    </div>
    <div class="kpi-card" style="border-color: rgba(103, 58, 183, 0.2);">
        <div class="kpi-icon-wrapper" style="background: rgba(103, 58, 183, 0.1); color: #673ab7;">📣</div>
        <div class="kpi-details">
            <div class="kpi-value"><?= $counts['announcements'] ?? 0 ?></div>
            <div class="kpi-label">Top Announcements</div>
        </div>
    </div>
</div>

<div class="dashboard-layout">
    <!-- Left Column: Recent Activity tables -->
    <div>
        <!-- Recent Join Submissions -->
        <div class="card recent-table-card">
            <div class="card-header">
                <h2>📬 Recent Join Applications</h2>
                <a href="submissions_join.php" class="btn btn-secondary btn-xs">View All</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Business Name</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_joins)): ?>
                            <tr><td colspan="5" class="text-center text-muted" style="padding:24px;">No join submissions yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_joins as $join): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($join['full_name']) ?></strong></td>
                                    <td><span class="badge badge-blue"><?= htmlspecialchars($join['category']) ?></span></td>
                                    <td><?= htmlspecialchars($join['business_name']) ?></td>
                                    <td><?= date('M j, Y g:i A', strtotime($join['submitted_at'])) ?></td>
                                    <td><a href="submissions_join.php" class="btn btn-secondary btn-xs">View Details</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Visitor Submissions -->
        <div class="card recent-table-card">
            <div class="card-header">
                <h2>🎟️ Recent Visitor Pass Registrations</h2>
                <a href="submissions_visitor.php" class="btn btn-secondary btn-xs">View All</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Business Name</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_visitors)): ?>
                            <tr><td colspan="5" class="text-center text-muted" style="padding:24px;">No visitor registrations yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_visitors as $visitor): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($visitor['full_name']) ?></strong></td>
                                    <td><span class="badge badge-yellow"><?= htmlspecialchars($visitor['category']) ?></span></td>
                                    <td><?= htmlspecialchars($visitor['business_name']) ?></td>
                                    <td><?= date('M j, Y g:i A', strtotime($visitor['submitted_at'])) ?></td>
                                    <td><a href="submissions_visitor.php" class="btn btn-secondary btn-xs">View Details</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Shortcuts & Metrics -->
    <div>
        <!-- Quick Content Actions -->
        <div class="card">
            <div class="card-header">
                <h2>⚡ Quick Editor Links</h2>
            </div>
            <div class="card-body">
                <div class="dashboard-action-grid">
                    <a href="slides.php" class="action-card">
                        <span>🖼️</span>
                        <h3>Hero Slider</h3>
                    </a>
                    <a href="stats.php" class="action-card">
                        <span>📈</span>
                        <h3>Homepage Stats</h3>
                    </a>
                    <a href="blogs.php" class="action-card">
                        <span>📝</span>
                        <h3>Blogs</h3>
                    </a>
                    <a href="founders.php" class="action-card">
                        <span>👥</span>
                        <h3>Our Founders</h3>
                    </a>
                    <a href="core_team.php" class="action-card">
                        <span>🏢</span>
                        <h3>Core Team</h3>
                    </a>
                    <a href="leadership_team.php" class="action-card">
                        <span>👔</span>
                        <h3>Leadership Team</h3>
                    </a>
                    <a href="members.php" class="action-card">
                        <span>💎</span>
                        <h3>Exclusive Page</h3>
                    </a>
                    <a href="exclusive_members.php" class="action-card">
                        <span>📇</span>
                        <h3>Members Directory</h3>
                    </a>
                    <a href="announcements.php" class="action-card">
                        <span>📣</span>
                        <h3>Announcements</h3>
                    </a>
                    <a href="reviews.php" class="action-card" style="position: relative;">
                        <?php if ($pending_reviews_count > 0): ?>
                            <span style="position: absolute; top: 8px; right: 8px; width: 10px; height: 10px; background: #dc3545; border-radius: 50%;"></span>
                        <?php endif; ?>
                        <span>💬</span>
                        <h3>Member Reviews</h3>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
