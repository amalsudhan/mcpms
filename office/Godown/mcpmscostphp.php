<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$lopp =	$_GET['funct'];
	$box = $_GET['dat'];
	$box_qty = $_GET['bx_qty'];
	$prdct_indx = $_GET['prdct_indx'];
	$invoice_num = $_GET['invoice_num'];
	
	 // echo $product_indx;
	if($lopp && $box && $box_qty)
	{ 
		$net_rate=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index=$prdct_indx and invoiceno='$invoice_num'");
		$quantity=$box_qty*$box;
		$cost=$quantity*$net_rate;
		
		print("$lopp|~%|~$quantity|~%|~$cost");
	}
	
	
	
?>
