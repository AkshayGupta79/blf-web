<?php
require_once '../php/db.php';

$page_title   = 'Our Founders | BLF';
$page_desc    = 'Meet the founders of Business Leaders Forum who shaped BLF around credibility, transparency, and mutual business support.';
$current_page = 'founders';
$base_path    = '../';
$pages_path   = '';
$extra_js     = '';

// ── Fetch data from database ─────────────────────────────────
$founders = [];
$pc = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM founders ORDER BY sort_order ASC");
        $stmt->execute();
        $founders = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("founders query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key IN ('founders_vision_quote', 'founders_vision_author')");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("founders page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($founders)) {
    $founders = [
        ['name' => 'Rajender Prasad', 'role' => 'Operation / Policy / Finance', 'image_url' => '../assets/images/team/rajender-prasad.jpg'],
        ['name' => 'Virendra Choudhary', 'role' => 'Operation / Policy', 'image_url' => '../assets/images/team/virendra-choudhary.jpg'],
        ['name' => 'Mahendra Bhakar', 'role' => 'Operation / Policy / Growth', 'image_url' => '../assets/images/team/mahendra-bhakar.jpg'],
    ];
}

$vision_quote  = $pc['founders_vision_quote']  ?? '&ldquo;To be the most trusted network that turns business connections into lifelong relationships.&rdquo;';
$vision_author = $pc['founders_vision_author'] ?? '&mdash; The BLF Founding Vision';

include '../includes/header.php';
?>

    <main class="page">
            <section class="page-hero has-bg">
        <p class="eyebrow">Our Founders</p>
        <h1>Built by Pioneers Committed to Collaborative Commerce.</h1>
        <p>Our founding partners conceptualized BLF around the pillars of institutional integrity, strict financial auditing, and peer-to-peer commercial advocacy &mdash; directing its governance and strategic expansion.</p>
      </section>

      <section class="team-block">
        <div class="team-grid cols-3">
          <?php foreach ($founders as $founder): ?>
          <article class="team-card">
            <img src="<?php echo htmlspecialchars(resolve_image_url($founder['image_url'], '../')); ?>" alt="<?php echo htmlspecialchars($founder['name']); ?>, Founder of BLF" loading="lazy" />
            <p class="tag">Founder</p>
            <h3><?php echo htmlspecialchars($founder['name']); ?></h3>
            <p class="role"><?php echo htmlspecialchars($founder['role']); ?></p>
            <?php if (!empty($founder['bio'])): ?>
              <p class="bio-text" style="font-size:13.5px;color:var(--muted);margin-top:8px;line-height:1.5;font-weight:400;"><?php echo htmlspecialchars($founder['bio']); ?></p>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="quote-band">
        <p><?php echo $vision_quote; ?></p>
        <div class="quote-author"><?php echo $vision_author; ?></div>
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Meet the Team</p>
          <h2>Meet the Stewards of Our Executive Infrastructure.</h2>
          <p>Explore our core operations cabinet and rotating board, or request a delegate invitation to attend our next assembly.</p>
        </div>
        <a class="button dark" href="team.php">View Core Team</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
