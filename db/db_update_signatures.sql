-- Signature Management Tables

SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `report_meta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(255) NOT NULL DEFAULT 'RS ISLAM GARAM',
  `sign_left_title` varchar(100) DEFAULT NULL,
  `sign_left_name` varchar(100) DEFAULT NULL,
  `sign_left_nip` varchar(50) DEFAULT NULL,
  `sign_right_title` varchar(100) DEFAULT NULL,
  `sign_right_name` varchar(100) DEFAULT NULL,
  `sign_right_nip` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `report_meta_signatures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meta_id` int(11) NOT NULL,
  `side` enum('left','right') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `meta_id` (`meta_id`),
  CONSTRAINT `fk_sig_meta` FOREIGN KEY (`meta_id`) REFERENCES `report_meta` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Meta for "Server" (ID 1)
-- You can add more IDs for other reports if needed (e.g. Alkes=2)
INSERT IGNORE INTO `report_meta` (`id`, `company`, `sign_left_title`, `sign_left_name`, `sign_right_title`, `sign_right_name`) 
VALUES (1, 'RUANG SERVER', 'Ka. Inst. ITI', '(Nama Ka. Inst)', 'Kabid Umum', '(Nama Kabid)');

INSERT IGNORE INTO `report_meta` (`id`, `company`, `sign_left_title`, `sign_left_name`, `sign_right_title`, `sign_right_name`) 
VALUES (2, 'CHECKLIST RUANG SERVER', 'Ka. Inst. ITI', '(Nama Ka. Inst)', 'Kabid Umum', '(Nama Kabid)');

-- Add Menu "Master Tanda Tangan" under "Pengaturan" (Parent ID 14)
-- Check if exists first to avoid dupes logic simplified by using dedicated ID or unique constraints, 
-- but here we assume manual ID or append.
INSERT IGNORE INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `order_no`, `is_active`) 
VALUES (18, 14, 'Master Tanda Tangan', 'signature', 'fa fa-pencil-alt', 4, 1);

-- Grant Access to Admin (Role 1)
INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) VALUES (1, 18);

SET FOREIGN_KEY_CHECKS=1;
