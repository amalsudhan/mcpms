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
$qry_bad=$_SESSION['nearing'];
$title_exp=$_SESSION['title_exp'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'nearing_exp'.".xls");

?>
<table border=1>
		<tr><td colspan="6"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="6"><h3><?php echo $title_exp; ?></h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Expiry Date</th>
				<th>Invoice Number</th>
				<th>Invoice Date</th>
				<th>Quantity</th>
								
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
		$quantity=$Rows->qty;
		$invoice_index=$Rows->invoice_index;
		$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$qry_new = pg_query($conn, "select invoice_date from godown.purchase_invoice_m where invoice_index=$invoice_index");
		if($row = pg_fetch_object($qry_new)) 
		 $invoice_date = $row ->invoice_date;
		 $dis_invoice_date=getdisplaydate($invoice_date);
				
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $invoiceno ?></td>
			<td align="left"><?php echo $invoice_date ?></td>
			<td align="left"><?php echo $quantity ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<!--<tr>
			<td align="center" colspan="8">Total Amount</td>
			<td align="center"><?php echo $totl_amnt ?></td>
			
		</tr>-->
		<?php
		
		}
		?>
	</table>