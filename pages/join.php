<?php
$page_title   = 'Join Business Leaders Forum | BLF';
$page_desc    = 'Apply to join the Business Leaders Forum (BLF) — a non-profit referral networking community. Submit your membership application.';
$current_page = 'join';
$base_path    = '../';
$pages_path   = '';

// ── Page-specific JS: toast + file upload label ───────────────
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
    t.textContent = '\u2713 Application submitted! We will be in touch soon.';
  } else {
    t.style.background = '#b4452f'; t.style.color = '#fff';
    t.textContent = m === 'terms'   ? '\u2717 Please confirm you agree with the BLF meeting terms.'
                  : m === 'missing' ? '\u2717 Please fill in all required fields.'
                  : '\u2717 Something went wrong. Email hello@blf.in directly.';
  }
  document.body.appendChild(t);
  setTimeout(function () {
    t.style.opacity = '0';
    setTimeout(function () { t.remove(); }, 400);
  }, 5000);
  history.replaceState({}, '', location.pathname);
})();
/* File Upload Label & Preview */
document.querySelectorAll('.upload-field input[type="file"]').forEach(function (inp) {
  var lbl = inp.closest('.upload-field') && inp.closest('.upload-field').querySelector('.upload-name');
  if (!lbl) return;
  var orig = lbl.textContent;
  inp.addEventListener('change', function () {
    if (inp.files && inp.files.length) {
      var file = inp.files[0];
      lbl.textContent = file.name;
      if (file.type.match('image.*')) {
        var reader = new FileReader();
        reader.onload = function (e) {
          var container = document.getElementById('photo-preview-container');
          var img = document.getElementById('photo-preview-img');
          if (container && img) {
            img.src = e.target.result;
            container.style.display = 'block';
          }
        };
        reader.readAsDataURL(file);
      }
    } else {
      lbl.textContent = orig;
      var container = document.getElementById('photo-preview-container');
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
JS;

include '../includes/header.php';
?>

    <main class="page">
      <section class="page-hero">
        <p class="eyebrow">Join Business Leaders Forum</p>
        <h1>Initiate Your Request for Membership.</h1>
        <p>Submit the application portfolio below. Candidacy is assessed through peer introductions and formal review committee evaluation.
           Registering as a guest delegate? Access our <a class="text-link" href="visitor.php" style="color:#a6f0d3;">Guest Registration Form</a> instead.</p>
      </section>

      <form class="blf-form" action="../php/join.php" method="POST" enctype="multipart/form-data">

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/>
              </svg>
            </span>Personal Information
          </legend>
          <div class="form-grid">
            <div class="field">
              <label for="full_name">Full Name <span class="req">*</span></label>
              <input id="full_name" name="full_name" data-label="Full Name" type="text" placeholder="Enter your full name" required />
            </div>
            <div class="field">
              <label for="phone">Phone Number <span class="req">*</span></label>
              <input id="phone" name="phone" data-label="Phone Number" type="tel" placeholder="Enter phone number" required />
            </div>
            <div class="field full">
              <label for="email">Email ID <span class="req">*</span></label>
              <input id="email" name="email" data-label="Email ID" type="email" placeholder="example@email.com" required />
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
              </svg>
            </span>Business Portfolio
          </legend>
          <div class="form-grid">
            <div class="field">
              <label for="business_name">Business Name <span class="req">*</span></label>
              <input id="business_name" name="business_name" data-label="Business Name" type="text" placeholder="Enter business name" required />
            </div>
            <div class="field">
              <label for="category">Category (e.g. IT, Legal) <span class="req">*</span></label>
              <input id="category" name="category" data-label="Category" type="text" placeholder="Enter category" required />
            </div>
            <div class="field">
              <label for="business_age">Business Age (e.g. 5 Years) <span class="req">*</span></label>
              <input id="business_age" name="business_age" data-label="Business Age" type="text" placeholder="Enter business age" required />
            </div>
            <div class="field">
              <label for="reg_no">Registration Number <span class="opt">(Optional)</span></label>
              <input id="reg_no" name="reg_no" data-label="Registration Number" type="text" placeholder="Enter registration number" />
            </div>
            <div class="field">
              <label for="website">Website URL <span class="opt">(Optional)</span></label>
              <input id="website" name="website" data-label="Website URL" type="text" placeholder="e.g. example.com or www.example.com" />
            </div>
            <div class="field">
              <label for="social">Social Media Link <span class="opt">(Optional)</span></label>
              <input id="social" name="social" data-label="Social Media Link" type="text" placeholder="LinkedIn / Instagram" />
            </div>
            <div class="field full">
              <label for="office">Office Address <span class="req">*</span></label>
              <textarea id="office" name="office" data-label="Office Address" rows="2" placeholder="Enter complete office address" required></textarea>
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>
              </svg>
            </span>Important Dates
          </legend>
          <div class="form-grid">
            <div class="field">
              <label for="dob">Date of Birth <span class="req">*</span></label>
              <input id="dob" name="dob" data-label="Date of Birth" type="date" required />
            </div>
            <div class="field">
              <label for="anniversary">Anniversary <span class="opt">(Optional)</span></label>
              <input id="anniversary" name="anniversary" data-label="Anniversary" type="date" />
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
            </span>Networking Status
          </legend>
          <div class="field full">
            <label>Are you part of any other referral networking group? <span class="req">*</span></label>
            <div class="toggle-group">
              <input type="radio" id="net_yes" name="other_network_status" value="Yes" data-label="Part of another referral networking group" required />
              <label for="net_yes">Yes</label>
              <input type="radio" id="net_no" name="other_network_status" value="No" data-label="Part of another referral networking group" />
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
                <path d="M9 11l3 3 8-8"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
              </svg>
            </span>Meeting Terms
          </legend>
          <ul class="terms-list">
            <li>Meeting will be held once in a month.</li>
            <li>12-month meeting fee is compulsory.</li>
            <li>No exemption under any circumstances.</li>
            <li>Failure to attend two consecutive meetings without valid reason will result in termination.</li>
          </ul>
          <div class="terms-check">
            <label class="check-row"><input type="checkbox" name="term_attend" value="Agreed" data-label="Agrees to attend monthly meeting without fail" /><span>I agree to attend monthly meeting without fail.</span></label>
            <label class="check-row"><input type="checkbox" name="term_values" value="Agreed" data-label="Will abide by BLF core values" /><span>I will abide by BLF core values: Quality, Accountability, Credibility &amp; Integrity.</span></label>
            <label class="check-row"><input type="checkbox" name="term_decorum" value="Agreed" data-label="Will maintain decorum" /><span>I will maintain decorum and respect fellow members.</span></label>
            <label class="check-row"><input type="checkbox" name="term_promote" value="Agreed" data-label="Will promote only registered business" /><span>I will promote only my registered business category.</span></label>
            <label class="check-row"><input type="checkbox" name="term_exclusive" value="Agreed" data-label="Not part of another referral networking group" /><span>I am not part of any other referral networking group. If I join any, my BLF membership will terminate automatically.</span></label>
          </div>
          <div class="field full" style="margin-top:18px;">
            <label>Do you agree with these terms? <span class="req">*</span></label>
            <div class="toggle-group">
              <input type="radio" id="agree_yes" name="agree_terms" value="Yes" data-label="Agrees with the meeting terms" required />
              <label for="agree_yes">Yes</label>
              <input type="radio" id="agree_no" name="agree_terms" value="No" data-label="Agrees with the meeting terms" />
              <label for="agree_no">No</label>
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section">
          <legend>
            <span class="card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/>
                <path d="M16 6a3 3 0 0 1 0 6"/><path d="M21 19a5.5 5.5 0 0 0-4.5-5.4"/>
              </svg>
            </span>Business References
          </legend>
          <div class="form-grid">
            <div class="field">
              <label for="ref1">Reference Name 1 <span class="opt">(Optional)</span></label>
              <input id="ref1" name="ref1" data-label="Reference 1" type="text" placeholder="Enter reference details" />
            </div>
            <div class="field">
              <label for="ref2">Reference Name 2 <span class="opt">(Optional)</span></label>
              <input id="ref2" name="ref2" data-label="Reference 2" type="text" placeholder="Enter reference details" />
            </div>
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

        <div class="form-actions">
          <button class="button primary" type="submit">Submit Join Form</button>
        </div>
      </form>
    </main>

<?php include '../includes/footer.php'; ?>
