<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BLF Application Flow — Dashboard showcasing all major features including user profiles, analytics, and performance metrics.">
    <title>BLF Application Flow — Dashboard</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="header-style.css">
</head>
<body>

    <!-- ── Sticky Header ── -->
    <?php include 'header.php'; ?>

    <!-- ── Page Wrapper ── -->
    <div class="page-wrapper">

        <!-- Hero Title -->
        <div class="content-header">
            <h2>BLF Application Dashboard</h2>
            <p class="subtitle">A complete walkthrough of key features powering BLF members' networking success<        <!-- ══════════════════════════════════════════
             PAGE GROUP: DASHBOARD
             Add more .page-group blocks below for
             additional pages (Reports, Members, etc.)
             ══════════════════════════════════════════ -->
        <div class="page-group">

            <!-- Group Header Label -->
            <div class="page-group-header">
                <div class="page-group-icon">⬡</div>
                <div>
                    <h2 class="page-group-title">Dashboard</h2>
                    <p class="page-group-sub">6 key sections · BLF Member Hub</p>
                </div>
                <div class="page-group-count">6 Sections</div>
            </div>

            <!-- 6 Dashboard Sections -->
            <div class="main-container">

                <!-- 1. User Profile -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-user-info.jpeg" alt="User Profile &amp; Performance Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 01 &nbsp; Profile</span>
                        <h3>User Profile &amp; Performance<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>Centralized profile snapshot for all BLF members.</li>
                            <li>Displays key performance indicators like meetings and referrals.</li>
                            <li>Tracks cumulative revenue contributed to the group.</li>
                            <li>Provides a real-time snapshot of individual networking impact.</li>
                        </ul>
                    </div>
                </div>

                <!-- 2. Upcoming Events -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-upcoming section.jpeg" alt="Upcoming Events Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 02 &nbsp; Events</span>
                        <h3>Upcoming Events Section<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>A scheduling hub for tracking future BLF engagements.</li>
                            <li>Tracks field visits and professional group meetings.</li>
                            <li>Includes personal milestones like birthdays and anniversaries.</li>
                            <li>Ensures members stay organized with an integrated calendar.</li>
                        </ul>
                    </div>
                </div>

                <!-- 3. Punch Data -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-punch-data-section.jpeg" alt="Punch Data Management Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 03 &nbsp; Punch Data</span>
                        <h3>Punch Data Management<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>Interactive tool for logging daily professional actions.</li>
                            <li>Log Business Acknowledgments and Referrals instantly.</li>
                            <li>Record P2P interactions to maintain group visibility.</li>
                            <li>Allows for seamless scheduling of future tasks.</li>
                        </ul>
                    </div>
                </div>

                <!-- 4. Analytics -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-fileter-section.jpeg" alt="Performance Analytics Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 04 &nbsp; Analytics</span>
                        <h3>Performance Analytics<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>Sophisticated analysis tool with flexible filtering options.</li>
                            <li>View performance history across 3, 6, or 12-month periods.</li>
                            <li>Evaluate the financial value of networking and Thank You notes.</li>
                            <li>Identify trends in group contributions and reciprocal business.</li>
                        </ul>
                    </div>
                </div>

                <!-- 5. Monthly Tracking -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-monthly-tracking-section.jpeg" alt="Monthly Tracking Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 05 &nbsp; Tracking</span>
                        <h3>Monthly Performance Metrics<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>High-level monthly scorecard for balance tracking.</li>
                            <li>Monitors referrals exchanged and P2P meetings completed.</li>
                            <li>Tracks reciprocal business activity within the family group.</li>
                            <li>Visualizes monthly goals versus actual performance.</li>
                        </ul>
                    </div>
                </div>

                <!-- 6. Quick Actions -->
                <div class="dashboard-row">
                    <div class="card-screenshot">
                        <img src="dashboard-quich-action.jpeg" alt="Quick Actions Screenshot">
                    </div>
                    <div class="card-info">
                        <span class="section-badge">✦ 06 &nbsp; Actions</span>
                        <h3>Quick Actions Section<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>Streamlined navigation menu for rapid task access.</li>
                            <li>One-click shortcuts for submitting referrals and TYFCB.</li>
                            <li>Manage group settings and interact with the media gallery.</li>
                            <li>Reduces friction for daily app interactions.</li>
                        </ul>
                    </div>
                </div>

            </div><!-- /.main-container -->


        </div><!-- /.page-group: Dashboard -->

        <!-- ══════════════════════════════════════════
             PAGE GROUP: MENU
             ══════════════════════════════════════════ -->
        <div class="page-group">

            <!-- Group Header Label -->
            <div class="page-group-header">
                <div class="page-group-icon">☰</div>
                <div>
                    <h2 class="page-group-title">Menu</h2>
                    <p class="page-group-sub">7 key options · User Controls & Support</p>
                </div>
                <div class="page-group-count">7 Options</div>
            </div>

            <!-- Menu Section Card -->
            <div class="main-container">
                <div class="dashboard-row">

                    <!-- Screenshot -->
                    <div class="card-screenshot">
                        <img src="menu-section.jpeg" alt="Menu Section Screenshot">
                    </div>

                    <!-- Info -->
                    <div class="card-info">
                        <span class="section-badge">✦ 01 &nbsp; Menu</span>
                        <h3>Menu Options Overview<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>🎫 <strong>Raise a Ticket</strong> — Submit concerns or issues to admin directly from the app for quick resolution.</li>
                            <li>🔔 <strong>Notification Settings</strong> — Personalise your own alerts; completely private and visible only to you.</li>
                            <li>⭐ <strong>Feedback & Testimonials</strong> — Share your experience and review the BLF platform.</li>
                            <li>🏢 <strong>About Us</strong> — Learn about BLF's mission, vision, and the team behind the platform.</li>
                            <li>📄 <strong>Terms & Services</strong> — Review the platform's terms of use and conditions of membership.</li>
                            <li>🔒 <strong>Privacy Policy</strong> — Understand how your data is stored, used, and protected.</li>
                            <li>🚪 <strong>Logout</strong> — Securely sign out of your BLF account.</li>
                        </ul>
                    </div>

                </div>
            </div><!-- /.main-container -->

        </div><!-- /.page-group: Menu -->

        <!-- ══════════════════════════════════════════
             PAGE GROUP: USER PROFILE
             ══════════════════════════════════════════ -->
        <div class="page-group">

            <!-- Group Header Label -->
            <div class="page-group-header">
                <div class="page-group-icon">👤</div>
                <div>
                    <h2 class="page-group-title">User Profile</h2>
                    <p class="page-group-sub">6 key settings · Personal & Business Information</p>
                </div>
                <div class="page-group-count">6 Settings</div>
            </div>

            <!-- User Profile Section Card -->
            <div class="main-container">
                <div class="dashboard-row">

                    <!-- Screenshot -->
                    <div class="card-screenshot">
                        <img src="user-profile-section.jpeg" alt="User Profile Section Screenshot">
                    </div>

                    <!-- Info -->
                    <div class="card-info">
                        <span class="section-badge">✦ 01 &nbsp; Profile Settings</span>
                        <h3>User Profile Management<span class="accent-dot"></span></h3>
                        <div class="divider"></div>
                        <ul class="points-list">
                            <li>🏢 <strong>Business Information</strong> — Add and manage your company name, industry, and business details.</li>
                            <li>📍 <strong>Address</strong> — Keep your business and personal address updated for group records.</li>
                            <li>📞 <strong>Contact Details</strong> — Manage phone numbers and email for seamless member communication.</li>
                            <li>✍️ <strong>Bio</strong> — Write a short professional bio to introduce yourself to the BLF community.</li>
                            <li>⚙️ <strong>Account Settings</strong> — Configure preferences, privacy options, and app behaviour settings.</li>
                            <li>🔑 <strong>Update Username & Password</strong> — Securely change your login credentials at any time.</li>
                        </ul>
                    </div>

                </div>
            </div><!-- /.main-container -->


        </div><!-- /.page-group: User Profile -->

        <!-- ══════════════════════════════════════════
             CLOSING SECTION — Thank You
             ══════════════════════════════════════════ -->
        <div class="closing-section">
            <div class="closing-inner">

                <!-- Decorative top glow line -->
                <div class="closing-glow-line"></div>

                <!-- Icon -->
                <div class="closing-icon">✦</div>

                <!-- Main message -->
                <h2 class="closing-title">Thank You for Exploring BLF</h2>
                <p class="closing-sub">
                    Every feature shown here is crafted to empower your networking journey —
                    helping BLF members <strong>connect, grow, and thrive together.</strong>
                </p>

            </div>
        </div><!-- /.closing-section -->

        <!-- Premium Footer -->
        <footer class="page-footer">

            <!-- Top divider line -->
            <div class="footer-divider"></div>

            <div class="footer-inner">

                <!-- Left: copyright -->
                <div class="footer-copy">
                    <span class="footer-logo-mark">⬡</span>
                    <span>&copy; <?php echo date('Y'); ?> <strong>BLF Application Flow</strong> &mdash; All rights reserved.</span>
                </div>

                <!-- Right: credit button -->
                <div class="footer-credit">
                    <span class="footer-credit-label">Designed &amp; Developed by</span>
                    <a href="https://codespazio.com" target="_blank" rel="noopener noreferrer" class="footer-credit-btn">
                        <span class="footer-credit-dot"></span>
                        Codespazio Solutions Pvt Ltd
                        <span class="footer-credit-arrow">↗</span>
                    </a>
                </div>

            </div>

        </footer>

    </div><!-- /.page-wrapper -->

</body>
</html>