<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
    $term = trim($_GET['id']); 
	$tarr=explode("~",$term);
	$pindex=$tarr[1];
    $batch=$tarr[0];
	$sr=$tarr[2];
	if($term)
	{
	 
	 $sql=pg_query($conn,"SELECT  expiry_date FROM godown.purchase_invoice_d WHERE product_index=$pindex and batch_id='$batch'
	     and sr='$sr'");
	 $re=pg_fetch_object($sql);
	 $expiry_date=getdisplayexpiry($re->expiry_date);
	 echo json_encode($expiry_date);
	}
	
?>