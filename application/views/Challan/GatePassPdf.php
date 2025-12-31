<!-- All style goes here -->
<style>
.po-table-head-font, {
font-size:12px;
padding:5px;
}
h4{
	margin-bottom:6%;
}
h1{
font-size:30px;
}
.content{
font-size:10px;
} 
.div_tbl { border: 1px double Black; }
table { border-collapse: collapse; } 

.shipping_tbl tr{height:auto;}
.shipping_tbl td{height:100%}
hr {
  border: none;
  height: .1px;
  /* Set the hr color */
  color: #ccc;  /* old IE */
  background-color: #ccc;  /* Modern Browsers */
}
</style>

<table cellpadding="0" cellspacing="0" border="0" style="margin-bottom:20px; width: 100%;"> 
	<tr>
		<td width="15%"><img src="<?php echo $image_path; ?>" width="120" /></td>
		<td width="70%" style="text-align:center;"><div style="text-align:center;margin-bottom:-20%;"><b>Gate Pass</b></div><div style="text-align:center;margin:0;font-size:25px;"><b>REACH INTERNATIONAL</b></div><span class="content" style="text-align:center;margin-bottom:0%;font-size:10px;"> 21, Palam Matiala Road, Madhu Vihar Opp sector 5, Dwarka New Delhi-110059 <br>GST No. 07AALFR3906M1ZS</span><br /><span class="content" style="text-align:center;margin-bottom:6%;">www.reachinternational.co.in &nbsp;&nbsp;&nbsp; Contact No.: 011-23736250</span></td>
		<td width="15%" border="0"><h5></h5><span class="content" style="text-align:left;margin-bottom:6%;">CH No:<?php echo $Challan_No ?> <br>Dated : <?php echo date('d-m-Y', $timestamp) ?></span></td>
	</tr>
</table>

<!--------- End logo ------------->

<!-- Start company details block  -->  
<table cellspacing="0" cellpadding="1" border="0" style="margin-bottom:10px; width: 100%;"> 
<br>
<!--<thead>
<tr>
<th style="text-align:center;margin-bottom:6%;"><h4 style="text-align:center;margin-bottom:6%;">Gate Pass</h4></th>
</tr>
<tr>
<th style="text-align:center;text-transformation:uppercase"><h1>REACH INTERNATIONAL</h1></th>
</tr>
<tr>
<th style="text-align:center;margin-bottom:6%;"><span class="content" style="text-align:center;margin-bottom:6%;"> 21, Palam Matiala Road, Madhu Vihar Opp sector 5, Dwarka New Delhi-110059 <br>GST No. 07AALFR3906M1ZS</span></th>
</tr>
<tr>
<th style="text-align:center;margin-bottom:6%;"><span class="content" style="text-align:center;margin-bottom:6%;">www.reachinternational.co.in &nbsp;&nbsp;&nbsp; Contact No.: 011-23736250</span></th>
</tr>
</thead>-->
<?php
if($ChMApp->status =='0'){
	$status='Pending'; 
	$color='red';
}else{
	$status='Approved';
	$color='#07bc62';
}
?> 
<!--<tr>
<th style="text-align:right;margin-bottom:6%;font-size:10px;">CH No: <?php echo $Challan_No ?> <br>Dated: <?php echo date('d-m-Y', $timestamp) ?></th>
</tr>-->
<tr>
<?php
if($Vendor != ''){
	$Vendor =$Vendor.'<br>';
	if(isset($VendorAddr)){
		$Vendor .=$VendorAddr.'<br>';
	}
	if(isset($VendorGstno)){
		$Vendor .="GST:".$VendorGstno.'<br>';
	}
}else{
	$Vendor ='____________________________________________________________________';
}
?>

<td style="text-align:left;margin-bottom:6%;margin-top:10%;font-size:10px; width:30%;" ><?php echo $Vendor; ?> </td>
<td style="width:20%;">&nbsp;</td>
<td style="text-align:left;margin-bottom:6%;margin-top:10%;font-size:10px; width:50%;">Out for_____________________________________Days</td>
</tr> 
<!--<tr>
<td width="100%" style="text-align:center" class="content">A Plot No.21, Palam Matiala Road, Madhu Vihar, Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br />GST No.07AALFR3906M1ZS, Contact No - 011-23736256, Email Id - info@reachinternational.co.in <br /> <span style="color:<?php echo $color ?>;"><?php echo $status ?></span></td>
</tr>-->

</table> 

<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="33.3%" style="text-align:left;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:center;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:right;"></td>
	</tr>
</table>

<!-- End company details block  -->
 
<!--------- Challan details ------------------->
<table border="1" style="margin-top:30px;font-size:10px;width: 100%; border-collapse: collapse;" id="TblePart">
<tbody>
<tr style="color:#000"> <th width="5%" style="text-align:center;" class="po-table-head-font">Sr.</th> <th  width="10%" class="po-table-head-font">Part No</th><th  width="10%" class="po-table-head-font">Machine</th> <th  width="25%" class="po-table-head-font">Description</th> <th  width="7%" class="po-table-head-font">Qty</th><th  width="10%" class="po-table-head-font">Cost</th><th  width="25%" class="po-table-head-font">Remarks</th><th  width="8%" class="po-table-head-font">Returnable</th></tr>

<?php   
//.'['.$getInfo['emp_id'].']'  
$i=1;
foreach($getInfo as $val) {
	if($val->IsEdit =='1'){ 
		$partname = $val->Part_No;
		$Description = $val->Description;
	}else{
		//$partname = $val->partname.'['.$val->identification_no.']';
		$partname = $val->identification_no;
		$Description = $val->partname;
	}
	//$val->Description
echo "<tr><td style='text-align:center' width='5%'>".$i."</td><td width='10%'; ><span id='des'>".$partname."</span></td><td width='10%'; ><span id='des'>".$val->machine_name."</span></td><td width='25%'>".$Description."</td> <td width='7%'>".$val->Qty."</td><td width='10%'>".$val->Cost."</td><td width='25%'>".$val->Remarks."</td><td width='8%'>".$val->Non_Return."</td> </tr>"; 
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

<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%;width: 100%;font-size:10px;width: 100%;border-collapse: collapse;">
	<tr>
		<td width="50%" style="text-align:left;font-size: 12px; color: #000;">Approver Sign:</td>
		<td width="30%" style="text-align:right; font-size: 12px; color: #000;">Security Sign: <br>Date: <br> Out Time:</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="33.3%" style="text-align:left;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:center;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:right;"></td>
	</tr>
</table>
<hr>
<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="33.3%" style="text-align:left;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:center;font-family: cursive; font-size: 12px; color: #000;"></td>
		<td width="33.3%" style="text-align:right;"></td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0" border="0" style="margin-top:6%; width: 100%;font-size:10px;width: 100%; border-collapse: collapse;">
	<tr>
		<td width="25%" style="text-align:left;font-size: 12px; color: #000;">Issued By: <span style="font-family: remachinescript_personal_use; font-size: 12px;"><?php echo $CreatedBy; ?></span></td>
		<td width="25%" style="text-align:left;font-size: 12px; color: #000;">Issued To: <span style="font-family: remachinescript_personal_use; font-size: 12px;"><?php echo $Issue_To; ?></span></td>
		<td width="25%" style="text-align:center; font-size: 12px; color: #000;">Checked By: <span style="font-family: remachinescript_personal_use; font-size: 12px;"><?php echo $Approver_Id; ?></span></td>
		<td width="25%" style="text-align:right;">Signature:</td>
	</tr>	<tr>
		<td width="50%" style="text-align:left;font-size: 12px; color: #000;"><span style="font-size: 12px;">Reach international <br>186/1  sector 16 Dwarka near metro Pillar no 855 Dwarka New Delhi -110078</span></td>
	</tr>
</table>




