<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$product_index =$_GET['funct'];
	$order_index=$_GET['index'];
	$GloId = $_GET['dat'];
	$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
		if($product_index && $order_index)
		{
			$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index=$order_index and product_index = $product_index ");
			$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index=$order_index and product_index = $product_index ");
			$totquantity_recvd=$quantity_recvd*$pack_qty;
			$totorder_qty=getAfield($conn,"quantity","godown.godown_order_d","where order_index=$order_index and product_index = $product_index ");
			$balance_qty=$totorder_qty - $totquantity_recvd;
			$str="";
			$str="<table width='400' height='30' align='left' >";
			$str.=" <tr bgcolor='#B0E0E6'>";
			$str.=" <td ><font color='#ff0000'>Received quantity:&nbsp;$totquantity_recvd</font></td>";
			$str.=" <td ><font color='#ff0000'>Balance Quantity:&nbsp;$balance_qty</font></td>";
			$str.=" </tr>";
			  $str.="</table>";
			  print("$GloId|@|$str");
			
	}		
	
	
	
?>
