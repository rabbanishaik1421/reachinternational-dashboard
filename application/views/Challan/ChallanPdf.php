<!-- All style goes here -->
<style>
.po-table-head-font, {
font-size:11px;
padding:5px;
}
h4{
	margin-bottom:6%;
}
td,th{
text-align:center;
}
th{
font-weight:bold;
}
.content{
font-size:12px;
} 
.div_tbl { border: 1px double Black; }
table { border-collapse: collapse; } 

.shipping_tbl tr{height:auto;}
.shipping_tbl td{height:100%}
</style>
<!--<table cellpadding="0" cellspacing="0" border="0"> 
	<tr>
		<td width="30%"><img src="<?php echo $image_path; ?>" width="120" /></td>
		<td width="20%"></td>
		<td width="25%"><h5></h5><b>Date :</b> <br /> <b>Challan Number :</b> <br /> <b>Created By :</b> <br /> </td>
		<td width="25%" border="0" class="content"><h5></h5><?php echo date('d-m-Y', $timestamp) ?> <br /><?php echo $Challan_No ?> <br /> <?php echo $CreatedBy ?></td>
	</tr>
</table>-->

<!--------- End logo ------------->

<!-- Start company details block  -->

<table cellspacing="0" cellpadding="1" border="0" style="margin-bottom:10px; width: 100%;"> 
<thead>

<tr>
<th style="text-align:center"><h1>Parts Issue Challan</h1></th>
</tr>
<tr>
<th style="text-align:center;margin-bottom:6%;"><h4 style="text-align:center;margin-bottom:6%;">Reach International</h4></th>
</tr>
</thead>
<?php
if($ChMApp->statusCh =='0'){
	$status='Pending';
	$color='red';
}else{
	$status='Approved';
	$color='#07bc62';
}
?>
<tr>
<th style="text-align:right;margin-bottom:6%;font-size:10px;">Date: <?php echo date('d-m-Y', $timestamp) ?><br>CH No: <?php echo $Challan_No ?></th>
</tr>
<!--<tr>
<td width="100%" style="text-align:center" class="content">A Plot No.21, Palam Matiala Road, Madhu Vihar, Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br />GST No.07AALFR3906M1ZS, Contact No - 011-23736256, Email Id - info@reachinternational.co.in <br /> <span style="color:<?php echo $color ?>;"><?php echo $status ?></span></td>
</tr>-->

</table> 
<br>

<!-- End company details block  -->
 
<!--------- Challan details ------------------->
<table border="1" style="margin-top:30px; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;" id="TblePart">
<tbody>
<tr style="color:#000"> <th width="5%" style="text-align:center;" class="po-table-head-font"><b>Sr.</b></th> <th  width="58%" colspan="3" style="text-align:center;" class="po-table-head-font"><b>www.reachinternational.co.in</b></th> <th style="text-align:center;"  width="7%" class="po-table-head-font"><b>Cont.</b></th> <th style="text-align:center;" width="25%" colspan="2" class="po-table-head-font"><b>011-23736256</b></th><th style="text-align:center;" width="8%" class="po-table-head-font"><b>Returnable</b></th>
</tr>
<tr style="color:#000; font-size:5px;"> <th width="5%" style="text-align:center;" class="po-table-head-font"><b>Sr.</b></th> <th  width="16%" class="po-table-head-font"><b>Part No</b></th> <th  width="7%" class="po-table-head-font"><b>Price</b></th> <th  width="35%" class="po-table-head-font"><b>Description</b></th> <th  width="7%" class="po-table-head-font"><b>Qty</b></th><th  width="13%" class="po-table-head-font"><b>Machine No.</b></th><th  width="12%" class="po-table-head-font"><b>Issued To</b></th><th  width="8%" class="po-table-head-font"><b> Returnable</b></th></tr>

<?php   
//ddump($getInfo);
$i=1;
foreach($getInfo as $val) {
	if($val->IsEdit =='1'){
		$partname = $val->Part_No;
	}else{
		$partname = $val->partname.'['.$val->identification_no.']';
	}
	$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $val->Part_No, 'store_location' => $val->store_location))->row();
	$purchase_price = $row_item2->purchase_price;
echo "<tr><td style='text-align:center' width='5%'>".$i."</td><td width='20%'; style='text-align:left;'><span id='des'>".$partname."</span></td> <td width='5%'>".$val->max_price."</td> <td width='41%' style='text-align:left;'>".$val->Description."</td> <td width='5%'>".$val->Qty."</td><td width='9%' style='text-align:left;'>".$val->machine_name."</td><td width='12%' style='text-align:left;'>".$val->name."</td><td width='8%'>".$val->Non_Return."</td> </tr>";
$i++;
}
?>
</tbody>	
</table> 
<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="33.3%" style="text-align:left;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:center;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:right;"></td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="33.3%" style="text-align:left;font-size: 12px; color: #000;">Issued By: <span style="font-family: remachinescript_personal_use; font-size: 12px;"><?php echo $CreatedBy; ?></span></td>
		<td width="33.3%" style="text-align:center; font-size: 12px; color: #000;">Checked By: <span style="font-family: remachinescript_personal_use; font-size: 12px;"><?php if($statusCh == '1'){ echo $Approver_Id; }?></span></td>
		<td width="33.3%" style="text-align:right;">Signature:</td>
	</tr>
</table>




