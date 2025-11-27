<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$lopp =	$_GET['funct'];
	$product_index = $_GET['dat'];
	
	$counter_indx = $_GET['counter_index'];
	 // echo $product_indx;
	if($lopp && $product_index && $counter_indx)
	{ 
		$SQR=pg_query($conn,"select product_index from counter.counter_order_d where corder_index in (select max(corder_index) from counter.counter_order_d where product_index='$product_index' 
		and corder_index in (select corder_index from counter.counter_order_m where counter_index='$counter_indx'))");
		//and corder_index in (select corder_index from counter.counter_order_m where counter_index=8))");
		if($SQR)
		{
			$month=array();
			if($rows=pg_fetch_object($SQR))
			{
			$product_index=$rows->product_index;
			$sqlqry= pg_query($conn,"select max(corder_index) as corder_index from counter.counter_order_d where product_index='$product_index' and corder_index in(select corder_index from counter.counter_order_m where status='P' and counter_index=$counter_indx)");
			 if($sqlqry_row = pg_fetch_object($sqlqry)) 
			 $corder_index = $sqlqry_row ->corder_index;
			 if($corder_index)
			 {
			$issue_qry=pg_query($conn,"select issue_index from godown.counter_issue_m where corder_index='$corder_index ' and app_status='3' and status='P' and counter_index=$counter_indx");
			if($issue_qry_row = pg_fetch_object($issue_qry)) 
			 $issue_index= $issue_qry_row ->issue_index;
				}
				else
				{
				 $corder_index="";
			  $issue_index="";
				}
				//$qty_ordered=$rows->qty_ordered;
				
				
			}
			
		}
		//print("$lopp|~%|~$product_index|~%|~$qty_ordered|~%|~$corder_index|~%|~$issue_index");
		print("$lopp|~%|~$product_index|~%|~$corder_index|~%|~$issue_index");
	}
	
	
	
?>
