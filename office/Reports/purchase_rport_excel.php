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
$qry=$_SESSION['qry_purcha_rprt'];
$mode_sel=$_SESSION['mode_sel'];

$title_cnd=$_SESSION['title_purchse_item'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'purchase_report'.".xls");

?>
<table border=1>
        <tr><td colspan="6"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
        <tr><td colspan="6"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h2></td></tr>
		
		<tr><td colspan="6"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Invoice No</th>
				<th align="left">Invoice Date</th>
				<th align="left">Receipt Date</th>
				<th align="left">LR No</th>
				<th align="right">Amount</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			if($mode_sel==1 || $mode_sel==3 )
			{
				$invoice_index=$Rows->invoice_index;
				$invoiceno=$Rows->invoiceno;
				$sub_qry="select invoice_date,rec_date,lrno,amount from godown.purchase_invoice_m where invoice_index='$invoice_index'";
				$res_qry=pg_query($conn,$sub_qry);
				if($resl=pg_fetch_object($res_qry))
				{
					$invoice_date=$resl->invoice_date;
					$dis_invce=getdisplaydate($invoice_date);
					$rec_date=$resl->rec_date;
					$dis_rec=getdisplaydate($rec_date);
					$lrno=$resl->lrno;
					$amount=$resl->amount;
				}
				
			}
			else
			{
				$invoiceno=$Rows->invoiceno;
				$invoice_date=$Rows->invoice_date;
				$dis_invce=getdisplaydate($invoice_date);
				$rec_date=$Rows->rec_date;
				$dis_rec=getdisplaydate($rec_date);
				$lrno=$Rows->lrno;
				$amount=$Rows->amount;
			}
			$sum_amnt=$sum_amnt+$amount;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $invoiceno ?></td>
			<td align="left"><?php echo $dis_invce ?></td>
			<td align="left"><?php echo $dis_rec ?></td>
			<td align="left"><?php echo $lrno ?></td>
			<td align="right"><?php echo $amount ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td colspan="5" align="right">Total Amount</td>
			<td align="right"><?php echo $sum_amnt ?></td>
		</tr>
		<?php
		
		}
		?>
	</table>