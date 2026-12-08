<?php
/*
 * php/get_announcements.php — API to fetch visible top announcements
 */
header('Content-Type: application/json');
require_once 'db.php';

$announcements = [];

if ($db_connected) {
    try {
        $stmt = $pdo->prepare("SELECT id, message_text FROM announcements WHERE is_visible = 1 ORDER BY sort_order ASC, id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($rows as $row) {
            $announcements[] = $row['message_text'];
        }
    } catch (PDOException $e) {
        error_log("Failed to fetch announcements: " . $e->getMessage());
    }
}

// Fallback if empty
if (empty($announcements)) {
    $announcements = [
        "Join our premium business networking forum today to scale your business collaboratively!",
        "Audited, 100% transparent non-profit networking community built on the spirit of Givers Gain.",
        "Meetings are held on the second Saturday of every month. Request a guest invitation today!"
    ];
}

echo json_encode($announcements);
?>
