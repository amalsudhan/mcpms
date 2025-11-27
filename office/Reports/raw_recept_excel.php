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
$qry=$_SESSION['qry_rrcpt_rprt'];


$title_cnd=$_SESSION['title_rawr_item'];
$countr_indx=$_REQUEST['countr'];
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'raw_receipt_report'.".xls");

?>
<table border=1>
		<tr><td colspan="6"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
        <tr><td colspan="6"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h2></td></tr>
		<tr><td colspan="6"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Receipt Date</th>
				<th align="left">Receipt Id</th>
				<th align="left">Batch Id</th>
				<th align="left">Expiry</th>
				<th align="right">Qty</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$sreceipt_index=$Rows->sreceipt_index;
			$sreceipt_date=getAfield($conn,"sreceipt_date","godown.solution_receipt_m","where sreceipt_index=$sreceipt_index");
			$dis_redt=getdisplaydate($sreceipt_date);
			$sreceipt_id=$Rows->sreceipt_id;
			$batch_id=$Rows->batch_id;
			$expiry_date=$Rows->expiry_date;
			$dis_expire=getdisplayexpiry($expiry_date);
			$qty_received=$Rows->qty_received;
			$sum_qty=$sum_qty+$qty_received;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $dis_redt ?></td>
			<td align="left"><?php echo $sreceipt_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_expire ?></td>
			<td align="right"><?php echo $qty_received ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td colspan="5" align="right">Total Quantity</td>
			<td align="right"><?php echo $sum_qty ?></td>
		</tr>
		<?php
		
		}
		?>
	</table>