<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$product_index =$_REQUEST['changes'];
	$batch_id=$_REQUEST['batch_id'];
	//$GloId = $_GET['dat'];
	//$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	//$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
		if($product_index && $batch_id)
		{
		
		
			
			$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where batch_id='$batch_id' and product_index = $product_index ");
			
			
	}		
	echo json_encode("$stock_godown_m_index");
	
	//echo json_encode("$product_index|@|$order_index");
?>
