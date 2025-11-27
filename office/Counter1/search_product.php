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
		$SQR=pg_query($conn,"select distinct description from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%' order by description");
		if($SQR)
		{
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$return_arr[$i] =$rows->description;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>