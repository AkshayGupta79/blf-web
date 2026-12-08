<?php
/**
 * auth.php — Session guard for admin pages.
 * Include at the top of every admin page (except login.php / logout.php).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
