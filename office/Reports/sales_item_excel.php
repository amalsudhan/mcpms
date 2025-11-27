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
$qry=$_SESSION['qry_sale'];
$rprt_typ=$_REQUEST['rprt'];
$search_by=$_SESSION['search_by'];
$search_type=$_SESSION['search_type'];
$search_value=$_REQUEST['serch_val'];
$title_cnd=$_SESSION['title_cnd'];
$countr_indx=$_REQUEST['countr'];
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales_item'.".xls");

?>
<table border=1>
<?php
if($date1 && $date2)
{
	if($search_value)
	$title="Item Wise Sales Of $countr_id From $date1 To $date2 and ".$title_cnd;
	else
	$title="Item Wise Sales Of $countr_id From $date1 To $date2";
}	
else
{
	if($search_value)
	$title="Item Wise Sales Of $countr_id, $date1 and ".$title_cnd;
	else
	$title="Item Wise Sales Of $countr_id, $date1";
}
?>
		<tr><td colspan="6"><h3><?php echo $title ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Company Id</th>
				<?php
				if($rprt_typ==1)
				{
				?>
				<th>Sales Count</th>
				<?php
				}
				else
				{
				?>
				<th>Batch Id</th>
				<th>Bill No</th>
				<th>Bill Date</th>
				<th>Sales Quantity</th>
				<?php
				}
				?>
				
				<th>Amount</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			if($rprt_typ==1)
			$count=$Rows->tota;
			else
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			$billno=$Rows->billno;
			$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
			$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
			$billdate1=getAfield($conn,"bill_date","counter.sales_m","where billno='$billno'");
			$billdate=getdisplaydate($billdate1);
			$sum_total=$sum_total+$count;
			$amount=$Rows->amount;
			$tot_amnt=$tot_amnt+$amount;
			$sales=$Rows->quantity;
			$sales_tot=$sales_tot+$sales;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $description ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $mfgr ?></td>
			<?php
			if($rprt_typ==1)
			{
			?>
			<td align="right"><?php echo $count ?></td>
			<?php
			}
			else
			{
			?>
			<td align="left"><?php echo $batch_id ?></td>
			<?php
			}
			?>
			<?php
			if($rprt_typ==2)
			{
			?>
			<td align="left"><?php echo $billno ?></td>
			<td align="left"><?php echo $billdate ?></td>
			<td align="right"><?php echo $sales ?></td>
			<?php
			}
			?>
			<td align="right"><?php echo $amount ?></td>
		</tr>
		<?php
			$sl++;
		}
		if($rprt_typ==1)
		{
		?>
		<tr>
			<td align="center" colspan="4">Total</td>
			<td align="right"><?php echo $sum_total ?></td>
			<td align="right"><?php echo $tot_amnt ?></td>
		</tr>
		<?php
		}
		if($rprt_typ==2)
		{
		?>
		<tr>
			<td align="center" colspan="7"><b>Total</b></td>
			<td align="right"><b><?php echo $sales_tot ?></b></td>
			<td align="right"><b><?php echo $tot_amnt ?></b></td>
		</tr>
		<?php
		}
		}
		?>
	</table>