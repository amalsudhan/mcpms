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
		$SQR=pg_query($conn,"select distinct customer_id from parameter.lp_customer_m where customer_id like '%$strup%' or customer_id like '%$strlw%' or customer_id like '%$strfir%' order by customer_id");
		if($SQR)
		{
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$return_arr[$i] =$rows->customer_id;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>