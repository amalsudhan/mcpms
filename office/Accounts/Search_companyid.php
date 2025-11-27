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
		
		$SQR=pg_query($conn,"select distinct comp_id,company_name from parameter.company_m where comp_id like '$strup%' or
		               comp_id like '$strlw%' or comp_id like '$strfir%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
			    $valu=$rows->comp_id;
				$name=$rows->company_name;
				$val= $valu."***".$name;
				$return_arr[$i]=trim($val);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>