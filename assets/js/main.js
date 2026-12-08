/* ============================================================
   Business Leaders Forum (BLF) — Shared Main JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
  const depth = window.depthPrefix || '';
  const page  = window.currentPage || '';

  // 1. Load Common Header & Footer
  loadHeader(depth, page);
  loadFooter(depth, page);

  // 2. Initialise Custom Cursor (Desktop only)
  initCustomCursor();

  // 3. Page specific modules
  if (page === 'home') {
    initHomeModules(depth);
  } else if (page === 'about') {
    initAboutModules(depth);
  } else if (page === 'founders') {
    initFoundersModules(depth);
  } else if (page === 'team') {
    initTeamModules(depth);
  } else if (page === 'networking') {
    initNetworkingModules(depth);
  } else if (page === 'members') {
    initMembersModules(depth);
  } else if (page === 'blogs') {
    initBlogsModules(depth);
  } else if (page === 'blog_post') {
    initBlogPostModules(depth);
  } else if (page === 'contact') {
    initContactForm(depth);
  } else if (page === 'join') {
    initJoinForm(depth);
  } else if (page === 'visitor') {
    initVisitorForm(depth);
  }

  // 4. Initialise Scroll Reveal
  initScrollReveal();
});

// ─────────────────────────────────────────────────────────────
// COMMON TEMPLATE LOADERS
// ─────────────────────────────────────────────────────────────

function loadHeader(depth, page) {
  const container = document.getElementById('header-container');
  if (!container) return;

  const base = depth;
  const pages = depth ? '' : 'pages/';

  const navItems = [
    { slug: 'home', href: base + 'index.html', label: 'Home' },
    { slug: 'about', href: pages + 'about.html', label: 'About' },
    { slug: 'founders', href: pages + 'founders.html', label: 'Our Founders' },
    { slug: 'team', href: pages + 'team.html', label: 'Core Team' },
    { slug: 'networking', href: pages + 'networking.html', label: 'Networking Tips' },
    { slug: 'members', href: pages + 'members.html', label: 'Exclusive Members' }
  ];

  let navHtml = '';
  navItems.forEach(item => {
    const active = page === item.slug ? ' aria-current="page"' : '';
    navHtml += `<a href="${item.href}"${active}>${item.label}</a>`;
  });

  const contactActive = page === 'contact' ? ' aria-current="page"' : '';

  container.innerHTML = `
    <header class="site-header">
      <a class="brand" href="${base}index.html" aria-label="BLF home">
        <img src="${base}assets/images/Logo.jpeg" alt="Business Leaders Forum logo" />
        <span>
          <strong>BLF</strong>
          <small>Business Leaders Forum</small>
        </span>
      </a>
      <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" id="btnNavToggle">
        <span></span><span></span><span></span>
      </button>
      <nav class="site-nav" aria-label="Main navigation" id="siteNav">
        ${navHtml}
        <a class="nav-cta" href="${pages}contact.html"${contactActive}>Contact Us</a>
      </nav>
    </header>
    <!-- Floating Blogs Button -->
    <div class="float-btn-blog-top">
      <a href="${pages}blogs.html" aria-label="BLF Blogs">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        <span>Blogs</span>
      </a>
    </div>
  `;

  // Attach nav toggle event
  const toggleBtn = document.getElementById('btnNavToggle');
  const header = container.querySelector('.site-header');
  if (toggleBtn && header) {
    toggleBtn.addEventListener('click', () => {
      const open = header.classList.toggle('nav-open');
      toggleBtn.setAttribute('aria-expanded', String(open));
    });
  }
}

function loadFooter(depth, page) {
  const container = document.getElementById('footer-container');
  if (!container) return;

  const base = depth;
  const pages = depth ? '' : 'pages/';
  const yr = new Date().getFullYear();

  container.innerHTML = `
    <footer class="site-footer">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="footer-logo" href="${base}index.html" aria-label="BLF home">
            <img src="${base}assets/images/Logo.jpeg" alt="Business Leaders Forum logo" loading="lazy" />
            <span>
              <strong>BLF</strong>
              <small>Business Leaders Forum</small>
            </span>
          </a>
          <p>A non-profit registered business networking organization built on trust, transparency, and the spirit of Givers Gain. Not just a network, but a family.</p>
          <a class="footer-cta" href="${pages}join.html">Request an Invitation</a>
        </div>
        <nav class="footer-column" aria-label="Footer quick links">
          <h2>Quick Links</h2>
          <a href="${pages}about.html">About BLF</a>
          <a href="${pages}founders.html">Our Founders</a>
          <a href="${pages}team.html">Core Team</a>
          <a href="${pages}members.html">Exclusive Members</a>
        </nav>
        <nav class="footer-column" aria-label="Footer resources">
          <h2>Member Resources</h2>
          <a href="${pages}networking.html">Networking Tips</a>
          <a href="${pages}networking.html">Networking Benefits</a>
          <a href="${pages}blogs.html">Blogs</a>
          <a href="${pages}contact.html">Visit a Meeting</a>
        </nav>
        <div class="footer-column footer-contact">
          <h2>Contact</h2>
          <p>Membership, visitor passes, partnerships, and business category enquiries.</p>
          <a href="mailto:hello@blf.in">hello@blf.in</a>
          <span>Business Leaders Forum</span>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; ${yr} Business Leaders Forum. All rights reserved.</span>
        <span>Designed &amp; Developed by <a href="https://codespazio.com" target="_blank" rel="noopener">CodeSpazio Solutions Private Limited</a></span>
        <span>Know. Connect. Grow.</span>
      </div>
    </footer>

    <div class="float-btn-left">
      <a href="${pages}visitor.html" aria-label="Visitor Pass">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 8a2 2 0 0 0 0 4v4h16v-4a2 2 0 0 1 0-4V4H4z"/>
          <path d="M14 4v16"/>
        </svg>
        <span>Visitor Pass</span>
      </a>
    </div>

    <div class="float-btn-right">
      <a href="${pages}join.html" aria-label="Join BLF">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="9" cy="8" r="3.2"/>
          <path d="M3.5 20a5.5 5.5 0 0 1 11 0"/>
          <path d="M18 8v6M21 11h-6"/>
        </svg>
        <span>Join BLF</span>
      </a>
    </div>

    <!-- Custom Cursor elements -->
    <div class="custom-cursor-dot" data-cursor-dot></div>
    <div class="custom-cursor-ring" data-cursor-ring></div>
  `;
}

// ─────────────────────────────────────────────────────────────
// CUSTOM CURSOR
// ─────────────────────────────────────────────────────────────
function initCustomCursor() {
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const dot = document.querySelector('[data-cursor-dot]');
    const ring = document.querySelector('[data-cursor-ring]');
    if (dot && ring) {
      let mx = -100, my = -100;
      let rx = -100, ry = -100;
      let visible = false;

      document.addEventListener('mousemove', (e) => {
        mx = e.clientX;
        my = e.clientY;
        dot.style.left = mx + 'px';
        dot.style.top = my + 'px';
        if (!visible) {
          dot.style.opacity = '1';
          ring.style.opacity = '1';
          visible = true;
        }
      });

      function animateRing() {
        const ease = 0.15;
        rx += (mx - rx) * ease;
        ry += (my - ry) * ease;
        ring.style.left = rx + 'px';
        ring.style.top = ry + 'px';
        requestAnimationFrame(animateRing);
      }
      requestAnimationFrame(animateRing);

      document.addEventListener('mouseleave', () => {
        dot.style.opacity = '0';
        ring.style.opacity = '0';
        visible = false;
      });

      document.addEventListener('mouseenter', () => {
        dot.style.opacity = '1';
        ring.style.opacity = '1';
        visible = true;
      });

      const interactives = 'a, button, select, input, textarea, label, [role="button"]';
      document.addEventListener('mouseover', (e) => {
        if (e.target && e.target.closest && e.target.closest(interactives)) {
          document.body.classList.add('cursor-hovering');
        } else {
          document.body.classList.remove('cursor-hovering');
        }
      });
    }
  }
}

// ─────────────────────────────────────────────────────────────
// SCROLL REVEAL
// ─────────────────────────────────────────────────────────────
function initScrollReveal() {
  const selector = [
    '.stat-strip > div', '.split-section > div', '.section-grid > article', '.media-band',
    '.team-card', '.feature-card', '.blog-card', '.member-list > article',
    '.journey-grid > article', '.trust-strip > div', '.content-preview > article',
    '.category-grid > span', '.leadership-card', '.leadership-preview > div',
    '.quote-band', '.cta-band', '.membership-cta', '.form-section', '.stats-counter-section'
  ].join(',');

  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });

    const vh = window.innerHeight || 800;
    document.querySelectorAll(selector).forEach(el => {
      if (el.getBoundingClientRect().top > vh * 0.82) {
        const siblings = Array.from(el.parentElement ? el.parentElement.children : []);
        el.style.transitionDelay = (Math.min(Math.max(siblings.indexOf(el), 0), 5) * 70) + 'ms';
        el.classList.add('reveal');
        observer.observe(el);
      }
    });
  }
}

// ── Image path helper
function resolveImgUrl(path, depth) {
  if (!path) return '';
  if (path.startsWith('http://') || path.startsWith('https://')) return path;
  
  // Normalize
  let clean = path;
  while (clean.startsWith('../')) {
    clean = clean.substring(3);
  }
  if (clean.startsWith('/')) {
    clean = clean.substring(1);
  }
  return depth + clean;
}

// ─────────────────────────────────────────────────────────────
// 1. HOME MODULES
// ─────────────────────────────────────────────────────────────
async function initHomeModules(depth) {
  // A. Load announcements
  loadMarqueeAnnouncements(depth);

  // B. Load slides
  try {
    const slides = await (await fetch(depth + 'api/?endpoint=slides')).json();
    const track = document.querySelector('.slider-track');
    const dotsContainer = document.querySelector('.slider-dots');
    
    if (slides && slides.length && track) {
      track.innerHTML = '';
      dotsContainer.innerHTML = '';
      
      slides.forEach((s, idx) => {
        const activeClass = idx === 0 ? ' active' : '';
        const img = resolveImgUrl(s.image_url, depth);
        
        let actionButtons = '';
        if (s.button_text_1 && s.button_link_1) {
          // Adjust links
          const link1 = s.button_link_1.includes('pages/') ? s.button_link_1.replace('pages/', depth ? '' : 'pages/').replace('.php', '.html') : s.button_link_1.replace('.php', '.html');
          actionButtons += `<a class="button primary" href="${link1}">${s.button_text_1}</a>`;
        }
        if (s.button_text_2 && s.button_link_2) {
          const link2 = s.button_link_2.includes('pages/') ? s.button_link_2.replace('pages/', depth ? '' : 'pages/').replace('.php', '.html') : s.button_link_2.replace('.php', '.html');
          actionButtons += ` <a class="button light" href="${link2}">${s.button_text_2}</a>`;
        }

        track.innerHTML += `
          <article class="slider-slide${activeClass}" style="background-image: linear-gradient(90deg, rgba(9, 31, 24, 0.9), rgba(9, 31, 24, 0.42), rgba(9, 31, 24, 0.12)), url('${img}');">
            <div class="slide-content">
              <p class="eyebrow">${escapeHtml(s.eyebrow)}</p>
              <h1>${s.title}</h1>
              <p>${escapeHtml(s.description)}</p>
              <div class="hero-actions">${actionButtons}</div>
            </div>
          </article>
        `;
        
        dotsContainer.innerHTML += `<button class="${idx === 0 ? 'active' : ''}" type="button" aria-label="Show slide ${idx + 1}"></button>`;
      });

      initSliderControls();
    }
  } catch (err) {
    console.error('Failed to load slides:', err);
  }

  // C. Load CMS copy fields
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.executive-section .eyebrow').textContent = pc.home_why_blf_kicker || 'The BLF Distinction';
      document.querySelector('.executive-section h2').textContent = pc.home_why_blf_title || '';
      document.querySelector('.executive-section .section-copy p').textContent = pc.home_why_blf_copy || '';
      document.querySelector('.leadership-preview .eyebrow').textContent = pc.home_leadership_kicker || 'Executive Governance';
      document.querySelector('.leadership-preview h2').textContent = pc.home_leadership_title || '';
      document.querySelector('.leadership-preview p').textContent = pc.home_leadership_desc || '';
      document.querySelector('.leadership-card strong').innerHTML = `&ldquo;${pc.home_leadership_quote || ''}&rdquo;`;
      
      // Update counters targets
      updateStatCard(1, pc.home_stat_1_number, pc.home_stat_1_label, pc.home_stat_1_suffix, pc.home_stat_1_description);
      updateStatCard(2, pc.home_stat_2_number, pc.home_stat_2_label, pc.home_stat_2_suffix, pc.home_stat_2_description, pc.home_stat_2_step);
      updateStatCard(3, pc.home_stat_3_number, pc.home_stat_3_label, pc.home_stat_3_suffix, pc.home_stat_3_description);
      updateStatCard(4, pc.home_stat_4_number, pc.home_stat_4_label, pc.home_stat_4_suffix, pc.home_stat_4_description);
      
      if (pc.home_stats_kicker) document.querySelector('.stats-counter-section .eyebrow').textContent = pc.home_stats_kicker;
      if (pc.home_stats_title) document.querySelector('.stats-counter-section h2').textContent = pc.home_stats_title;
      if (pc.home_stats_left_title) document.querySelector('.stats-side-text.left h4').textContent = pc.home_stats_left_title;
      if (pc.home_stats_left_text) document.querySelector('.stats-side-text.left p').textContent = pc.home_stats_left_text;
      if (pc.home_stats_right_title) document.querySelector('.stats-side-text.right h4').textContent = pc.home_stats_right_title;
      if (pc.home_stats_right_text) document.querySelector('.stats-side-text.right p').textContent = pc.home_stats_right_text;

      initStatsObserver();
    }
  } catch (err) {
    console.error('Failed to load home CMS contents:', err);
  }

  // D. Load member reviews marquee
  loadReviewsMarquee(depth);
}

function updateStatCard(num, target, label, suffix, desc, step = 1) {
  const cards = document.querySelectorAll('.stats-grid .stat-card');
  if (cards[num - 1]) {
    const card = cards[num - 1];
    const numEl = card.querySelector('.stat-number');
    numEl.dataset.target = target || '0';
    numEl.textContent = target || '0';
    if (step) numEl.dataset.step = step;
    if (suffix) card.querySelector('.stat-suffix').textContent = suffix;
    if (label) card.querySelector('.stat-label').textContent = label;
    if (desc) card.querySelector('.stat-desc').textContent = desc;
  }
}

async function loadMarqueeAnnouncements(depth) {
  const track = document.getElementById('announcement-track');
  const container = document.getElementById('announcement-bar-container');
  if (!track || !container) return;

  try {
    const data = await (await fetch(depth + 'api/?endpoint=announcements')).json();
    if (data && data.length) {
      const divider = '<span class="ticker-divider">&#10022;</span>';
      const build = (arr) => arr.map(msg => `<span class="announcement-item">${msg}</span>`).join(divider);
      const full = build(data) + divider + build(data) + divider + build(data) + divider;
      track.innerHTML = `<span class="announcement-text">${full}</span>`;
      container.style.display = 'block';
    }
  } catch (err) {
    console.error('Announcements load failed:', err);
  }
}

function initSliderControls() {
  const slides = Array.from(document.querySelectorAll('.slider-slide'));
  const dots = Array.from(document.querySelectorAll('.slider-dots button'));
  const prev = document.querySelector('.slider-arrow.prev');
  const next = document.querySelector('.slider-arrow.next');
  if (!slides.length) return;

  let currentIdx = 0;
  let timer;

  const showSlide = (i) => {
    currentIdx = (i + slides.length) % slides.length;
    slides.forEach((s, j) => s.classList.toggle('active', j === currentIdx));
    dots.forEach((d, j) => d.classList.toggle('active', j === currentIdx));
  };

  const restartAuto = () => {
    clearInterval(timer);
    timer = setInterval(() => { showSlide(currentIdx + 1); }, 5500);
  };

  if (prev) prev.addEventListener('click', () => { showSlide(currentIdx - 1); restartAuto(); });
  if (next) next.addEventListener('click', () => { showSlide(currentIdx + 1); restartAuto(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { showSlide(i); restartAuto(); }));
  restartAuto();
}

async function loadReviewsMarquee(depth) {
  const track = document.getElementById('reviews-ticker-track');
  const reviewForm = document.getElementById('member-review-form');
  if (!track) return;

  let loadedReviews = [];

  const openStoryModal = (review) => {
    const modal = document.getElementById('story-modal-overlay');
    if (!modal) return;
    document.getElementById('story-full-text').textContent = `“${review.review_message}”`;
    document.getElementById('story-member-name').textContent = review.member_name;
    document.getElementById('story-member-business').textContent = `${review.business_name} (${review.business_category})`;
    document.getElementById('story-member-group').innerHTML = review.group_name;
    
    const avatar = document.getElementById('story-avatar-container');
    if (review.picture_path) {
      avatar.innerHTML = `<img src="${resolveImgUrl(review.picture_path, depth)}" alt="${review.member_name}" class="review-avatar" />`;
    } else {
      avatar.innerHTML = `<div class="review-avatar-fallback">${review.initials}</div>`;
    }
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  // Close modals hooks
  const closeStoryBtn = document.getElementById('close-story-modal-btn');
  const storyModal = document.getElementById('story-modal-overlay');
  if (closeStoryBtn && storyModal) {
    closeStoryBtn.addEventListener('click', () => {
      storyModal.classList.remove('active');
      document.body.style.overflow = '';
    });
    storyModal.addEventListener('click', (e) => {
      if (e.target === storyModal) closeStoryBtn.click();
    });
  }

  // Load reviews list
  try {
    const data = await (await fetch(depth + 'api/?endpoint=reviews')).json();
    track.innerHTML = '';
    if (!data || !data.length) return;

    loadedReviews = data;
    
    // Fill slider track
    let displayData = [];
    while (displayData.length < 15 && data.length > 0) {
      displayData = displayData.concat(data);
    }

    let cardsHtml = '';
    displayData.forEach((review, index) => {
      const origIndex = index % data.length;
      let avatar = '';
      if (review.picture_path) {
        avatar = `<img src="${resolveImgUrl(review.picture_path, depth)}" alt="${review.member_name}" class="review-avatar" loading="lazy" />`;
      } else {
        avatar = `<div class="review-avatar-fallback">${review.initials}</div>`;
      }
      
      cardsHtml += `
        <div class="review-card">
          <span class="review-quotes" aria-hidden="true">“</span>
          <div class="review-member-profile">
            ${avatar}
            <div class="review-member-info">
              <h4>${escapeHtml(review.member_name)}</h4>
              <p class="review-member-business">${escapeHtml(review.business_name)} (${escapeHtml(review.business_category)})</p>
              <span class="review-member-group">${escapeHtml(review.group_name)}</span>
            </div>
          </div>
          <div class="review-body-section">
            <p class="review-text">“${escapeHtml(review.review_message)}”</p>
            <button type="button" class="read-story-link" data-index="${origIndex}">Read Full Story &rarr;</button>
          </div>
        </div>
      `;
    });

    track.innerHTML = cardsHtml + cardsHtml; // duplicate for infinite marquee loop
  } catch (err) {
    console.error('Failed to load reviews:', err);
  }

  track.addEventListener('click', (e) => {
    const btn = e.target.closest('.read-story-link');
    if (btn) {
      const idx = parseInt(btn.dataset.index);
      const rev = loadedReviews[idx];
      if (rev) openStoryModal(rev);
    }
  });

  // Review submission overlay hooks
  const openModalBtn = document.getElementById('open-review-modal-btn');
  const closeModalBtn = document.getElementById('close-review-modal-btn');
  const modalOverlay = document.getElementById('review-modal-overlay');
  
  if (openModalBtn && modalOverlay) {
    openModalBtn.addEventListener('click', () => {
      modalOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
  }
  if (closeModalBtn && modalOverlay) {
    closeModalBtn.addEventListener('click', () => {
      modalOverlay.classList.remove('active');
      document.body.style.overflow = '';
      reviewForm.reset();
      document.getElementById('file-upload-name').textContent = 'No file chosen';
      document.getElementById('review-photo-preview').innerHTML = '<span class="preview-placeholder">👤</span>';
      document.getElementById('review-form-message').className = 'form-status-message';
      document.getElementById('review-form-message').innerHTML = '';
    });
    modalOverlay.addEventListener('click', (e) => {
      if (e.target === modalOverlay) closeModalBtn.click();
    });
  }

  // File preview helper
  const fileInput = document.getElementById('review_member_picture');
  if (fileInput) {
    fileInput.addEventListener('change', () => {
      if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        document.getElementById('file-upload-name').textContent = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
          document.getElementById('review-photo-preview').innerHTML = `<img src="${e.target.result}" alt="Preview" class="preview-img" />`;
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Submit review form handler
  if (reviewForm) {
    reviewForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = document.getElementById('submit-review-btn');
      const formMsg = document.getElementById('review-form-message');
      
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';
      formMsg.className = 'form-status-message';
      formMsg.innerHTML = '';

      const formData = new FormData(reviewForm);
      try {
        const response = await fetch(depth + 'api/?endpoint=submit_review', {
          method: 'POST',
          body: formData
        });
        const data = await response.json();
        if (data.status === 'success') {
          formMsg.className = 'form-status-message success';
          formMsg.innerHTML = data.message;
          setTimeout(() => {
            closeModalBtn.click();
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Review';
          }, 2500);
        } else {
          throw new Error(data.message || 'Error occurred');
        }
      } catch (err) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Review';
        formMsg.className = 'form-status-message error';
        formMsg.innerHTML = err.message;
      }
    });
  }
}

function initStatsObserver() {
  const section = document.querySelector('.stats-counter-section');
  if (section && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateStatsCountup();
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    observer.observe(section);
  }
}

function animateStatsCountup() {
  document.querySelectorAll('.stat-number').forEach(el => {
    const target = parseInt(el.dataset.target || '0', 10);
    const stepVal = parseInt(el.dataset.step || '1', 10);
    if (!target) return;
    
    let count = 0;
    el.textContent = '0';
    const duration = 2000;
    const intervalTime = Math.max(Math.floor(duration / (target / stepVal)), 15);
    
    const timer = setInterval(() => {
      count += stepVal;
      if (count >= target) {
        el.textContent = target;
        clearInterval(timer);
      } else {
        el.textContent = count;
      }
    }, intervalTime);
  });
}

// ─────────────────────────────────────────────────────────────
// 2. ABOUT MODULES
// ─────────────────────────────────────────────────────────────
async function initAboutModules(depth) {
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.about-hero .eyebrow').textContent = pc.about_hero_kicker || '';
      document.querySelector('.about-hero h1').textContent = pc.about_hero_title || '';
      document.querySelector('.about-hero p').textContent = pc.about_hero_desc || '';
      
      const sections = document.querySelectorAll('.split-section');
      if (sections[0]) {
        sections[0].querySelector('h2').textContent = pc.about_what_is_blf_title || '';
        sections[0].querySelector('p').textContent = pc.about_what_is_blf_copy || '';
      }
      if (sections[1]) {
        sections[1].querySelector('h2').textContent = pc.about_vision_title || '';
        sections[1].querySelector('p').textContent = pc.about_vision_copy || '';
      }
      if (sections[2]) {
        sections[2].querySelector('h2').textContent = pc.about_mission_title || '';
        sections[2].querySelector('p').textContent = pc.about_mission_copy || '';
      }
      
      const media = document.querySelector('.media-band');
      if (media) {
        media.querySelector('h2').textContent = pc.about_media_title || '';
        media.querySelector('p').textContent = pc.about_media_copy || '';
        media.querySelector('img').src = resolveImgUrl(pc.about_media_img, depth);
      }
    }
  } catch (err) {
    console.error('Failed to load About page CMS content:', err);
  }
}

// ─────────────────────────────────────────────────────────────
// 3. FOUNDERS MODULES
// ─────────────────────────────────────────────────────────────
async function initFoundersModules(depth) {
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.founders-hero .eyebrow').textContent = pc.founders_hero_kicker || '';
      document.querySelector('.founders-hero h1').textContent = pc.founders_hero_title || '';
      document.querySelector('.founders-hero p').textContent = pc.founders_hero_desc || '';
      document.querySelector('.quote-band blockquote').innerHTML = `&ldquo;${pc.founders_vision_quote || ''}&rdquo;`;
      document.querySelector('.quote-band cite').textContent = pc.founders_vision_author || '';
    }
  } catch (err) {
    console.log(err);
  }

  try {
    const founders = await (await fetch(depth + 'api/?endpoint=founders')).json();
    const grid = document.querySelector('.team-grid');
    if (founders && founders.length && grid) {
      grid.innerHTML = '';
      founders.forEach(f => {
        grid.innerHTML += `
          <article class="team-card">
            <img src="${resolveImgUrl(f.image_url, depth)}" alt="${escapeHtml(f.name)}" loading="lazy" />
            <h3>${escapeHtml(f.name)}</h3>
            <p>${escapeHtml(f.role)}</p>
          </article>
        `;
      });
      initScrollReveal();
    }
  } catch (err) {
    console.error('Failed to load founders:', err);
  }
}

// ─────────────────────────────────────────────────────────────
// 4. TEAM MODULES
// ─────────────────────────────────────────────────────────────
async function initTeamModules(depth) {
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.team-hero .eyebrow').textContent = pc.team_hero_kicker || '';
      document.querySelector('.team-hero h1').textContent = pc.team_hero_title || '';
      document.querySelector('.team-hero p').textContent = pc.team_hero_desc || '';
      document.querySelector('.team-section h2').nextElementSibling.textContent = pc.team_leadership_subtitle || '';
    }
  } catch (err) {
    console.log(err);
  }

  try {
    const team = await (await fetch(depth + 'api/?endpoint=team')).json();
    const coreGrid = document.getElementById('core-team-grid');
    const leadGrid = document.getElementById('leadership-team-grid');
    
    if (team && team.length) {
      if (coreGrid) coreGrid.innerHTML = '';
      if (leadGrid) leadGrid.innerHTML = '';

      team.forEach(t => {
        const cardHtml = `
          <article class="team-card">
            <img src="${resolveImgUrl(t.image_url, depth)}" alt="${escapeHtml(t.name)}" loading="lazy" />
            <h3>${escapeHtml(t.name)}</h3>
            <p>${escapeHtml(t.role)}</p>
          </article>
        `;

        if (t.team_type === 'leadership' && leadGrid) {
          leadGrid.innerHTML += cardHtml;
        } else if (coreGrid) {
          coreGrid.innerHTML += cardHtml;
        }
      });
      initScrollReveal();
    }
  } catch (err) {
    console.error('Failed to load team:', err);
  }
}

// ─────────────────────────────────────────────────────────────
// 5. NETWORKING MODULES
// ─────────────────────────────────────────────────────────────
async function initNetworkingModules(depth) {
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.networking-hero .eyebrow').textContent = pc.networking_hero_kicker || '';
      document.querySelector('.networking-hero h1').textContent = pc.networking_hero_title || '';
      document.querySelector('.networking-hero p').textContent = pc.networking_hero_desc || '';
      
      const media = document.querySelector('.media-band');
      if (media) {
        media.querySelector('h2').textContent = pc.networking_media_title || '';
        media.querySelector('p').textContent = pc.networking_media_copy || '';
        media.querySelector('img').src = resolveImgUrl(pc.networking_media_img, depth);
      }
      
      const cards = document.querySelectorAll('.feature-card');
      if (cards[0]) {
        cards[0].querySelector('h3').textContent = pc.networking_benefits_title || '';
        cards[0].querySelector('p').textContent = pc.networking_benefits_copy || '';
      }
      if (cards[1]) {
        cards[1].querySelector('h3').textContent = pc.networking_givers_title || '';
        cards[1].querySelector('p').textContent = pc.networking_givers_copy || '';
      }
    }
  } catch (err) {
    console.log(err);
  }

  // Load tips
  try {
    const tips = await (await fetch(depth + 'api/?endpoint=networking_tips')).json();
    const grid = document.querySelector('.journey-grid');
    if (tips && tips.length && grid) {
      grid.innerHTML = '';
      tips.forEach(t => {
        grid.innerHTML += `
          <article>
            <span>${escapeHtml(t.tip_number)}</span>
            <h3>${escapeHtml(t.title)}</h3>
            <p>${escapeHtml(t.description)}</p>
          </article>
        `;
      });
      initScrollReveal();
    }
  } catch (err) {
    console.error('Failed to load networking tips:', err);
  }
}

// ─────────────────────────────────────────────────────────────
// 6. MEMBERS REGISTER MODULES
// ─────────────────────────────────────────────────────────────
async function initMembersModules(depth) {
  let criteria = [], info = [], checklist = [], membersList = [];

  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.members-hero .eyebrow').textContent = pc.members_hero_kicker || '';
      document.querySelector('.members-hero h1').textContent = pc.members_hero_title || '';
      document.querySelector('.members-hero p').textContent = pc.members_hero_desc || '';
    }
  } catch (err) {
    console.log(err);
  }

  try {
    const res = await (await fetch(depth + 'api/?endpoint=exclusive_members')).json();
    criteria = res.criteria;
    info = res.info;
    checklist = res.checklist;
    membersList = res.list;

    // A. Render criteria
    const critGrid = document.querySelector('.section-grid');
    if (critGrid && criteria.length) {
      critGrid.innerHTML = '';
      criteria.forEach(c => {
        critGrid.innerHTML += `
          <article>
            <div class="feature-icon">${c.icon_svg}</div>
            <h3>${escapeHtml(c.title)}</h3>
            <p>${escapeHtml(c.description)}</p>
          </article>
        `;
      });
    }

    // B. Render info cards & checklist
    const cardsGrid = document.getElementById('info-cards-grid');
    if (cardsGrid && info.length) {
      cardsGrid.innerHTML = '';
      info.forEach(card => {
        cardsGrid.innerHTML += `
          <div class="feature-card">
            <div class="feature-icon">${card.icon_svg}</div>
            <h3>${escapeHtml(card.title)}</h3>
            <p>${escapeHtml(card.description)}</p>
          </div>
        `;
      });
    }

    const chkGrid = document.getElementById('checklist-grid');
    if (chkGrid && checklist.length) {
      chkGrid.innerHTML = '';
      checklist.forEach(item => {
        chkGrid.innerHTML += `
          <div class="checklist-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
            <span>${escapeHtml(item.text)}</span>
          </div>
        `;
      });
    }

    // C. Render members directory
    renderMembersDirectory(membersList, depth);

  } catch (err) {
    console.error('Failed to load exclusive members content:', err);
  }
}

function renderMembersDirectory(members, depth) {
  const container = document.getElementById('members-directory-container');
  const searchInput = document.getElementById('memberSearch');
  if (!container) return;

  const render = (arr) => {
    container.innerHTML = '';
    if (arr.length === 0) {
      container.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:32px;color:var(--muted)">No registered members found matching the filters.</div>`;
      return;
    }
    arr.forEach(m => {
      let avatar = '';
      if (m.picture_path) {
        avatar = `<img src="${resolveImgUrl(m.picture_path, depth)}" alt="${m.member_name}" class="member-avatar" />`;
      } else {
        const initials = m.member_name.split(' ').map(p => p.charAt(0).toUpperCase()).join('').substring(0, 2);
        avatar = `<div class="member-avatar-fallback">${initials}</div>`;
      }
      container.innerHTML += `
        <article class="member-card">
          <div class="member-profile-header">
            ${avatar}
            <div>
              <h3>${escapeHtml(m.member_name)}</h3>
              <p class="member-category-badge">${escapeHtml(m.business_category)}</p>
            </div>
          </div>
          <div class="member-body">
            <h4>${escapeHtml(m.business_name)}</h4>
            <p>“${escapeHtml(m.message)}”</p>
          </div>
        </article>
      `;
    });
  };

  render(members);

  // Hook search filter
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase();
      const filtered = members.filter(m => 
        m.member_name.toLowerCase().includes(q) || 
        m.business_name.toLowerCase().includes(q) || 
        m.business_category.toLowerCase().includes(q) ||
        m.message.toLowerCase().includes(q)
      );
      render(filtered);
    });
  }
}

// ─────────────────────────────────────────────────────────────
// 7. BLOGS REGISTER MODULES
// ─────────────────────────────────────────────────────────────
async function initBlogsModules(depth) {
  try {
    const pc = await (await fetch(depth + 'api/?endpoint=page_contents')).json();
    if (pc) {
      document.querySelector('.blogs-hero .eyebrow').textContent = pc.blogs_hero_kicker || '';
      document.querySelector('.blogs-hero h1').textContent = pc.blogs_hero_title || '';
      document.querySelector('.blogs-hero p').textContent = pc.blogs_hero_desc || '';
      
      const brief = document.querySelector('.split-section.brief');
      if (brief) {
        brief.querySelector('.eyebrow').textContent = pc.blogs_message_title || '';
        brief.querySelector('blockquote').innerHTML = `&ldquo;${pc.blogs_message_quote || ''}&rdquo;`;
        brief.querySelector('p').textContent = pc.blogs_message_copy || '';
      }
    }
  } catch (err) {
    console.log(err);
  }

  // Load articles
  try {
    const blogs = await (await fetch(depth + 'api/?endpoint=blogs')).json();
    const grid = document.querySelector('.section-grid');
    if (blogs && blogs.length && grid) {
      grid.innerHTML = '';
      blogs.forEach(b => {
        const pDate = new Date(b.published_date).toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
        grid.innerHTML += `
          <article class="blog-card">
            <div class="blog-img-wrapper">
              <img src="${resolveImgUrl(b.image_url, depth)}" alt="${escapeHtml(b.title)}" loading="lazy" />
              <span class="blog-cat">${escapeHtml(b.category)}</span>
            </div>
            <div class="blog-body">
              <span class="blog-date">📅 ${pDate}</span>
              <h3>${escapeHtml(b.title)}</h3>
              <p>${escapeHtml(b.excerpt)}</p>
              <a class="text-link" href="blog_post.html?id=${b.id}">Read Article &rarr;</a>
            </div>
          </article>
        `;
      });
      initScrollReveal();
    }
  } catch (err) {
    console.error('Failed to load blogs:', err);
  }
}

async function initBlogPostModules(depth) {
  const urlParams = new URLSearchParams(window.location.search);
  const blogId = parseInt(urlParams.get('id') || 0);

  if (!blogId) {
    window.location.href = 'blogs.html';
    return;
  }

  try {
    const b = await (await fetch(`${depth}api/?endpoint=blogs&id=${blogId}`)).json();
    if (b.error) {
      window.location.href = 'blogs.html';
      return;
    }

    const pDate = new Date(b.published_date).toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
    document.title = `${b.title} — Business Leaders Forum`;

    // Fill Article DOM elements
    document.getElementById('post-category').textContent = b.category;
    document.getElementById('post-title').textContent = b.title;
    document.getElementById('post-date').textContent = `Published on ${pDate}`;
    document.getElementById('post-banner').src = resolveImgUrl(b.image_url, depth);
    document.getElementById('post-banner').alt = b.title;
    
    // Inject contents
    const pContent = b.content.replace(/\r\n|\n/g, '<br>');
    document.getElementById('post-body').innerHTML = `<p>${pContent}</p>`;

    // Render nav links
    const prevLink = document.getElementById('prev-post');
    if (b.prev) {
      prevLink.href = `blog_post.html?id=${b.prev.id}`;
      prevLink.querySelector('.nav-label').textContent = b.prev.title;
      prevLink.style.display = 'block';
    } else {
      prevLink.style.display = 'none';
    }

    const nextLink = document.getElementById('next-post');
    if (b.next) {
      nextLink.href = `blog_post.html?id=${b.next.id}`;
      nextLink.querySelector('.nav-label').textContent = b.next.title;
      nextLink.style.display = 'block';
    } else {
      nextLink.style.display = 'none';
    }

  } catch (err) {
    console.error('Failed to load blog post details:', err);
    window.location.href = 'blogs.html';
  }
}

// ─────────────────────────────────────────────────────────────
// 8. CONTACT FORM HANDLER
// ─────────────────────────────────────────────────────────────
function initContactForm(depth) {
  const form = document.getElementById('contactForm');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Sending...';

    const payload = {
      name: form.name.value,
      category: form.category.value,
      contact: form.contact.value,
      message: form.message.value
    };

    try {
      const response = await fetch(depth + 'api/?endpoint=submit_contact', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const res = await response.json();
      if (res.success) {
        window.location.href = 'contact.html?status=success';
      } else {
        throw new Error(res.error || 'Submission failed');
      }
    } catch (err) {
      window.location.href = 'contact.html?status=error';
    }
  });

  // Handle local success alerts
  const urlParams = new URLSearchParams(window.location.search);
  const status = urlParams.get('status');
  const alertBox = document.getElementById('formAlert');
  if (alertBox && status) {
    alertBox.style.display = 'block';
    if (status === 'success') {
      alertBox.className = 'alert success';
      alertBox.textContent = '✅ Thank you! Your enquiry has been sent successfully. We will get back to you shortly.';
    } else {
      alertBox.className = 'alert error';
      alertBox.textContent = '❌ An error occurred while processing your request. Please try again.';
    }
  }
}

// ─────────────────────────────────────────────────────────────
// 9. JOIN FORM HANDLER
// ─────────────────────────────────────────────────────────────
function initJoinForm(depth) {
  const form = document.getElementById('joinForm');
  const otherStatus = document.getElementById('other_network_status');
  const otherDetails = document.getElementById('other_network_details_container');
  
  if (otherStatus && otherDetails) {
    otherStatus.addEventListener('change', () => {
      otherDetails.style.display = otherStatus.value === 'Yes' ? 'block' : 'none';
      otherDetails.querySelector('input').required = otherStatus.value === 'Yes';
    });
  }

  const fileInput = document.getElementById('photo');
  if (fileInput) {
    fileInput.addEventListener('change', () => {
      const lbl = document.getElementById('photo-lbl');
      if (fileInput.files.length) {
        lbl.textContent = '✅ ' + fileInput.files[0].name;
      } else {
        lbl.textContent = 'Choose Photo';
      }
    });
  }

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      btn.disabled = true;
      btn.textContent = 'Submitting Application...';

      const formData = new FormData(form);
      try {
        const response = await fetch(depth + 'api/?endpoint=submit_join', {
          method: 'POST',
          body: formData
        });
        const res = await response.json();
        if (res.success) {
          window.location.href = 'join.html?status=success';
        } else {
          throw new Error(res.error || 'Failed to submit invitation');
        }
      } catch (err) {
        window.location.href = 'join.html?status=error';
      }
    });
  }

  // Handle local success alerts
  const urlParams = new URLSearchParams(window.location.search);
  const status = urlParams.get('status');
  const alertBox = document.getElementById('formAlert');
  if (alertBox && status) {
    alertBox.style.display = 'block';
    if (status === 'success') {
      alertBox.className = 'alert success';
      alertBox.textContent = '✅ Application submitted successfully! The review committee will review your business category and invite you to our next assembly.';
    } else {
      alertBox.className = 'alert error';
      alertBox.textContent = '❌ Submission failed. Please ensure all mandatory fields are completed.';
    }
  }
}

// ─────────────────────────────────────────────────────────────
// 10. VISITOR FORM HANDLER
// ─────────────────────────────────────────────────────────────
function initVisitorForm(depth) {
  const form = document.getElementById('visitorForm');
  const otherStatus = document.getElementById('other_network_status');
  const otherDetails = document.getElementById('other_network_details_container');
  
  if (otherStatus && otherDetails) {
    otherStatus.addEventListener('change', () => {
      otherDetails.style.display = otherStatus.value === 'Yes' ? 'block' : 'none';
      otherDetails.querySelector('input').required = otherStatus.value === 'Yes';
    });
  }

  // File labels preview hook
  const files = ['photo', 'payment'];
  files.forEach(f => {
    const input = document.getElementById(f);
    const label = document.getElementById(`${f}-lbl`);
    if (input && label) {
      input.addEventListener('change', () => {
        if (input.files.length) {
          label.textContent = '✅ ' + input.files[0].name;
        } else {
          label.textContent = f === 'photo' ? 'Professional Headshot' : 'Upload Receipt Screenshot';
        }
      });
    }
  });

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      btn.disabled = true;
      btn.textContent = 'Submitting Pass Registration...';

      const formData = new FormData(form);
      try {
        const response = await fetch(depth + 'api/?endpoint=submit_visitor', {
          method: 'POST',
          body: formData
        });
        const res = await response.json();
        if (res.success) {
          window.location.href = 'visitor.html?status=success';
        } else {
          throw new Error(res.error || 'Failed');
        }
      } catch (err) {
        window.location.href = 'visitor.html?status=error';
      }
    });
  }

  // Handle local success alerts
  const urlParams = new URLSearchParams(window.location.search);
  const status = urlParams.get('status');
  const alertBox = document.getElementById('formAlert');
  if (alertBox && status) {
    alertBox.style.display = 'block';
    if (status === 'success') {
      alertBox.className = 'alert success';
      alertBox.textContent = '✅ Registration request submitted! A core officer will verify your category and email your Visitor Pass shortly.';
    } else {
      alertBox.className = 'alert error';
      alertBox.textContent = '❌ Submission failed. Please ensure all mandatory fields are completed.';
    }
  }
}

// ─────────────────────────────────────────────────────────────
// HELPERS
// ─────────────────────────────────────────────────────────────
function escapeHtml(text) {
  if (!text) return '';
  const map = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  };
  return String(text).replace(/[&<>"']/g, m => map[m]);
}
