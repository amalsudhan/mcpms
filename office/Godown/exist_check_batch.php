<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$product_index =$_REQUEST['changes'];
	$batch_id=$_REQUEST['batch_id'];
	
	
		if($product_index && $batch_id)
		{
            $existflag=0;
            $qry="select *from godown.purchase_invoice_d where product_index='$product_index' and batch_id='$batch_id' ";
			$Excqry=pg_query($conn,$qry);
            $num_rows_exist=pg_num_rows($Excqry);
            if($num_rows_exist)
            {
                $existflag=1;
            }
            else
            {
                $existflag=0;

            }
			
			
			
	}		
	echo json_encode($existflag);
	
	//echo json_encode("$product_index|@|$order_index");
?>
