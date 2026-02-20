-- Vehicle Meta & Signatures

INSERT IGNORE INTO `report_meta` (`id`, `name`, `title`, `company`, `address`, `sign_left_title`, `sign_left_name`, `sign_left_nip`, `sign_right_title`, `sign_right_name`, `sign_right_nip`) 
VALUES (3, 'Izin Kendaraan', 'SURAT IZIN PEMAKAIAN KENDARAAN DINAS', 'RUMAH SAKIT ISLAM GONDANGLEGI', 'Jl. Hayam Wuruk No. 66, Gondanglegi, Malang', NULL, NULL, NULL, 'Kabid Umum', 'Nama Kabid', '12345678');

-- Link Signature Image (Assuming Kabid is the same person as in Server Report)
-- We can copy the image path from Meta ID 2's right signature if exists, or just insert a placeholder
-- For now, let's assume the user will configure it in the "Signature" settings page. 
-- We just insert the row so it shows up in settings.

INSERT IGNORE INTO `report_meta_signatures` (`meta_id`, `side`, `file_path`, `updated_at`) 
VALUES (3, 'right', 'uploads/signatures/default.png', NOW()); 
-- Note: 'right' side is for Kabid in our layout (Menyetujui)
