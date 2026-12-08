<?php
require_once 'php/db.php';

$page_title   = 'BLF | Business Leaders Forum';
$page_desc    = 'Business Leaders Forum (BLF) is a non-profit registered business networking organization built on the spirit of Givers Gain. Know. Connect. Grow.';
$current_page = 'home';
$base_path    = '';
$pages_path   = 'pages/';

// ── Fetch data from database ─────────────────────────────────
$slides = [];
$journey = [];
$advantages = [];
$pc = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM home_slides ORDER BY sort_order ASC");
        $stmt->execute();
        $slides = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("home_slides query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT * FROM journey_steps ORDER BY sort_order ASC");
        $stmt->execute();
        $journey = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("journey_steps query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT * FROM advantages ORDER BY sort_order ASC");
        $stmt->execute();
        $advantages = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("advantages query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM page_contents WHERE content_key LIKE 'home_%'");
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $pc[$row['content_key']] = $row['content_value'];
        }
    } catch (PDOException $e) { error_log("page_contents query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($slides)) {
    $slides = [
        [
            'eyebrow' => 'Together We Grow',
            'title' => 'Not just a network, but a family of growth-minded entrepreneurs.',
            'description' => 'BLF is a non-profit registered business networking organization where members connect, collaborate, and grow through trust and mutual referrals. Know. Connect. Grow.',
            'image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1800&q=80',
            'button_text_1' => 'Request an Invitation', 'button_link_1' => 'pages/join.php',
            'button_text_2' => 'View Membership', 'button_link_2' => 'pages/members.php',
        ],
        [
            'eyebrow' => 'The Spirit of Givers Gain',
            'title' => 'Help others first &mdash; growth naturally follows.',
            'description' => 'Opportunities at BLF are created through collaboration, not competition. Every member becomes a sales partner to others and a pillar of mutual growth and trust.',
            'image_url' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1800&q=80',
            'button_text_1' => 'How BLF Works', 'button_link_1' => 'pages/about.php',
            'button_text_2' => 'Member Benefits', 'button_link_2' => 'pages/networking.php',
        ],
        [
            'eyebrow' => 'Know. Connect. Grow.',
            'title' => 'Turning business connections into lifelong relationships.',
            'description' => 'Our vision is to be the most trusted network that helps members grow both professionally and personally &mdash; together, as one BLF family.',
            'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1800&q=80',
            'button_text_1' => 'Meet the Founders', 'button_link_1' => 'pages/founders.php',
            'button_text_2' => 'Visit a Meeting', 'button_link_2' => 'pages/contact.php',
        ],
    ];
}

if (empty($journey)) {
    $journey = [
        ['step_number' => '01', 'title' => 'Meet', 'description' => 'Members gather on the 2nd Saturday of every month to present their business and learn about others.'],
        ['step_number' => '02', 'title' => 'Build Trust', 'description' => 'Credibility grows through consistency, P2P meetings, and professional conduct.'],
        ['step_number' => '03', 'title' => 'Refer', 'description' => 'Every member is a sales partner &mdash; your contacts become opportunities for fellow members.'],
        ['step_number' => '04', 'title' => 'Grow', 'description' => 'Connections compound into repeat business, mentorship, and lifelong relationships.'],
    ];
}

if (empty($advantages)) {
    $advantages = [
        ['advantage_text' => 'Strong, trust-based business community'],
        ['advantage_text' => 'Business and personal growth together'],
        ['advantage_text' => 'Regular meetings and networking visibility'],
        ['advantage_text' => 'Continuous learning through mentorship'],
        ['advantage_text' => 'Qualified referrals from fellow members'],
        ['advantage_text' => '100% non-profit, audited operations'],
    ];
}

// Page content defaults
$why_blf_kicker    = $pc['home_why_blf_kicker']    ?? 'Why BLF';
$why_blf_title     = $pc['home_why_blf_title']     ?? 'A strong, ethical, and growth-oriented business community.';
$why_blf_copy      = $pc['home_why_blf_copy']      ?? 'BLF is a non-profit registered business networking organization. No director or core team member receives any personal funds &mdash; every contribution is used only for members\' development and activities, with all accounts audited for full transparency.';
$leadership_kicker = $pc['home_leadership_kicker'] ?? 'Leadership';
$leadership_title  = $pc['home_leadership_title']  ?? 'Guided by founders and a committed core &amp; leadership team.';
$leadership_desc   = $pc['home_leadership_desc']   ?? 'BLF\'s founders and leadership team safeguard meeting quality, member discipline, and the high-trust, family-first culture that defines the forum.';
$leadership_quote  = $pc['home_leadership_quote']  ?? '&ldquo;BLF is a family. The more you give, the more you grow.&rdquo;';

// Homepage Stats Section Content
$stat_1_num  = $pc['home_stat_1_number'] ?? '50';
$stat_1_lbl  = $pc['home_stat_1_label']  ?? 'Active Leaders';
$stat_1_sfx  = $pc['home_stat_1_suffix'] ?? '+';
$stat_1_desc = $pc['home_stat_1_description'] ?? 'Vetted business owners collaborating monthly to generate mutual growth.';

$stat_2_num  = $pc['home_stat_2_number'] ?? '1500';
$stat_2_lbl  = $pc['home_stat_2_label']  ?? 'Vetted Referrals';
$stat_2_sfx  = $pc['home_stat_2_suffix'] ?? '+';
$stat_2_stp  = $pc['home_stat_2_step']   ?? '35';
$stat_2_desc = $pc['home_stat_2_description'] ?? 'High-quality, trust-based business opportunities shared across members.';

$stat_3_num  = $pc['home_stat_3_number'] ?? '100';
$stat_3_lbl  = $pc['home_stat_3_label']  ?? 'Non-Profit Reinvestment';
$stat_3_sfx  = $pc['home_stat_3_suffix'] ?? '%';
$stat_3_desc = $pc['home_stat_3_description'] ?? 'Every single rupee of member contributions is reinvested in development.';

$stat_4_num  = $pc['home_stat_4_number'] ?? '100';
$stat_4_lbl  = $pc['home_stat_4_label']  ?? 'Audited Transparency';
$stat_4_sfx  = $pc['home_stat_4_suffix'] ?? '%';
$stat_4_desc = $pc['home_stat_4_description'] ?? 'Accounts managed and verified by government-registered external auditors.';

$stats_kicker = $pc['home_stats_kicker'] ?? 'BLF Impact';
$stats_title  = $pc['home_stats_title']  ?? 'Proven Scale. Uncompromising Integrity.';

$stats_left_title  = $pc['home_stats_left_title']  ?? 'Our Scale';
$stats_left_text   = $pc['home_stats_left_text']   ?? 'Together, we are building a powerful ecosystem of business leaders creating opportunities, referrals, and sustainable growth.';
$stats_right_title = $pc['home_stats_right_title'] ?? 'Our Purpose';
$stats_right_text  = $pc['home_stats_right_text']  ?? 'To create a trusted business community where meaningful relationships, collaboration, and referrals help every member achieve sustainable growth.';

// ── Page-specific JS: Hero Slider & Member Reviews ────────────────────────────
$extra_js = <<<'JS'
/* Hero Slider */
var _sl = Array.from(document.querySelectorAll('.slider-slide'));
var _dt = Array.from(document.querySelectorAll('.slider-dots button'));
var _pv = document.querySelector('.slider-arrow.prev');
var _nx = document.querySelector('.slider-arrow.next');
if (_sl.length) {
  var _ci = 0, _tm;
  function _ss(i) {
    _ci = (i + _sl.length) % _sl.length;
    _sl.forEach(function (s, j) { s.classList.toggle('active', j === _ci); });
    _dt.forEach(function (d, j) { d.classList.toggle('active', j === _ci); });
  }
  function _ra() { clearInterval(_tm); _tm = setInterval(function () { _ss(_ci + 1); }, 5500); }
  if (_pv) _pv.addEventListener('click', function () { _ss(_ci - 1); _ra(); });
  if (_nx) _nx.addEventListener('click', function () { _ss(_ci + 1); _ra(); });
  _dt.forEach(function (d, i) { d.addEventListener('click', function () { _ss(i); _ra(); }); });
  _ra();
}

/* Reviews Marquee & Modal Handler */
var reviewsTrack = document.getElementById('reviews-ticker-track');
var openModalBtn = document.getElementById('open-review-modal-btn');
var closeModalBtn = document.getElementById('close-review-modal-btn');
var modalOverlay = document.getElementById('review-modal-overlay');
var reviewForm = document.getElementById('member-review-form');
var formMsg = document.getElementById('review-form-message');
var fileInput = document.getElementById('review_member_picture');
var fileNameDisplay = document.getElementById('file-upload-name');
var photoPreview = document.getElementById('review-photo-preview');

var loadedReviews = [];
var storyModal = document.getElementById('story-modal-overlay');
var storyText = document.getElementById('story-full-text');
var storyName = document.getElementById('story-member-name');
var storyBusiness = document.getElementById('story-member-business');
var storyGroup = document.getElementById('story-member-group');
var storyAvatar = document.getElementById('story-avatar-container');
var closeStoryBtn = document.getElementById('close-story-modal-btn');

function openStoryModal(review) {
  if (!storyModal) return;
  storyText.textContent = '“' + review.review_message + '”';
  storyName.textContent = review.member_name;
  storyBusiness.textContent = review.business_name + ' (' + review.business_category + ')';
  storyGroup.innerHTML = review.group_name;
  
  if (review.picture_path) {
    storyAvatar.innerHTML = '<img src="' + review.picture_path + '" alt="' + review.member_name + '" class="review-avatar" />';
  } else {
    storyAvatar.innerHTML = '<div class="review-avatar-fallback">' + review.initials + '</div>';
  }
  
  storyModal.classList.add('active');
  storyModal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function loadReviews() {
  if (!reviewsTrack) return;
  fetch('php/get_reviews.php')
    .then(function(res) { return res.json(); })
    .then(function(data) {
      reviewsTrack.innerHTML = '';
      if (!data.length) return;
      
      loadedReviews = data;
      
      // Repeat reviews array so there are enough elements to stretch past ultrawide viewports
      var displayData = [];
      while (displayData.length < 15 && data.length > 0) {
        displayData = displayData.concat(data);
      }
      
      var cardsHtml = '';
      displayData.forEach(function(review, index) {
        var origIndex = index % data.length;
        var avatarHtml = '';
        if (review.picture_path) {
          avatarHtml = '<img src="' + review.picture_path + '" alt="' + review.member_name + '" class="review-avatar" loading="lazy" />';
        } else {
          avatarHtml = '<div class="review-avatar-fallback">' + review.initials + '</div>';
        }
        
        cardsHtml += '<div class="review-card">' +
                       '<span class="review-quotes" aria-hidden="true">“</span>' +
                       '<div class="review-member-profile">' +
                         avatarHtml +
                         '<div class="review-member-info">' +
                           '<h4>' + review.member_name + '</h4>' +
                           '<p class="review-member-business">' + review.business_name + ' (' + review.business_category + ')</p>' +
                           '<span class="review-member-group">' + review.group_name + '</span>' +
                         '</div>' +
                       '</div>' +
                       '<div class="review-body-section">' +
                         '<p class="review-text">“' + review.review_message + '”</p>' +
                         '<button type="button" class="read-story-link" data-index="' + origIndex + '">Read Full Story &rarr;</button>' +
                       '</div>' +
                     '</div>';
      });
      
      // Double the elements to make infinite marquee loop
      reviewsTrack.innerHTML = cardsHtml + cardsHtml;
    })
    .catch(function(err) {
      console.error('Error loading reviews:', err);
    });
}

if (reviewsTrack) {
  reviewsTrack.addEventListener('click', function(e) {
    var btn = e.target.closest('.read-story-link');
    if (btn) {
      var index = parseInt(btn.getAttribute('data-index'), 10);
      var review = loadedReviews[index];
      if (review) {
        openStoryModal(review);
      }
    }
  });
}

if (openModalBtn && modalOverlay) {
  openModalBtn.addEventListener('click', function() {
    modalOverlay.classList.add('active');
    modalOverlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  });
}

if (closeModalBtn && modalOverlay) {
  closeModalBtn.addEventListener('click', function() {
    modalOverlay.classList.remove('active');
    modalOverlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    reviewForm.reset();
    if (fileNameDisplay) {
      fileNameDisplay.textContent = 'No file chosen';
    }
    if (photoPreview) {
      photoPreview.innerHTML = '<span class="preview-placeholder">👤</span>';
    }
    formMsg.className = 'form-status-message';
    formMsg.innerHTML = '';
  });
}

if (closeStoryBtn && storyModal) {
  closeStoryBtn.addEventListener('click', function() {
    storyModal.classList.remove('active');
    storyModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  });
}

if (modalOverlay) {
  modalOverlay.addEventListener('click', function(e) {
    if (e.target === modalOverlay) {
      closeModalBtn.click();
    }
  });
}

if (storyModal) {
  storyModal.addEventListener('click', function(e) {
    if (e.target === storyModal) {
      closeStoryBtn.click();
    }
  });
}

if (fileInput && fileNameDisplay && photoPreview) {
  fileInput.addEventListener('change', function() {
    if (fileInput.files.length > 0) {
      var file = fileInput.files[0];
      fileNameDisplay.textContent = file.name;
      
      var reader = new FileReader();
      reader.onload = function(e) {
        photoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="preview-img" />';
      };
      reader.readAsDataURL(file);
    } else {
      fileNameDisplay.textContent = 'No file chosen';
      photoPreview.innerHTML = '<span class="preview-placeholder">👤</span>';
    }
  });
}

if (reviewForm) {
  reviewForm.addEventListener('submit', function(e) {
    e.preventDefault();
    var submitBtn = document.getElementById('submit-review-btn');
    var originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Submitting...';
    formMsg.className = 'form-status-message';
    formMsg.innerHTML = '';

    var formData = new FormData(reviewForm);
    fetch('php/submit_review.php', {
      method: 'POST',
      body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(resData) {
      if (resData.status === 'success') {
        formMsg.className = 'form-status-message success';
        formMsg.innerHTML = resData.message;
        loadReviews();
        setTimeout(function() {
          closeModalBtn.click();
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }, 2000);
      } else {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        formMsg.className = 'form-status-message error';
        formMsg.innerHTML = resData.message;
      }
    })
    .catch(function(err) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
      formMsg.className = 'form-status-message error';
      formMsg.innerHTML = 'An error occurred. Please try again.';
      console.error('Submit review error:', err);
    });
  });
}

/* Top Announcement Bar Ticker */
var annContainer = document.getElementById('announcement-bar-container');
var annTrack = document.getElementById('announcement-track');
function loadAnnouncements() {
  if (!annTrack || !annContainer) return;
  fetch('php/get_announcements.php')
    .then(function(res) { return res.json(); })
    .then(function(data) {
      if (!data.length) return;
      var spacer = '<span class="ticker-divider">&#10022;</span>';
      function buildItems(arr) {
        return arr.map(function(msg) {
          return '<span class="announcement-item">' + msg + '</span>';
        }).join(spacer);
      }
      var fullText = buildItems(data) + spacer + buildItems(data) + spacer + buildItems(data) + spacer;
      annTrack.innerHTML = '<span class="announcement-text">' + fullText + '</span>';
      annContainer.style.display = 'block';
    })
    .catch(function(err) {
      console.error('Error loading announcements:', err);
    });
}

loadReviews();
loadAnnouncements();

/* Stats count-up animation */
var statsSection = document.querySelector('.stats-counter-section');
var statsNumbers = document.querySelectorAll('.stat-number');
if (statsSection && statsNumbers.length && 'IntersectionObserver' in window) {
  var statsObserver = new IntersectionObserver(function(entries, observer) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        animateStats();
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  statsObserver.observe(statsSection);
}

function animateStats() {
  statsNumbers.forEach(function(numEl) {
    var target = parseInt(numEl.getAttribute('data-target'), 10);
    var stepVal = parseInt(numEl.getAttribute('data-step') || '1', 10);
    var count = 0;
    numEl.textContent = '0';
    var duration = 2000;
    var intervalTime = Math.max(Math.floor(duration / (target / stepVal)), 15);
    
    var timer = setInterval(function() {
      count += stepVal;
      if (count >= target) {
        numEl.textContent = target;
        clearInterval(timer);
      } else {
        numEl.textContent = count;
      }
    }, intervalTime);
  });
}
JS;

include 'includes/header.php';
?>

    <main>
      <div class="top-announcement-bar" id="announcement-bar-container" style="display:none;">
        <div class="announcement-track" id="announcement-track"></div>
      </div>
      <section class="photo-slider" aria-label="BLF business networking highlights">
        <div class="slider-track">
          <?php foreach ($slides as $i => $slide): ?>
          <article
            class="slider-slide<?php echo $i === 0 ? ' active' : ''; ?>"
            style="background-image: linear-gradient(90deg, rgba(9, 31, 24, 0.9), rgba(9, 31, 24, 0.42), rgba(9, 31, 24, 0.12)), url('<?php echo htmlspecialchars(resolve_image_url($slide['image_url'], '')); ?>');"
          >
            <div class="slide-content">
              <p class="eyebrow"><?php echo htmlspecialchars($slide['eyebrow']); ?></p>
              <h1><?php echo $slide['title']; ?></h1>
              <p><?php echo $slide['description']; ?></p>
              <div class="hero-actions">
                <?php if (!empty($slide['button_text_1']) && !empty($slide['button_link_1'])): ?>
                <a class="button primary" href="<?php echo htmlspecialchars($slide['button_link_1']); ?>"><?php echo htmlspecialchars($slide['button_text_1']); ?></a>
                <?php endif; ?>
                <?php if (!empty($slide['button_text_2']) && !empty($slide['button_link_2'])): ?>
                <a class="button light" href="<?php echo htmlspecialchars($slide['button_link_2']); ?>"><?php echo htmlspecialchars($slide['button_text_2']); ?></a>
                <?php endif; ?>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        

        <button class="slider-arrow prev" type="button" aria-label="Previous slide">&#8249;</button>
        <button class="slider-arrow next" type="button" aria-label="Next slide">&#8250;</button>
        <div class="slider-dots" aria-label="Slider controls">
          <?php for ($d = 0; $d < count($slides); $d++): ?>
          <button<?php echo $d === 0 ? ' class="active"' : ''; ?> type="button" aria-label="Show slide <?php echo $d + 1; ?>"></button>
          <?php endfor; ?>
        </div>
      </section>

      <section class="trust-strip" aria-label="BLF credibility highlights">
        <div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="trust-icon" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
          <strong>100% Non-Profit Organization</strong>
          <span>Every rupee reinvested in member development</span>
        </div>
        <div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="trust-icon" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <strong>Monthly Networking Meetings</strong>
          <span>Convene on the second Saturday of every month</span>
        </div>
        <div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="trust-icon" aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <polyline points="16 11 18 13 22 9"/>
          </svg>
          <strong>Limited Category Membership</strong>
          <span>One member per category to avoid competition</span>
        </div>
      </section>



      <section class="executive-section">
        <div class="section-kicker">
          <p class="eyebrow"><?php echo $why_blf_kicker; ?></p>
          <h2><?php echo "Jaipur's Most Trusted Non-Profit Business Networking Community"; ?></h2>
        </div>
        <div class="section-copy">
          <p><?php echo "BLF is a transparent, ethical, and growth-focused business network where entrepreneurs, professionals, and business owners come together to create meaningful relationships, generate opportunities, and grow together."; ?></p>
          <a class="text-link" href="pages/about.php">Learn more about BLF</a>
        </div>
      </section>


      <section class="member-journey">
        <div class="section-heading centered">
          <p class="eyebrow">How BLF Works</p>
          <h2>Structured Methodologies. Quantifiable Outcomes.</h2>
        </div>
        <div class="journey-grid">
          <?php foreach ($journey as $step): ?>
          <article>
            <span><?php echo htmlspecialchars($step['step_number']); ?></span>
            <h3><?php echo htmlspecialchars($step['title']); ?></h3>
            <p><?php echo $step['description']; ?></p>
          </article>
          <?php endforeach; ?>
        </div>
      </section>


      <section class="leadership-preview">
        <div>
          <p class="eyebrow"><?php echo $leadership_kicker; ?></p>
          <h2><?php echo $leadership_title; ?></h2>
          <p><?php echo $leadership_desc; ?></p>
          <div class="hero-actions">
            <a class="button primary" href="pages/founders.php">Our Founders</a>
            <a class="button ghost" href="pages/team.php">Core Team</a>
          </div>
        </div>
        <aside class="leadership-card">
          <img src="assets/images/Logo.jpeg" alt="Business Leaders Forum logo" loading="lazy" />
          <strong><?php echo $leadership_quote; ?></strong>
          <span>&mdash; Message from the BLF Core Team</span>
        </aside>
      </section>


      <section class="member-categories">
        <div class="section-heading">
          <p class="eyebrow">The BLF Advantage</p>
          <h2>Why Progressive Entrepreneurs Scale with BLF.</h2>
        </div>
        <div class="category-grid">
          <?php foreach ($advantages as $adv): ?>
          <span><?php echo htmlspecialchars($adv['advantage_text']); ?></span>
          <?php endforeach; ?>
        </div>
      </section>


      <section class="content-preview">
        <article>
          <p class="eyebrow">Networking Tips</p>
          <h3>Maximizing Your Strategic Return on Investment.</h3>
          <p>Prioritize consistent attendance, implement Givers Gain, deliver a high-impact 8-minute presentation, and orchestrate structured one-on-one dialogues.</p>
          <a class="text-link" href="pages/networking.php">Read networking tips</a>
        </article>
        <article>
          <p class="eyebrow">Blogs</p>
          <h3>Executive Insights for Corporate Leaders.</h3>
          <p>Actionable briefs detailing reciprocal business generation, referral validation, and fostering enduring partnerships.</p>
          <a class="text-link" href="pages/blogs.php">Explore blogs</a>
        </article>
      </section>


      <section class="stats-counter-section" aria-label="BLF Platform Stats">
        <div class="section-heading centered">
          <p class="eyebrow"><?php echo htmlspecialchars($stats_kicker); ?></p>
          <h2><?php echo htmlspecialchars($stats_title); ?></h2>
        </div>
        <div class="stats-container-card">
          <div class="stats-layout">
            <div class="stats-side-text left">
              <h4><?php echo htmlspecialchars($stats_left_title); ?></h4>
              <p><?php echo htmlspecialchars($stats_left_text); ?></p>
            </div>
            <div class="stats-grid">
              <div class="stat-card">
                <div class="stat-icon-wrapper">
                  <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                  </svg>
                </div>
                <div class="stat-number-wrapper">
                  <span class="stat-number" data-target="<?php echo htmlspecialchars($stat_1_num); ?>"><?php echo htmlspecialchars($stat_1_num); ?></span><span class="stat-suffix"><?php echo htmlspecialchars($stat_1_sfx); ?></span>
                </div>
                <p class="stat-label"><?php echo htmlspecialchars($stat_1_lbl); ?></p>
                <p class="stat-desc"><?php echo htmlspecialchars($stat_1_desc); ?></p>
              </div>
              <div class="stat-card">
                <div class="stat-icon-wrapper">
                  <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                  </svg>
                </div>
                <div class="stat-number-wrapper">
                  <span class="stat-number" data-target="<?php echo htmlspecialchars($stat_2_num); ?>" data-step="<?php echo htmlspecialchars($stat_2_stp); ?>"><?php echo htmlspecialchars($stat_2_num); ?></span><span class="stat-suffix"><?php echo htmlspecialchars($stat_2_sfx); ?></span>
                </div>
                <p class="stat-label"><?php echo htmlspecialchars($stat_2_lbl); ?></p>
                <p class="stat-desc"><?php echo htmlspecialchars($stat_2_desc); ?></p>
              </div>
              <div class="stat-card">
                <div class="stat-icon-wrapper">
                  <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;">
                    <polyline points="23 4 23 10 17 10" />
                    <polyline points="1 20 1 14 7 14" />
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                  </svg>
                </div>
                <div class="stat-number-wrapper">
                  <span class="stat-number" data-target="<?php echo htmlspecialchars($stat_3_num); ?>"><?php echo htmlspecialchars($stat_3_num); ?></span><span class="stat-suffix"><?php echo htmlspecialchars($stat_3_sfx); ?></span>
                </div>
                <p class="stat-label"><?php echo htmlspecialchars($stat_3_lbl); ?></p>
                <p class="stat-desc"><?php echo htmlspecialchars($stat_3_desc); ?></p>
              </div>
              <div class="stat-card">
                <div class="stat-icon-wrapper">
                  <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 11 2 2 4-4" />
                  </svg>
                </div>
                <div class="stat-number-wrapper">
                  <span class="stat-number" data-target="<?php echo htmlspecialchars($stat_4_num); ?>"><?php echo htmlspecialchars($stat_4_num); ?></span><span class="stat-suffix"><?php echo htmlspecialchars($stat_4_sfx); ?></span>
                </div>
                <p class="stat-label"><?php echo htmlspecialchars($stat_4_lbl); ?></p>
                <p class="stat-desc"><?php echo htmlspecialchars($stat_4_desc); ?></p>
              </div>
            </div>
            <div class="stats-side-text right">
              <h4><?php echo htmlspecialchars($stats_right_title); ?></h4>
              <p><?php echo htmlspecialchars($stats_right_text); ?></p>
            </div>
          </div>
        </div>
      </section>


      <section class="member-reviews" id="reviews-section" aria-label="Member Testimonials">
        <div class="section-heading centered">
          <p class="eyebrow">What Our Members Say</p>
          <h2>Real stories and feedback from members of our forum.</h2>
        </div>
        
        <div class="reviews-ticker-container">
          <div class="reviews-ticker-track" id="reviews-ticker-track">
            <!-- Review cards will be dynamically loaded via JS -->
          </div>
        </div>
        
        <div class="reviews-action">
          <button type="button" class="button primary" id="open-review-modal-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px; margin-right: 8px; vertical-align: middle;">
              <path d="M12 20h9"/>
              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
            </svg>
            Submit Your Review
          </button>
        </div>
      </section>


      <!-- Review Popup Modal -->
      <div class="review-modal-overlay" id="review-modal-overlay" aria-hidden="true" role="dialog">
        <div class="review-modal-content">
          <button class="review-modal-close" id="close-review-modal-btn" aria-label="Close modal">&times;</button>
          <div class="review-modal-header">
            <h2>Submit Your Review</h2>
            <p>Share your experience as a member of the Business Leaders Forum family.</p>
          </div>
          <form id="member-review-form" enctype="multipart/form-data">
            <div class="form-group" style="margin-bottom: 24px;">
              <label>Profile Picture (Optional)</label>
              <div class="photo-preview-container">
                <div class="photo-preview-circle" id="review-photo-preview">
                  <span class="preview-placeholder">👤</span>
                </div>
                <div class="custom-file-upload">
                  <label for="review_member_picture" class="file-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                      <polyline points="17 8 12 3 7 8"/>
                      <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    Choose File
                  </label>
                  <input type="file" id="review_member_picture" name="member_picture" accept="image/*" style="display:none;">
                  <span id="file-upload-name" class="file-name">No file chosen</span>
                </div>
              </div>
              <small class="form-help" style="display: block; margin-top: 6px; color: var(--muted); font-size: 11px;">Supported formats: JPG, PNG, WEBP. Max size: 5MB.</small>
            </div>

            <div class="form-row-grid">
              <div class="form-group">
                <label for="review_member_name">Full Name *</label>
                <input type="text" id="review_member_name" name="member_name" required placeholder="e.g. Amit Sharma">
              </div>
              <div class="form-group">
                <label for="review_group_name">Group Name *</label>
                <input type="text" id="review_group_name" name="group_name" required placeholder="e.g. Triumph, Mammoth">
              </div>
            </div>
            
            <div class="form-row-grid">
              <div class="form-group">
                <label for="review_business_name">Business Name *</label>
                <input type="text" id="review_business_name" name="business_name" required placeholder="e.g. ABC Solutions">
              </div>
              <div class="form-group">
                <label for="review_business_category">Business Category *</label>
                <input type="text" id="review_business_category" name="business_category" required placeholder="e.g. Web Design, Logistics">
              </div>
            </div>

            <div class="form-group">
              <label for="review_message">Your Message *</label>
              <textarea id="review_message" name="review_message" rows="4" required placeholder="Describe your experience with the group..."></textarea>
            </div>

            <div id="review-form-message" class="form-status-message"></div>

            <div class="form-actions" style="margin-top: 28px; text-align: right;">
              <button type="submit" class="button primary" id="submit-review-btn">Submit Review</button>
            </div>
          </form>
        </div>
      </div>
      <!-- Full Story Popup Modal -->
      <div class="review-modal-overlay" id="story-modal-overlay" aria-hidden="true" role="dialog">
        <div class="review-modal-content story-modal-content">
          <button class="review-modal-close" id="close-story-modal-btn" aria-label="Close modal">&times;</button>
          <div class="story-modal-body">
            <span class="story-quotes" aria-hidden="true">“</span>
            <p class="story-full-text" id="story-full-text"></p>
            
            <div class="review-member-profile" style="margin-top: 30px; border-top: 1px solid var(--line); padding-top: 24px;">
              <div id="story-avatar-container"></div>
              <div class="review-member-info">
                <h4 id="story-member-name"></h4>
                <p class="review-member-business" id="story-member-business"></p>
                <p class="review-member-group" id="story-member-group"></p>
              </div>
            </div>
          </div>
        </div>
      </div>



      <section class="membership-cta">
        <div>
          <p class="eyebrow">Visit BLF</p>
          <h2>Ready to Scale Collaboratively?</h2>
          <p>Request an exclusive invitation to analyze membership structures, category exclusivity, and register for our next monthly symposium on the second Saturday of the month.</p>
        </div>
        <a class="button dark" href="pages/contact.php">Contact BLF</a>
      </section>
    </main>

<?php include 'includes/footer.php'; ?>
