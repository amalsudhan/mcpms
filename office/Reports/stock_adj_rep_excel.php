<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
$qry=$_SESSION['table_qry_stock_adj'];
$countr_indx=$_REQUEST['counter']; 
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'exp_counter'.".xls");

?>
<table border=1>
<tr><td colspan="12"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
<?php

	$title="Stock Adjustment Details At $countr_id From $date1 To $date2";

?>
		<tr><td colspan="12"><h3><?php echo $title ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Ref.No</th>
				<th>Date</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Batch</th>
				<th>Mfgr</th>
				<th>Expiry</th>
				<th>Rate</th>
				<th>Counter</th>
				<th>Quantity</th>
				<th>Adj.Qty</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
				$san_id=$Rows->san_id;
				$san_index=$Rows->san_index;
				$san_date=getAfield($conn,"san_date","godown.san_m","where san_index='$san_index'");
				$counter=getAfield($conn,"counter_id","godown.san_m","where san_index='$san_index'");
				$dis_san=getdisplaydate($san_date);
				$product_index=$Rows->product_index;
				$batch_id=$Rows->batch_id;
				$expiry_date=$Rows->expiry_date;
				$dis_exp=getdisplaydate($expiry_date);
				$sr=$Rows->sr;
				$product_index=$Rows->product_index;
				$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
				$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
				$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
				$qty_ordered=$Rows->qty_recorded;
				$actual_qty=$Rows->actual_qty;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $san_id ?></td>
			<td align="left"><?php echo $dis_san ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $mfgr ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $sr ?></td>
			<td align="left"><?php echo $counter ?></td>
			<td align="left"><?php echo $qty_ordered ?></td>
			<td align="left"><?php echo $actual_qty ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<!--<tr>
			<td align="center" colspan="5">Total</td>
			<td align="right"><?php echo $sum_total ?></td>
		</tr>-->
		<?php
		}
		?>
	</table>