-- Validation Module Tables

SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `report_validations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `report_type` enum('server','alkes','maintenance','vehicle','security') NOT NULL,
  `period_year` int(4) NOT NULL,
  `period_month` int(2) NOT NULL,
  `reference_id` int(11) DEFAULT 0 COMMENT 'Room ID for Alkes/Security, 0 for others',
  
  -- Kepala Status
  `head_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `head_by` int(11) DEFAULT NULL,
  `head_at` datetime DEFAULT NULL,
  `head_reason` text DEFAULT NULL,
  
  -- Kabid Status
  `kabid_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `kabid_by` int(11) DEFAULT NULL,
  `kabid_at` datetime DEFAULT NULL,
  `kabid_reason` text DEFAULT NULL,
  
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_report` (`report_type`, `period_year`, `period_month`, `reference_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add Menu "Validasi" Group under "Dashboard" or separate?
-- Let's put it as a Top Level available to Kepala/Kabid
INSERT IGNORE INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `order_no`, `is_active`) 
VALUES (20, NULL, 'Validasi Laporan', '#', 'fa fa-check-square', 10, 1);

INSERT IGNORE INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `order_no`, `is_active`) 
VALUES (21, 20, 'Validasi Server', 'validation/server', 'fa fa-circle-o', 1, 1);

INSERT IGNORE INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `order_no`, `is_active`) 
VALUES (22, 20, 'Validasi Alkes', 'validation/alkes', 'fa fa-circle-o', 2, 1);

-- Grant Access to Admin, Kabid, Kepala
-- Assuming Admin=1, Kabid=2, Kepala=3
INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) VALUES (1, 20), (1, 21), (1, 22);
INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) VALUES (2, 20), (2, 21), (2, 22);
INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) VALUES (3, 20), (3, 21), (3, 22);

SET FOREIGN_KEY_CHECKS=1;
