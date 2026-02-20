-- Fix rooms table
ALTER TABLE `rooms` ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1;

-- Fix checklist_alkes table
-- Rename checked_date to date if it exists
SET @exist := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'checklist_alkes' AND COLUMN_NAME = 'checked_date' AND TABLE_SCHEMA = DATABASE());
SET @sql := IF (@exist > 0, 'ALTER TABLE checklist_alkes CHANGE checked_date date DATE', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;

-- Add note if missing
SET @exist := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'checklist_alkes' AND COLUMN_NAME = 'note' AND TABLE_SCHEMA = DATABASE());
SET @sql := IF (@exist = 0, 'ALTER TABLE checklist_alkes ADD COLUMN note TEXT NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;

-- Change status to is_checked if needed or just use status? 
-- My code uses is_checked. Table has status.
SET @exist := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'checklist_alkes' AND COLUMN_NAME = 'status' AND TABLE_SCHEMA = DATABASE());
SET @sql := IF (@exist > 0, 'ALTER TABLE checklist_alkes CHANGE status is_checked TINYINT(1) DEFAULT 1', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
