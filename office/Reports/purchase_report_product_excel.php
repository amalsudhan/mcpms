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
        <tr><td colspan="14"> <h3><center><?php echo "HDS Paying Counter"; ?></center></h3></td></tr>
        <tr><td colspan="14"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h3></td></tr>
		
		<tr><td colspan="14"><h4><?php echo $title_cnd ?></h4></td></tr>
		<tr>
				<th align="left">Sl No.</th>
				<th align="left">Invoice No</th>
				<th align="left">Invoice Date</th>
				<th align="left">Receipt Date</th>
				<th align="left">Product Name</th>
                <th align="left">Batch</th>
                <th align="left">Expiry Date</th>
                <th align="left">Qunty</th>
				<th align="left">SR</th>
				<th align="left">MRP</th>
				<th align="left">CR</th>
                <th align="left">Free</th>
                 <th align="left">Replaced</th>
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
			$invoice_index=$Rows->invoice_index;
			$invoiceno=$Rows->invoiceno;
			$prid=$Rows->product_index;
			$pname=getAfield($conn,"description","parameter.product_m","where product_index='$prid'");	
			$expiry=getdisplayexpiry($Rows->expiry_date);
			$amount=$Rows->amount;
			$sum_amnt=$sum_amnt+$amount;
			$qnt1=$Rows->qty;
			$free1=$Rows->free;
			$rep=$Rows->replaced;
			$batch=$Rows->batch_id;
			$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$prid' and batch_id='$batch' ");	
			$qnt=$qnt1*$pack;
			$supplier_rate=$Rows->supplier_rate;
			$mrp=$Rows->mrp;
			$cr=round(($Rows->cr),2);
			$free=$free1*$pack;
			$sub_qry="select invoice_date,rec_date,amount from godown.purchase_invoice_m where invoice_index='$invoice_index'";
			$res_qry=pg_query($conn,$sub_qry);
			if($resl=pg_fetch_object($res_qry))
			{
				$invoice_date=$resl->invoice_date;
				$dis_invce=getdisplaydate($invoice_date);
				$rec_date=$resl->rec_date;
				$dis_rec=getdisplaydate($rec_date);
				$lrno=$resl->lrno;
				
			}
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $invoiceno ?></td>
			<td align="left"><?php echo $dis_invce ?></td>
			<td align="left"><?php echo $dis_rec ?></td>
			<th align="left"><?php echo $pname ?></th>
            <th align="left"><?php echo $batch ?></th>
            <th align="left"><?php echo $expiry ?></th>
            <th align="left"><?php echo $qnt ?></th>
			<th align="left"><?php echo $supplier_rate ?></th>
			<th align="left"><?php echo $mrp ?></th>
			<th align="left"><?php echo $cr ?></th>
            <th align="left"><?php echo $free ?></th>
            <th align="left"><?php echo $rep ?></th>
			<td align="right"><?php echo $amount ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td colspan="13" align="right">Total Amount</td>
			<td align="right"><?php echo $sum_amnt ?></td>
		</tr>
		<?php
		
		}
		?>
	</table>