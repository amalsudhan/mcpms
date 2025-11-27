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
		$SQR=pg_query($conn,"select supplier_name,sup_id from parameter.supplier_m where supplier_name like '$strup%' or supplier_name like '$strlw%' or supplier_name like '$strfir%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$return_arr[$i] =trim($rows->supplier_name)."***".trim($rows->sup_id);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>