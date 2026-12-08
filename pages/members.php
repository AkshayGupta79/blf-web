<?php
require_once '../php/db.php';

$page_title   = 'Exclusive Members | BLF';
$page_desc    = 'BLF membership requirements, financial structure, and contribution policy for serious, growth-minded business leaders.';
$current_page = 'members';
$base_path    = '../';
$pages_path   = '';
$extra_js     = <<<'JS'
/* Exclusive Members Directory Marquee & Details Modal */
var dirTrack = document.getElementById('members-directory-track');
var loadedMembers = [];
var activeCategory = 'All';
var searchQuery = '';

var memberModal = document.getElementById('member-story-modal-overlay');
var mText = document.getElementById('member-story-full-text');
var mName = document.getElementById('member-story-name');
var mBusiness = document.getElementById('member-story-business');
var mAvatar = document.getElementById('member-story-avatar-container');
var closeMemberBtn = document.getElementById('close-member-story-modal-btn');

function openMemberModal(member) {
  if (!memberModal) return;
  mText.textContent = '“' + member.message + '”';
  mName.textContent = member.member_name;
  mBusiness.textContent = member.business_name + ' (' + member.business_category + ')';
  
  if (member.picture_path) {
    mAvatar.innerHTML = '<img src="../' + member.picture_path + '" alt="' + member.member_name + '" class="review-avatar" />';
  } else {
    mAvatar.innerHTML = '<div class="review-avatar-fallback">' + member.initials + '</div>';
  }
  
  memberModal.classList.add('active');
  memberModal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function renderMarquee(membersToRender) {
  if (!dirTrack) return;
  dirTrack.innerHTML = '';
  
  if (membersToRender.length === 0) {
    dirTrack.innerHTML = '<div style="text-align:center; padding:40px; color:var(--muted); font-size:15px; width:100%;">No matching members found.</div>';
    dirTrack.classList.add('filtering');
    return;
  }

  // If we are filtering or searching, pause the scrolling marquee and show a static layout
  var isFiltering = (activeCategory !== 'All' || searchQuery !== '');
  if (isFiltering) {
    dirTrack.classList.add('filtering');
  } else {
    dirTrack.classList.remove('filtering');
  }

  // If filtering, we just show the cards statically. If NOT filtering (regular marquee), we duplicate the list to make the loop look infinite.
  var displayData = [];
  if (isFiltering) {
    displayData = membersToRender;
  } else {
    displayData = membersToRender;
    while (displayData.length < 15 && membersToRender.length > 0) {
      displayData = displayData.concat(membersToRender);
    }
  }

  var cardsHtml = '';
  displayData.forEach(function(member) {
    var origIndex = loadedMembers.indexOf(member);
    var avatarHtml = '';
    if (member.picture_path) {
      avatarHtml = '<img src="../' + member.picture_path + '" alt="' + member.member_name + '" class="review-avatar" loading="lazy" />';
    } else {
      avatarHtml = '<div class="review-avatar-fallback">' + member.initials + '</div>';
    }
    
    cardsHtml += '<div class="review-card">' +
                   '<span class="review-quotes" aria-hidden="true">“</span>' +
                   '<div class="review-member-profile">' +
                     avatarHtml +
                     '<div class="review-member-info">' +
                       '<h4>' + member.member_name + '</h4>' +
                       '<p class="review-member-business">' + member.business_name + ' (' + member.business_category + ')</p>' +
                     '</div>' +
                   '</div>' +
                   '<div class="review-body-section">' +
                     '<p class="review-text">“' + member.message + '”</p>' +
                     '<button type="button" class="read-story-link" data-index="' + origIndex + '">Read Full Story &rarr;</button>' +
                   '</div>' +
                 '</div>';
  });

  if (isFiltering) {
    dirTrack.innerHTML = cardsHtml;
  } else {
    dirTrack.innerHTML = cardsHtml + cardsHtml;
  }
}

function setupFilters(data) {
  var catList = document.getElementById('directory-categories-list');
  if (!catList) return;
  catList.innerHTML = '';

  // Get unique categories
  var categories = ['All'];
  data.forEach(function(m) {
    var cat = m.business_category;
    var simpleCat = cat.split('&')[0].split(' ')[0].trim(); // Take first word
    simpleCat = simpleCat.charAt(0).toUpperCase() + simpleCat.slice(1).toLowerCase();
    
    if (simpleCat.includes('Steel')) simpleCat = 'Steel';
    if (simpleCat.includes('Legal') || simpleCat.includes('Law')) simpleCat = 'Legal';
    if (simpleCat.includes('Logistics') || simpleCat.includes('Supply')) simpleCat = 'Logistics';
    if (simpleCat.includes('Architect') || simpleCat.includes('Interior') || simpleCat.includes('Design')) simpleCat = 'Architecture';
    if (simpleCat.includes('Wealth') || simpleCat.includes('Capital') || simpleCat.includes('Advisor')) simpleCat = 'Finance';
    if (simpleCat.includes('Construction') || simpleCat.includes('Real')) simpleCat = 'Construction';

    if (categories.indexOf(simpleCat) === -1) {
      categories.push(simpleCat);
    }
  });

  var btnsHtml = '';
  categories.forEach(function(cat) {
    var isActive = (cat === activeCategory) ? ' active' : '';
    btnsHtml += '<button type="button" class="directory-category-btn' + isActive + '" data-category="' + cat + '">' + cat + '</button>';
  });
  catList.innerHTML = btnsHtml;

  catList.addEventListener('click', function(e) {
    var btn = e.target.closest('.directory-category-btn');
    if (btn) {
      document.querySelectorAll('.directory-category-btn').forEach(function(b) { b.classList.remove('active'); });
      btn.classList.add('active');
      activeCategory = btn.getAttribute('data-category');
      filterDirectory();
    }
  });
}

function filterDirectory() {
  var query = searchQuery.toLowerCase().trim();
  
  var filtered = loadedMembers.filter(function(member) {
    var matchesSearch = true;
    if (query !== '') {
      matchesSearch = member.member_name.toLowerCase().includes(query) ||
                      member.business_name.toLowerCase().includes(query) ||
                      member.business_category.toLowerCase().includes(query) ||
                      member.message.toLowerCase().includes(query);
    }

    var matchesCategory = true;
    if (activeCategory !== 'All') {
      var cat = member.business_category.toLowerCase();
      var filterVal = activeCategory.toLowerCase();
      matchesCategory = cat.includes(filterVal) ||
                        (filterVal === 'legal' && cat.includes('law')) ||
                        (filterVal === 'finance' && (cat.includes('wealth') || cat.includes('capital') || cat.includes('advisor')));
    }

    return matchesSearch && matchesCategory;
  });

  renderMarquee(filtered);
}

function loadDirectory() {
  if (!dirTrack) return;
  fetch('../php/get_exclusive_members.php')
    .then(function(res) { return res.json(); })
    .then(function(data) {
      loadedMembers = data;
      setupFilters(data);
      renderMarquee(data);
    })
    .catch(function(err) {
      console.error('Error loading members directory:', err);
    });
}

if (dirTrack) {
  dirTrack.addEventListener('click', function(e) {
    var btn = e.target.closest('.read-story-link');
    if (btn) {
      var index = parseInt(btn.getAttribute('data-index'), 10);
      var member = loadedMembers[index];
      if (member) {
        openMemberModal(member);
      }
    }
  });
}

if (closeMemberBtn && memberModal) {
  closeMemberBtn.addEventListener('click', function() {
    memberModal.classList.remove('active');
    memberModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  });
}

if (memberModal) {
  memberModal.addEventListener('click', function(e) {
    if (e.target === memberModal) {
      closeMemberBtn.click();
    }
  });
}

// Add Search Input listener
var searchInput = document.getElementById('directory-search-input');
if (searchInput) {
  searchInput.addEventListener('input', function(e) {
    searchQuery = e.target.value;
    filterDirectory();
  });
}

loadDirectory();
JS;


// ── Fetch data from database ─────────────────────────────────
$criteria = [];
$info_cards = [];
$checklist = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM exclusive_members_criteria ORDER BY sort_order ASC");
        $stmt->execute();
        $criteria = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("exclusive_members_criteria query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT * FROM exclusive_members_info ORDER BY sort_order ASC");
        $stmt->execute();
        $info_cards = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("exclusive_members_info query failed: " . $e->getMessage()); }

    try {
        $stmt = $pdo->prepare("SELECT * FROM exclusive_members_checklist ORDER BY sort_order ASC");
        $stmt->execute();
        $checklist = $stmt->fetchAll();
    } catch (PDOException $e) { error_log("exclusive_members_checklist query failed: " . $e->getMessage()); }
}

// ── Static fallbacks ─────────────────────────────────────────
if (empty($criteria)) {
    $criteria = [
        [
            'title' => 'Minimum Age',
            'description' => '25 years of age.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>',
        ],
        [
            'title' => 'Business Experience',
            'description' => 'Minimum 5 years in business (3+ years personal experience for a family business, with review committee approval).',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
        ],
        [
            'title' => 'Category Limit',
            'description' => 'Maximum 2 members per category to maintain healthy competition.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="9" r="3"/><circle cx="16" cy="9" r="3"/><path d="M2 20a6 6 0 0 1 12 0M10 20a6 6 0 0 1 12 0"/></svg>',
        ],
        [
            'title' => 'Professional Reputation',
            'description' => 'Integrity, ethics, and a positive business track record.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.6 5.3 5.9.9-4.3 4.2 1 5.9L12 16.8 6.8 19.3l1-5.9L3.5 9.2l5.9-.9z"/></svg>',
        ],
        [
            'title' => 'Attendance Rule',
            'description' => 'Compulsory participation in monthly meetings, held the 2nd Saturday of every month.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18M9 15l2 2 4-4"/></svg>',
        ],
        [
            'title' => 'Review-Based Entry',
            'description' => 'New members added only after introduction and review committee approval.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/></svg>',
        ],
    ];
}

if (empty($info_cards)) {
    $info_cards = [
        [
            'title' => 'Financial Structure',
            'description' => 'Membership fee is &#8377;17,100 per year &mdash; &#8377;5,100 registration plus &#8377;12,000 annual meeting contribution (&#8377;1,000 per month). All finances are audited, transparent, and reinvested for member benefits.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 5h8M8 9h8M8 5c5 0 7 1.5 7 4s-3 3.5-7 3.5l6 4.5"/></svg>',
        ],
        [
            'title' => 'Contribution Policy',
            'description' => '10% of profit earned through BLF referrals goes back to the organization to fund member development and activities &mdash; never personal funds for any director or core team member.',
            'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16l3-4 3 2 4-6"/></svg>',
        ],
    ];
}

if (empty($checklist)) {
    $checklist = [
        ['text' => '&#8377;17,100 per year'],
        ['text' => '&#8377;5,100 registration'],
        ['text' => '&#8377;12,000 annual meeting contribution'],
        ['text' => '10% referral-profit contribution'],
    ];
}

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero">
        <p class="eyebrow">Exclusive Members</p>
        <h1>Membership Engineered for Progressive, Enterprise-Scale Leaders.</h1>
        <p>We maintain a strict maximum of two representatives per business category to prevent saturation, foster focus, and uphold absolute credibility.</p>
      </section>

      <section class="member-list">
        <?php foreach ($criteria as $item): ?>
        <article>
          <span class="card-icon" aria-hidden="true">
            <?php echo $item['icon_svg']; ?>
          </span>
          <strong><?php echo htmlspecialchars($item['title']); ?></strong><span><?php echo $item['description']; ?></span>
        </article>
        <?php endforeach; ?>
      </section>

      <section class="section-grid">
        <?php foreach ($info_cards as $card): ?>
        <article>
          <span class="card-icon" aria-hidden="true">
            <?php echo $card['icon_svg']; ?>
          </span>
          <h2><?php echo htmlspecialchars($card['title']); ?></h2>
          <p><?php echo $card['description']; ?></p>
        </article>
        <?php endforeach; ?>
      </section>

      <section class="check-list wide">
        <?php foreach ($checklist as $item): ?>
        <span><?php echo $item['text']; ?></span>
        <?php endforeach; ?>
      </section>

      <section class="exclusive-directory-section" id="directory-section" aria-label="Members Directory" style="padding-top: var(--section-y); padding-bottom: var(--section-y); overflow: hidden;">
        <div class="section-heading centered">
          <p class="eyebrow">Members Directory</p>
          <h2>Connect with serious, growth-minded business leaders in our forum.</h2>
        </div>

        <!-- Search & Category Filters -->
        <div class="directory-filters-container">
          <div class="directory-search-wrapper">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width: 20px; height: 20px; display: block;">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" id="directory-search-input" class="directory-search-input" placeholder="Search by name, business, or category...">
          </div>
          <div class="directory-categories-list" id="directory-categories-list">
            <!-- Category filter buttons dynamically loaded via JS -->
          </div>
        </div>
        
        <div class="reviews-ticker-container">
          <div class="reviews-ticker-track" id="members-directory-track">
            <!-- Members cards will be dynamically loaded via JS -->
          </div>
        </div>
      </section>

      <!-- Member Details Popup Modal -->
      <div class="review-modal-overlay" id="member-story-modal-overlay" aria-hidden="true" role="dialog">
        <div class="review-modal-content story-modal-content">
          <button class="review-modal-close" id="close-member-story-modal-btn" aria-label="Close modal">&times;</button>
          <div class="story-modal-body">
            <span class="story-quotes" aria-hidden="true">“</span>
            <p class="story-full-text" id="member-story-full-text"></p>
            
            <div class="review-member-profile" style="margin-top: 30px; border-top: 1px solid var(--line); padding-top: 24px;">
              <div id="member-story-avatar-container"></div>
              <div class="review-member-info">
                <h4 id="member-story-name"></h4>
                <p class="review-member-business" id="member-story-business"></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Become a Member</p>
          <h2>Ready to Initiate Your Request for Membership?</h2>
          <p>Request an invitation &mdash; prospective candidates are admitted following formal introduction and review committee approval.</p>
        </div>
        <a class="button dark" href="join.php">Request an Invitation</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
