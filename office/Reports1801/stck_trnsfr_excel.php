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
$qry=$_SESSION['qry_stck_tra'];
$rprt_typ=$_REQUEST['rprt'];
$search_by=$_SESSION['search_by'];
$search_type=$_SESSION['search_type'];
$search_value=$_REQUEST['serch_val'];
$title_blnz=$_SESSION['title_blnz'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock_trnsfr'.".xls");

?>
<table border=1>

		<tr><td colspan="6"><h3><?php echo $title_blnz ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Company Id</th>
				<th>Batch Id</th>
				<th>Couter To</th>
				<th>Transfer Qty</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
			$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
			$qty_transferred=$Rows->qty_transferred;
			$transfer_index=$Rows->qty_transferred;
			if($transfer_index)
			$cto=getAfield($conn,"cto","counter.counter_transfer_m","where transfer_index='$transfer_index'");
			$sum_total=$sum_total+$qty_transferred;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td><?php echo $ptype ?></td>
			<td><?php echo $mfgr ?></td>
			<td><?php echo $batch_id ?></td>
			<td><?php echo $cto ?></td>
			<td><?php echo $qty_transferred ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="6">Total</td>
			<td align="center"><?php echo $sum_total ?></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>