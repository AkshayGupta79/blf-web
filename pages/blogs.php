<?php
require_once '../php/db.php';

$page_title   = 'Blogs | BLF';
$page_desc    = 'Short, practical reads on Givers Gain, referral quality, and building lifelong business relationships from the BLF Mentorship Program.';
$current_page = 'blogs';
$base_path    = '../';
$pages_path   = '';
$extra_js     = '';

// ── Fetch data from database ─────────────────────────────────
$blogs = [];
$pc = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogs ORDER BY published_date DESC");
        $stmt->execute();
        $blogs = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("blogs query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key LIKE 'blogs_%'");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("blogs page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($blogs)) {
    $blogs = [
        [
            'title' => 'The more you give, the more you grow',
            'category' => 'Givers Gain',
            'excerpt' => 'Help fellow members first and focus on trust over transactions &mdash; referrals and growth follow naturally.',
            'image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=800&q=65',
        ],
        [
            'title' => 'Every member is your sales partner',
            'category' => 'How BLF Works',
            'excerpt' => 'BLF members are not your target customers &mdash; their contacts are. Educate members so they can confidently promote you.',
            'image_url' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=65',
        ],
        [
            'title' => 'Make your 8 minutes count',
            'category' => 'Presentations',
            'excerpt' => 'Present your products and services clearly, confidently, and at your best rate so members can refer with confidence.',
            'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=65',
        ],
    ];
}

$hero_eyebrow = $pc['blogs_hero_eyebrow'] ?? 'Blogs &amp; Mentorship';
$hero_title   = $pc['blogs_hero_title']   ?? 'Ideas on Givers Gain, referrals, and growing together.';
$hero_desc    = $pc['blogs_hero_desc']    ?? 'Short, practical reads from the BLF Mentorship Program for members and visitors.';

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero">
        <p class="eyebrow"><?php echo $hero_eyebrow; ?></p>
        <h1><?php echo $hero_title; ?></h1>
        <p><?php echo $hero_desc; ?></p>
      </section>

      <section class="blog-grid">
        <?php foreach ($blogs as $i => $blog): 
          $blog_id = isset($blog['id']) ? $blog['id'] : 'fallback_' . $i;
        ?>
        <article class="blog-card">
          <img src="<?php echo htmlspecialchars(resolve_image_url($blog['image_url'], '../')); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" loading="lazy" />
          <div class="blog-body">
            <span><?php echo htmlspecialchars($blog['category']); ?></span>
            <h2><?php echo $blog['title']; ?></h2>
            <p><?php echo $blog['excerpt']; ?></p>
            <a class="text-link" href="blog_post.php?id=<?php echo urlencode($blog_id); ?>" style="margin-top: auto; padding-top: 12px;">Read More &rarr;</a>
          </div>
        </article>
        <?php endforeach; ?>
      </section>

      <section class="leadership-preview">
        <div>
          <p class="eyebrow">Message from the Core Team</p>
          <h2>&ldquo;BLF is a cohesive business family; the depth of your contribution governs the scale of your success.&rdquo;</h2>
          <p>Let us fortify our professional alliances, build deep credibility, and ascend collectively &mdash; personally and corporately.</p>
          <div class="hero-actions">
            <a class="button primary" href="join.php">Request an Invitation</a>
            <a class="button ghost" href="about.php">About BLF</a>
          </div>
        </div>
        <aside class="leadership-card">
          <img src="../assets/images/Logo.jpeg" alt="Business Leaders Forum logo" loading="lazy" />
          <strong>Synergistic Acceleration</strong>
          <span>Conceive. Connect. Catalyze.</span>
        </aside>
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Visit BLF</p>
          <h2>Integrate These Strategic Insights into Your Enterprise.</h2>
          <p>Participate in our next monthly assembly and operationalize the principle of Reciprocal Prosperity.</p>
        </div>
        <a class="button dark" href="join.php">Request an Invitation</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
