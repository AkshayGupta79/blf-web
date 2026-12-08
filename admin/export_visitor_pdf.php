<?php
require_once 'includes/auth.php';
require_once '../php/db.php';

$items = [];
if ($db_connected) {
    $items = $pdo->query('SELECT * FROM submissions_visitor ORDER BY submitted_at DESC')->fetchAll(PDO::FETCH_ASSOC);
}

$generated = date('d F Y, h:i A');
$total     = count($items);

/* Encode each visitor's photo to base64 so jsPDF can embed it */
$js_items = [];
foreach ($items as $r) {
    $photo_b64 = '';
    $photo_type = 'JPEG';
    if (!empty($r['photo_path'])) {
        $img_path = __DIR__ . '/../' . $r['photo_path'];
        if (file_exists($img_path)) {
            $ext = strtolower(pathinfo($img_path, PATHINFO_EXTENSION));
            $photo_type = ($ext === 'png') ? 'PNG' : 'JPEG';
            $photo_b64  = 'data:image/' . ($ext === 'png' ? 'png' : 'jpeg') . ';base64,'
                        . base64_encode(file_get_contents($img_path));
        }
    }

    $js_items[] = [
        'name'       => html_entity_decode($r['full_name'], ENT_QUOTES, 'UTF-8'),
        'business'   => html_entity_decode($r['business_name'], ENT_QUOTES, 'UTF-8'),
        'category'   => html_entity_decode($r['category'], ENT_QUOTES, 'UTF-8'),
        'phone'      => $r['phone'],
        'email'      => html_entity_decode($r['email'] ?? '', ENT_QUOTES, 'UTF-8'),
        'website'    => html_entity_decode($r['website'] ?? '', ENT_QUOTES, 'UTF-8'),
        'experience' => html_entity_decode($r['experience'], ENT_QUOTES, 'UTF-8'),
        'referral'   => html_entity_decode($r['referral'] ?? '', ENT_QUOTES, 'UTF-8'),
        'network'    => html_entity_decode($r['other_network'] ?? '', ENT_QUOTES, 'UTF-8'),
        'address'    => html_entity_decode($r['address'] ?? '', ENT_QUOTES, 'UTF-8'),
        'time'       => date('h:i A', strtotime($r['submitted_at'])),
        'date'       => date('d M Y',  strtotime($r['submitted_at'])),
        'photo'      => $photo_b64,
        'photo_type' => $photo_type,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<title>Generating Visitor Report PDF…</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: "Times New Roman", Times, Georgia, serif;
  background: #091f18;
  min-height: 100vh;
  display: flex; align-items: center; justify-content: center;
}
.card {
  background: rgba(255,255,255,.07);
  border: 1px solid rgba(255,255,255,.13);
  border-radius: 20px;
  padding: 48px 56px;
  text-align: center;
  max-width: 440px; width: 92%;
}
.logo { width: 64px; height: 64px; object-fit: contain; border-radius: 10px; margin-bottom: 18px; }
h2   { color: #fff; font-size: 20px; margin-bottom: 5px; }
.sub { color: rgba(255,255,255,.5); font-size: 13px; margin-bottom: 28px; }
.spinner {
  width: 44px; height: 44px;
  border: 4px solid rgba(255,255,255,.12);
  border-top-color: #24996f;
  border-radius: 50%;
  animation: spin .75s linear infinite;
  margin: 0 auto 18px;
}
@keyframes spin { to { transform: rotate(360deg); } }
#status   { color: rgba(255,255,255,.5); font-size: 12px; min-height: 18px; margin-bottom: 10px; }
.done     { color: #a6f0d3; font-size: 15px; font-weight: 800; display: none; margin-bottom: 8px; }
#err-box  {
  display: none; background: rgba(180,69,47,.18);
  border: 1px solid rgba(180,69,47,.4); border-radius: 10px;
  padding: 14px 18px; color: #f4a490; font-size: 12px;
  text-align: left; margin-top: 14px;
}
#err-box pre { margin-top: 6px; white-space: pre-wrap; word-break: break-all; font-size: 10px; }
.btn-back {
  display: inline-block; margin-top: 20px;
  padding: 10px 24px;
  background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
  border-radius: 8px; color: #fff; text-decoration: none;
  font-size: 13px; font-weight: 700;
}
</style>
</head>
<body>
<div class="card">
  <img src="../assets/images/Logo.jpeg" alt="BLF" class="logo"/>
  <h2>Business Leaders Forum</h2>
  <p class="sub">Generating visitor report…</p>
  <div class="spinner" id="spinner"></div>
  <div id="status">Loading…</div>
  <div class="done" id="done">✓ PDF Downloaded!</div>
  <div id="err-box"><strong>⚠ Error generating PDF</strong><pre id="err-detail"></pre></div>
  <a href="submissions_visitor.php" class="btn-back">← Back to Admin</a>
</div>

<script src="assets/js/jspdf.umd.min.js"></script>
<script src="assets/js/jspdf.plugin.autotable.min.js"></script>
<script>
var ITEMS     = <?= json_encode($js_items, JSON_UNESCAPED_UNICODE) ?>;
var TOTAL     = <?= (int)$total ?>;
var GENERATED = <?= json_encode($generated) ?>;
var FILENAME  = <?= json_encode('BLF_Visitor_Report_' . date('Y-m-d') . '.pdf') ?>;

var C = {
  dark  : [9,  31,  24],
  green : [15, 111, 80],
  lgbg  : [247,252,250],
  line  : [220,232,227],
  muted : [93, 108,102],
  white : [255,255,255],
  red   : [180, 69, 47],
  ltgrn : [166,240,211],
  ink   : [19,  35, 30],
};

function setStatus(t) { document.getElementById('status').textContent = t; }
function showErr(e)   {
  document.getElementById('spinner').style.display = 'none';
  document.getElementById('err-box').style.display = 'block';
  document.getElementById('err-detail').textContent = String(e);
}

function buildPDF() {
  if (!window.jspdf || !window.jspdf.jsPDF) { showErr('jsPDF not loaded'); return; }
  var { jsPDF } = window.jspdf;

  var doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
  var PW = 210, PH = 297;
  var ML = 12, MR = 12; // margins

  /* ─────────────────────────────────────────────────────
     Helper: draw page header
  ───────────────────────────────────────────────────── */
  function drawHeader() {
    // Dark band
    doc.setFillColor(...C.dark);
    doc.rect(0, 0, PW, 32, 'F');

    // Org name
    doc.setFont('times','bold');
    doc.setFontSize(16);
    doc.setTextColor(...C.white);
    doc.text('Business Leaders Forum', ML, 13);

    // Tagline
    doc.setFont('times','normal');
    doc.setFontSize(7.5);
    doc.setTextColor(...C.ltgrn);
    doc.text('VISITOR PASS REPORT  \u2022  ' + GENERATED, ML, 20);

    // Total visitors — right side
    doc.setFont('times','bold');
    doc.setFontSize(9);
    doc.setTextColor(...C.white);
    doc.text('TOTAL VISITORS', PW - MR, 11, { align:'right' });
    doc.setFontSize(22);
    doc.setTextColor(...C.ltgrn);
    doc.text(String(TOTAL), PW - MR, 24, { align:'right' });

    // Thin green line under header
    doc.setDrawColor(...C.green);
    doc.setLineWidth(0.8);
    doc.line(0, 32, PW, 32);
  }

  /* ─────────────────────────────────────────────────────
     Helper: draw page footer
  ───────────────────────────────────────────────────── */
  function drawFooter(pageNum, totalPages) {
    var fy = PH - 8;
    doc.setDrawColor(...C.line);
    doc.setLineWidth(0.3);
    doc.line(ML, fy - 3, PW - MR, fy - 3);

    doc.setFont('times','normal');
    doc.setFontSize(7);
    doc.setTextColor(...C.muted);
    doc.text('Business Leaders Forum (BLF)  \u2022  hello@blf.in', ML, fy);
    doc.text('CONFIDENTIAL', PW/2, fy, { align:'center' });
    doc.text('Page ' + pageNum + ' of ' + totalPages, PW - MR, fy, { align:'right' });
  }

  /* ─────────────────────────────────────────────────────
     Draw header on page 1
  ───────────────────────────────────────────────────── */
  drawHeader();

  var y      = 38;    // current Y cursor
  var ROW_H  = 76;    // tall enough for 4 field rows + header
  var GAP    = 6;     // breathing space between cards
  var PHOTO_W = 38;
  var PHOTO_H = 58;
  var RADIUS  = 4;
  var CONTENT_START = PH - 14;
  var pageNum = 1;

  /* ─────────────────────────────────────────────────────
     Draw each visitor
  ───────────────────────────────────────────────────── */
  ITEMS.forEach(function(v, idx) {

    /* Page overflow — add new page */
    if (y + ROW_H + GAP > CONTENT_START) {
      doc.addPage();
      pageNum++;
      drawHeader();
      y = 38;
    }

    var rowY   = y;
    var cardW  = PW - ML - MR;
    var isEven = idx % 2 === 0;

    /* ── Shadow simulation (slightly offset dark rect) ── */
    doc.setFillColor(200, 218, 212);
    doc.roundedRect(ML + 1, rowY + 1.5, cardW, ROW_H, RADIUS, RADIUS, 'F');

    /* ── Card background with rounded corners ── */
    doc.setFillColor(...(isEven ? C.lgbg : C.white));
    doc.setDrawColor(210, 228, 222);
    doc.setLineWidth(0.4);
    doc.roundedRect(ML, rowY, cardW, ROW_H, RADIUS, RADIUS, 'FD');

    /* ── Left green accent — rounded on left side only ── */
    /* Draw full green rounded rect then cover right side with card fill */
    doc.setFillColor(...C.green);
    doc.roundedRect(ML, rowY, 5, ROW_H, RADIUS, RADIUS, 'F');
    doc.setFillColor(...(isEven ? C.lgbg : C.white));
    doc.rect(ML + 3, rowY, 3, ROW_H, 'F'); // cover right half of accent to square it off

    /* Serial number */
    doc.setFont('times','bold');
    doc.setFontSize(7);
    doc.setTextColor(...C.muted);
    doc.text(String(idx + 1), ML + 4, rowY + 5);

    /* ── Photo / Screenshot ── */
    var photoX = ML + 6;
    var photoY = rowY + (ROW_H - PHOTO_H) / 2;

    if (v.photo) {
      try {
        doc.addImage(v.photo, v.photo_type || 'JPEG', photoX, photoY, PHOTO_W, PHOTO_H);
        /* Rounded border around photo */
        doc.setDrawColor(...C.line);
        doc.setLineWidth(0.5);
        doc.roundedRect(photoX, photoY, PHOTO_W, PHOTO_H, 2, 2);
      } catch(e) {
        drawInitialsBox(photoX, photoY);
      }
    } else {
      drawInitialsBox(photoX, photoY);
    }

    function drawInitialsBox(px, py) {
      doc.setFillColor(...C.line);
      doc.roundedRect(px, py, PHOTO_W, PHOTO_H, 2, 2, 'F');
      var initials = v.name.split(' ').slice(0,2).map(function(n){ return n[0] || ''; }).join('').toUpperCase();
      doc.setFont('times','bold');
      doc.setFontSize(14);
      doc.setTextColor(...C.muted);
      doc.text(initials, px + PHOTO_W/2, py + PHOTO_H/2 + 3, { align:'center' });
    }

    /* ── Info section ── */
    var timeColW = 36;
    var infoX    = photoX + PHOTO_W + 7;
    var infoW    = PW - MR - infoX - timeColW - 10; // usable info width
    var iy       = rowY + 9;

    /* Helper: draw a labelled field */
    function lv(label, value, x, y, w) {
      if (!value || value === '-' || value === '') return;
      doc.setFont('times','bold');
      doc.setFontSize(6.5);
      doc.setTextColor(...C.muted);
      doc.text(label.toUpperCase(), x, y);
      doc.setFont('times','normal');
      doc.setFontSize(9);
      doc.setTextColor(...C.ink);
      doc.text(String(value), x, y + 4.5, { maxWidth: w });
    }

    /* Name */
    doc.setFont('times','bold');
    doc.setFontSize(12);
    doc.setTextColor(...C.ink);
    doc.text(v.name, infoX, iy);

    /* Thin divider under name */
    iy += 3;
    doc.setDrawColor(...C.line);
    doc.setLineWidth(0.3);
    doc.line(infoX, iy, infoX + infoW, iy);
    iy += 4;

    /* Business name (green, italic) */
    doc.setFont('times','bold');
    doc.setFontSize(9);
    doc.setTextColor(...C.green);
    doc.text(v.business, infoX, iy, { maxWidth: infoW });

    /* Category badge (muted, right-aligned in same line area if fits) */
    if (v.category && v.category !== v.business) {
      doc.setFont('times','normal');
      doc.setFontSize(7.5);
      doc.setTextColor(...C.muted);
      doc.text('[ ' + v.category + ' ]', infoX + infoW, iy, { align:'right' });
    }
    iy += 8;

    /* Two-column field grid */
    var col1 = infoX;
    var col2 = infoX + infoW / 2 + 2;
    var cw   = infoW / 2 - 3;
    var rowGap = 11; // vertical gap between field rows

    /* Row 1: Phone | Email */
    lv('Phone', v.phone, col1, iy, cw);
    lv('Email', v.email, col2, iy, cw);
    iy += rowGap;

    /* Row 2: Website | Experience */
    lv('Business Website', v.website, col1, iy, cw);
    lv('Years in Business', v.experience, col2, iy, cw);
    iy += rowGap;

    /* Row 3: Referral | Network */
    lv('Referral Code', v.referral, col1, iy, cw);
    lv('Other Networking Group', v.network, col2, iy, cw);
    iy += rowGap;

    /* Row 4: Address — full width */
    lv('Business Address', v.address, col1, iy, infoW);

    /* ── Punch Time — rounded pill box ── */
    var timeColW = 32;
    var timeX    = ML + cardW - timeColW - 4;
    var timeCY   = rowY + ROW_H / 2;
    var tboxX    = timeX - 1;
    var tboxW    = timeColW + 2;
    var tboxH    = 28;
    var tboxY    = timeCY - tboxH / 2;

    /* Dark pill background */
    doc.setFillColor(...C.dark);
    doc.roundedRect(tboxX, tboxY, tboxW, tboxH, 3, 3, 'F');

    /* PUNCH TIME label */
    doc.setFont('times','bold');
    doc.setFontSize(6);
    doc.setTextColor(...C.ltgrn);
    doc.text('PUNCH TIME', tboxX + tboxW/2, tboxY + 7, { align:'center' });

    /* Date value (prominent) */
    doc.setFont('times','bold');
    doc.setFontSize(10);
    doc.setTextColor(...C.white);
    doc.text(v.date, tboxX + tboxW/2, tboxY + 16, { align:'center' });

    /* Time value */
    doc.setFont('times','normal');
    doc.setFontSize(8);
    doc.setTextColor(166, 210, 190);
    doc.text(v.time, tboxX + tboxW/2, tboxY + 23, { align:'center' });

    /* Advance Y with gap between cards */
    y += ROW_H + GAP;
    setStatus('Writing visitor ' + (idx + 1) + ' of ' + TOTAL + '…');
  });

  /* Empty state */
  if (TOTAL === 0) {
    doc.setFont('times','italic');
    doc.setFontSize(11);
    doc.setTextColor(...C.muted);
    doc.text('No visitor submissions found.', PW/2, 80, { align:'center' });
  }

  /* Draw footers on all pages */
  var totalPages = doc.getNumberOfPages();
  for (var p = 1; p <= totalPages; p++) {
    doc.setPage(p);
    drawFooter(p, totalPages);
  }

  /* Save */
  setStatus('Saving file…');
  doc.save(FILENAME);
  document.getElementById('spinner').style.display = 'none';
  document.getElementById('done').style.display    = 'block';
  document.getElementById('status').style.display  = 'none';

  setTimeout(function() { window.location.href = 'submissions_visitor.php'; }, 2000);
}

window.addEventListener('load', function() {
  setStatus('Generating…');
  try {
    buildPDF();
  } catch(err) {
    showErr(err);
    console.error(err);
  }
});
</script>
</body>
</html>
