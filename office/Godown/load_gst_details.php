<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$sup_id =$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	if($sup_id)
		{
			$str=getAfield($conn,"gst_number","parameter.supplier_m","where sup_id='$sup_id'");
			  print("$GloId|@|$str");
			
	}		
	
	
	
?>
