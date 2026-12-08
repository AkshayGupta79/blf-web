# Business Leaders Forum (BLF) — Website

A lightweight, dependency-free website for the Business Leaders Forum (BLF), a non-profit referral-based business networking organization. Built with PHP, CSS, and vanilla JavaScript, ready to be hosted on any shared web hosting provider (such as Hostinger) running Apache/PHP.

## Project Structure

```
BLF/
├── index.php                  # Home page (includes header and footer)
├── .htaccess                  # Apache server configuration (security headers & redirects)
├── README.md
├── .gitignore
├── includes/                  # Shared page layout templates
│   ├── header.php             # Shared header & navigation menu
│   └── footer.php             # Shared footer, FAB menu, and common scripts
├── pages/                     # Inner pages of the website
│   ├── about.php
│   ├── blogs.php
│   ├── contact.php            # Contact form
│   ├── founders.php
│   ├── join.php               # Membership application form
│   ├── members.php            # Member directory & criteria
│   ├── networking.php         # Member networking tips
│   ├── team.php               # Core & leadership teams
│   └── visitor.php            # Visitor registration form
├── php/                       # Server-side form handlers
│   ├── contact.php            # Contact form email handler
│   ├── join.php               # Join form email/upload handler
│   └── visitor.php            # Visitor registration handler
└── assets/
    ├── css/styles.css         # Styling system
    └── images/
        ├── Logo.jpeg
        └── team/              # Team and founders headshots
```

## Running Locally

To run the site locally, you can use any local Apache/PHP server environment like **XAMPP**, **MAMP**, or **WampServer**:
1. Copy or clone the project directory into your web root (e.g. `c:/xampp/htdocs/blf-website`).
2. Start the Apache service.
3. Access the site in your browser at `http://localhost/blf-website/`.

Alternatively, if you have PHP installed globally, you can run PHP's built-in server from the project directory:
```bash
php -S localhost:8000
```

## Deployment to Shared Hosting (e.g. Hostinger)

1. Upload the entire project directory contents to the root directory (usually `public_html`).
2. Make sure `.htaccess` is uploaded (it is a hidden file, so check hidden files visibility in your FTP/File Manager).
3. Ensure PHP's `mail()` function is active on your host to process form submissions.
