<?php
$page_title   = 'Visitor Form | BLF';
$page_desc    = 'Register as a visitor for a Business Leaders Forum (BLF) monthly meeting. Reserve your seat and pay the visitor meeting contribution.';
$current_page = 'visitor';
$base_path    = '../';
$pages_path   = '';

// ── Page-specific JS: toast + file upload label + QR fallback ─
$extra_js = <<<'JS'
/* Form Status Toast */
(function () {
  var p = new URLSearchParams(window.location.search);
  var s = p.get('status'), m = p.get('msg');
  if (!s) return;
  var t = document.createElement('div');
  t.style.cssText = 'position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:16px 32px;border-radius:999px;font-weight:800;font-size:15px;box-shadow:0 8px 32px rgba(0,0,0,.22);transition:opacity .5s ease;white-space:nowrap;';
  if (s === 'success') {
    t.style.background = '#24996f'; t.style.color = '#fff';
    t.textContent = '\u2713 Form submitted successfully! Redirecting you to home\u2026';
    document.body.appendChild(t);
    /* Fade out after 2.5s then redirect to home */
    setTimeout(function () {
      t.style.opacity = '0';
      setTimeout(function () {
        window.location.href = '../index.php';
      }, 500);
    }, 2500);
  } else {
    t.style.background = '#b4452f'; t.style.color = '#fff';
    t.textContent = m === 'missing' ? '\u2717 Please fill in all required fields.'
                  : '\u2717 Something went wrong. Email hello@blf.in directly.';
    document.body.appendChild(t);
    setTimeout(function () {
      t.style.opacity = '0';
      setTimeout(function () { t.remove(); }, 500);
    }, 5000);
    history.replaceState({}, '', location.pathname);
  }
})();
/* File Upload Label & Preview */
document.querySelectorAll('.upload-field input[type="file"]').forEach(function (inp) {
  var lbl = inp.closest('.upload-field') && inp.closest('.upload-field').querySelector('.upload-name');
  if (!lbl) return;
  var orig = lbl.textContent;
  inp.addEventListener('change', function () {
    var isPhoto = inp.id === 'photo';
    var containerId = isPhoto ? 'photo-preview-container' : 'payment-preview-container';
    var imgId = isPhoto ? 'photo-preview-img' : 'payment-preview-img';
    
    if (inp.files && inp.files.length) {
      var file = inp.files[0];
      lbl.textContent = file.name;
      if (file.type.match('image.*')) {
        var reader = new FileReader();
        reader.onload = function (e) {
          var container = document.getElementById(containerId);
          var img = document.getElementById(imgId);
          if (container && img) {
            img.src = e.target.result;
            container.style.display = 'block';
          }
        };
        reader.readAsDataURL(file);
      }
    } else {
      lbl.textContent = orig;
      var container = document.getElementById(containerId);
      if (container) container.style.display = 'none';
    }
  });
});
/* Show/Hide Other Network Details */
(function() {
  var netYes = document.getElementById('net_yes');
  var netNo = document.getElementById('net_no');
  var netDetailsWrap = document.getElementById('other_network_details_wrap');
  var netDetailsInput = document.getElementById('other_network_details');

  if (netYes && netNo && netDetailsWrap && netDetailsInput) {
    var toggleNetDetails = function () {
      if (netYes.checked) {
        netDetailsWrap.style.display = 'block';
        netDetailsInput.required = true;
      } else {
        netDetailsWrap.style.display = 'none';
        netDetailsInput.required = false;
        netDetailsInput.value = '';
      }
    };
    netYes.addEventListener('change', toggleNetDetails);
    netNo.addEventListener('change', toggleNetDetails);
  }
})();
/* QR Image Fallback */
document.querySelectorAll('.qr-img').forEach(function (img) {
  img.addEventListener('error', function () {
    img.style.display = 'none';
    var f = img.parentElement && img.parentElement.querySelector('.qr-fallback');
    if (f) f.style.display = 'block';
  });
});
JS;

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero">
        <p class="eyebrow">Visitor Form</p>
        <h1>Register as a Guest Delegate.</h1>
        <p>Secure your guest credentials for our next monthly symposium on the second Saturday. Prepared to escalate your involvement to full membership?
           Access our <a class="text-link" href="join.php" style="color:#a6f0d3;">Membership Application Form</a> instead.</p>
      </section>

      <form class="blf-form" action="../php/visitor.php" method="POST" enctype="multipart/form-data">

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/>
              </svg>
            </span>Visitor Details
          </legend>
          <div class="form-grid">
            <div class="field">
              <label for="full_name">Full Name <span class="req">*</span></label>
              <input id="full_name" name="full_name" data-label="Full Name" type="text" placeholder="Enter your full name" required />
            </div>
            <div class="field">
              <label for="business_name">Business Name <span class="req">*</span></label>
              <input id="business_name" name="business_name" data-label="Business Name" type="text" placeholder="Enter business name" required />
            </div>
            <div class="field">
              <label for="category">Business Category <span class="req">*</span></label>
              <input id="category" name="category" data-label="Business Category" type="text" placeholder="e.g. IT, Trading, Manufacturing" required />
            </div>
            <div class="field">
              <label for="website">Business Website <span class="opt">(Optional)</span></label>
              <input id="website" name="website" data-label="Business Website" type="text" placeholder="e.g. example.com or www.example.com" />
            </div>
            <div class="field">
              <label for="experience">How long have you been in this business <span class="req">*</span></label>
              <input id="experience" name="experience" data-label="Years in business" type="text" placeholder="e.g. 3 years" required />
            </div>
            <div class="field">
              <label for="email">Email Address <span class="opt">(Optional)</span></label>
              <input id="email" name="email" data-label="Email Address" type="email" placeholder="example@email.com" />
            </div>
            <div class="field">
              <label for="phone">Phone Number <span class="req">*</span></label>
              <input id="phone" name="phone" data-label="Phone Number" type="tel" placeholder="Enter phone number" required />
            </div>
            <div class="field">
              <label for="referral">Referral Code of the member inviting you <span class="opt">(Optional)</span></label>
              <input id="referral" name="referral" data-label="Referral Code" type="text" placeholder="Enter Referral Code" />
            </div>
            <div class="field full">
              <label for="address">Business Address <span class="req">*</span></label>
              <textarea id="address" name="address" data-label="Business Address" rows="2" placeholder="Enter complete business address" required></textarea>
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="9" r="3"/><circle cx="16" cy="9" r="3"/>
                <path d="M2.5 20a6 6 0 0 1 11 0M10.5 20a6 6 0 0 1 11 0"/>
              </svg>
            </span>Business Networking
          </legend>
          <div class="field full">
            <label>Are you a member of any other business networking group? <span class="req">*</span></label>
            <div class="toggle-group">
              <input type="radio" id="net_yes" name="other_network_status" value="Yes" data-label="Member of another business networking group" required />
              <label for="net_yes">Yes</label>
              <input type="radio" id="net_no" name="other_network_status" value="No" data-label="Member of another business networking group" />
              <label for="net_no">No</label>
            </div>
          </div>
          <!-- Hidden group name text box -->
          <div class="field full" id="other_network_details_wrap" style="display:none;margin-top:12px;">
            <label for="other_network_details">Please mention the group name(s) <span class="req">*</span></label>
            <input type="text" id="other_network_details" name="other_network_details" placeholder="e.g. BNI, Rotary Club, etc." />
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2.2"/>
                <path d="M3 17l5-3 4 2 3-2 6 4"/>
              </svg>
            </span>Professional Photo
          </legend>
          <label class="upload-field" for="photo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 16V4"/><path d="M8 8l4-4 4 4"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
            </svg>
            <span class="upload-name">Upload Professional Photo</span>
            <small>Supported: JPG, PNG (Max 5MB)</small>
            <input id="photo" name="photo" data-label="Professional Photo" type="file" accept="image/png, image/jpeg" />
          </label>
          <div id="photo-preview-container" style="display:none;margin-top:16px;text-align:center;">
            <div style="font-size:12px;color:rgba(255,255,255,.5);margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;">Selected Photo Preview</div>
            <img id="photo-preview-img" src="" alt="Selected Photo" style="max-width:180px;max-height:240px;border-radius:10px;border:2px solid #24996f;box-shadow:0 8px 24px rgba(36,153,111,0.2);" />
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/>
              </svg>
            </span>Visitor Meeting Contribution
          </legend>
          <p class="section-note">Please scan the QR code for the visitor meeting contribution and pay &#8377;1,200/-. After payment, upload the payment screenshot below.</p>
          <div class="pay-card">
            <div class="pay-amount">Scan &amp; pay &#8377;1,200/-</div>
            <img src="../assets/images/qr-payment.jpg" alt="Scan this QR code to pay the BLF visitor meeting contribution" class="qr-img" loading="lazy" />
            <a href="../assets/images/qr-payment.jpg" download="BLF-Visitor-QR.jpg" class="button dark" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; padding: 10px 22px; font-weight: 700; text-decoration: none; border-radius: var(--radius-sm);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
              </svg>
              Download QR Code
            </a>
            <p class="qr-fallback">Save your payment QR image as <strong>qr-payment.jpg</strong> inside <code>assets/images/</code> to display it here.</p>
          </div>
          <div class="field full" style="margin-top:18px;">
            <label for="payment">Upload Payment Screenshot (After Payment) <span class="opt">(Optional)</span></label>
            <label class="upload-field" for="payment">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 16V4"/><path d="M8 8l4-4 4 4"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
              </svg>
              <span class="upload-name">Upload Payment Screenshot</span>
              <small>Max 10MB, image only</small>
              <input id="payment" name="payment" data-label="Payment Screenshot" type="file" accept="image/png, image/jpeg" />
            </label>
            <div id="payment-preview-container" style="display:none;margin-top:16px;text-align:center;">
              <div style="font-size:12px;color:rgba(255,255,255,.5);margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;">Selected Screenshot Preview</div>
              <img id="payment-preview-img" src="" alt="Payment Screenshot" style="max-width:260px;max-height:200px;border-radius:10px;border:2px solid #24996f;box-shadow:0 8px 24px rgba(36,153,111,0.2);" />
            </div>
          </div>
        </fieldset>

        <div class="form-actions">
          <button class="button primary" type="submit">Submit Visitor Form</button>
        </div>
      </form>
    </main>

<?php include '../includes/footer.php'; ?>
