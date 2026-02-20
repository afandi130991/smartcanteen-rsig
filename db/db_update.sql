-- Database Schema for BidangUmum Integration
-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------
-- 1. USERS & ACCESS CONTROL (New for BidangUmum)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'Admin', 'Super Administrator'),
(2, 'Kabid', 'Kepala Bidang'),
(3, 'Kepala', 'Kepala Unit/Ruangan'),
(4, 'Operator', 'Staff / Operator IT'),
(5, 'Viewer', 'Hanya melihat data');

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Admin (if not exists)
INSERT IGNORE INTO `users` (`fullname`, `username`, `password`, `role_id`) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

CREATE TABLE IF NOT EXISTS `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `title` varchar(50) NOT NULL,
  `url` varchar(100) DEFAULT '#',
  `icon` varchar(50) DEFAULT 'fa fa-circle-o',
  `order_no` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `fk_menus_parent` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Initial Menus
INSERT IGNORE INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `order_no`) VALUES
(1, NULL, 'Dashboard', 'dashboard', 'fa fa-dashboard', 1),
(2, NULL, 'Checklist Server', '#', 'fa fa-server', 2),
(3, 2, 'Input Checklist', 'checklist/server', 'fa fa-circle-o', 1),
(4, 2, 'Laporan Server', 'report/server', 'fa fa-file-text', 2),
(5, NULL, 'Checklist Alkes', '#', 'fa fa-medkit', 3),
(6, 5, 'Input Alkes', 'checklist/alkes', 'fa fa-circle-o', 1),
(7, 5, 'Laporan Alkes', 'report/alkes', 'fa fa-file-text', 2),
(8, NULL, 'Maintenance', '#', 'fa fa-wrench', 4),
(9, 8, 'Input Maintenance', 'maintenance', 'fa fa-circle-o', 1),
(10, 8, 'Laporan Maintenance', 'report/maintenance', 'fa fa-file-text', 2),
(11, NULL, 'Kendaraan', '#', 'fa fa-car', 5),
(12, 11, 'Request Kendaraan', 'vehicle/request', 'fa fa-circle-o', 1),
(13, 11, 'Approval Kendaraan', 'vehicle/approval', 'fa fa-check-square', 2),
(14, NULL, 'Pengaturan', '#', 'fa fa-cogs', 99),
(15, 14, 'Manajemen Menu', 'settings/menus', 'fa fa-bars', 1),
(16, 14, 'Manajemen Role', 'settings/roles', 'fa fa-users', 2),
(17, 14, 'Manajemen User', 'settings/users', 'fa fa-user', 3);

CREATE TABLE IF NOT EXISTS `role_access` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `menu_id` (`menu_id`),
  CONSTRAINT `fk_access_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_access_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Grant Admin All Access
INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) 
SELECT 1, id FROM `menus`;

-- --------------------------------------------------------
-- 2. APPLICATION DATA TABLES (Migrated)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `checklist_server` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `checked_date` date NOT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=OK, 0=NOK',
  `remarks` text,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `date_idx` (`checked_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tasks_alkes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `checklist_alkes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `checked_date` date NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `room_id` (`room_id`),
  KEY `date_idx` (`checked_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `maintenance_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `perangkat` varchar(150) NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `kondisi` enum('pemeliharaan','perbaikan','baik','rusak','selesai') NOT NULL,
  `keterangan` text,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;
