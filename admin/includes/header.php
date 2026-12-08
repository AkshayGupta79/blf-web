<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLF Admin Panel</title>
    <link rel="icon" href="../assets/images/Logo.jpeg" type="image/jpeg" />
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>

<!-- Mobile Toggle -->
<button class="mobile-toggle" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2>BLF</h2>
            <small>Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
                <span class="icon">📊</span> Dashboard
            </a>

            <div class="nav-section">Content</div>
            <a href="slides.php" class="<?= $current_page === 'slides.php' ? 'active' : '' ?>">
                <span class="icon">🖼️</span> Hero Slider (Home)
            </a>
            <a href="stats.php" class="<?= $current_page === 'stats.php' ? 'active' : '' ?>">
                <span class="icon">📈</span> Homepage Stats
            </a>
            <a href="journey.php" class="<?= $current_page === 'journey.php' ? 'active' : '' ?>">
                <span class="icon">🚀</span> How BLF Works
            </a>
            <a href="advantages.php" class="<?= $current_page === 'advantages.php' ? 'active' : '' ?>">
                <span class="icon">⭐</span> The BLF Advantage
            </a>
            <a href="about.php" class="<?= $current_page === 'about.php' ? 'active' : '' ?>">
                <span class="icon">📄</span> About Page Content
            </a>

            <div class="nav-section">People</div>
            <a href="founders.php" class="<?= $current_page === 'founders.php' ? 'active' : '' ?>">
                <span class="icon">👥</span> Our Founders
            </a>
            <a href="core_team.php" class="<?= $current_page === 'core_team.php' ? 'active' : '' ?>">
                <span class="icon">🏢</span> Core Team
            </a>
            <a href="leadership_team.php" class="<?= $current_page === 'leadership_team.php' ? 'active' : '' ?>">
                <span class="icon">👔</span> Leadership Team
            </a>

            <div class="nav-section">Features</div>
            <a href="networking.php" class="<?= $current_page === 'networking.php' ? 'active' : '' ?>">
                <span class="icon">🤝</span> Networking Tips
            </a>
            <a href="blogs.php" class="<?= $current_page === 'blogs.php' ? 'active' : '' ?>">
                <span class="icon">📝</span> Blogs
            </a>
            <a href="members.php" class="<?= $current_page === 'members.php' ? 'active' : '' ?>">
                <span class="icon">💎</span> Exclusive Members Page
            </a>
            <a href="exclusive_members.php" class="<?= $current_page === 'exclusive_members.php' ? 'active' : '' ?>">
                <span class="icon">📇</span> Members Directory
            </a>
            <a href="reviews.php" class="<?= $current_page === 'reviews.php' ? 'active' : '' ?>">
                <span class="icon">💬</span> Member Reviews
            </a>
            <a href="announcements.php" class="<?= $current_page === 'announcements.php' ? 'active' : '' ?>">
                <span class="icon">📣</span> Top Announcements
            </a>

            <div class="nav-section">Submissions</div>
            <a href="submissions_join.php" class="<?= $current_page === 'submissions_join.php' ? 'active' : '' ?>">
                <span class="icon">📩</span> Join BLF Submissions
            </a>
            <a href="submissions_visitor.php" class="<?= $current_page === 'submissions_visitor.php' ? 'active' : '' ?>">
                <span class="icon">🎟️</span> Visitor Pass Submissions
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php">
                <span>🚪</span> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
