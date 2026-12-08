<?php
require_once '../php/db.php';

$blog_id = isset($_GET['id']) ? trim($_GET['id']) : '';

$blog = null;

// Static fallback database
$static_blogs = [
    'fallback_0' => [
        'title' => 'The more you give, the more you grow',
        'category' => 'Givers Gain',
        'excerpt' => 'Help fellow members first and focus on trust over transactions — referrals and growth follow naturally.',
        'content' => "The core foundation of Business Leaders Forum is built on the Givers Gain philosophy.\n\nWhen you actively look for referral opportunities to help other business owners, they naturally feel motivated to reciprocate. True networking is not about directly selling your services to members, but rather building high credibility so they act as your active sales force.\n\nBy focusing on the growth of others, you build a reputation as a trusted connector, and the system naturally brings opportunities back to you.",
        'image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=800&q=65',
        'published_date' => '2026-06-01'
    ],
    'fallback_1' => [
        'title' => 'Every member is your sales partner',
        'category' => 'How BLF Works',
        'excerpt' => 'BLF members are not your target customers — their contacts are. Educate members so they can confidently promote you.',
        'content' => "One common mistake in business networking is pitching directly to the members in the room.\n\nIn BLF, members are your sales partners, not your end customers. Your goal is to educate them about your ideal client profile, your unique selling propositions, and the exact trigger words that indicate a prospect needs your help. Teach them how to sell for you.\n\nWhen you equip 30 to 50 active business owners with the knowledge to recognize your opportunities, your business footprint multiplies exponentially.",
        'image_url' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=65',
        'published_date' => '2026-06-03'
    ],
    'fallback_2' => [
        'title' => 'Make your 8 minutes count',
        'category' => 'Presentations',
        'excerpt' => 'Present your products and services clearly, confidently, and at your best rate so members can refer with confidence.',
        'content' => "During your scheduled business presentation, clarity trumps cleverness.\n\nUse your 8 minutes to explain exactly what problem you solve, present a brief case study of a satisfied client, specify the types of referrals you are seeking, and share a special member-to-member offering if applicable. When members understand your value, referring becomes natural.\n\nPractice your pitch, focus on value delivery, and always provide clear action steps on how members can connect you to prospects.",
        'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=65',
        'published_date' => '2026-06-04'
    ]
];

// Fetch from DB if connected
if ($db_connected && !empty($blog_id)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $stmt->execute([$blog_id]);
        $blog = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Failed to fetch blog post: " . $e->getMessage());
    }
}

// If not found in DB, check fallback
if (!$blog && array_key_exists($blog_id, $static_blogs)) {
    $blog = $static_blogs[$blog_id];
}

// Fallback to first static blog if still not found
if (!$blog) {
    $blog = $static_blogs['fallback_0'];
}

$page_title   = htmlspecialchars($blog['title']) . ' | BLF';
$page_desc    = htmlspecialchars($blog['excerpt']);
$current_page = 'blogs';
$base_path    = '../';
$pages_path   = '';

include '../includes/header.php';
?>

    <main class="page">
      <div class="blog-post-container">
        <a href="blogs.php" class="text-link" style="margin-bottom: 24px; display: inline-block;">&larr; Back to Blogs</a>
        
        <article>
          <header style="margin-bottom: 28px;">
            <div class="blog-post-meta">
              <span class="category-badge"><?php echo htmlspecialchars($blog['category']); ?></span>
              <?php if (!empty($blog['published_date'])): ?>
                <time datetime="<?php echo $blog['published_date']; ?>">
                  <?php echo date('M d, Y', strtotime($blog['published_date'])); ?>
                </time>
              <?php endif; ?>
            </div>
            <h1 style="font-size: clamp(28px, 4vw, 42px); line-height: 1.2; margin-bottom: 12px; font-weight: 800;">
              <?php echo htmlspecialchars($blog['title']); ?>
            </h1>
          </header>

          <img src="<?php echo htmlspecialchars(resolve_image_url($blog['image_url'], '../')); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="blog-post-image" />

          <div class="blog-post-body">
            <?php 
              // Stored text is content. We replace newlines with HTML paragraphs or breaks.
              $content_paragraphs = explode("\n\n", $blog['content']);
              foreach ($content_paragraphs as $para) {
                  $para = trim($para);
                  if (!empty($para)) {
                      echo '<p>' . nl2br(htmlspecialchars($para)) . '</p>';
                  }
              }
            ?>
          </div>
        </article>

        <hr style="border: 0; height: 1px; background: var(--border); margin: 44px 0 32px;" />

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
          <a href="blogs.php" class="button ghost">View All Articles</a>
          <a href="join.php" class="button primary">Request an Invitation</a>
        </div>
      </div>
    </main>

<?php include '../includes/footer.php'; ?>
