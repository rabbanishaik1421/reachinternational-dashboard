  
 CREATE VIEW view_order2
AS   SELECT tbl_order.id,  tbl_order.work_order_no,  tbl_order.clientid,tbl_client.name as clientname,  tbl_order.site_name,  machine.machine_no as machine_model_no,  tbl_order.monthly_rate,  tbl_order.shift_in_a_month,  tbl_order.hr_in_a_shift,  tbl_order.mobalsation_charges,  tbl_order.demobalsation_charges,  tbl_order.gst,  tbl_order.work_order_duration, tbl_users.name as epname,  tbl_order.createdBy,  tbl_order.createdDtm,  tbl_order.updatedBy,  tbl_order.updatedDtm 
  FROM tbl_order
  JOIN tbl_client ON tbl_client.id = tbl_order.clientid 
  JOIN tbl_users ON tbl_users.userId = tbl_order.userId
  JOIN machine ON machine.id = tbl_order.machine_model_no
  
  ====================================================================================================================
   CREATE VIEW view_machine
AS 
  
 select `machine`.`id` AS `id`,`machine`.`machine_no` AS `machine_no`,`machine`.`machine_model` AS `machine_model`,`machine`.`machine_sr_no` AS `machine_sr_no`,`machine`.`year_of_mfg` AS `year_of_mfg`,`machine`.`engine_serial_no` AS `engine_serial_no`,`machine`.`engine_mot_no` AS `engine_mot_no`,`machine`.`tyre_no` AS `tyre_no`,`machine`.`starter_motar_teeth` AS `starter_motar_teeth`,`machine`.`headgas_kit_notch` AS `headgas_kit_notch`,`machine`.`diesel_filter_no` AS `diesel_filter_no`,`machine`.`oil_filter_no` AS `oil_filter_no`,`machine`.`hydrolic_filter_no` AS `hydrolic_filter_no`,`machine`.`air_filter_no` AS `air_filter_no`,`machine`.`machines_type_id` AS `machines_type_id`,`machines_type`.`name` AS `mname` from (`machine` join `machines_type` on((`machine`.`machines_type_id` = `machines_type`.`id`)))   
  ====================================================================================================================
   CREATE VIEW view_history_machine
AS 
  
select `past_history_machine`.`id` AS `id`,`past_history_machine`.`past_id` AS `past_id`,`past_history_machine`.`machine_no` AS `machine_no`,`past_history_machine`.`machine_model` AS `machine_model`,`past_history_machine`.`machine_sr_no` AS `machine_sr_no`,`past_history_machine`.`year_of_mfg` AS `year_of_mfg`,`past_history_machine`.`engine_serial_no` AS `engine_serial_no`,`past_history_machine`.`engine_mot_no` AS `engine_mot_no`,`past_history_machine`.`tyre_no` AS `tyre_no`,`past_history_machine`.`starter_motar_teeth` AS `starter_motar_teeth`,`past_history_machine`.`headgas_kit_notch` AS `headgas_kit_notch`,`past_history_machine`.`diesel_filter_no` AS `diesel_filter_no`,`past_history_machine`.`oil_filter_no` AS `oil_filter_no`,`past_history_machine`.`hydrolic_filter_no` AS `hydrolic_filter_no`,`past_history_machine`.`air_filter_no` AS `air_filter_no`,`past_history_machine`.`machines_type_id` AS `machines_type_id`,`machines_type`.`name` AS `mname` from (`past_history_machine` join `machines_type` on((`past_history_machine`.`machines_type_id` = `machines_type`.`id`))) 
 ================================================================================================================== 
  
     CREATE VIEW view_users
AS 
  select `tbl_users`.`userId` AS `userId`,`tbl_users`.`profile_pic` AS `profile_pic`,`tbl_roles`.`role` AS `role`,`tbl_users`.`name` AS `name`,`tbl_users`.`address` AS `address`,`tbl_users`.`dob` AS `dob`,`tbl_users`.`license_copy` AS `license_copy`,`tbl_users`.`license_exp` AS `license_exp`,`tbl_users`.`license_type` AS `license_type`,`tbl_users`.`police_verification` AS `police_verification`,`tbl_users`.`esi_no` AS `esi_no`,`tbl_users`.`pf_no` AS `pf_no`,`tbl_users`.`email` AS `email`,`tbl_users`.`mobile` AS `mobile`,`tbl_users`.`roleId` AS `roleId`,`tbl_users`.`isDeleted` AS `isDeleted`,`tbl_users`.`createdBy` AS `createdBy`,`tbl_users`.`createdDtm` AS `createdDtm`,`tbl_users`.`updatedBy` AS `updatedBy`,`tbl_users`.`updatedDtm` AS `updatedDtm` from (`tbl_users` left join `tbl_roles` on((`tbl_users`.`roleId` = `tbl_roles`.`roleId`)))
  
  ==================================================================================================================
CREATE VIEW  machine_complaint_history
AS 

SELECT machine_history.id,view_machine.machine_no as machine_id, view_machine.mname as machine_type,machine_history.date,country.country_name as location_id,tbl_users.name as service_engineer_id,machine_history.hour_meter,machine_history.complaint,machine_history.work_done,machine_history.pending_work,machine_history.image1,machine_history.image2,machine_history.image3,machine_history.image4,machine_history.createdBy,machine_history.createdDtm,machine_history.updatedBy,machine_history.updatedDtm
  FROM machine_history
  JOIN view_machine  ON machine_history.machine_id = view_machine.id 
  JOIN country  ON machine_history.location_id = country.id
  JOIN tbl_users  ON machine_history.service_engineer_id = tbl_users.userId
  
  
  ===================================================
  CREATE VIEW view_auth_menu
AS 
 
 select `tbl_auth_menu`.`id` AS `id`,`tbl_auth_menu`.`userId` AS `userId`,`tbl_auth_menu`.`menu_id` AS `menu_id`,`tbl_auth_menu`.`sub_menu_id` AS `sub_menu_id`,`tbl_auth_menu`.`add` AS `add`,`tbl_auth_menu`.`edit` AS `edit`,`tbl_auth_menu`.`delete` AS `delete`,`tbl_auth_menu`.`view` AS `view`,`tbl_auth_menu`.`createdBy` AS `createdBy`,`tbl_auth_menu`.`createdDtm` AS `createdDtm`,`tbl_auth_menu`.`updatedBy` AS `updatedBy`,`tbl_auth_menu`.`updatedDtm` AS `updatedDtm`,`tbl_menu`.`name` AS `name`,`tbl_menu_sub`.`url` AS `url`,`tbl_menu_sub`.`name` AS `sub_menu_name` from ((`tbl_auth_menu` join `tbl_menu` on((`tbl_menu`.`id` = `tbl_auth_menu`.`menu_id`))) join `tbl_menu_sub` on((`tbl_menu_sub`.`id` = `tbl_auth_menu`.`sub_menu_id`)) join `tbl_users` on((`tbl_users`.`userId` = `tbl_auth_menu`.`userId`)))
 =======================================================================================================================
 
 
  CREATE VIEW view_item_ordersVendor  AS SELECT `tbl_order_manager`.`id` as `id` ,`tbl_order_manager`.`date`  ,`tbl_vendor`.`name` as `vendor_name`, `tbl_part_requisition_report`.`location_part_required` 
,`tbl_part_requisition_report`.`quantity`   ,`machine`.`machine_no`  ,`status`.`name` as `status`
FROM  ((((`tbl_order_manager` join `tbl_part_requisition_report` on((`tbl_order_manager`.`item_id`=`tbl_part_requisition_report`.`id`)))
 join `tbl_vendor` on((`tbl_order_manager`.`vendor_id`=`tbl_vendor`.`id`)))
 join `machine` on((`tbl_part_requisition_report`.`machine_no`=`machine`.`id`)))
 join `status` on((`tbl_order_manager`.`status`=`status`.`id`)))
