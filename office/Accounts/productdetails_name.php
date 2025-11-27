<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['id']); 
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		$SQR=pg_query($conn,"select distinct description,product_id,ptype,product_index from parameter.product_m where description like '$strup%' or
		               description like '$strlw%' or description like '$strfir%'");
		if($SQR)
		{
			$rows=pg_fetch_object($SQR);
			
			$valu=$rows->product_id;
			$ptype=$rows->ptype;
			$pindex=$rows->product_index;
			 $batch="<option value=''>------select----</option>";
			$sql=pg_query($conn,"SELECT batch_id, expiry_date,sr,invoice_dep_index,mrp
			               FROM godown.purchase_invoice_d WHERE product_index='$pindex'");
			while($re=pg_fetch_object($sql))
			{
			  $bid=$re->batch_id;
			  $expiry_date=$re->expiry_date;
			  $sr=$re->sr;
			  $mrp=$re->mrp;
			  $index=$bid."~".$pindex;
			  $batch.="<option value='$index'>$bid</option>";
			}
			$return_arr=array($valu,$ptype,$batch,$mrp);
			echo json_encode($return_arr);
		}
	}
?>