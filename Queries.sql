-- Machine History Status Table
-- Table structure for table `tbl_machine_history_status`
--

CREATE TABLE `tbl_machine_history_status` (
  `id` bigint(20) NOT NULL,
  `machine_id` bigint(20) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `last_updated` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for table `tbl_machine_history_status`
--
ALTER TABLE `tbl_machine_history_status`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_machine_history_status`
--
ALTER TABLE `tbl_machine_history_status`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

---
-- Changed receiver data type INT to BIGINT
---
ALTER TABLE `tbl_purchase_order_parts` CHANGE `receiver` `receiver` BIGINT(20) NULL DEFAULT '0';


ALTER TABLE `tbl_users` ADD `current_location` VARCHAR(150) NULL DEFAULT NULL AFTER `password`;