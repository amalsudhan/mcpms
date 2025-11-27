<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$lopp =	$_GET['funct'];
	$description = $_GET['dat'];
	
	
	 // echo $product_indx;
	if($lopp && $description)
	{ 
		$SQR=pg_query($conn,"select * from parameter.product_m where description='$description'");
		if($SQR)
		{
			$month=array();
			if($rows=pg_fetch_object($SQR))
			{
				$product_index=$rows->product_index;
				$product_id=$rows->product_id;
				$comp_id=$rows->comp_id;
				$ptype=$rows->ptype;
				$case_qty=$rows->case_qty;
				
				
			}
			
		}
		print("$lopp|~%|~$comp_id|~%|~$ptype|~%|~$case_qty");
	}
	
	
	
?>
