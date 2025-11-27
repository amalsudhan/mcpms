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
		
		$SQR=pg_query($conn,"select comp_id,company_name from parameter.company_m where upper(comp_id) like '$strup%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu1=trim($rows->comp_id);
				$valu2=trim($rows->company_name);
				$valu=$valu1."***".$valu2;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>