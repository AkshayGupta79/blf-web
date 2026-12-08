<?php
require_once '../php/db.php';

$page_title   = 'About | BLF';
$page_desc    = 'Learn about Business Leaders Forum — a non-profit registered business networking organization built on trust, transparency, and the Givers Gain philosophy.';
$current_page = 'about';
$base_path    = '../';
$pages_path   = '';
$extra_js     = '';

// ── Fetch page_contents for about page ───────────────────────
$pc = [];
if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key LIKE 'about_%'");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("about page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
$hero_eyebrow    = $pc['about_hero_eyebrow']    ?? 'About &mdash; Know. Connect. Grow.';
$hero_title      = $pc['about_hero_title']      ?? 'Not just a network, but a family of growth-minded entrepreneurs.';
$hero_desc       = $pc['about_hero_desc']       ?? 'The BLF Mentorship Program helps every member understand the forum\'s purpose, working structure, and how to gain maximum benefit &mdash; while building strong business and personal bonding within the BLF family.';
$what_title      = $pc['about_what_title']      ?? 'What is BLF?';
$what_desc       = $pc['about_what_desc']       ?? 'BLF is a Non-Profit Registered Business Networking Organization. Every rupee collected is used only for members\' development and activities &mdash; no director or core team member receives any personal funds. All accounts are managed by a Government Registered Audited Firm, ensuring full transparency.';
$vision_title    = $pc['about_vision_title']    ?? 'Our Vision';
$vision_desc     = $pc['about_vision_desc']     ?? 'To build a strong, ethical, and growth-oriented business community where entrepreneurs connect, collaborate, and create lasting success together &mdash; &ldquo;to be the most trusted network that turns business connections into lifelong relationships.&rdquo;';
$mission_title   = $pc['about_mission_title']   ?? 'Our Mission';
$mission_desc    = $pc['about_mission_desc']    ?? 'To create a trusted and transparent business community where members support each other\'s growth through collaboration, knowledge sharing, and mutual referrals. Our mission is simple: &ldquo;Grow Together &mdash; Professionally and Personally.&rdquo;';
$media_title     = $pc['about_media_title']     ?? 'How BLF Works';
$media_desc      = $pc['about_media_desc']      ?? 'Every member is a sales partner to others. Present your products and services at your best rate, and educate fellow members so they can confidently promote your business. BLF members are not your target customers &mdash; but their contacts are.';
$media_image     = $pc['about_media_image']     ?? 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1100&q=80';

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero has-bg about-hero">
        <p class="eyebrow"><?php echo $hero_eyebrow; ?></p>
        <h1><?php echo $hero_title; ?></h1>
        <p><?php echo $hero_desc; ?></p>
      </section>

      <section class="stat-strip">
        <div><strong>100%</strong><span>Non-profit operations</span></div>
        <div><strong>Once in a Meeting</strong><span></span></div>
        <div><strong>Audited</strong><span>Transparent accounts</span></div>
      </section>

      <section class="split-section">
        <div>
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>
            </svg>
          </span>
          <h2><?php echo $what_title; ?></h2>
          <p><?php echo $what_desc; ?></p>
        </div>
        <div class="check-list">
          <span>Non-profit registered organization</span>
          <span>Funds used only for member development</span>
          <span>No personal funds to any director or core team member</span>
          <span>Accounts audited by a government-registered firm</span>
        </div>
      </section>

      <section class="split-section">
        <div>
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.6"/>
            </svg>
          </span>
          <h2><?php echo $vision_title; ?></h2>
          <p><?php echo $vision_desc; ?></p>
        </div>
        <div class="check-list">
          <span>Every member is a pillar of mutual growth and trust</span>
          <span>Business and personal development go hand in hand</span>
          <span>Opportunities created through collaboration, not competition</span>
          <span>The spirit of Givers Gain becomes a way of life</span>
        </div>
      </section>

      <section class="split-section">
        <div>
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 21s-7-4.5-9.3-9A5 5 0 0 1 12 6a5 5 0 0 1 9.3 6C19 16.5 12 21 12 21z"/>
            </svg>
          </span>
          <h2><?php echo $mission_title; ?></h2>
          <p><?php echo $mission_desc; ?></p>
        </div>
        <div class="check-list">
          <span>A platform for meaningful business connections</span>
          <span>Opportunities for learning and mentorship</span>
          <span>A culture of integrity, trust, and giving first</span>
          <span>100% non-profit operations benefiting members directly</span>
        </div>
      </section>

      <section class="media-band">
        <div class="media-copy">
          <span class="card-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/>
              <path d="M16 6a3 3 0 0 1 0 6"/><path d="M21 20a5.5 5.5 0 0 0-4.5-5.4"/>
            </svg>
          </span>
          <h2><?php echo $media_title; ?></h2>
          <p><?php echo $media_desc; ?></p>
        </div>
        <img src="<?php echo htmlspecialchars(resolve_image_url($media_image, '../')); ?>" alt="BLF members networking together" loading="lazy" />
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Visit BLF</p>
          <h2>Collaborative Scaling &mdash; Elevating Capital and Character.</h2>
          <p>Request an exclusive invitation to explore membership benefits and participate in our next executive assembly.</p>
        </div>
        <a class="button dark" href="join.php">Request an Invitation</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
