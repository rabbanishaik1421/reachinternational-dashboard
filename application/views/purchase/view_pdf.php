<!-- All style goes here -->
<style>
.po-table-head-font, {
font-size:10px;
}

.content, {
font-size:10px;
}
.div_tbl { border: 1px double Black; }
table { border-collapse: collapse; }

.shipping_tbl tr{height:auto;}
.shipping_tbl td{height:100%}
</style>
<!-- All style goes here -->
<!-------- logo ---------------->
<!-- <table cellpadding="0" cellspacing="0" border="0" style="text-align:right; width: 100%;"> 
<tr>
<td colspan="2" width="60%" style="color:#005580;font-size:20px;"><b>Purchase Order</b></td>
<td width="40%"><img src="<?php echo $image_path; ?>" border="0" width="160" /></td>
</tr>
</table> -->


<table cellpadding="0" cellspacing="0" border="0"> 
	<tr>
		<td width="30%"><img src="<?php echo $image_path; ?>" width="120" /></td>
		<td width="33%"></td>
		<td width="15%"><h5></h5><b>Date :</b> <br /> <b>PO Number :</b> <br /> <b>Created By :</b> <br /> </td>
		<td width="22%" border="0" class="content"><h5></h5><?php echo date('d-m-Y', $timestamp) ?> <br /><?php echo $purchases[0]->po_number ?> <br /> <?php echo $po_data->creator ?></td>
	</tr>
</table>

<!--------- End logo ------------->

<!-- Start company details block  -->
<table cellspacing="0" cellpadding="1" border="0" style="margin-bottom:10px; width: 100%;"> 
<thead>
<!-- <tr style="font-size:20px;"> -->
<tr>
<th style="text-align:center"><h4>Reach International</h4></th>
<!--<th colspan="2" width="50%" style="color:#005580"><b>Purchase Order</b></th>-->
</tr>
</thead>

<tr>
<td width="100%" style="text-align:center" class="content">A Plot No.21, Palam Matiala Road, Madhu Vihar, Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br />GST No.07AALFR3906M1ZS, Contact No - 011-23736256, Email Id - info@reachinternational.co.in <br /> <span style="color:<?php echo $color ?>;"><?php echo $po_status ?></span></td>

</tr>

</table> 
<!-- End company details block  -->

<table height="10"><tr><td></td></tr></table>

<table style="margin-bottom:10px; width: 100%;" class="shipping_tbl">

<tr><td width="50%"  class="div_tbl"><div class=""><b>&nbsp;Issued To</b><br/><span>&nbsp;Billing Address: </span><br/>&nbsp;<?php echo $vendor_name; ?><br />&nbsp;<?php echo $vendor_data->billing_address; ?><br /> <span >&nbsp;Email: </span><?php echo  $vendor_data->email; ?><br /> <span >&nbsp;Gst No: </span><?php echo $vendor_data->gst_no; ?><br /> <span>&nbsp;Phone No: </span><?php echo $vendor_data->contact_person_no; ?></div></td>
<td width="3%" ></td>

<td width="47%" class="div_tbl">
<div ><b>&nbsp;Shipping Address</b><br/>&nbsp;<?php echo nl2br($purchases[0]->shipping_address); ?>
</div>
</td>
</tr>

</table>

<div style="margin-bottom:10px; width: 100%;" ></div>

<!--------- product details ------------------->
<table  border="1" style="width: 100%;" >
<tbody>
<tr style="background-color:#005580;color:#FFF"> <th width="5%" class="po-table-head-font">S.N</th> <th width="45%"; class="po-table-head-font">Product Detail</th> <th width="5%" class="po-table-head-font">Qty</th><th width="5%" class="po-table-head-font">Currency</th> <th width="10%" class="po-table-head-font">Unit Price</th><th width="9%" class="po-table-head-font">Disc% (-)</th><th width="8%" class="po-table-head-font">Gst</th> <!--th width="11%" class="po-table-head-font">Gst Amt (+)</th--> <th width="6%" class="po-table-head-font">Gst</th> <th width="12%" class="po-table-head-font">Total</th>
</tr>

<?php 

$i=1;
//echo "<pre> =============".$tot_amt;exit;
$CGST_SGST = $IGST = 0;
foreach($purchases as $val) {
$tot   = round($val->total, 2);
$price = round($val->price, 2);        
$discount_percent = round($val->discount_percent, 2);        
$gst_type = $val->gst_type;
if($gst_type=='CGST+SGST'){
	$gstPercent = ($val->gst)/2;
	$gst_amount = ( (($price * $val->quantity)-($price * $val->quantity* ($val->discount_percent/100))) * $gstPercent ) / 100 ;
	$gst_amount = round($gst_amount, 2);
	$CGST_SGST = $CGST_SGST + $gst_amount;
	$tot = $tot-($gst_amount*2);
}else if($gst_type=='IGST'){
	$gstPercent = $val->gst;
	$gst_amount = ( (($price * $val->quantity)-($price * $val->quantity* ($val->discount_percent/100))) * $gstPercent ) / 100 ;
	$gst_amount = round($gst_amount, 2);
	$IGST = $IGST + $gst_amount;
	$tot = $tot-$gst_amount;
} 

//echo "<tr><td width='5%'>".$i."</td><td width='35%'; ><span id='des'>".$val->part_name.'['.$val->identification_no.']'."</span></td><td width='5%'>".$val->quantity."</td> <td width='10%'>".$price."</td><td width='9%'>".$discount_percent."</td><td width='10%'>".$gst_type."</td><td width='9%'>".$gst_amount."</td><td width='8%'>".$val->gst."%</td><td width='12%'>".$tot."</td> </tr>";
echo "<tr><td width='5%'>".$i."</td><td width='45%'; ><span id='des'>".$val->part_name.'['.$val->identification_no.']'."</span></td><td width='5%'>".$val->quantity."</td> <td width='10%'>".$val->po_currencytype."</td> <td width='10%'>".$price."</td><td width='9%'>".$discount_percent."</td><td width='10%'>".$gst_type."</td><td width='8%'>".$val->gst."%</td><td width='12%'>".number_format((float)$tot, 2, '.', '')."</td> </tr>";
$i++;

} ?>
<?php
if($CGST_SGST>0){
?>
<tr><td width="82%" colspan="6" align="right">CGST</td> <td width="6%" ></td><td width="12%"><?=number_format((float)$CGST_SGST, 2, '.', '')?></td></tr>
<tr><td width="82%" colspan="6" align="right">SGST</td> <td width="6%" ></td><td width="12%"><?=number_format((float)$CGST_SGST, 2, '.', '')?></td></tr>
<?php
}
if($IGST>0){
?>
<tr><td width="82%" colspan="6" align="right">IGST</td> <td width="6%" ></td><td width="12%"><?=number_format((float)$IGST, 2, '.', '')?></td></tr>
<?php
}
?>
<?php
if($purchases[0]->freight>0){
	$freightCharges = $purchases[0]->freight+($purchases[0]->freight*($purchases[0]->gst_freight)/100);
	$freightCharges = number_format((float)$freightCharges, 2, '.', '');
	$total_val = $total_val+$freightCharges;
?>
<tr><td width="82%" colspan="6" align="right"><b>Freight</b> : Rs.<?php echo nl2br($purchases[0]->freight); ?> + <b>GST on Freight</b>(<?php echo nl2br($purchases[0]->gst_freight); ?>%)</td><td width="6%" ></td><td width="12%"><?php echo $freightCharges;?></td> </tr>
<?php }?>
<?php 
$total_val = number_format((float)$total_val, 2, '.', '');
?>
<tr><td width="82%" colspan="6"><?php echo ucfirst($tot_amt); ?></td> <td width="6%" >Total</td><td width="12%">Rs. <?php echo $total_val; ?></td> </tr>

<!--<tr><td width="100%" colspan="7"><?php echo ucfirst($tot_amt); ?></td> </tr>-->
</tbody>	
</table>
<!-------- product details end --------------------->


<!---------- Notes and Instructions block ----------->
<!--<span style="margin-bottom:10px;">-->
<?php if($instructions) { ?>
<h3>Notes and Instructions</h3>
<?php	$str="";$i=1;

echo "<ol>";


	foreach($instructions as $inr) {
	echo "<li>$inr->instruction</li>";
	$i++;
	}

echo "</ol>"; } ?>
<!------ Notes and Instructions block end ---------->
<!--</span>-->



<!---- Terms and Conditions ------------------------>
<h3>Terms and Conditions</h3>
<?php echo $po_data->termsnconditions; ?>
<!---- Terms and Conditons block end --->


