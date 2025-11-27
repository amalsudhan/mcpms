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
 if($countr_indx) $scheme=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'local_purchase_scheme'.".xls");

?>
<table border=1>
<tr><td colspan="6"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
<?php
$sel_counter=$_REQUEST['sel_counter'];
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$sel_counter");
			
if($date1 && $date2)
	$title="Local Purchase Details Of $scheme From $date1 To $date2";
else
	$title="Local Purchase Details Of $scheme and Date $date1";
?>
		
		<tr><td colspan="6"><h3><?php echo $title ?></h3></td></tr>
		<tr><td colspan="4"><b><h4><?php echo $scheme ?></h4></b></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Bill No</th>
				<th>Date</th>
				<th>Card Number</th>
				<th>IP Number</th>
				<th>Patient Name</th>
				<th>Payment Status</th>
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
				$bill_date=$Rows->bill_date;
				$dis_bill_dat=getdisplaydate($bill_date);
				$bill_time=$Rows->bill_time;
				$patient=$Rows->patient;
				$card_num=$Rows->card_num;
				$ip_num=$Rows->ip_num;
				//$patient=$Rows->patient;
				$scheme_index=$Rows->scheme_index;
			    if($scheme_index) $scheme=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$scheme_index");
				$paystatus=$Rows->paystatus;
				if($paystatus==1)
				$paymode='Not Paid';
				if($paystatus==2)
				$paymode='By Cheque';
				if($paystatus==3)
				$paymode='By Cash';
				$total=$Rows->total;
				$sum_total=$sum_total+$total;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $billno ?></td>
			<td align="left"><?php echo $dis_bill_dat ?></td>
			<td align="left"><?php echo $card_num ?></td>
			<td align="left"><?php echo $ip_num ?></td>
			<td align="left"><?php echo $patient ?></td>
			<td align="left"><?php echo $paymode ?></td>
			<td align="right"><?php echo $total ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="5"><b>Total</b></td>
			<td align="right"><b><?php echo $sum_total ?></b></td>
		</tr>
		<?php
		}
		?>
	</table>