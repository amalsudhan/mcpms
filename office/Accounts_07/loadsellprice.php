<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
    $term = trim($_GET['id']); 
	$tarr=explode("~",$term);
	$pindex=$tarr[1];
    $batch=$tarr[0];
	if($term)
	{
	
	 $sql=pg_query($conn,"SELECT  expiry_date,sr,batch_id
			       FROM godown.purchase_invoice_d WHERE product_index=$pindex and batch_id='$batch'");
				    $batch="<option value=''>------select----</option>";
			while($re=pg_fetch_object($sql))
			{
			  $bid=$re->batch_id;
			  $expiry_date=$re->expiry_date;
			  $sr=$re->sr;
			  $index=$bid."~".$pindex."~".$sr;
			  $batch.="<option value='$index'>$sr</option>";
			}
			$return_arr=array($batch);
			echo json_encode($return_arr);
	}
	
?>