<style>
table {
  margin-top: 100px;
}
</style>
<!--------- Start logo ------------->
<table cellpadding="0" cellspacing="0" border="0" style="text-align:right; width: 100%;"> 
<tbody>
<tr>
<td>
<img src="<?php echo $image_path; ?>" border="0" width="160">
</td>
</tr>
</tbody>
</table>
<!--------- End logo ------------->

<!-- Start company details block  -->
<table cellspacing="0" cellpadding="1" border="0" style="width: 100%;"> 
<thead>
<tr style="font-size:20px; line-height: 35px; font-family:Arial, Helvetica, sans-serif;">
<th width="50%">Reach International</th>
<th colspan="2" width="50%" style="color:#005580"><b>Purchase Order</b></th>
</tr>
</thead>

<tbody style="font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:22px; padding-top:10px;">
<tr>
<td width="50%">A Plot No.21, Palam Matiala Road, Madhu Vihar,<br> Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br> Contact No. 011-23736256 <br> Email Id - info@reachinternational.co.in <br> <span style="color:<?php echo $po_status ?>;"><?php echo $po_status ?></span></td>
<td width="25%">Date <br> PO Number <br> Created By<br> </td>
<td width="25%" border="0"><?php echo date('d-m-Y', $timestamp) ?> <br><?php echo $purchases[0]->po_number ?> <br> <?php echo $po_data->creator ?></td>
</tr>
</tbody>
</table>
<!-- End company details block  -->

<table cellspacing="0" cellpadding="1" border="0" style="width: 100%;">
<!--------- Vendor and shipping address block ------>
<tbody>
<tr style="background-color:#005580;color:#FFF;width:100%;font-family:Arial, Helvetica, sans-serif; font-size:17px ; line-height:30px;">
<th width="50%"><b>Vendor</b></th>
<th width="1%" style="background-color:#FFF"></th>
<th width="49%"><b>Ship To</b></th>
</tr>

<tr style="font-family:Arial, Helvetica, sans-serif;font-size:15px; line-height:20px;">
<td width="50%" style="padding-top:10px;padding-bottom:10px;">
<?php echo $vendor_name; ?><br>
<span style="font-size:15px;">Billing Address: </span>
<?php echo $vendor_data->billing_address; ?><br> 
<span style="font-size:15px;">Email: </span>
<?php echo  $vendor_data->email; ?><br> 
<span style="font-size:15px;">Gst No: </span><?php echo $vendor_data->gst_no; ?><br> 
<span style="font-size:15px;">Phone No: </span>
<?php echo ($vendor_data->contact_person_no) ? $vendor_data->contact_person_no : "-"; ?>
</td>
<td width="1%"></td>
<td width="49%" style="font-size:15px;"><?php echo nl2br($purchases[0]->shipping_address); ?></td>
</tr>
<!--------- End vendor and shipping block --------->
</tbody>
</table>

<!--------- product details ------------------->
<table border="1" cellpadding="1" cellspacing="0" align="center" style="border-collapse: collapse; width: 100%;">
<tbody>
<tr style="background-color:#005580;color:#FFF; font-family:Arial, Helvetica, sans-serif;font-size:15px; line-height:30px;"> 
<th width="15%">S.No.</th> 
<th width="25%">Product Detail</th> 
<th width="15%">Qty</th> 
<th width="15%">Currency</th> 
<th width="10%">Unit Price</th> 
<th width="10%">Gst Amount</th> 
<th width="10%">Gst</th> 
<th width="15%">Total</th>
</tr>

<?php 

$i=1;
//echo "<pre> =============".$tot_amt;exit;
foreach($purchases as $val) {
    
    $tot   = round($val->total, 2);
$price = round($val->price, 2);        
$gst_amount = ( ($price * $val->quantity) * $val->gst ) / 100 ;
?>

<tr style="font-family:Arial, Helvetica, sans-serif;font-size:13px; line-height:25px;">
<td><?php echo $i; ?></td>
<td><span id="des"><?php echo $val->part_name.'['.$val->identification_no.']' ?></span></td>
<td><?php echo $val->quantity; ?></td> 
<td><?php echo $val->po_currencytype; ?></td> 
<td><?php echo $price; ?></td>
<td><?php echo $gst_amount; ?></td>
<td><?php echo $val->gst; ?></td>
<td><?php echo $tot; ?></td> 
</tr>

<?php
$i++;
}
?>

<tr style="font-family:Arial, Helvetica, sans-serif;font-size:13px; line-height:25px;">
<td width="75%" colspan="5"> </td> 
<td width="10%">Total</td>
<td width="15%">Rs. <?php echo $total_val; ?></td> 
</tr>
<tr>
<td width="100%" colspan="7" style="font-family:Arial, Helvetica, sans-serif; font-size:12px;line-height:18px;"><?php echo ucfirst($tot_amt); ?></td> 
</tr>
</tbody>	
</table>
<!-------- product details end --------------------->

<!---------- Notes and Instructions block ----------->
<h3 style="font-family:Arial, Helvetica, sans-serif;">Notes and Instructions</h3>
<ol style="font-family:Arial, Helvetica, sans-serif;">
<?php	$str="";$i=1;
foreach($instructions as $inr) {
echo "<li>$inr->instruction</li>";
$i++;
}
?>
</ol><!------ Notes and Instructions block end ---------->

<!---- Terms and Conditions ------------------------>
<h3 style="font-family:Arial, Helvetica, sans-serif;">Terms and Conditions</h3>
<ol style="font-family:Arial, Helvetica, sans-serif;">
<li>The goods supplied should strictly confirm to the specifications/brand indicated on the purchase order</li>
<li>Material acceptance is subject to inspection and approval at the time of delivery.</li>
<li>Goods found according to specifications etc will be rejected at supplier's risk and cost.</li>
</ol>
<!---- Terms and Conditons block end --->
