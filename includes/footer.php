<?php
/*
 * includes/footer.php — BLF shared footer
 *
 * Variables expected (already set by the including page):
 *   $base_path   string — '' for root, '../' for pages/
 *   $pages_path  string — 'pages/' for root, '' for pages/
 *   $extra_js    string — optional page-specific JavaScript (injected into <script> block)
 *
 * This file outputs:
 *   <footer>…</footer>  FAB widget  <script> common JS + $extra_js </script>  </body></html>
 */
$extra_js = isset($extra_js) ? $extra_js : '';
?>
    <footer class="site-footer">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="footer-logo" href="<?php echo $base_path; ?>index.php" aria-label="BLF home">
            <img src="<?php echo $base_path; ?>assets/images/Logo.jpeg" alt="Business Leaders Forum logo" loading="lazy" />
            <span>
              <strong>BLF</strong>
              <small>Business Leaders Forum</small>
            </span>
          </a>
          <p>A non-profit registered business networking organization built on trust, transparency,
             and the spirit of Givers Gain. Not just a network, but a family.</p>
          <a class="footer-cta" href="<?php echo $pages_path; ?>join.php">Request an Invitation</a>
        </div>
        <nav class="footer-column" aria-label="Footer quick links">
          <h2>Quick Links</h2>
          <a href="<?php echo $pages_path; ?>about.php">About BLF</a>
          <a href="<?php echo $pages_path; ?>founders.php">Our Founders</a>
          <a href="<?php echo $pages_path; ?>team.php">Core Team</a>
          <a href="<?php echo $pages_path; ?>members.php">Exclusive Members</a>
        </nav>
        <nav class="footer-column" aria-label="Footer resources">
          <h2>Member Resources</h2>
          <a href="<?php echo $pages_path; ?>networking.php">Networking Tips</a>
          <a href="<?php echo $pages_path; ?>networking.php">Networking Benefits</a>
          <a href="<?php echo $pages_path; ?>blogs.php">Blogs</a>
          <a href="<?php echo $pages_path; ?>contact.php">Visit a Meeting</a>
        </nav>
        <div class="footer-column footer-contact">
          <h2>Contact</h2>
          <p>Membership, visitor passes, partnerships, and business category enquiries.</p>
          <a href="mailto:hello@blf.in">hello@blf.in</a>
          <span>Business Leaders Forum</span>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> Business Leaders Forum. All rights reserved.</span>
        <span>Designed &amp; Developed by <a href="https://codespazio.com" target="_blank" rel="noopener">CodeSpazio Solutions Private Limited</a></span>
        <span>Know. Connect. Grow.</span>
      </div>
    </footer>

    <div class="float-btn-left">
      <a href="<?php echo $pages_path; ?>visitor.php" aria-label="Visitor Pass">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 8a2 2 0 0 0 0 4v4h16v-4a2 2 0 0 1 0-4V4H4z"/>
          <path d="M14 4v16"/>
        </svg>
        <span>Visitor Pass</span>
      </a>
    </div>

    <div class="float-btn-right">
      <a href="<?php echo $pages_path; ?>join.php" aria-label="Join BLF">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    <script>
    /* ── Navigation Toggle ─────────────────────────────────────── */
    var _h = document.querySelector('.site-header');
    var _t = document.querySelector('.nav-toggle');
    if (_h && _t) {
      _t.addEventListener('click', function () {
        var o = _h.classList.toggle('nav-open');
        _t.setAttribute('aria-expanded', String(o));
      });
    }

    /* ── Scroll-Reveal Animation ───────────────────────────────── */
    var _r = [
      '.stat-strip > div', '.split-section > div', '.section-grid > article', '.media-band',
      '.team-card', '.feature-card', '.blog-card', '.member-list > article',
      '.journey-grid > article', '.trust-strip > div', '.content-preview > article',
      '.category-grid > span', '.leadership-card', '.leadership-preview > div',
      '.quote-band', '.cta-band', '.membership-cta', '.form-section'
    ].join(',');

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
        'IntersectionObserver' in window) {
      var _io = new IntersectionObserver(function (en, ob) {
        en.forEach(function (e) {
          if (e.isIntersecting) { e.target.classList.add('in'); ob.unobserve(e.target); }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

      var _vh = window.innerHeight || 800;
      document.querySelectorAll(_r).forEach(function (el) {
        if (el.getBoundingClientRect().top > _vh * 0.82) {
          var s = Array.from(el.parentElement ? el.parentElement.children : []);
          el.style.transitionDelay = (Math.min(Math.max(s.indexOf(el), 0), 5) * 70) + 'ms';
          el.classList.add('reveal');
          _io.observe(el);
        }
      });
    }

    /* ── Custom Cursor Tracking ───────────────────────────────── */
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      var _d = document.querySelector('[data-cursor-dot]');
      var _ri = document.querySelector('[data-cursor-ring]');
      if (_d && _ri) {
        var _mx = -100, _my = -100;
        var _rx = -100, _ry = -100;
        var _visible = false;

        document.addEventListener('mousemove', function (e) {
          _mx = e.clientX;
          _my = e.clientY;
          _d.style.left = _mx + 'px';
          _d.style.top = _my + 'px';
          if (!_visible) {
            _d.style.opacity = '1';
            _ri.style.opacity = '1';
            _visible = true;
          }
        });

        function _ac() {
          var ease = 0.15;
          _rx += (_mx - _rx) * ease;
          _ry += (_my - _ry) * ease;
          _ri.style.left = _rx + 'px';
          _ri.style.top = _ry + 'px';
          requestAnimationFrame(_ac);
        }
        requestAnimationFrame(_ac);

        document.addEventListener('mouseleave', function () {
          _d.style.opacity = '0';
          _ri.style.opacity = '0';
          _visible = false;
        });

        document.addEventListener('mouseenter', function () {
          _d.style.opacity = '1';
          _ri.style.opacity = '1';
          _visible = true;
        });

        var _ints = 'a, button, select, input, textarea, label, [role="button"], [role="menuitem"]';
        document.addEventListener('mouseover', function (e) {
          if (e.target && e.target.closest && e.target.closest(_ints)) {
            document.body.classList.add('cursor-hovering');
          } else {
            document.body.classList.remove('cursor-hovering');
          }
        });
      }
    }


    /* ── Page-Specific JavaScript ──────────────────────────────── */
    <?php if (!empty($extra_js)) echo $extra_js; ?>
    </script>
  </body>
</html>
