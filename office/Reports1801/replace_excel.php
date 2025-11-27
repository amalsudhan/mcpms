<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
$distributor=$_REQUEST['distributor'];
if($date2)
		$db_from=getdbdate($date2);
$qry_bad=$_SESSION['replaced'];
$title_exp=$_SESSION['title_replace'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'repalce'.".xls");

?>
<table border=1>
		<tr><td colspan="8"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="8"><h3>Replaced Items Report</h3></td></tr>
		<tr><td colspan="8"><h3><?php echo $title_exp; ?> </h3></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Invoice Date</th>
				<th align="left">Invoice Number</th>
				<th align="left">Product name</th>
				<th align="left">Batch Id</th>
				<th align="left">Exp Date</th>
				<th align="left">Replaced Quantity</th>
				<th align="left">Amount</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_bad);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		$invoiceno=$Rows->invoiceno;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$replaced=$Rows->replaced;
		$invoice_index=$Rows->invoice_index;
		$cr=$Rows ->cr;
		$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$qry_new = pg_query($conn, "select invoice_date from godown.purchase_invoice_m where invoice_index=$invoice_index");
		if($row = pg_fetch_object($qry_new)) 
		 $invoice_date = $row ->invoice_date;
		 $dis_invoice_date=getdisplaydate($invoice_date);
		
		$Amount=$cr * $replaced;
		$tot_amnt=$tot_amnt+$Amount;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $dis_invoice_date ?></td>
			<td align="left"><?php echo $invoiceno ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $replaced ?></td>
			<td align="right"><?php echo $Amount ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="7">Total Amount</td>
			<td align="right"><?php echo $tot_amnt ?></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>