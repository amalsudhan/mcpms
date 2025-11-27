<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		$SQR=pg_query($conn,"select company_name,comp_id from parameter.company_m where company_name like '$strup%' or company_name like '$strlw%' or company_name like '$strfir%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$return_arr[$i] =$rows->company_name."***".$rows->comp_id;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>