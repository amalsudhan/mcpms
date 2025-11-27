<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	
	if($term)
	{
		$strup = strtoupper($term);
		//$strlw = strtolower($term);
		//$strfir = ucfirst($term);  or sup_id like '$strlw%' or sup_id like '$strfir%'
		$return_arr = array();
		
		$SQR=pg_query($conn,"select sup_id from parameter.supplier_m where upper(sup_id) like '$strup%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=$rows->sup_id;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>