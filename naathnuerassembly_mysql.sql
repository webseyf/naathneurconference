-- Naath Nuer Leadership Global Assembly MySQL / MariaDB Export
-- DirectAdmin / phpMyAdmin Compatible
-- Generated: 2026-11-24

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- --------------------------------------------------------
-- Table structure for table `migrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations`

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_11_19_000001_enhance_users_and_create_settings_and_logs', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_11_19_000002_create_pages_leadership_and_programmes', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_11_19_000003_create_conferences_and_registrations', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_11_19_000004_create_membership_documents_news_and_inquiries', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_11_25_000001_create_book_orders_table', 3);

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'media_department',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users`

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `department`, `is_active`, `last_login_at`) VALUES (1, 'Super Admin', 'admin@naathnuerassembly.com', NULL, '$2y$12$.bCyydj50Zzff6S/IH../.btbP/CUpxA6R5qP1VDEYFbGxfKQbdIW', 'keYEgCwZjE1errKklEUDS5eL2QwXSVLJgnT0Om2Bzm59vQ5CNk5aPm3Fgpkh', '2026-11-19 14:35:22', '2026-11-20 14:11:53', 'super_admin', '+251 956 364 099', 'Executive Office of Technology & Records', 1, '2026-11-20 14:11:53');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `department`, `is_active`, `last_login_at`) VALUES (2, 'President\'s Executive Desk', 'presidency@naathnuerassembly.com', NULL, '$2y$12$EBOg0r4xfWBgV4IBuSU7ku6t0T2cvfBrIN0FXwSEuQOnAt/WSiG7G', NULL, '2026-11-19 14:35:22', '2026-11-19 14:35:22', 'presidents_office', '+251 956 364 099', 'Office of the Founder and President', 1, NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `department`, `is_active`, `last_login_at`) VALUES (3, 'General Secretariat Office', 'secretary@naathnuerassembly.com', NULL, '$2y$12$MNddzZzxntpBmOsDE7CW3OEdEqHhmoHLrNe/tb79VlO5ZY4sW4YZC', NULL, '2026-11-19 14:35:23', '2026-11-19 14:35:23', 'general_secretary', '+251 956 364 099', 'Office of the General Secretary', 1, NULL);

-- --------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `sessions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cache`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cache_locks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `job_batches`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `failed_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `activity_logs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `website_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `website_settings`;
CREATE TABLE `website_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `website_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `website_settings`

INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (1, 'site_name', 'Naath Nuer Assembly', 'general', 'text', 'Site Name', '2026-11-19 14:35:20', '2026-11-25 13:34:49');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (2, 'site_acronym', 'NNLGA', 'general', 'text', 'Acronym', '2026-11-19 14:35:21', '2026-11-19 14:35:21');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (3, 'official_domain', 'https://www.naathnuerassembly.com', 'general', 'text', 'Official Domain', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (4, 'headquarters', 'Addis Ababa, Ethiopia', 'general', 'text', 'Headquarters', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (5, 'official_email', 'Nyajesusnyayecu@gmail.com', 'general', 'text', 'Official Email', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (6, 'official_phone', '+251 956 364 099', 'general', 'text', 'Official Phone', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (7, 'tagline', 'United in Leadership. Connected Through Heritage. Working for a Stronger Future.', 'general', 'text', 'Tagline', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (8, 'hero_intro', 'A global platform dedicated to leadership, unity, cultural heritage, community development and international cooperation.', 'general', 'text', 'Hero Intro', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (9, 'announcement_enabled', '1', 'general', 'text', 'Announcement Enabled', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (10, 'announcement_text', 'Official Notice: Upcoming General Conference on December 12, 2026 in Addis Ababa, Ethiopia. Delegate registration is open.', 'general', 'text', 'Announcement Text', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (11, 'announcement_link', '/conference', 'general', 'text', 'Announcement Link', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (12, 'indexing_enabled', '1', 'general', 'text', 'Indexing Enabled', '2026-11-19 14:35:21', '2026-11-20 18:56:26');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (13, 'meta_description_default', 'The official website of the Naath Nuer Leadership Global Assembly, sharing institutional information, leadership, heritage, programmes, conferences and opportunities for community engagement.', 'general', 'text', 'Meta Description Default', '2026-11-19 14:35:21', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (14, 'footer_copyright', '© 2026 Naath Nuer Leadership Global Assembly General Conference. All rights reserved.', 'general', 'text', 'Footer Copyright Notice', '2026-11-19 14:35:21', '2026-11-19 14:35:21');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (15, 'conference_city', 'Addis Ababa, Ethiopia', 'general', 'text', 'Conference City', '2026-11-19 17:54:08', '2026-11-19 17:54:08');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (17, 'conference_date', 'December 12, 2026', 'general', 'text', 'Conference Date', '2026-11-19 17:54:08', '2026-11-20 11:02:14');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (18, 'conference_title', 'Naath Nuer Leadership Global Assembly General Conference', 'general', 'text', 'Conference Title', '2026-11-20 11:01:45', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (19, 'conference_theme', 'Unity in Leadership, Heritage, and Future Development', 'general', 'text', 'Conference Theme', '2026-11-20 11:01:45', '2026-11-20 11:01:45');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (20, 'conference_venue', NULL, 'general', 'text', 'Conference Venue', '2026-11-24 10:55:05', '2026-11-25 13:37:07');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (21, 'google_site_verification', NULL, 'general', 'text', 'Google Site Verification', '2026-11-25 04:10:14', '2026-11-25 13:34:49');
INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES (22, 'bing_site_verification', NULL, 'general', 'text', 'Bing Site Verification', '2026-11-25 04:10:14', '2026-11-25 13:34:49');

-- --------------------------------------------------------
-- Table structure for table `institutional_pages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `institutional_pages`;
CREATE TABLE `institutional_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','pending_review','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `institutional_pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `institutional_pages`

INSERT INTO `institutional_pages` (`id`, `slug`, `title`, `subtitle`, `content`, `meta_title`, `meta_description`, `status`, `published_at`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (1, 'about', 'About the Assembly', 'Institutional Identity, Purpose and Stated Objectives', '<h3>Institutional Identity & Stated Purpose</h3>\n<p>The <strong>Naath Nuer Leadership Global Assembly General Conference</strong> provides an institutional platform dedicated to leadership development, community unity, cultural heritage preservation, social development, and international cooperation.</p>\n<p>Through structured dialogue, community consultation, and collective participation, the Assembly seeks to strengthen connections among Naath Nuer communities and international supporters across South Sudan, the Gambella region of Ethiopia, and the global diaspora.</p>\n\n<h3>Core Stated Objectives</h3>\n<ul>\n    <li><strong>Connecting Communities:</strong> Linking Naath Nuer communities and supporters internationally to foster mutual understanding and solidarity.</li>\n    <li><strong>Leadership and Good Governance:</strong> Promoting integrity, accountability, and ethical governance across community leadership structures.</li>\n    <li><strong>Unity and Community Cooperation:</strong> Encouraging harmony, collective welfare, and constructive engagement among community bodies.</li>\n    <li><strong>Cultural Heritage & Identity:</strong> Supporting the documentation, preservation, and education of Thok Nath language and traditions.</li>\n    <li><strong>Community Development:</strong> Facilitating initiatives that enhance socio-economic well-being, education, and healthcare awareness.</li>\n    <li><strong>Women’s & Youth Participation:</strong> Ensuring full, equitable engagement of women and youth in community decision-making.</li>\n    <li><strong>Peacebuilding & Humanitarian Cooperation:</strong> Supporting peaceful dispute resolution and coordinating with humanitarian partners.</li>\n    <li><strong>International Partnerships:</strong> Cultivating institutional relationships with international organizations and academic institutions.</li>\n    <li><strong>General Conferences:</strong> Convening international assemblies to address community challenges and chart strategic pathways.</li>\n</ul>\n\n<div class="p-4 my-6 bg-ivory rounded-lg border border-gold-300 text-sm">\n    <strong>Note on Institutional Documentation:</strong> The Assembly’s mission, vision, and operational bylaws are presented as working institutional drafts subject to ongoing formal review and adoption by the General Assembly.\n</div>', 'About Us | Naath Nuer Leadership Global Assembly', 'Learn about the mission, purpose, leadership, and core objectives of the Naath Nuer Leadership Global Assembly General Conference.', 'published', '2026-11-19 19:56:41', NULL, NULL, '2026-11-19 14:35:23', '2026-11-19 19:56:41');
INSERT INTO `institutional_pages` (`id`, `slug`, `title`, `subtitle`, `content`, `meta_title`, `meta_description`, `status`, `published_at`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (2, 'history-heritage', 'Naath/Nuer History & Heritage', 'Linguistic Identity, Cultural Legacy and Academic Documentation', '<h3>Who are the Naath?</h3>\n<p>The term <strong>Naath</strong> is the authentic self-designation used by the Nuer people to refer to themselves as a community. The language spoken across the community is known as <strong>Thok Nath</strong>.</p>\n<p>Geographically and historically, Naath communities have established deep ancestral roots across the plains of South Sudan and the Gambella region of western Ethiopia. Their history, social organization, language, and cultural resilience have earned international recognition in anthropological, historical, and linguistic scholarship.</p>\n\n<h3>Academic Research References</h3>\n<p>The Assembly is committed to factual, academically verified cultural representation that clearly distinguishes published scholarly research from oral tradition:</p>\n<ul>\n    <li><strong>Linguistic Studies:</strong> Tatiana Reid, <em>Nuer</em>, Journal of the International Phonetic Association, Cambridge University Press (2023/2024). <a href="https://doi.org/10.1017/S0025100323000191" target="_blank" class="text-primary-600 underline font-semibold">DOI: 10.1017/S0025100323000191</a>. This scholarship examines the intricate phonological and tonal structures of Thok Nath.</li>\n    <li><strong>Historical & Regional Integration:</strong> Shimels Ayele Yalew, <em>Efforts and Challenges of Integrating Peripheral Ethnic Groups into Ethiopia 1902–1974: The Case of Nuer/Naath</em>, Ethiopian Journal of Social Sciences, Bahir Dar University (2022). <a href="https://journals.bdu.edu.et/index.php/ejss/article/view/1036" target="_blank" class="text-primary-600 underline font-semibold">BDU EJSS Archive</a>.</li>\n</ul>\n\n<h3>Distinction Between People and Assembly History</h3>\n<p>The millennia-long cultural history of the Naath people must be distinguished from the organizational history of this specific Assembly. While the community’s heritage is timeless, the Assembly operates as a modern institutional vehicle designed to convene contemporary leadership dialogues. Full founding documentation of the Assembly will be published as institutional archives are formalized.</p>\n\n<h3>Heritage Preservation for Future Generations</h3>\n<p>Preserving Thok Nath for future generations—particularly youth growing up in diaspora communities across North America, Europe, Australia, and urban centers across Africa—remains an essential institutional focus area. The Assembly encourages cultural education, linguistic documentation, and scholarly exchange.</p>', 'History & Cultural Heritage | Naath Nuer Leadership Global Assembly', 'Fact-based, academically grounded cultural and linguistic background on the Naath (Nuer) community, language, and heritage preservation.', 'published', '2026-11-19 19:56:41', NULL, NULL, '2026-11-19 14:35:23', '2026-11-19 19:56:42');
INSERT INTO `institutional_pages` (`id`, `slug`, `title`, `subtitle`, `content`, `meta_title`, `meta_description`, `status`, `published_at`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (3, 'governance', 'Assembly Governance & Structure', 'Institutional Offices, Accountability, and Administrative Procedures', '<h3>Governance Principles</h3>\n<p>The Naath Nuer Leadership Global Assembly is committed to principles of transparent administration, collective consultation, ethical stewardship, and dedicated service to community advancement.</p>\n\n<h3>Executive Leadership Offices</h3>\n<ul>\n    <li><strong>Office of the Founder and President:</strong> Provides overarching leadership, institutional vision, and foreign institutional representation. Officeholder: <strong>Dr. Rebecca Nyajesus Nyayecu Duen</strong>.</li>\n    <li><strong>Office of the Deputy President:</strong> Supports executive governance, organizational continuity, and institutional coordination. Officeholder: <strong>Khoat Chuol Kuoth</strong>.</li>\n    <li><strong>General Secretariat:</strong> Oversees official administrative management, conference records, documentation, and institutional communications. Officeholder: <strong>James GokGok Pelpel</strong>.</li>\n</ul>\n\n<h3>Administrative Accountability</h3>\n<p>All official administrative actions, membership records, financial statements, and conference proceedings are subject to administrative review. Institutional bylaws, reporting procedures, and committee terms of reference are currently under systematic formalization to ensure high international standards.</p>', 'Governance & Structure | Naath Nuer Leadership Global Assembly', 'Explore the governance framework, executive leadership, and administrative accountability of the Naath Nuer Leadership Global Assembly.', 'published', '2026-11-19 19:56:41', NULL, NULL, '2026-11-19 14:35:23', '2026-11-19 19:56:42');
INSERT INTO `institutional_pages` (`id`, `slug`, `title`, `subtitle`, `content`, `meta_title`, `meta_description`, `status`, `published_at`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (4, 'privacy', 'Privacy Policy & Data Protection Notice', 'Commitment to User Confidentiality and Responsible Record Management', '<h3>1. Introduction</h3>\n<p>The Naath Nuer Leadership Global Assembly General Conference ("the Assembly", "we", "our") respects the privacy and confidentiality of delegates, members, applicants, and website visitors. This notice explains what information we collect, how it is handled, and the safeguards applied.</p>\n\n<h3>2. Information We Collect</h3>\n<p>We collect only the minimum information necessary to process conference delegate registrations, membership applications, and institutional inquiries:</p>\n<ul>\n    <li><strong>Conference Delegates:</strong> Full name, email address, telephone number, country of residence, and optional organizational affiliation.</li>\n    <li><strong>Membership Applicants:</strong> Full name, contact email, telephone, country, city, occupation, and statement of community intent.</li>\n    <li><strong>Contact Inquiries:</strong> Name, contact details, and message subject.</li>\n</ul>\n<p>We do not collect sensitive government identification numbers, financial account details, or passport numbers through our public website.</p>\n\n<h3>3. Purpose and Access Control</h3>\n<p>Information submitted is used strictly for conference administration, membership verification, and responding to inquiries. We enforce strict role-based access control inside our administration system. Specifically, financial administrators and media personnel are strictly restricted from accessing private membership records.</p>\n\n<h3>4. Data Retention and Inquiries</h3>\n<p>Records are retained in accordance with institutional governance requirements. To request clarification, record review, or updates regarding personal submissions, please contact our secretariat at <a href="mailto:Nyajesusnyayecu@gmail.com" class="text-primary-600 underline">Nyajesusnyayecu@gmail.com</a>.</p>\n\n<div class="p-4 my-4 bg-gray-50 border border-gray-200 text-xs text-gray-600 rounded">\n    <em>Draft Notice: This privacy policy is subject to ongoing review by the Assembly’s legal and administrative counsel.</em>\n</div>', 'Privacy Policy | Naath Nuer Leadership Global Assembly', 'Official privacy policy explaining how delegate and membership information is collected, protected, and processed by the Assembly.', 'published', '2026-11-19 19:56:41', NULL, NULL, '2026-11-19 14:35:23', '2026-11-19 19:56:42');

-- --------------------------------------------------------
-- Table structure for table `leadership_profiles`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `leadership_profiles`;
CREATE TABLE `leadership_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `office_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'executive',
  `biography` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsibilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `public_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `public_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `leadership_profiles`

INSERT INTO `leadership_profiles` (`id`, `name`, `position`, `office_category`, `biography`, `responsibilities`, `public_email`, `public_phone`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Dr. Rebecca Nyajesus Nyayecu Duen', 'Founder and President', 'presidency', 'Founder and President of the Naath Nuer Leadership Global Assembly General Conference. Providing executive leadership, institutional vision, and strategic direction for international community dialogue, governance, and unity.', 'Executive leadership of the Assembly, overall strategic direction, presiding over general conferences, and guiding global institutional engagement.', 'Nyajesusnyayecu@gmail.com', '+251 956 364 099', 'images/leaders/rebecca-nyajesus-hd.jpg', 1, 1, '2026-11-19 14:35:23', '2026-11-19 19:46:28');
INSERT INTO `leadership_profiles` (`id`, `name`, `position`, `office_category`, `biography`, `responsibilities`, `public_email`, `public_phone`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Khoat Chuol Kuoth', 'Deputy President', 'presidency', 'Deputy President of the Naath Nuer Leadership Global Assembly General Conference. Supporting executive oversight, organizational stability, and international delegation coordination.', 'Assisting the President in executive duties, institutional coordination, community liaison, and delegated executive assignments.', NULL, NULL, 'images/leaders/khoat-chuol.jpg', 2, 1, '2026-11-19 14:35:23', '2026-11-19 19:46:29');
INSERT INTO `leadership_profiles` (`id`, `name`, `position`, `office_category`, `biography`, `responsibilities`, `public_email`, `public_phone`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'James GokGok Pelpel', 'General Secretary', 'secretariat', 'General Secretary of the Naath Nuer Leadership Global Assembly General Conference. Managing official secretariat operations, institutional records, resolutions, and general administrative coordination.', 'Management of official Assembly records, conference resolutions, institutional documentation, administrative notifications, and secretariat correspondence.', NULL, NULL, 'images/leaders/gokgok-pelpel.jpg', 3, 1, '2026-11-19 14:35:23', '2026-11-19 19:46:29');

-- --------------------------------------------------------
-- Table structure for table `programmes`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `programmes`;
CREATE TABLE `programmes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `focus_area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `strategic_objectives` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','pending_review','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programmes_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `programmes`

INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (1, 'Leadership and Good Governance', 'leadership-and-good-governance', 'Governance', 'Fostering institutional integrity, leadership excellence, and collaborative decision-making across global community leadership.', 'The Assembly promotes structured leadership dialogues, consultative governance practices, and ethical community administration to ensure responsive representation across all constituencies.', '- Enhance leadership capabilities and public service ethics.\n- Establish regular forums for consultative governance and community accountability.\n- Strengthen institutional coordination among diaspora and regional leadership bodies.', 'published', 1, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (2, 'Unity and Community Cooperation', 'unity-and-community-cooperation', 'Community', 'Connecting Naath Nuer communities, diaspora organizations, and regional stakeholders in common purpose and solidarity.', 'Facilitating international bridge-building, diaspora integration, and coordinated social development initiatives that bring together community members regardless of geographical borders.', '- Maintain an active global directory and communication network.\n- Facilitate cross-regional community exchange initiatives.\n- Support collective welfare, social solidarity, and cooperative assistance.', 'published', 2, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (3, 'Cultural Heritage and Identity Preservation', 'cultural-heritage-and-identity', 'Heritage', 'Safeguarding Thok Nath linguistic heritage, documented historical knowledge, and authentic community traditions.', 'Dedicated to authentic linguistic documentation, oral history preservation, cultural education for youth, and collaboration with academic institutions researching Nuer language and history.', '- Support Thok Nath linguistic study and intergenerational language learning.\n- Document authentic oral traditions while preserving academic distinctions.\n- Partner with recognized researchers and cultural repositories.', 'published', 3, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (4, 'Women\'s and Youth Leadership', 'womens-and-youth-participation', 'Inclusion', 'Empowering women leaders and emerging youth through education, mentorship, and direct participation in Assembly governance.', 'Ensuring women and young people are central decision-makers in all Assembly conferences, educational committees, and community leadership programmes.', '- Expand youth leadership mentorship and professional development.\n- Institutionalize women\'s advisory desks in Assembly proceedings.\n- Facilitate higher education scholarships and community academic forums.', 'published', 4, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (5, 'Peacebuilding and Humanitarian Cooperation', 'peacebuilding-and-humanitarian-cooperation', 'Peacebuilding', 'Supporting non-violent dispute resolution, community reconciliation, and cooperative humanitarian support.', 'Engaging with community elders, international humanitarian organizations, and regional stakeholders to advance peaceful coexistence and humanitarian relief coordination.', '- Facilitate community-level dialogue and conflict resolution workshops.\n- Coordinate humanitarian assessments with international partners.\n- Promote peaceful coexistence and mutual respect across neighboring communities.', 'published', 5, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `programmes` (`id`, `title`, `slug`, `focus_area`, `summary`, `description`, `strategic_objectives`, `status`, `display_order`, `created_at`, `updated_at`) VALUES (6, 'International Partnerships and Institutional Engagement', 'international-partnerships', 'Partnerships', 'Building credible institutional ties with international bodies, NGOs, academic institutions, and multilateral partners.', 'Developing transparent, mutual-benefit partnerships that support sustainable community development, educational capacity, and international visibility.', '- Establish liaison channels with international non-governmental organizations.\n- Collaborate with academic institutions on linguistic and historical research.\n- Promote transparent institutional cooperation guidelines.', 'published', 6, '2026-11-19 14:35:23', '2026-11-19 14:35:23');

-- --------------------------------------------------------
-- Table structure for table `conferences`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `conferences`;
CREATE TABLE `conferences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `edition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `venue` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('upcoming','ongoing','completed','postponed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `registration_open` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conferences_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `conferences`

INSERT INTO `conferences` (`id`, `title`, `slug`, `edition`, `theme`, `start_date`, `end_date`, `location`, `venue`, `description`, `status`, `registration_open`, `is_featured`, `created_at`, `updated_at`) VALUES (1, 'Naath Nuer Leadership Global Assembly General Conference', 'general-conference-2026', '2026 General Conference', 'Unity in Leadership, Heritage, and Future Development', '2026-12-12 00:00:00', '2026-12-14 00:00:00', 'Addis Ababa, Ethiopia', 'Addis Ababa, Ethiopia', 'The premier international convening of Naath Nuer community leadership, delegates, scholars, and institutional partners, focusing on leadership development, good governance, community cooperation, cultural preservation, and strategic international partnerships.', 'upcoming', 1, 1, '2026-11-19 14:35:23', '2026-11-25 13:34:18');
INSERT INTO `conferences` (`id`, `title`, `slug`, `edition`, `theme`, `start_date`, `end_date`, `location`, `venue`, `description`, `status`, `registration_open`, `is_featured`, `created_at`, `updated_at`) VALUES (2, 'Assembly Community Conference (Gambella Region Draft)', 'gambella-conference-draft-2026', 'Draft Regional Record', 'Regional Community Dialogue & Leadership Consultations', '2026-10-12 00:00:00', '2026-10-13 00:00:00', 'Gambella Region, Ethiopia', 'Regional Assembly Venue (Pending client confirmation)', 'Draft historical record based on preliminary community announcement. Retained internally in administrative drafts pending official institutional verification and documentation.', 'completed', 0, 0, '2026-11-19 14:35:23', '2026-11-19 14:35:23');

-- --------------------------------------------------------
-- Table structure for table `conference_agendas`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `conference_agendas`;
CREATE TABLE `conference_agendas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conference_id` bigint(20) unsigned NOT NULL,
  `day_number` int(11) NOT NULL DEFAULT 1,
  `session_date` date DEFAULT NULL,
  `start_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `speaker_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `venue_room` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `conference_speakers`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `conference_speakers`;
CREATE TABLE `conference_speakers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conference_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `delegate_registrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `delegate_registrations`;
CREATE TABLE `delegate_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conference_id` bigint(20) unsigned NOT NULL,
  `reference_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delegate_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General Delegate',
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('pending','approved','rejected','attended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `delegate_registrations_reference_no_unique` (`reference_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `delegate_registrations`

INSERT INTO `delegate_registrations` (`id`, `conference_id`, `reference_no`, `full_name`, `email`, `telephone`, `country`, `organization`, `delegate_category`, `message`, `privacy_consent`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES (1, 1, 'CONF-2026-45B81', 'Seyfadin Abdela Kedir', 'seyfadinabd50@gmail.com', '+251921086404', 'Ethiopia', 'Ethiopia Real Estates', 'General Delegate', 'just testing the website by developer', 1, 'approved', NULL, '2026-11-20 11:03:15', '2026-11-20 11:03:42');

-- --------------------------------------------------------
-- Table structure for table `membership_categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `membership_categories`;
CREATE TABLE `membership_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eligibility_criteria` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `benefits` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fee_display` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'To be announced upon Assembly formal adoption',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `membership_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `membership_categories`

INSERT INTO `membership_categories` (`id`, `name`, `slug`, `description`, `eligibility_criteria`, `benefits`, `fee_display`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'General Assembly Delegate Member', 'general-delegate-member', 'Individual membership for community members and advocates dedicated to supporting the Assembly’s mission and conference deliberations.', 'Open to adult members and supporters of the Naath Nuer global community who subscribe to the principles of unity, good governance, and cultural preservation.', 'Access to Assembly communiqués, participation in public sessions of the General Conference, and voting eligibility in designated member forums as determined by the Assembly charter.', 'To be formally determined by Assembly governance upon constitutional ratification', 1, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `membership_categories` (`id`, `name`, `slug`, `description`, `eligibility_criteria`, `benefits`, `fee_display`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Institutional & Community Organization Affiliate', 'institutional-affiliate', 'Affiliate status for registered community associations, diaspora cultural groups, and mutual-aid societies.', 'Recognized community organizations, diaspora associations, and non-profit cultural bodies sharing the Assembly’s community development goals.', 'Organizational representation in conference sessions, joint initiative consultation, and institutional listing in the Assembly community directory.', 'Subject to institutional charter guidelines', 1, '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `membership_categories` (`id`, `name`, `slug`, `description`, `eligibility_criteria`, `benefits`, `fee_display`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'Youth and Academic Scholar Member', 'youth-academic-member', 'Special participation tier for students, emerging youth leaders, and researchers engaging in linguistic and cultural studies.', 'Students, researchers, and young community leaders aged 18–35 with an active commitment to educational advancement and heritage preservation.', 'Participation in youth leadership symposia, research collaboration opportunities, and capacity-building workshops.', 'Complimentary or nominal registration upon verification', 1, '2026-11-19 14:35:23', '2026-11-19 14:35:23');

-- --------------------------------------------------------
-- Table structure for table `membership_applications`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `membership_applications`;
CREATE TABLE `membership_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statement_of_intent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('pending','under_review','approved','rejected','suspended','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `membership_applications_reference_no_unique` (`reference_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `members`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint(20) unsigned DEFAULT NULL,
  `membership_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive','suspended','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `joined_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_membership_no_unique` (`membership_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `documents`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `documents`;
CREATE TABLE `documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
  `file_mime` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `download_count` int(10) unsigned NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `documents_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `news_categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `news_categories`;
CREATE TABLE `news_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_categories`

INSERT INTO `news_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES (1, 'Assembly Communiqués & Notices', 'assembly-notices', '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `news_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES (2, 'General Conference Updates', 'conference-updates', '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `news_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES (3, 'Cultural Heritage & Language', 'heritage-and-culture', '2026-11-19 14:35:23', '2026-11-19 14:35:23');
INSERT INTO `news_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES (4, 'Community Initiatives', 'community-initiatives', '2026-11-19 14:35:23', '2026-11-19 14:35:23');

-- --------------------------------------------------------
-- Table structure for table `news_articles`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `news_articles`;
CREATE TABLE `news_articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Secretariat Information Bureau',
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General Secretary',
  `status` enum('draft','pending_review','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_articles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `news_articles`

INSERT INTO `news_articles` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_name`, `department`, `status`, `is_featured`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES (1, 2, 'Preparations Underway in Addis Ababa for December 12, 2026 General Conference', 'preparations-underway-addis-ababa-dec-2026-conference', 'The Assembly Secretariat in Addis Ababa confirms logistical milestones and opens international delegate accreditation for the December 12 convening.', '<p>The Secretariat of the <strong>Naath Nuer Leadership Global Assembly General Conference</strong> has formally announced that organizational arrangements for the upcoming December 12, 2026 gathering in Addis Ababa, Ethiopia are progressing smoothly.</p><p>Delegates representing community associations across South Sudan, the Gambella regional state of Ethiopia, and the global diaspora in North America, Europe, Australia, and East Africa have commenced pre-registration. The conference agenda will address strategic leadership development, good governance, cultural preservation, and institutional partnerships.</p><p>Prospective attendees are encouraged to submit their delegate credential applications online via the official conference portal.</p>', NULL, 'Secretariat Information Bureau', 'General Secretary', 'published', 1, '2026-11-17 19:56:42', 1, '2026-11-19 19:56:42', '2026-11-19 19:56:42');
INSERT INTO `news_articles` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_name`, `department`, `status`, `is_featured`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES (2, 1, 'Assembly Secretariat Outlines Core Agenda for Unity, Peacebuilding and Governance', 'assembly-secretariat-outlines-agenda-unity-governance', 'Executive leadership establishes nine foundational objectives emphasizing ethical stewardship, community solidarity, and transparent administration.', '<p>In an official communiqué released from the Headquarters in Addis Ababa, the Executive Leadership underscored the Assembly\'s dedicated purpose: connecting Naath Nuer communities and international supporters to foster good governance and collective development.</p><p>General Secretary James GokGok Pelpel affirmed that the General Conference serves as a transparent forum where community leaders, academic scholars, and youth representatives can collaborate on peaceful dispute resolution and community advancement.</p>', NULL, 'Office of the General Secretary', 'General Secretary', 'published', 1, '2026-11-14 19:56:42', 1, '2026-11-19 19:56:42', '2026-11-19 19:56:42');
INSERT INTO `news_articles` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_name`, `department`, `status`, `is_featured`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES (3, 3, 'Advancing Thok Nath Linguistic Documentation and Cultural Heritage Preservation', 'advancing-thok-nath-linguistic-documentation-heritage', 'Scholarly research and academic partnerships highlight the cultural importance of documenting Thok Nath language and intergenerational traditions.', '<p>Preserving the linguistic richness of <em>Thok Nath</em> and the cultural identity of the Naath people constitutes a central pillar of the Assembly\'s educational mandate. Drawing on peer-reviewed academic literature—including linguistic analyses published in the <em>Journal of the International Phonetic Association</em>—the Assembly is establishing an archival initiative to support digital learning materials for diaspora youth.</p><p>Community educators and researchers are invited to contribute documentation to the Assembly’s central library.</p>', NULL, 'Cultural Heritage Desk', 'General Secretary', 'published', 0, '2026-11-10 19:56:42', 1, '2026-11-19 19:56:42', '2026-11-19 19:56:42');
INSERT INTO `news_articles` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_name`, `department`, `status`, `is_featured`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES (4, 4, 'Youth and Women Empowerment Initiative Launched by the Global Assembly', 'youth-and-women-empowerment-initiative-launched', 'Dedicated bureaus established to ensure inclusive participation, educational mentorship, and leadership capacity building for women and youth.', '<p>The Assembly has unveiled a dedicated framework designed to expand leadership opportunities for women and emerging young professionals. Recognizing that sustainable community progress depends on inclusive governance, the program will facilitate leadership symposia and academic scholarships during the December 2026 conference sessions.</p>', NULL, 'Youth and Women Affairs Bureau', 'General Secretary', 'published', 0, '2026-11-07 19:56:42', 1, '2026-11-19 19:56:42', '2026-11-19 19:56:42');
INSERT INTO `news_articles` (`id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `author_name`, `department`, `status`, `is_featured`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES (5, 2, 'International Observer Delegations and Partner Organizations Begin Consultation', 'international-observer-delegations-begin-consultation', 'Global institutions, academic researchers, and partner organizations engage in preparatory consultations ahead of the plenary summit.', '<p>The Assembly\'s international liaison desk has initiated preliminary dialogues with civil society organizations, academic institutions, and regional development partners. These collaborative engagements ensure that the 2026 General Conference generates actionable resolutions and long-term cooperative agreements.</p>', NULL, 'International Liaison Desk', 'General Secretary', 'published', 0, '2026-11-04 19:56:42', 1, '2026-11-19 19:56:42', '2026-11-19 19:56:42');

-- --------------------------------------------------------
-- Table structure for table `media_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `media_items`;
CREATE TABLE `media_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `media_type` enum('image','video_url') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `contact_inquiries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_inquiries`;
CREATE TABLE `contact_inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inquiry_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General Inquiry',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('unread','read','replied','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `admin_response` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `contact_inquiries`

INSERT INTO `contact_inquiries` (`id`, `name`, `email`, `telephone`, `inquiry_category`, `subject`, `message`, `status`, `admin_response`, `responded_at`, `created_at`, `updated_at`) VALUES (1, 'Seyfadin Abdela Kedir', 'seyfadinabd50@gmail.com', '+251921086404', 'General Inquiry', 'testing! Search Freelance Jobs on Upwork - 16 February 2026', 'testing! Search Freelance Jobs on Upwork - 16 February 2026testing! Search Freelance Jobs on Upwork - 16 February 2026testing! Search Freelance Jobs on Upwork - 16 February 2026testing! Search Freelance Jobs on Upwork - 16 February 2026testing! Search Freelance Jobs on Upwork - 16 February 2026', 'unread', NULL, NULL, '2026-11-20 11:04:23', '2026-11-20 11:04:23');

-- --------------------------------------------------------
-- Table structure for table `partnership_inquiries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `partnership_inquiries`;
CREATE TABLE `partnership_inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `organization_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `partnership_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Institutional Cooperation',
  `proposal_summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','under_review','accepted','declined') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `book_orders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `book_orders`;
CREATE TABLE `book_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_reference` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `book_slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `book_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `currency` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ETB',
  `total_price` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ETB 18,500',
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cbe_birr',
  `transaction_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receipt_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending Verification',
  `admin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `book_orders_order_reference_unique` (`order_reference`),
  KEY `book_orders_book_slug_index` (`book_slug`),
  KEY `book_orders_customer_email_index` (`customer_email`),
  KEY `book_orders_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `book_orders`

INSERT INTO `book_orders` (`id`, `order_reference`, `book_slug`, `book_title`, `customer_name`, `customer_email`, `phone_number`, `whatsapp_number`, `shipping_address`, `city`, `country`, `quantity`, `currency`, `total_price`, `payment_method`, `transaction_reference`, `receipt_path`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES (1, 'BK-2026-A183D', 'queen-of-kings-edition-2', 'QUEEN OF KINGS – Davidic Solomonic Dynasty', 'Seyfadin Abdela Kedir', 'seyfadinabd50@gmail.com', '+251921086404', NULL, 'Churchill road', NULL, 'Ethiopia', 1, 'ETB', 'ETB 18,500', 'cbe_birr', NULL, 'uploads/book_receipts/receipt_20261125_133159_dbafcf3b.jpg', 'Rejected', NULL, '2026-11-25 13:31:59', '2026-11-25 13:32:59');

SET FOREIGN_KEY_CHECKS=1;
