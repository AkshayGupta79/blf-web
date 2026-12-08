<?php
/*
 * php/submit_review.php — BLF Member Review Submission Handler
 * Accepts AJAX POST from index.php and saves review to database.
 */

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// ── Collect and Sanitise Inputs ──────────────────────────────
$member_name       = htmlspecialchars(strip_tags(trim($_POST['member_name'] ?? '')));
$group_name        = htmlspecialchars(strip_tags(trim($_POST['group_name'] ?? '')));
$business_name     = htmlspecialchars(strip_tags(trim($_POST['business_name'] ?? '')));
$business_category = htmlspecialchars(strip_tags(trim($_POST['business_category'] ?? '')));
$review_message    = htmlspecialchars(strip_tags(trim($_POST['review_message'] ?? '')));

// ── Validate Required Fields ──────────────────────────────────
if (empty($member_name) || empty($group_name) || empty($business_name) || empty($business_category) || empty($review_message)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
    exit;
}

// ── Handle Member Photo Upload ───────────────────────────────
$picture_path = null;
if (isset($_FILES['member_picture']) && $_FILES['member_picture']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/../assets/uploads/reviews/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_info = pathinfo($_FILES['member_picture']['name']);
    $ext = strtolower($file_info['extension'] ?? '');
    
    // Validate file extension
    $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed_exts)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file format. Allowed formats: JPG, JPEG, PNG, WEBP, GIF.']);
        exit;
    }

    // Validate file size (limit to 5MB)
    if ($_FILES['member_picture']['size'] > 5 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'File size exceeds 5MB limit.']);
        exit;
    }

    $safe_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['member_picture']['name']));
    $dest = $upload_dir . $safe_name;

    if (move_uploaded_file($_FILES['member_picture']['tmp_name'], $dest)) {
        $picture_path = 'assets/uploads/reviews/' . $safe_name;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload image.']);
        exit;
    }
}

// ── Save to Database ──────────────────────────────────────────
if ($db_connected) {
    try {
        $stmt = $pdo->prepare("INSERT INTO member_reviews 
            (member_name, group_name, business_name, business_category, review_message, picture_path, status)
            VALUES (:member_name, :group_name, :business_name, :business_category, :review_message, :picture_path, 'hidden')");
        
        $stmt->execute([
            ':member_name'       => $member_name,
            ':group_name'        => $group_name,
            ':business_name'     => $business_name,
            ':business_category' => $business_category,
            ':review_message'    => $review_message,
            ':picture_path'      => $picture_path
        ]);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you! Your review has been submitted successfully and is pending admin approval.'
        ]);
        exit;
    } catch (PDOException $e) {
        error_log("member_reviews INSERT failed: " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Database error. Please try again later.']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database connection offline.']);
    exit;
}
