-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 06:47 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_arch`
--

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `province_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `field_types`
--

CREATE TABLE `field_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `icon` varchar(255) NOT NULL DEFAULT 'fas fa-square',
  `html_template` text NOT NULL,
  `validation_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`validation_rules`)),
  `has_options` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forms`
--

CREATE TABLE `forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`fields`)),
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `conditional_logic` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`conditional_logic`)),
  `form_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`form_settings`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `unique_url` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `form_settings`
--

CREATE TABLE `form_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `form_submissions`
--

CREATE TABLE `form_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_id` bigint(20) UNSIGNED NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `form_templates`
--

CREATE TABLE `form_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`fields`)),
  `category` varchar(255) NOT NULL DEFAULT 'general',
  `thumbnail` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `generic_notifications`
--

CREATE TABLE `generic_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notifiable_type` varchar(255) DEFAULT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_library`
--

CREATE TABLE `media_library` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `media_library_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_library`
--

INSERT INTO `media_library` (`id`, `title`, `media_library_category_id`, `filename`, `original_filename`, `file_path`, `mime_type`, `file_type`, `file_size`, `metadata`, `alt_text`, `caption`, `description`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(1, 'Emblem_of_Nepal', NULL, '1783490805_EBGMe6fsIL.svg', 'Emblem_of_Nepal.svg', 'storage/media-library/1783490805_EBGMe6fsIL.svg', 'image/svg+xml', 'image', 764537, '[]', NULL, NULL, NULL, 1, '2026-07-08 00:21:46', '2026-07-08 00:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `media_library_categories`
--

CREATE TABLE `media_library_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_library_settings`
--

CREATE TABLE `media_library_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_01_01_000001_create_forms_table', 1),
(5, '2024_01_01_000002_create_form_submissions_table', 1),
(6, '2024_01_01_000003_create_field_types_table', 1),
(7, '2024_01_01_000005_create_form_settings_table', 1),
(8, '2024_01_01_000005_create_form_templates_table', 1),
(9, '2024_11_21_064731_create_media_library_categories_table', 1),
(10, '2024_11_21_064731_create_media_library_table', 1),
(11, '2024_11_21_064731_create_roles_table', 1),
(12, '2024_11_21_064732_create_media_library_settings_table', 1),
(13, '2024_11_21_064732_create_users_table', 1),
(14, '2024_11_21_064733_create_user_details_table', 1),
(15, '2024_11_21_072115_create_permissions_table', 1),
(16, '2024_11_21_075339_create_role_has_permission_table', 1),
(17, '2025_02_10_060128_create_theme_settings_table', 1),
(18, '2025_02_27_095955_create_settings_table', 1),
(19, '2025_07_02_035732_create_password_resets_table', 1),
(20, '2025_08_22_113414_add_social_fields_to_users_table', 1),
(21, '2025_08_22_113414_user_logins_table', 1),
(22, '2025_12_22_100126_create_generic_notifications_table', 1),
(23, '2025_12_30_094819_create_notification_managers_table', 1),
(24, '2025_12_30_094839_create_notification_templates_table', 1),
(25, '2026_01_16_121316_create_share_history_table', 1),
(26, '2026_03_09_120941_create_share_clicks_table', 1),
(27, '2026_03_09_120941_create_website_visits_table', 1),
(28, '2026_04_11_062108_create_visitor_logs_table', 1),
(29, 'create_nepal_geo_tables', 1),
(30, 'create_user_settings_tables', 1),
(31, '2024_12_31_093714_create_qr_records_table', 2),
(32, '2026_12_16_053500_add_expiry_and_scan_limit_to_qr_records_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `municipalities`
--

CREATE TABLE `municipalities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_managers`
--

CREATE TABLE `notification_managers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_name` varchar(255) NOT NULL,
  `event_key` varchar(255) NOT NULL,
  `channels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`channels`)),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `display_order` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_templates`
--

CREATE TABLE `notification_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notification_manager_id` bigint(20) UNSIGNED NOT NULL,
  `channel_type` varchar(255) NOT NULL,
  `template` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`template`)),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `display_order` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `controller` varchar(255) NOT NULL,
  `group_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `action`, `controller`, `group_name`, `created_at`, `updated_at`) VALUES
(1, 'View Dashboard', 'AdminLayout', 'DashboardManagementController', 'dashboard', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(2, 'View Roles', 'index', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(3, 'Create Role', 'create', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(4, 'Store Role', 'store', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(5, 'Edit Role', 'edit', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(6, 'Update Role', 'update', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(7, 'Delete Role', 'delete', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(8, 'Show Role Details', 'show', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(9, 'Assign Permission to Role', 'addPermission', 'RoleController', 'role', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(10, 'View Permissions', 'index', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(11, 'Create Permission', 'create', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(12, 'Store Permission', 'store', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(13, 'Edit Permission', 'edit', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(14, 'Update Permission', 'update', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(15, 'Delete Permission', 'delete', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(16, 'Show Permission Details', 'show', 'PermissionController', 'permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(17, 'Assign Permissions to Roles', 'store', 'RoleHasPermissionController', 'role_permission', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(18, 'View Users', 'index', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(19, 'Create User', 'create', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(20, 'Store User', 'store', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(21, 'Edit User', 'edit', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(22, 'Update User', 'update', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(23, 'Delete User', 'delete', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(24, 'Show User Details', 'show', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(25, 'Search Users', 'getUserSearchByNameOrStatus', 'UserController', 'user', '2026-07-08 00:13:39', '2026-07-08 00:13:39'),
(26, 'Bulk Delete Users', 'bulkDelete', 'UserController', 'user', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(27, 'Export Users', 'export', 'UserController', 'user', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(28, 'Import Users', 'import', 'UserController', 'user', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(29, 'Change User Status', 'changeStatus', 'UserController', 'user', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(30, 'Reset User Password', 'resetPassword', 'UserController', 'user', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(31, 'Bulk Delete Roles', 'bulkDelete', 'RoleController', 'role', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(32, 'Clone Role', 'clone', 'RoleController', 'role', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(33, 'Change Role Status', 'changeStatus', 'RoleController', 'role', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(34, 'Bulk Delete Permissions', 'bulkDelete', 'PermissionController', 'permission', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(35, 'Sync Permissions', 'sync', 'PermissionController', 'permission', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(36, 'View Media Library', 'index', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(37, 'Upload Media', 'upload', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(38, 'Store Media', 'store', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(39, 'Edit Media', 'edit', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(40, 'Update Media', 'update', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(41, 'Delete Media', 'delete', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(42, 'Show Media Details', 'show', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(43, 'Bulk Delete Media', 'bulkDelete', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(44, 'Search Media', 'search', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(45, 'Filter Media', 'filter', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(46, 'Download Media', 'download', 'MediaController', 'media', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(47, 'View User Details', 'userProfile', 'UserController', 'user_detail', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(48, 'Update User Details', 'updateProfile', 'UserController', 'user_detail', '2026-07-08 00:13:40', '2026-07-08 00:13:40'),
(49, 'Index', 'index', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:43', '2026-07-08 00:19:43'),
(50, 'Upload', 'upload', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:43', '2026-07-08 00:19:43'),
(51, 'Show', 'show', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(52, 'Details', 'details', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(53, 'Update', 'update', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(54, 'Destroy', 'destroy', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(55, 'Bulk Delete', 'bulkDelete', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(56, 'Modal', 'modal', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(57, 'Edit Image', 'editImage', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(58, 'Save Image', 'saveImage', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(59, 'Upload Chunk', 'uploadChunk', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(60, 'Store Category', 'storeCategory', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(61, 'Get Categories', 'getCategories', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(62, 'Bulk Move', 'bulkMove', 'MediaLibraryController', 'Media Library', '2026-07-08 00:19:44', '2026-07-08 00:19:44'),
(63, 'Index', 'index', 'MediaLibraryReportController', 'Media Library Report', '2026-07-08 00:19:53', '2026-07-08 00:19:53'),
(64, 'Index', 'index', 'MediaLibrarySettingController', 'Media Library Setting', '2026-07-08 00:19:59', '2026-07-08 00:19:59'),
(65, 'Store', 'store', 'MediaLibrarySettingController', 'Media Library Setting', '2026-07-08 00:19:59', '2026-07-08 00:19:59'),
(66, 'Index', 'index', 'GeneralSettingController', 'General Setting', '2026-07-08 00:20:06', '2026-07-08 00:20:06'),
(67, 'Update', 'update', 'GeneralSettingController', 'General Setting', '2026-07-08 00:20:06', '2026-07-08 00:20:06'),
(68, 'Features', 'features', 'GeneralSettingController', 'General Setting', '2026-07-08 00:20:06', '2026-07-08 00:20:06'),
(69, 'Store Features', 'storeFeatures', 'GeneralSettingController', 'General Setting', '2026-07-08 00:20:06', '2026-07-08 00:20:06'),
(70, 'Index', 'index', 'SMTPConfigureController', 'S M T P Configure', '2026-07-08 00:20:12', '2026-07-08 00:20:12'),
(71, 'Store', 'store', 'SMTPConfigureController', 'S M T P Configure', '2026-07-08 00:20:12', '2026-07-08 00:20:12'),
(72, 'Index', 'index', 'ThemeSettingController', 'Theme Setting', '2026-07-08 00:20:20', '2026-07-08 00:20:20'),
(73, 'Store', 'store', 'ThemeSettingController', 'Theme Setting', '2026-07-08 00:20:20', '2026-07-08 00:20:20'),
(74, 'Index', 'index', 'UserSettingController', 'User Setting', '2026-07-08 00:26:22', '2026-07-08 00:26:22'),
(75, 'Store', 'store', 'UserSettingController', 'User Setting', '2026-07-08 00:26:22', '2026-07-08 00:26:22'),
(76, 'Update Order', 'updateOrder', 'RoleController', 'Role', '2026-07-08 00:42:23', '2026-07-08 00:42:23'),
(77, 'Update Single Status', 'updateSingleStatus', 'RoleController', 'Role', '2026-07-08 00:42:23', '2026-07-08 00:42:23'),
(78, 'Sort By Alphabet', 'sortByAlphabet', 'RoleController', 'Role', '2026-07-08 00:42:23', '2026-07-08 00:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

CREATE TABLE `provinces` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qr_records`
--

CREATE TABLE `qr_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `qr_code` varchar(100) NOT NULL,
  `target_url` text DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `scan_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `max_scans` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qr_scan_logs`
--

CREATE TABLE `qr_scan_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `qr_record_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `device_type` varchar(30) DEFAULT NULL,
  `referrer` text DEFAULT NULL,
  `scanned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_superadmin` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_order`, `is_superadmin`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 4, 1, 1, '2026-07-08 00:13:39', '2026-07-08 00:42:49'),
(2, 'Admin', 1, 0, 1, '2026-07-08 00:13:39', '2026-07-08 00:42:49'),
(3, 'Editor', 3, 0, 1, '2026-07-08 00:13:39', '2026-07-08 00:42:49'),
(4, 'Author', 2, 0, 1, '2026-07-08 00:13:39', '2026-07-08 00:42:49');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permission`
--

CREATE TABLE `role_has_permission` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permission`
--

INSERT INTO `role_has_permission` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(1, 32),
(1, 33),
(1, 34),
(1, 35),
(1, 36),
(1, 37),
(1, 38),
(1, 39),
(1, 40),
(1, 41),
(1, 42),
(1, 43),
(1, 44),
(1, 45),
(1, 46),
(1, 47),
(1, 48),
(1, 49),
(1, 50),
(1, 51),
(1, 52),
(1, 53),
(1, 54),
(1, 55),
(1, 56),
(1, 57),
(1, 58),
(1, 59),
(1, 60),
(1, 61),
(1, 62),
(1, 63),
(1, 64),
(1, 65),
(1, 66),
(1, 67),
(1, 68),
(1, 69),
(1, 70),
(1, 71),
(1, 72),
(1, 73),
(1, 74),
(1, 75),
(1, 76),
(1, 77),
(1, 78);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `helpline` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `google_map` text DEFAULT NULL,
  `locations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`locations`)),
  `default_image` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `language` varchar(255) NOT NULL DEFAULT 'en',
  `show_all_page` int(11) NOT NULL DEFAULT 1,
  `accept_multiple` int(11) NOT NULL DEFAULT 1,
  `languages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`languages`)),
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `tagline` varchar(255) DEFAULT NULL,
  `default_participants` varchar(255) DEFAULT NULL,
  `year_of_experience` varchar(255) DEFAULT NULL,
  `achievement_title` varchar(255) DEFAULT NULL,
  `opening_time` varchar(255) DEFAULT NULL,
  `closing_time` varchar(255) DEFAULT NULL,
  `login_image` varchar(255) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `support_1` varchar(255) DEFAULT NULL,
  `support_2` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `logo`, `favicon`, `address`, `phone`, `helpline`, `email`, `facebook`, `twitter`, `instagram`, `linkedin`, `youtube`, `tiktok`, `whatsapp`, `google_map`, `locations`, `default_image`, `footer_logo`, `language`, `show_all_page`, `accept_multiple`, `languages`, `options`, `tagline`, `default_participants`, `year_of_experience`, `achievement_title`, `opening_time`, `closing_time`, `login_image`, `features`, `support_1`, `support_2`, `created_at`, `updated_at`) VALUES
(1, 'Company Name', 'default-logo.png', 'default-favicon.ico', 'Kathmandu, Nepal', '+977-9812345678', NULL, 'info@example.com', 'https://facebook.com', 'https://twitter.com', 'https://instagram.com', NULL, 'https://youtube.com', 'https://tiktok.com', '+977-9812345678', '<iframe src=\"https://maps.google.com/...\"></iframe>', NULL, 'default-image.jpg', NULL, 'en', 1, 1, '[\"1\"]', '[]', 'Tagline', '1', '3+', 'Achievement Title', 'Monday - Friday: 9:00 AM - 5:00 PM', 'Saturday - Sunday: Closed', NULL, NULL, NULL, NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36');

-- --------------------------------------------------------

--
-- Table structure for table `share_clicks`
--

CREATE TABLE `share_clicks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `share_history_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `share_history`
--

CREATE TABLE `share_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_type` varchar(255) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `share_token` varchar(255) NOT NULL,
  `page_url` text DEFAULT NULL,
  `click_count` int(11) NOT NULL DEFAULT 0,
  `ip_address` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `theme_settings`
--

CREATE TABLE `theme_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key_name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'color',
  `version` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `theme_settings`
--

INSERT INTO `theme_settings` (`id`, `key_name`, `label`, `value`, `type`, `version`, `created_at`, `updated_at`) VALUES
(1, 'amd-primary', 'Primary Color', '#662d91', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36'),
(2, 'amd-primary-hover', 'Primary Hover Color', '#a37cc0', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36'),
(3, 'amd-primary-text', 'Primary Text Color', '#ffffff', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36'),
(4, 'amd-secondary', 'Secondary Color', '#662d91', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36'),
(5, 'amd-secondary-hover', 'Secondary Hover Color', '#000000', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36'),
(6, 'amd-secondary-text', 'Secondary Text Color', '#000000', 'color', NULL, '2026-07-08 00:13:36', '2026-07-08 00:13:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_verification_token` varchar(64) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT 4,
  `is_superadmin` int(11) DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `profile_image_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `email_verification_token`, `password`, `provider`, `provider_id`, `avatar`, `role_id`, `is_superadmin`, `last_login`, `profile_image`, `full_name`, `status`, `display_order`, `profile_image_id`, `employee_id`, `created_by`, `updated_by`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'superadmin@gmail.com', '2026-07-08 00:13:40', NULL, '$2y$12$Qk.cJims87cvirukG0GKZeg2EUUU3cO/YsdFLG3fa0fWrx86WrZSi', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 00:13:41', '2026-07-08 00:13:41'),
(2, 'admin', 'admin@gmail.com', '2026-07-08 00:13:41', NULL, '$2y$12$j78HG4V05MAtu.OApm.5b.Nlkbvu1z1gWs8PZYSKwEeSinyDseD..', NULL, NULL, NULL, 2, 0, NULL, NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 00:13:41', '2026-07-08 00:13:41'),
(3, 'editor', 'editor@gmail.com', '2026-07-08 00:13:41', NULL, '$2y$12$7o6aAdmgZ3FEPTlIjzLDmuMYet2h3h/zbaiFzcOXeNXTOYSBrywAO', NULL, NULL, NULL, 3, 0, NULL, NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 00:13:42', '2026-07-08 00:13:42'),
(4, 'author', 'author@gmail.com', '2026-07-08 00:13:42', NULL, '$2y$12$KiCJi3vowpGYN1.8hYkpTucwYn3zsxR1qkCI3sHqnOB1xihALevUC', NULL, NULL, NULL, 4, 0, NULL, NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 00:13:42', '2026-07-08 00:13:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `age_group` varchar(255) DEFAULT NULL,
  `organization_name` varchar(255) DEFAULT NULL,
  `province_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `municipality_id` int(11) DEFAULT NULL,
  `ward` int(11) DEFAULT NULL,
  `tole` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_logins`
--

CREATE TABLE `user_logins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `os` varchar(255) DEFAULT NULL,
  `login_at` timestamp NULL DEFAULT NULL,
  `logout_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_settings`
--

CREATE TABLE `user_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `visitor_logs`
--

CREATE TABLE `visitor_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(255) NOT NULL,
  `url` longtext NOT NULL,
  `user_agent` text DEFAULT NULL,
  `visit_count` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_logs`
--

INSERT INTO `visitor_logs` (`id`, `user_id`, `ip_address`, `url`, `user_agent`, `visit_count`, `created_at`, `updated_at`) VALUES
(1, 1, '127.0.0.1', 'http://127.0.0.1:8000/MediaLibraryController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:19:43', '2026-07-08 00:19:43'),
(2, 1, '127.0.0.1', 'http://127.0.0.1:8000/MediaLibraryReportController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:19:53', '2026-07-08 00:19:53'),
(3, 1, '127.0.0.1', 'http://127.0.0.1:8000/MediaLibrarySettingController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:19:59', '2026-07-08 00:19:59'),
(4, 1, '127.0.0.1', 'http://127.0.0.1:8000/GeneralSettingController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 2, '2026-07-08 00:20:06', '2026-07-08 00:20:24'),
(5, 1, '127.0.0.1', 'http://127.0.0.1:8000/SMTPConfigureController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:20:12', '2026-07-08 00:20:12'),
(6, 1, '127.0.0.1', 'http://127.0.0.1:8000/ThemeSettingController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:20:20', '2026-07-08 00:20:20'),
(7, 1, '127.0.0.1', 'http://127.0.0.1:8000/media-library/report', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:21:53', '2026-07-08 00:21:53'),
(8, 1, '127.0.0.1', 'http://127.0.0.1:8000/media-library/settings', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:21:56', '2026-07-08 00:21:56'),
(9, 1, '127.0.0.1', 'http://127.0.0.1:8000', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 5, '2026-07-08 00:23:07', '2026-08-21 00:47:19'),
(10, 1, '127.0.0.1', 'http://127.0.0.1:8000/UserSettingController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:26:22', '2026-07-08 00:26:22'),
(11, 1, '127.0.0.1', 'http://127.0.0.1:8000/RoleController/get', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 1, '2026-07-08 00:42:23', '2026-07-08 00:42:23'),
(12, NULL, '127.0.0.1', 'http://127.0.0.1:8000/auth/login', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 2, '2026-08-21 00:48:26', '2026-08-21 00:48:36');

-- --------------------------------------------------------

--
-- Table structure for table `wards`
--

CREATE TABLE `wards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `municipality_id` bigint(20) UNSIGNED NOT NULL,
  `ward_number` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `website_visits`
--

CREATE TABLE `website_visits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `visited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_visits`
--

INSERT INTO `website_visits` (`id`, `ip_address`, `session_id`, `device_type`, `browser`, `platform`, `user_agent`, `url`, `referrer`, `visited_at`, `created_at`, `updated_at`) VALUES
(1, '127.0.0.1', 'mIDnnyhWNsBHVhYj0deGF3s7fdoP8hwnSvEGyUTg', 'Desktop', 'Chrome', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'MediaLibraryController/get', NULL, '2026-07-08 00:19:43', '2026-07-08 00:19:43', '2026-07-08 00:19:43'),
(2, '127.0.0.1', 'wPeH4Sp78m17cp36smzx9qynT96d78iFemWTRhpS', 'Desktop', 'Chrome', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '/', NULL, '2026-08-21 00:46:26', '2026-08-21 00:46:26', '2026-08-21 00:46:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `districts_province_id_foreign` (`province_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `field_types`
--
ALTER TABLE `field_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forms`
--
ALTER TABLE `forms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `forms_unique_url_unique` (`unique_url`);

--
-- Indexes for table `form_settings`
--
ALTER TABLE `form_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_submissions_form_id_foreign` (`form_id`);

--
-- Indexes for table `form_templates`
--
ALTER TABLE `form_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `generic_notifications`
--
ALTER TABLE `generic_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `generic_notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  ADD KEY `generic_notifications_notifiable_id_read_at_index` (`notifiable_id`,`read_at`);

--
-- Indexes for table `media_library`
--
ALTER TABLE `media_library`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_library_media_library_category_id_foreign` (`media_library_category_id`);

--
-- Indexes for table `media_library_categories`
--
ALTER TABLE `media_library_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_library_settings`
--
ALTER TABLE `media_library_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `municipalities`
--
ALTER TABLE `municipalities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `municipalities_district_id_foreign` (`district_id`);

--
-- Indexes for table `notification_managers`
--
ALTER TABLE `notification_managers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_templates`
--
ALTER TABLE `notification_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_templates_notification_manager_id_foreign` (`notification_manager_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `provinces`
--
ALTER TABLE `provinces`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qr_records`
--
ALTER TABLE `qr_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_records_qr_code_unique` (`qr_code`),
  ADD KEY `qr_records_created_by_foreign` (`created_by`),
  ADD KEY `qr_records_is_active_created_at_index` (`is_active`,`created_at`);

--
-- Indexes for table `qr_scan_logs`
--
ALTER TABLE `qr_scan_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `qr_scan_logs_qr_record_id_scanned_at_index` (`qr_record_id`,`scanned_at`),
  ADD KEY `qr_scan_logs_ip_address_scanned_at_index` (`ip_address`,`scanned_at`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_has_permission`
--
ALTER TABLE `role_has_permission`
  ADD KEY `role_has_permission_role_id_foreign` (`role_id`),
  ADD KEY `role_has_permission_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `share_clicks`
--
ALTER TABLE `share_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `share_clicks_share_history_id_foreign` (`share_history_id`);

--
-- Indexes for table `share_history`
--
ALTER TABLE `share_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `share_history_share_token_unique` (`share_token`);

--
-- Indexes for table `theme_settings`
--
ALTER TABLE `theme_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `theme_settings_key_name_unique` (`key_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_profile_image_id_foreign` (`profile_image_id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_details_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_logins`
--
ALTER TABLE `user_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_logins_user_id_index` (`user_id`);

--
-- Indexes for table `user_settings`
--
ALTER TABLE `user_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `wards`
--
ALTER TABLE `wards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wards_municipality_id_foreign` (`municipality_id`);

--
-- Indexes for table `website_visits`
--
ALTER TABLE `website_visits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `field_types`
--
ALTER TABLE `field_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forms`
--
ALTER TABLE `forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_settings`
--
ALTER TABLE `form_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_submissions`
--
ALTER TABLE `form_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_templates`
--
ALTER TABLE `form_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `generic_notifications`
--
ALTER TABLE `generic_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_library`
--
ALTER TABLE `media_library`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `media_library_categories`
--
ALTER TABLE `media_library_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_library_settings`
--
ALTER TABLE `media_library_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `municipalities`
--
ALTER TABLE `municipalities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_managers`
--
ALTER TABLE `notification_managers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_templates`
--
ALTER TABLE `notification_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `provinces`
--
ALTER TABLE `provinces`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qr_records`
--
ALTER TABLE `qr_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qr_scan_logs`
--
ALTER TABLE `qr_scan_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `share_clicks`
--
ALTER TABLE `share_clicks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `share_history`
--
ALTER TABLE `share_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `theme_settings`
--
ALTER TABLE `theme_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_logins`
--
ALTER TABLE `user_logins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_settings`
--
ALTER TABLE `user_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `wards`
--
ALTER TABLE `wards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `website_visits`
--
ALTER TABLE `website_visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD CONSTRAINT `form_submissions_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `media_library`
--
ALTER TABLE `media_library`
  ADD CONSTRAINT `media_library_media_library_category_id_foreign` FOREIGN KEY (`media_library_category_id`) REFERENCES `media_library_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `municipalities`
--
ALTER TABLE `municipalities`
  ADD CONSTRAINT `municipalities_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_templates`
--
ALTER TABLE `notification_templates`
  ADD CONSTRAINT `notification_templates_notification_manager_id_foreign` FOREIGN KEY (`notification_manager_id`) REFERENCES `notification_managers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `qr_records`
--
ALTER TABLE `qr_records`
  ADD CONSTRAINT `qr_records_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `qr_scan_logs`
--
ALTER TABLE `qr_scan_logs`
  ADD CONSTRAINT `qr_scan_logs_qr_record_id_foreign` FOREIGN KEY (`qr_record_id`) REFERENCES `qr_records` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permission`
--
ALTER TABLE `role_has_permission`
  ADD CONSTRAINT `role_has_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `role_has_permission_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `share_clicks`
--
ALTER TABLE `share_clicks`
  ADD CONSTRAINT `share_clicks_share_history_id_foreign` FOREIGN KEY (`share_history_id`) REFERENCES `share_history` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_profile_image_id_foreign` FOREIGN KEY (`profile_image_id`) REFERENCES `media_library` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  ADD CONSTRAINT `visitor_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wards`
--
ALTER TABLE `wards`
  ADD CONSTRAINT `wards_municipality_id_foreign` FOREIGN KEY (`municipality_id`) REFERENCES `municipalities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
