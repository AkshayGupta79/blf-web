<?php
require_once '../php/db.php';

$page_title   = 'Networking Tips & Benefits | BLF';
$page_desc    = 'Eight habits and networking tips to get the most from your BLF membership — referrals, relationships, and real growth.';
$current_page = 'networking';
$base_path    = '../';
$pages_path   = '';
$extra_js     = '';

// ── Fetch data from database ─────────────────────────────────
$tips = [];
$pc = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM networking_tips ORDER BY sort_order ASC");
        $stmt->execute();
        $tips = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("networking_tips query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key LIKE 'networking_%'");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("networking page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($tips)) {
    $tips = [
        ['tip_number' => '01', 'title' => 'Be Regular &amp; Punctual', 'description' => 'Attend every monthly meeting &mdash; consistency builds credibility.'],
        ['tip_number' => '02', 'title' => 'Be Active &amp; Engaged', 'description' => 'Participate in discussions, activities, and BLF programs with enthusiasm.'],
        ['tip_number' => '03', 'title' => 'Build Strong Relationships', 'description' => 'Focus on trust and connection, not just transactions.'],
        ['tip_number' => '04', 'title' => 'Practice Givers Gain', 'description' => 'Help others first &mdash; referrals and growth will naturally follow.'],
        ['tip_number' => '05', 'title' => 'Promote Your Business', 'description' => 'Be clear, confident, and professional in your 8-minute business presentations.'],
        ['tip_number' => '06', 'title' => 'Do P2P Meetings', 'description' => 'Meet members personally to understand their services and explore opportunities.'],
        ['tip_number' => '07', 'title' => 'Take Responsibility', 'description' => 'Volunteer for small roles or initiatives &mdash; leadership visibility matters.'],
        ['tip_number' => '08', 'title' => 'Stay Positive &amp; Professional', 'description' => 'Keep a solution-oriented mindset and represent BLF with pride everywhere.'],
    ];
}

$hero_eyebrow       = $pc['networking_hero_eyebrow']       ?? 'Networking Tips &mdash; Networking Benefits';
$hero_title         = $pc['networking_hero_title']         ?? 'How to get the most from BLF.';
$hero_desc          = $pc['networking_hero_desc']          ?? 'Eight habits that turn membership into real relationships, referrals, and growth.';
$media_title        = $pc['networking_media_title']        ?? 'Monthly Meetings';
$media_desc         = $pc['networking_media_desc']         ?? 'Held on the 2nd Saturday of every month on a fixed schedule, with mandatory attendance for all members. Meetings exist to strengthen connections, share referrals, learn and grow, and give every member an opportunity to present.';
$media_image        = $pc['networking_media_image']        ?? 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1100&q=80';
$benefits_title     = $pc['networking_benefits_title']     ?? 'Networking Benefits';
$benefits_desc      = $pc['networking_benefits_desc']      ?? 'Members gain a strong, trust-based community, regular networking visibility, qualified referrals, and continuous learning through mentorship and education sessions &mdash; growing both professionally and personally.';
$givers_title       = $pc['networking_givers_title']       ?? 'Givers Gain in Action';
$givers_desc        = $pc['networking_givers_desc']        ?? 'Every member is a sales partner to others. When you help fellow members grow &mdash; through referrals, introductions, and honest advice &mdash; your own growth naturally follows.';

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero">
        <p class="eyebrow"><?php echo $hero_eyebrow; ?></p>
        <h1><?php echo $hero_title; ?></h1>
        <p><?php echo $hero_desc; ?></p>
      </section>

      <section class="card-grid">
        <?php foreach ($tips as $tip): ?>
        <article class="feature-card"><span><?php echo htmlspecialchars($tip['tip_number']); ?></span><h2><?php echo $tip['title']; ?></h2><p><?php echo $tip['description']; ?></p></article>
        <?php endforeach; ?>
      </section>

      <section class="media-band">
        <div class="media-copy">
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>
            </svg>
          </span>
          <h2><?php echo $media_title; ?></h2>
          <p><?php echo $media_desc; ?></p>
        </div>
        <img src="<?php echo htmlspecialchars(resolve_image_url($media_image, '../')); ?>" alt="BLF members at a monthly meeting" loading="lazy" />
      </section>

      <section class="section-grid">
        <article>
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16l3-4 3 2 4-6"/>
            </svg>
          </span>
          <h2><?php echo $benefits_title; ?></h2>
          <p><?php echo $benefits_desc; ?></p>
        </article>
        <article>
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 21s-7-4.5-9.3-9A5 5 0 0 1 12 6a5 5 0 0 1 9.3 6C19 16.5 12 21 12 21z"/>
            </svg>
          </span>
          <h2><?php echo $givers_title; ?></h2>
          <p><?php echo $givers_desc; ?></p>
        </article>
      </section>

      <section class="check-list wide">
        <span>Strengthen connections</span><span>Share referrals</span><span>Learn and grow</span><span>Present your business</span>
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Visit BLF</p>
          <h2>Experience Our Monthly Executive Symposium First-Hand.</h2>
          <p>Request a delegate invitation to witness the operational mechanics of structured, high-value referral generation.</p>
        </div>
        <a class="button dark" href="join.php">Request an Invitation</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
