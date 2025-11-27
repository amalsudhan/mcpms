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
$qry=$_SESSION['table_qry'];
$countr_indx=$_REQUEST['counter'];
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales_ledger'.".xls");

?>
<table border=1>
<tr><td colspan="7"><h3><center><?php echo "HDS Paying Counter"; ?></center></h3></td></tr>
<tr><td colspan="7"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h3></td></tr>
<?php
if($date1 && $date2)
	$title="Drugd Cost Details Of $countr_id From $date1 To $date2";
else
	$title="Drugs Cost Details Of $countr_id and Date $date1";
?>
		<tr><td colspan="5"><h3><?php echo $title ?></h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Bill No</th>
				<th>Date</th>
				<th>Item Name</th>
				<th>Quantity</th>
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
				
				$billno=$Rows->billno;
				$bill_date=getAfield($conn,"bill_date","counter.sales_m","where billno='$billno'");
				$dis_bill_dat=getdisplaydate($bill_date);
				$amount=$Rows->amount;
				$quantity=$Rows->quantity;
				$product_index=$Rows->product_index;
				$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
				$sum_total=$sum_total+$amount;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $billno ?></td>
			<td><?php echo $dis_bill_dat ?></td>
			<td><?php echo $desc ?></td>
			<td><?php echo $quantity ?></td>
			<td><?php echo $amount ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="5">Total</td>
			<td align="right"><?php echo $sum_total ?></td>
		</tr>
		<?php
		}
		?>
	</table>