CREATE TABLE IF NOT EXISTS `maintenance_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `ruangan` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kondisi` varchar(50) NOT NULL COMMENT 'pemeliharaan, perbaikan, baik, rusak, selesai',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `maintenance_approvals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meta_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `head_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `head_reason` text DEFAULT NULL,
  `head_by` int(11) DEFAULT NULL,
  `head_at` datetime DEFAULT NULL,
  `kabid_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `kabid_reason` text DEFAULT NULL,
  `kabid_by` int(11) DEFAULT NULL,
  `kabid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_approval` (`meta_id`, `year`, `month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
