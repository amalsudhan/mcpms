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
		$SQR=pg_query($conn,"select comp_id,company_name from parameter.company_m where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$comp_id=$rows->comp_id;
				$company_name=$rows->company_name;
				$return_arr[$i] =$comp_id."***".$company_name;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>