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
		
		/*$SQR=pg_query($conn,"select distinct company_name from parameter.company_m where comp_id like '$strup%' or
		               comp_id like '$strlw%' or comp_id like '$strfir%'");*/
		 $SQR=pg_query($conn,"select distinct company_name from parameter.company_m where comp_id='$strup' ");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			
			$rows=pg_fetch_object($SQR);
			$valu=$rows->company_name;
			echo json_encode($valu);
		}
	}
?>