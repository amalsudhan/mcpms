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
 if($countr_indx) $scheme=$countr_indx;//getAfield($conn,"counter_id","parameter.counter_m"," where status='C' and counter_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'local_purchase_ip rep'.".xls");

?>
<table border=1>
<tr><td colspan="7"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
<?php
if($date1 && $date2)
	$title="Local Purchase Details Of IP No $scheme From $date1 To $date2";
else
	$title="Local Purchase Details Of IP No $scheme and Date $date1";
?>
		
		<tr><td colspan="5"><h3><?php echo $title ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Bill No</th>
				<th>Date</th>
				<th>IP Number</th>
				<th>Patient</th>
				<th>Total</th>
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
				$bill_date=$Rows->bill_date;
				$dis_bill_dat=getdisplaydate($bill_date);
				$bill_time=$Rows->bill_time;
				$ipnum=$Rows->ip_num;
				$patient=$Rows->patient;
				$total=$Rows->total;
				$sum_total=$sum_total+$total;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $billno ?></td>
			<td><?php echo $dis_bill_dat ?></td>
			<td><?php echo $ipnum ?></td>
			<td><?php echo $patient ?></td>
			<td><?php echo $total ?></td>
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