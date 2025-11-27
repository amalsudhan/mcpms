<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$qry=$_SESSION['qry_status_rprt'];

$title_cnd=$_SESSION['title_order_rprt'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'order_wise'.".xls");

?>
<table border=1>
		<tr><td colspan="6"><h3><center>HDS Paying Counter</center></h2></td></tr>
        <tr><td colspan="6"><h3><center>Medical College Hospital, Trivandrum</center></h2></td></tr>
		<tr><td colspan="6"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr>
				<th align="left">Sl No.</th>
				<th align="left">Type</th>
				<th align="left">Description</th>
				<th align="left">Ordered Qty</th>
				<th align="left">Received Qty</th>
				<th align="left">Balance</th>
				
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
			$product_index=$Rows->product_index;
			$ptype=getAfield($conn,"ptype","parameter.product_m","where  product_index='$product_index'");
			$description_dis=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$quantity=$Rows->quantity;
			$order_index=$Rows->order_index;
			$qty1=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where  order_index='$order_index' and product_index='$product_index'");
			$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where  order_index='$order_index' and product_index='$product_index'");
			$qty=$qty1 * $pack;
			if(!$qty)
			$qty=0;
			$blnce=$quantity-$qty;
			if(!$blnce)
			$blnce=0;
				
			
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $description_dis ?></td>
			<td align="left"><?php echo $quantity ?></td>
			<td align="left"><?php echo $qty ?></td>
			<td align="left"><?php echo $blnce ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		
		
	}
		?>
	</table>