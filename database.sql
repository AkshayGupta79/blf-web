-- BLF Website Database Schema
-- Generated from codebase queries for local (blf_db) and production setup

CREATE DATABASE IF NOT EXISTS `blf_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `blf_db`;

-- 1. Admin Users
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Home Hero Slides
CREATE TABLE IF NOT EXISTS `home_slides` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `eyebrow` VARCHAR(255) DEFAULT '',
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `image_url` VARCHAR(500) DEFAULT '',
  `button_text_1` VARCHAR(100) DEFAULT '',
  `button_link_1` VARCHAR(255) DEFAULT '',
  `button_text_2` VARCHAR(100) DEFAULT '',
  `button_link_2` VARCHAR(255) DEFAULT '',
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Journey Steps
CREATE TABLE IF NOT EXISTS `journey_steps` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `step_number` VARCHAR(20) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. BLF Advantages
CREATE TABLE IF NOT EXISTS `advantages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `advantage_text` TEXT NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Top Announcements
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `message_text` TEXT NOT NULL,
  `is_visible` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Page Contents (Key-Value CMS)
CREATE TABLE IF NOT EXISTS `page_contents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `content_key` VARCHAR(100) NOT NULL UNIQUE,
  `content_value` TEXT,
  `description` VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Founders
CREATE TABLE IF NOT EXISTS `founders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) DEFAULT '',
  `image_url` VARCHAR(500) DEFAULT '',
  `bio` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Team Members (Core & Leadership)
CREATE TABLE IF NOT EXISTS `team_members` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) DEFAULT '',
  `tag` VARCHAR(100) DEFAULT '',
  `team_type` ENUM('core', 'leadership') NOT NULL DEFAULT 'core',
  `image_url` VARCHAR(500) DEFAULT '',
  `bio` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Networking Tips
CREATE TABLE IF NOT EXISTS `networking_tips` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tip_number` VARCHAR(20) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Blogs
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) DEFAULT '',
  `excerpt` TEXT,
  `content` LONGTEXT,
  `image_url` VARCHAR(500) DEFAULT '',
  `published_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Exclusive Members Criteria
CREATE TABLE IF NOT EXISTS `exclusive_members_criteria` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `icon_svg` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Exclusive Members Info
CREATE TABLE IF NOT EXISTS `exclusive_members_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `icon_svg` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Exclusive Members Checklist
CREATE TABLE IF NOT EXISTS `exclusive_members_checklist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `text` TEXT NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Exclusive Members Directory
CREATE TABLE IF NOT EXISTS `exclusive_members_list` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `member_name` VARCHAR(255) NOT NULL,
  `business_name` VARCHAR(255) NOT NULL,
  `business_category` VARCHAR(255) DEFAULT '',
  `message` TEXT,
  `picture_path` VARCHAR(500) DEFAULT NULL,
  `is_visible` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Member Reviews
CREATE TABLE IF NOT EXISTS `member_reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `member_name` VARCHAR(255) NOT NULL,
  `group_name` VARCHAR(255) DEFAULT '',
  `business_name` VARCHAR(255) DEFAULT '',
  `business_category` VARCHAR(255) DEFAULT '',
  `review_message` TEXT NOT NULL,
  `picture_path` VARCHAR(500) DEFAULT NULL,
  `status` ENUM('visible', 'hidden') NOT NULL DEFAULT 'hidden',
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Join Membership Submissions
CREATE TABLE IF NOT EXISTS `submissions_join` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `business_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(255) NOT NULL,
  `business_age` VARCHAR(100) DEFAULT '',
  `office` VARCHAR(255) DEFAULT '',
  `dob` VARCHAR(50) DEFAULT '',
  `other_network` VARCHAR(255) DEFAULT NULL,
  `photo_path` VARCHAR(500) DEFAULT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Visitor Pass Submissions
CREATE TABLE IF NOT EXISTS `submissions_visitor` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(255) NOT NULL,
  `business_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(255) NOT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `experience` VARCHAR(100) DEFAULT '',
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `referral` VARCHAR(255) DEFAULT NULL,
  `address` TEXT,
  `other_network` VARCHAR(255) DEFAULT NULL,
  `photo_path` VARCHAR(500) DEFAULT NULL,
  `screenshot_path` VARCHAR(500) DEFAULT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default admin user (username: admin / password: admin123)
INSERT IGNORE INTO `admin_users` (`username`, `password_hash`) VALUES
('admin', '$2y$12$wcqiIECk5MFA7c16o2EPoOo0MLhiklbn7oSmFqRlmTxJFq1trs1KG');

-- Seed homepage statistics keys for admin/stats.php
INSERT IGNORE INTO `page_contents` (`content_key`, `content_value`, `description`) VALUES
('home_stats_kicker', 'BLF IMPACT', 'Homepage stats section kicker'),
('home_stats_title', 'Growing Together Through Trust & Referrals', 'Homepage stats section title'),
('home_stats_left_title', 'Structured Referral Ecosystem', 'Homepage stats left column heading'),
('home_stats_left_text', 'Every chapter operates with one-member-per-category exclusivity, ensuring focused collaboration and zero internal competition.', 'Homepage stats left column text'),
('home_stats_right_title', 'Transparent & Member-Driven', 'Homepage stats right column heading'),
('home_stats_right_text', 'As a registered non-profit organization, BLF reinvests 100% of resources into member growth, events, and community impact.', 'Homepage stats right column text'),
('home_stat_1_number', '150', 'Stat card 1 target number'),
('home_stat_1_label', 'Active Leaders', 'Stat card 1 label'),
('home_stat_1_suffix', '+', 'Stat card 1 suffix'),
('home_stat_1_description', 'Vetted business owners and decision-makers across diverse industries.', 'Stat card 1 description'),
('home_stat_2_number', '1200', 'Stat card 2 target number'),
('home_stat_2_label', 'Vetted Referrals', 'Stat card 2 label'),
('home_stat_2_suffix', '+', 'Stat card 2 suffix'),
('home_stat_2_step', '25', 'Stat card 2 animation step'),
('home_stat_2_description', 'Warm business introductions exchanged between trusted chapter members.', 'Stat card 2 description'),
('home_stat_3_number', '100', 'Stat card 3 target number'),
('home_stat_3_label', 'Non-Profit Reinvestment', 'Stat card 3 label'),
('home_stat_3_suffix', '%', 'Stat card 3 suffix'),
('home_stat_3_description', 'Every rupee goes directly back into member chapters, learning, and growth.', 'Stat card 3 description'),
('home_stat_4_number', '100', 'Stat card 4 target number'),
('home_stat_4_label', 'Audited Transparency', 'Stat card 4 label'),
('home_stat_4_suffix', '%', 'Stat card 4 suffix'),
('home_stat_4_description', 'Clean, accountable governance with annual audits and member oversight.', 'Stat card 4 description');
