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
		$SQR=pg_query($conn,"select distinct chemical_name from parameter.product_m where chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'");
		if($SQR)
		{
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$return_arr[$i] =$rows->chemical_name;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>