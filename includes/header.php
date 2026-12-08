<?php
/*
 * includes/header.php — BLF shared header
 *
 * Variables expected (set in each page BEFORE including this file):
 *   $page_title   string  — <title> text
 *   $page_desc    string  — meta description
 *   $current_page string  — page slug for aria-current (e.g. 'about', 'home')
 *   $base_path    string  — '' for root pages, '../' for pages/ subfolder
 *   $pages_path   string  — 'pages/' for root, '' for pages/ subfolder
 */
$base_path    = isset($base_path)    ? $base_path    : '';
$pages_path   = isset($pages_path)   ? $pages_path   : '';
$current_page = isset($current_page) ? $current_page : '';
$page_title   = isset($page_title)   ? htmlspecialchars($page_title)
                                     : 'BLF | Business Leaders Forum';
$page_desc    = isset($page_desc)    ? htmlspecialchars($page_desc)
                                     : 'Business Leaders Forum (BLF) is a non-profit registered business networking organization built on the spirit of Givers Gain. Know. Connect. Grow.';

$_nav_items = [
    ['slug' => 'home',       'href' => $base_path . 'index.php',       'label' => 'Home'],
    ['slug' => 'about',      'href' => $pages_path . 'about.php',      'label' => 'About'],
    ['slug' => 'founders',   'href' => $pages_path . 'founders.php',   'label' => 'Our Founders'],
    ['slug' => 'team',       'href' => $pages_path . 'team.php',       'label' => 'Core Team'],
    ['slug' => 'networking', 'href' => $pages_path . 'networking.php', 'label' => 'Networking Tips'],
    ['slug' => 'members',    'href' => $pages_path . 'members.php',    'label' => 'Exclusive Members'],
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_desc; ?>" />
    <link rel="icon" href="<?php echo $base_path; ?>assets/images/Logo.jpeg" type="image/jpeg" />
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin />
        <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/styles.css?v=3.0" />
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="<?php echo $base_path; ?>index.php" aria-label="BLF home">
        <img src="<?php echo $base_path; ?>assets/images/Logo.jpeg" alt="Business Leaders Forum logo" />
        <span>
          <strong></strong>
          <strong>Business Leaders Forum</strong>
          <small>Connect, Collaborate & Grow Together</small>
        </span>
      </a>
      <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <nav class="site-nav" aria-label="Main navigation">
        <?php foreach ($_nav_items as $_ni): ?>
        <a href="<?php echo htmlspecialchars($_ni['href']); ?>"<?php
            echo ($current_page === $_ni['slug']) ? ' aria-current="page"' : ''; ?>><?php
            echo htmlspecialchars($_ni['label']); ?></a>
        <?php endforeach; ?>
        <a class="nav-cta" href="<?php echo $pages_path; ?>contact.php"<?php
            echo ($current_page === 'contact') ? ' aria-current="page"' : ''; ?>>Contact Us</a>
      </nav>
    </header>

    <!-- Floating Blogs Button -->
    <div class="float-btn-blog-top">
      <a href="<?php echo $pages_path; ?>blogs.php" aria-label="BLF Blogs">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        <span>Blogs</span>
      </a>
    </div>

