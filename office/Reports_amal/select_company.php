<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	if($term)
	{
		
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		//echo $strup;
		$return_arr = array();
		$SQR=pg_query($conn,"select comp_id from parameter.company_m where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id   like '$strfir%'  order by  comp_id asc");
		if($SQR)
		{
			
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=$rows->comp_id;
			    $return_arr[$i]=trim($valu);
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>