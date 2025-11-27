<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$xreceipt_index=$_REQUEST['xreceipt_index'];

$filename="badstock_receipt";
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".$filename.".doc");
//$agent->init();
?>
<form name="form1" id="form1" method="post">
<b>HDS Paying Counter</b>
<br>Medical College Hospital, Trivandrum
<br>
<br><div align="left"><b>Bad Stock Receipt Report</b></div>
<?php
$sql_main=pg_query($conn,"select * from godown.exgodown_receipt_m where xreceipt_index=$xreceipt_index");
if($row_ma=pg_fetch_object($sql_main))
{
	$xreceipt_id=$row_ma->xreceipt_id;
	$date=$row_ma->xreceipt_date;
	$dis_date=getdisplaydate($date);
	$ptype=$row_ma->ptype;
	$xfrom=$row_ma->xfrom;
	$transfer_id=$row_ma->transfer_id;
	$d_type=getAfield($conn,"categoryname","parameter.category","where categoryshort='$ptype'");

}
?>
	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="8">Receipt Id :<?php echo $xreceipt_id ?>    Date :<?php echo $dis_date ?>
			<br><br>Type :<?php echo $d_type ?>		From :<?php echo $xfrom ?>
			<br><br>Transfer Id :<?php echo $transfer_id ?></td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Product Name</th>
			<th>Type</th>
			<th>Comp Id</th>
			<th>Batch Id</th>
			<th>Expiry</th>
			<th>CR</th>
			<th>Issued</th>
			<th>Received</th>
			<th>Amount(Rs)</th>
		<tr>
		<?php
			$sql_product="select * from godown.exgodown_receipt_d where xreceipt_index='$xreceipt_index' order by xreceipt_dep_index";
			$sl=1;
			$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$transfer_id'");
			$qury_row=pg_query($conn,$sql_product);
			while($row_s=pg_fetch_object($qury_row))
			{
					
					$product_index=$row_s->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
					
					$batch_id=$row_s->batch_id;
					$expiry_date=$row_s->expiry_date;
					$dis_expire=getdisplaydate($expiry_date);
					$rate=$row_s->rate;
					$qty_issued=getAfield($conn,"quantity","counter.counter_damaged_stock_d","where product_index='$product_index' and cdamage_index='$cdamage_index'");
					$qty_received=$row_s->qty_received;
					$amount=$qty_received*$rate;
					$total=$total+$amount;
		
		?>
			<tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $ptype ?></td>
			<td align="center"><?php echo $comp_id ?></td>
			<td align="center"><?php echo $batch_id ?></td>
			<td align="center"><?php echo $dis_expir ?></td>
			<td align="center"><?php echo $rate ?></td>
			<td align="center"><?php echo $qty_issued ?></td>
			<td align="center"><?php echo $qty_received ?></td>
			<td align="center"><?php echo $amount ?></td>
		<tr>
		<?php
				$sl++;
				
			}
		
		?>
		<tr>
			<td align="center" colspan="7">Total</td>
			<td align="center" colspan="2"><?php echo $total ?></td>
		</tr>
	</table>
	<br>
	Prepared By
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	<br>
	Remarks:-
	
</form>