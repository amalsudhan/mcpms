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


$title_cnd=$_SESSION['title_issue_item'];

$countr_indx=$_REQUEST['countr'];

if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'debit_note_report'.".xls");

?>
<table border=1>
		<tr><td colspan="7"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
		<tr><td colspan="7"><h3><?php echo $title_cnd ?></h2></td></tr>
        <tr><td colspan="7"><h3><?php echo $ptitle ?></h2></td></tr>
		<tr>
				<th>Sl No.</th>
				<th>Ref No</th>
				<th>Date</th>
				<th>Company Id</th>
				<th>Debit Amount</th>
                <th>Invoice Amount</th>
				<th>Invoice No</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
        $tot_invoice_amount=0;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
            $refno=$Rows->refno;
            $issue_date=$Rows->issue_date;
            $issue_date_dis=getdisplaydate($issue_date);
            $amount=$Rows->amount;
            $comp_id=$Rows->comp_id;
            $invoiceno=$Rows->invoiceno;
            $invoice_amount=$Rows->invoice_amount;
            $tot_invoice_amount=$tot_invoice_amount+$invoice_amount;

		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $refno ?></td>
			<td><?php echo $issue_date_dis ?></td>
            <td><?php echo $comp_id ?></td>
			<td><?php echo $amount ?></td>
		    <td><?php echo $invoiceno ?></td>
			<td><?php echo $invoice_amount ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td colspan="6" align="center">Total Invoice Amount</td>
			<td><?php echo $tot_invoice_amount ?></td>
		</tr>
		<?php
		
		}
		?>
	</table>