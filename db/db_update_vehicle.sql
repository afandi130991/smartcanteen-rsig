-- Vehicle Module Tables

SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `vehicle_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_by` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `berangkat_date` date NOT NULL,
  `berangkat_time` time NOT NULL,
  `kembali_date` date NOT NULL,
  `kembali_time` time NOT NULL,
  `jenis_kendaraan` varchar(100) NOT NULL,
  `sopir` varchar(100) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT 'Gondanglegi',
  
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `reason` text DEFAULT NULL,
  
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `active_idx` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ensure Menus are Active (IDs 11, 12, 13 were in db_update.sql)
-- 11: Kendaraan (Parent)
-- 12: Request Kendaraan
-- 13: Approval Kendaraan

-- Grant Access:
-- Everyone (incl. Operator) -> Request (12)
-- Kabid -> Approval (13)

INSERT IGNORE INTO `role_access` (`role_id`, `menu_id`) VALUES
(1, 11), (1, 12), (1, 13), -- Admin: All
(2, 11), (2, 12), (2, 13), -- Kabid: Request & Approval
(3, 11), (3, 12),          -- Kepala: Request
(4, 11), (4, 12);          -- Operator: Request

SET FOREIGN_KEY_CHECKS=1;
