<?php
/*
 * php/contact.php — BLF Contact Form Handler
 * Accepts POST from pages/contact.php and sends an email to hello@blf.in
 */

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/contact.php');
    exit;
}

// ── Collect & Sanitise Input ─────────────────────────────────
$name     = htmlspecialchars(strip_tags(trim($_POST['name']     ?? '')));
$category = htmlspecialchars(strip_tags(trim($_POST['category'] ?? '')));
$contact  = htmlspecialchars(strip_tags(trim($_POST['contact']  ?? '')));
$message  = htmlspecialchars(strip_tags(trim($_POST['message']  ?? '')));

// ── Basic Validation ─────────────────────────────────────────
if (empty($name) || empty($contact)) {
    header('Location: ../pages/contact.php?status=error&msg=missing');
    exit;
}

// ── Build Email Body ─────────────────────────────────────────
$to      = 'hello@blf.in';
$subject = 'BLF Contact Enquiry';

$body  = "=== BLF Contact Enquiry ===\n\n";
$body .= "Name: {$name}\n";
if ($category) $body .= "Business Category: {$category}\n";
$body .= "Phone / Email: {$contact}\n";
if ($message)  $body .= "\nMessage:\n{$message}\n";

// ── Mail Headers ─────────────────────────────────────────────
$headers  = "From: BLF Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'blf.in') . ">\r\n";
$headers .= "Reply-To: {$contact}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . PHP_VERSION . "\r\n";

// ── Send & Redirect ──────────────────────────────────────────
if (mail($to, $subject, $body, $headers)) {
    header('Location: ../pages/contact.php?status=success');
} else {
    header('Location: ../pages/contact.php?status=error');
}
exit;
