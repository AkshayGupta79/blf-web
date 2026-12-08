<?php
require_once '../php/db.php';

$page_title   = 'Core Team | BLF';
$page_desc    = 'Meet the BLF Core Team and Leadership Team who keep the Business Leaders Forum experience consistent, valuable, and growing.';
$current_page = 'team';
$base_path    = '../';
$pages_path   = '';
$extra_js     = '';

// ── Fetch data from database ─────────────────────────────────
$core_team = [];
$leadership_team = [];
$pc = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM team_members WHERE team_type = 'core' ORDER BY sort_order ASC");
        $stmt->execute();
        $core_team = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("core team query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT * FROM team_members WHERE team_type = 'leadership' ORDER BY sort_order ASC");
        $stmt->execute();
        $leadership_team = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("leadership team query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key LIKE 'team_%'");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("team page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($core_team)) {
    $core_team = [
        ['name' => 'Kapil Jhajharia', 'role' => 'Attendance', 'tag' => 'Core Team', 'image_url' => '../assets/images/team/kapil-jhajharia.jpg'],
        ['name' => 'Santosh Sharma', 'role' => 'Chapter Growth', 'tag' => 'Core Team', 'image_url' => '../assets/images/team/santosh-sharma.jpg'],
        ['name' => 'Shipra Jain', 'role' => 'Events / Activities', 'tag' => 'Core Team', 'image_url' => '../assets/images/team/shipra-jain.jpg'],
        ['name' => 'Ajay Singh Mahala', 'role' => 'Chapter Business Growth', 'tag' => 'Core Team', 'image_url' => '../assets/images/team/ajay-singh-mahala.jpg'],
    ];
}

if (empty($leadership_team)) {
    $leadership_team = [
        ['name' => 'Isha Sharma', 'role' => 'President', 'tag' => 'President', 'image_url' => '../assets/images/team/isha-sharma.jpg'],
        ['name' => 'Shubham Bansal', 'role' => 'Vice President', 'tag' => 'Vice President', 'image_url' => '../assets/images/team/shubham-bansal.jpg'],
        ['name' => 'Dr. Divya Malhotra', 'role' => 'Secretary / Treasurer', 'tag' => 'Secretary / Treasurer', 'image_url' => '../assets/images/team/divya-malhotra.jpg'],
    ];
}

$hero_eyebrow       = $pc['team_hero_eyebrow']       ?? 'Core Team';
$hero_title         = $pc['team_hero_title']         ?? 'The team that keeps the BLF experience consistent and valuable.';
$hero_desc          = $pc['team_hero_desc']          ?? 'Each role supports attendance, chapter growth, events, and business development &mdash; backed by a rotating leadership team.';
$leadership_subtitle = $pc['team_leadership_subtitle'] ?? 'Jan to Jun 2026';

include '../includes/header.php';
?>

    <main class="page">
            <section class="page-hero has-bg team-hero">
        <p class="eyebrow"><?php echo $hero_eyebrow; ?></p>
        <h1><?php echo $hero_title; ?></h1>
        <p><?php echo $hero_desc; ?></p>
      </section>

      <section class="team-block">
        <div class="team-label">
          <h2>The Core Team</h2>
        </div>
        <div class="team-grid cols-4">
          <?php foreach ($core_team as $member): ?>
          <article class="team-card">
            <img src="<?php echo htmlspecialchars(resolve_image_url($member['image_url'], '../')); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" loading="lazy" />
            <p class="tag"><?php echo htmlspecialchars($member['tag']); ?></p>
            <h3><?php echo htmlspecialchars($member['name']); ?></h3>
            <p class="role"><?php echo htmlspecialchars($member['role']); ?></p>
            <?php if (!empty($member['bio'])): ?>
              <p class="bio-text" style="font-size:13.5px;color:var(--muted);margin-top:8px;line-height:1.5;font-weight:400;"><?php echo htmlspecialchars($member['bio']); ?></p>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="team-block">
        <div class="team-label">
          <h2>Leadership Team</h2>
          <span><?php echo htmlspecialchars($leadership_subtitle); ?></span>
        </div>
        <div class="team-grid cols-3">
          <?php foreach ($leadership_team as $member): ?>
          <article class="team-card">
            <img src="<?php echo htmlspecialchars(resolve_image_url($member['image_url'], '../')); ?>" alt="<?php echo htmlspecialchars($member['name'] . ', ' . $member['role']); ?>" loading="lazy" />
            <p class="tag"><?php echo htmlspecialchars($member['tag']); ?></p>
            <h3><?php echo htmlspecialchars($member['name']); ?></h3>
            <p class="role"><?php echo htmlspecialchars($member['role']); ?></p>
            <?php if (!empty($member['bio'])): ?>
              <p class="bio-text" style="font-size:13.5px;color:var(--muted);margin-top:8px;line-height:1.5;font-weight:400;"><?php echo htmlspecialchars($member['bio']); ?></p>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Join BLF</p>
          <h2>Aspiring to Join This Growth-Driven Alliance?</h2>
          <p>Request a guest invitation and connect with our elite collective at the next monthly symposium.</p>
        </div>
        <a class="button dark" href="join.php">Request an Invitation</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
