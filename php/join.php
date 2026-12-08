<?php
/*
 * php/join.php — BLF Membership Application Handler
 * Accepts POST from pages/join.php and sends application email to hello@blf.in
 * Also saves submission to database (submissions_join table)
 */

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/join.php');
    exit;
}

// ── Collect & Sanitise ────────────────────────────────────────
$full_name     = htmlspecialchars(strip_tags(trim($_POST['full_name']     ?? '')));
$phone         = htmlspecialchars(strip_tags(trim($_POST['phone']         ?? '')));
$email         = htmlspecialchars(strip_tags(trim($_POST['email']         ?? '')));
$business_name = htmlspecialchars(strip_tags(trim($_POST['business_name'] ?? '')));
$category      = htmlspecialchars(strip_tags(trim($_POST['category']      ?? '')));
$business_age  = htmlspecialchars(strip_tags(trim($_POST['business_age']  ?? '')));
$reg_no        = htmlspecialchars(strip_tags(trim($_POST['reg_no']        ?? '')));
$website       = htmlspecialchars(strip_tags(trim($_POST['website']       ?? '')));
$social        = htmlspecialchars(strip_tags(trim($_POST['social']        ?? '')));
$office        = htmlspecialchars(strip_tags(trim($_POST['office']        ?? '')));
$dob           = htmlspecialchars(strip_tags(trim($_POST['dob']           ?? '')));
$anniversary   = htmlspecialchars(strip_tags(trim($_POST['anniversary']   ?? '')));
$other_network_status  = htmlspecialchars(strip_tags(trim($_POST['other_network_status']  ?? '')));
$other_network_details = htmlspecialchars(strip_tags(trim($_POST['other_network_details'] ?? '')));
$other_network         = ($other_network_status === 'Yes') ? $other_network_details : 'No';
$agree_terms   = htmlspecialchars(strip_tags(trim($_POST['agree_terms']   ?? '')));
$ref1          = htmlspecialchars(strip_tags(trim($_POST['ref1']          ?? '')));
$ref2          = htmlspecialchars(strip_tags(trim($_POST['ref2']          ?? '')));

// ── Validate Required Fields ──────────────────────────────────
if (empty($full_name) || empty($phone) || empty($email) ||
    empty($business_name) || empty($category) || empty($business_age) ||
    empty($office) || empty($dob)) {
    header('Location: ../pages/join.php?status=error&msg=missing');
    exit;
}

// ── Validate Terms Agreement ──────────────────────────────────
if ($agree_terms !== 'Yes') {
    header('Location: ../pages/join.php?status=error&msg=terms');
    exit;
}

// ── Build Email Body ──────────────────────────────────────────
$to      = 'hello@blf.in';
$subject = 'BLF Membership Application — ' . $full_name;

$body  = "=== BLF MEMBERSHIP APPLICATION ===\n\n";
$body .= "--- PERSONAL INFORMATION ---\n";
$body .= "Full Name     : {$full_name}\n";
$body .= "Phone         : {$phone}\n";
$body .= "Email         : {$email}\n\n";

$body .= "--- BUSINESS PORTFOLIO ---\n";
$body .= "Business Name : {$business_name}\n";
$body .= "Category      : {$category}\n";
$body .= "Business Age  : {$business_age}\n";
if ($reg_no)  $body .= "Reg. Number   : {$reg_no}\n";
if ($website) $body .= "Website       : {$website}\n";
if ($social)  $body .= "Social Media  : {$social}\n";
$body .= "Office Address: {$office}\n\n";

$body .= "--- IMPORTANT DATES ---\n";
$body .= "Date of Birth : {$dob}\n";
if ($anniversary) $body .= "Anniversary   : {$anniversary}\n";
$body .= "\n";

$body .= "--- NETWORKING STATUS ---\n";
$body .= "Part of another referral group: {$other_network}\n\n";

$body .= "--- TERMS ---\n";
$body .= "Agrees to meeting terms: {$agree_terms}\n\n";

if ($ref1 || $ref2) {
    $body .= "--- BUSINESS REFERENCES ---\n";
    if ($ref1) $body .= "Reference 1: {$ref1}\n";
    if ($ref2) $body .= "Reference 2: {$ref2}\n";
    $body .= "\n";
}

// ── Handle Photo Upload ───────────────────────────────────────
$photo_path = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/../assets/uploads/join/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $safe_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['photo']['name']));
    $dest = $upload_dir . $safe_name;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
        $photo_path = 'assets/uploads/join/' . $safe_name;
    }

    $fname = basename($_FILES['photo']['name']);
    $fsize = round($_FILES['photo']['size'] / 1024, 1);
    $body .= "--- PROFESSIONAL PHOTO ---\n";
    $body .= "File: {$fname} ({$fsize} KB)\n";
    $body .= "(Please request the photo file from the applicant if needed)\n";
}

// ── Save to Database ──────────────────────────────────────────
$db_saved = false;
if ($db_connected) {
    try {
        $stmt = $pdo->prepare("INSERT INTO submissions_join
            (full_name, phone, email, business_name, category, business_age, office, dob, other_network, photo_path)
            VALUES (:full_name, :phone, :email, :business_name, :category, :business_age, :office, :dob, :other_network, :photo_path)");
        $stmt->execute([
            ':full_name'     => $full_name,
            ':phone'         => $phone,
            ':email'         => $email,
            ':business_name' => $business_name,
            ':category'      => $category,
            ':business_age'  => $business_age,
            ':office'        => $office,
            ':dob'           => $dob,
            ':other_network' => $other_network ?: null,
            ':photo_path'    => $photo_path,
        ]);
        $db_saved = true;
    } catch (PDOException $e) {
        error_log("submissions_join INSERT failed: " . $e->getMessage());
    }
}

// ── Mail Headers & Send ───────────────────────────────────────
$headers  = "From: BLF Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'blf.in') . ">\r\n";
$headers .= "Reply-To: {$full_name} <{$email}>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . PHP_VERSION . "\r\n";

// Best-effort mail send (does not block redirect success)
@mail($to, $subject, $body, $headers);

if ($db_saved) {
    header('Location: ../pages/join.php?status=success');
} else {
    header('Location: ../pages/join.php?status=error');
}
exit;

