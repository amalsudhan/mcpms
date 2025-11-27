<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$date1=htmlentities(pg_escape_string($_REQUEST['datep1']));
if($date1)
$db_from=getdbdate($date1);

$date2=htmlentities(pg_escape_string($_REQUEST['datep2']));
if($date2)
$db_from=getdbdate($date2);

$qry=$_SESSION['qry_rcpt_rprt'];

$ptitle=$_SESSION['pname'];

$title_cnd=$_SESSION['title_issue_item'];

$countr_indx=$_REQUEST['countr'];

if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'receipt_report'.".xls");

?>
<table border=1>
		<tr><td colspan="7"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
		<tr><td colspan="7"><h3><?php echo $title_cnd ?></h2></td></tr>
        <tr><td colspan="7"><h3><?php echo $ptitle ?></h2></td></tr>
		<tr>
				<th>Sl No.</th>
				<th>Receipt Date</th>
				<th>Receipt Id</th>
				<th>Batch Id</th>
				<th>Expiry</th>
                <th>Product Name</th>
				<th>Quantity</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$receipt_index=$Rows->receipt_index;
			$receipt_date=getAfield($conn,"receipt_date","godown.godown_receipt_m","where receipt_index=$receipt_index");
			$dis_redt=getdisplaydate($receipt_date);
			$receipt_id=$Rows->receipt_id;
			$batch_id=$Rows->batch_id;
			$expiry_date=$Rows->expiry_date;
			$dis_expire=getdisplayexpiry($expiry_date);
			$qty=$Rows->qty;
			$sum_qty=$sum_qty+$qty;
			$prodectindex=$Rows->product_index;
		    $pname=getAfield($conn,"description","parameter.product_m","where  product_index='$prodectindex'");

		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $dis_redt ?></td>
			<td><?php echo $receipt_id ?></td>
			<td><?php echo $batch_id ?></td>
			<td><?php echo $dis_expire ?></td>
            <td><?php echo $pname ?></td>
			<td><?php echo $qty ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td colspan="6" align="center">Total Quantity</td>
			<td><?php echo $sum_qty ?></td>
		</tr>
		<?php
		
		}
		?>
	</table>