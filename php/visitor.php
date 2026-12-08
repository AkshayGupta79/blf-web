<?php
/*
 * php/visitor.php — BLF Visitor Form Handler
 * Accepts POST from pages/visitor.php and sends visitor registration email to hello@blf.in
 * Also saves submission to database (submissions_visitor table)
 */

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/visitor.php');
    exit;
}

// ── Collect & Sanitise ────────────────────────────────────────
$full_name     = htmlspecialchars(strip_tags(trim($_POST['full_name']     ?? '')));
$business_name = htmlspecialchars(strip_tags(trim($_POST['business_name'] ?? '')));
$category      = htmlspecialchars(strip_tags(trim($_POST['category']      ?? '')));
$website       = htmlspecialchars(strip_tags(trim($_POST['website']       ?? '')));
$experience    = htmlspecialchars(strip_tags(trim($_POST['experience']    ?? '')));
$email         = htmlspecialchars(strip_tags(trim($_POST['email']         ?? '')));
$phone         = htmlspecialchars(strip_tags(trim($_POST['phone']         ?? '')));
$referral      = htmlspecialchars(strip_tags(trim($_POST['referral']      ?? '')));
$address       = htmlspecialchars(strip_tags(trim($_POST['address']       ?? '')));
$other_network_status  = htmlspecialchars(strip_tags(trim($_POST['other_network_status']  ?? '')));
$other_network_details = htmlspecialchars(strip_tags(trim($_POST['other_network_details'] ?? '')));
$other_network         = ($other_network_status === 'Yes') ? $other_network_details : 'No';

// ── Validate Required Fields ──────────────────────────────────
if (empty($full_name) || empty($business_name) || empty($category) ||
    empty($experience) || empty($phone) || empty($address)) {
    header('Location: ../pages/visitor.php?status=error&msg=missing');
    exit;
}

// ── Build Email Body ──────────────────────────────────────────
$to      = 'hello@blf.in';
$subject = 'BLF Visitor Form — ' . $full_name;

$body  = "=== BLF VISITOR FORM ===\n\n";
$body .= "--- VISITOR DETAILS ---\n";
$body .= "Full Name       : {$full_name}\n";
$body .= "Business Name   : {$business_name}\n";
$body .= "Business Category: {$category}\n";
if ($website)  $body .= "Website         : {$website}\n";
$body .= "Years in Business: {$experience}\n";
if ($email)    $body .= "Email           : {$email}\n";
$body .= "Phone           : {$phone}\n";
if ($referral) $body .= "Referral Code   : {$referral}\n";
$body .= "Business Address: {$address}\n\n";

$body .= "--- NETWORKING ---\n";
$body .= "Member of another networking group: {$other_network}\n\n";

// ── Handle Payment Screenshot Upload ─────────────────────────
$screenshot_path = null;
if (isset($_FILES['payment']) && $_FILES['payment']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/../assets/uploads/visitor/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext = strtolower(pathinfo($_FILES['payment']['name'], PATHINFO_EXTENSION));
    $safe_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['payment']['name']));
    $dest = $upload_dir . $safe_name;

    if (move_uploaded_file($_FILES['payment']['tmp_name'], $dest)) {
        $screenshot_path = 'assets/uploads/visitor/' . $safe_name;
    }

    $fname = basename($_FILES['payment']['name']);
    $fsize = round($_FILES['payment']['size'] / 1024, 1);
    $body .= "--- PAYMENT SCREENSHOT ---\n";
    $body .= "File: {$fname} ({$fsize} KB)\n";
    $body .= "(Visitor has uploaded payment proof — follow up to confirm payment)\n";
}

// ── Handle Photo Upload ───────────────────────────────────────
$photo_path = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/../assets/uploads/visitor/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $safe_name = time() . '_photo_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['photo']['name']));
    $dest = $upload_dir . $safe_name;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
        $photo_path = 'assets/uploads/visitor/' . $safe_name;
    }

    $fname = basename($_FILES['photo']['name']);
    $fsize = round($_FILES['photo']['size'] / 1024, 1);
    $body .= "--- PROFESSIONAL PHOTO ---\n";
    $body .= "File: {$fname} ({$fsize} KB)\n";
    $body .= "(Visitor has uploaded profile picture)\n";
}

// ── Save to Database ──────────────────────────────────────────
$db_saved = false;
if ($db_connected) {
    try {
        $stmt = $pdo->prepare("INSERT INTO submissions_visitor
            (full_name, business_name, category, website, experience, phone, email, referral, address, other_network, photo_path, screenshot_path)
            VALUES (:full_name, :business_name, :category, :website, :experience, :phone, :email, :referral, :address, :other_network, :photo_path, :screenshot_path)");
        $stmt->execute([
            ':full_name'       => $full_name,
            ':business_name'   => $business_name,
            ':category'        => $category,
            ':website'         => $website   ?: null,
            ':experience'      => $experience,
            ':phone'           => $phone,
            ':email'           => $email     ?: null,
            ':referral'        => $referral  ?: null,
            ':address'         => $address,
            ':other_network'   => $other_network ?: null,
            ':photo_path'      => $photo_path,
            ':screenshot_path' => $screenshot_path,
        ]);
        $db_saved = true;
    } catch (PDOException $e) {
        error_log("submissions_visitor INSERT failed: " . $e->getMessage());
    }
}

// ── Mail Headers & Send (best-effort, does not gate success) ──
$replyTo  = $email ?: $phone;
$headers  = "From: BLF Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'blf.in') . ">\r\n";
$headers .= "Reply-To: {$replyTo}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . PHP_VERSION . "\r\n";

// Attempt to send email — failure is logged but does not block success
@mail($to, $subject, $body, $headers);

// ── Redirect based on DB save result ─────────────────────────
if ($db_saved) {
    header('Location: ../pages/visitor.php?status=success');
} else {
    header('Location: ../pages/visitor.php?status=error');
}
exit;

