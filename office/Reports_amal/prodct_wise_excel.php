<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$qry=$_SESSION['qry_status_rprt'];
$product_index=$_SESSION['prdct'];

$title_cnd=$_SESSION['title_order_rprt'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'product_wise'.".xls");

?>
<table border=1>
        <tr><td colspan="7"><h3><center>HDS Paying Counter</center></h2></td></tr>
        <tr><td colspan="7"><h3><center>Medical College Hospital, Trivandrum</center></h2></td></tr>
		<tr><td colspan="7"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr>
				<th align="left">Sl No.</th>
				<th align="left">Order No</th>
				<th align="left">Order Date</th>
				<th align="left">Ordered Qty</th>
				<th align="left">Received Qty</th>
				<th align="left">Balance</th>
				<th align="left">Status</th>
				
		</tr>
		<?php
		//echo $qry;
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
			$order_index=$Rows->order_index;
			$order_id=$Rows->order_id;
			$ord_date=$Rows->ord_date;
			$dis_order=getdisplaydate($ord_date);
			$quantity=getAfield($conn,"sum(quantity)","godown.godown_order_d","where  order_index='$order_index' and product_index='$product_index'");
			$recv_qty1=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index' and product_index='$product_index'");
			$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where  order_index='$order_index' and product_index='$product_index'");
			$recv_qty=$recv_qty1*$pack;
			if(!$recv_qty)
			$recv_qty=0;
			$blnce=$quantity-$recv_qty;
			if($blnce<0)
			$blnce=0;
			$status=$Rows->status;
				
			
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $order_id ?></td>
			<td align="left"><?php echo $dis_order ?></td>
			<td align="left"><?php echo $quantity ?></td>
			<td align="left"><?php echo $recv_qty ?></td>
			<td align="left"><?php echo $blnce ?></td>
			<td align="left"><?php echo $status ?></td>
		</tr>
		<?php
			$sl++;
		}
		
		
	}
		?>
	</table>