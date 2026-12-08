<?php
$page_title   = 'Contact Us | BLF';
$page_desc    = 'Contact Business Leaders Forum for membership enquiries, visitor passes, partnerships, and business category information.';
$current_page = 'contact';
$base_path    = '../';
$pages_path   = '';

// ── Page-specific JS: status toast only (no file upload on this form) ──
$extra_js = <<<'JS'
/* Form Status Toast */
(function () {
  var p = new URLSearchParams(window.location.search);
  var s = p.get('status'), m = p.get('msg');
  if (!s) return;
  var t = document.createElement('div');
  t.style.cssText = 'position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:14px 28px;border-radius:999px;font-weight:800;font-size:15px;box-shadow:0 8px 32px rgba(0,0,0,.18);transition:opacity .4s ease;white-space:nowrap;';
  if (s === 'success') {
    t.style.background = '#24996f'; t.style.color = '#fff';
    t.textContent = '\u2713 Enquiry sent! We will be in touch soon.';
  } else {
    t.style.background = '#b4452f'; t.style.color = '#fff';
    t.textContent = m === 'missing' ? '\u2717 Please fill in your name and contact details.'
                  : '\u2717 Something went wrong. Email hello@blf.in directly.';
  }
  document.body.appendChild(t);
  setTimeout(function () {
    t.style.opacity = '0';
    setTimeout(function () { t.remove(); }, 400);
  }, 5000);
  history.replaceState({}, '', location.pathname);
})();
JS;

include '../includes/header.php';
?>

    <main class="page contact-page">
      <section class="page-hero">
        <p class="eyebrow">Contact Us</p>
        <h1>Acquire Your Gateway to the Forum.</h1>
        <p>Submit your corporate credentials, and our executive cabinet will guide you through membership parameters, regional category exclusivity, and registration for our monthly symposium on the second Saturday.</p>
      </section>

      <section class="contact-layout">
        <form class="contact-form" action="../php/contact.php" method="POST">
          <label>Name
            <input type="text" name="name" data-label="Name" placeholder="Your name" required />
          </label>
          <label>Business category
            <input type="text" name="category" data-label="Business category" placeholder="Your business category" />
          </label>
          <label>Phone or email
            <input type="text" name="contact" data-label="Phone or email" placeholder="How should we reach you?" required />
          </label>
          <label>Message
            <textarea name="message" data-label="Message" rows="5" placeholder="Tell us what you are looking for"></textarea>
          </label>
          <button class="button primary" type="submit">Submit Enquiry</button>
        </form>

        <aside class="contact-card">
          <img src="../assets/images/Logo.jpeg" alt="BLF logo" loading="lazy" />
          <h2>Business Leaders Forum</h2>
          <p>A premier, non-profit executive collective. Conceive. Connect. Catalyze.</p>
          <ul class="contact-details">
            <li>
              <span class="card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
                </svg>
              </span>
              <a href="mailto:hello@blf.in">hello@blf.in</a>
            </li>
            <li>
              <span class="card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>
                </svg>
              </span>
              <span>Meetings: 2nd Saturday, every month</span>
            </li>
            <li>
              <span class="card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>
                </svg>
              </span>
              <span>Membership, visitor passes &amp; partnerships</span>
            </li>
          </ul>
        </aside>
      </section>

      <section class="cta-band">
        <div class="cta-copy">
          <p class="eyebrow">Together We Grow</p>
          <h2>Experience the Dynamic BLF Ecosystem.</h2>
          <p>We welcome guest delegates to our monthly symposium on the second Saturday. Contact us to request a guest credential.</p>
        </div>
        <a class="button dark" href="mailto:hello@blf.in">Email hello@blf.in</a>
      </section>
    </main>

<?php include '../includes/footer.php'; ?>
