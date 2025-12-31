2jan2021
ALTER TABLE `tbl_users` ADD `latitude` VARCHAR(255) NULL AFTER `updatedDtm`, ADD `longitude` VARCHAR(255) NULL AFTER `latitude`, ADD `location_time` DATETIME NULL AFTER `longitude`;