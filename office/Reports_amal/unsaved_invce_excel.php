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
$qry=$_SESSION['qry_unsav_invce'];


$title_cnd=$_SESSION['title_issue_item'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'unsaved_invoice'.".xls");

?>
<table border=1>
        <tr><td colspan="5"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
        <tr><td colspan="5"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h2></td></tr>
		<tr><td colspan="5"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Invoice Number</th>
				<th>Invoice Date</th>
				<th>Supplier</th>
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
			$invoiceno=$Rows->invoiceno;
			$invoice_date=$Rows->invoice_date;
			$dis_invce=getdisplaydate($invoice_date);
			$supplier=$Rows->supplier;
			$sup_index=$Rows->sup_index;
			$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
			$amount=$Rows->amount;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $invoiceno ?></td>
			<td><?php echo $dis_invce ?></td>
			<td><?php echo $supplier_name ?></td>
			<td><?php echo $amount ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		
		<?php
		
		}
		?>
	</table>