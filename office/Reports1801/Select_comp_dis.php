<?php
	include("../Functions/commonfns.php");
	$conn = dbconnect();
	
	$term = trim($_GET['term']); 
	$comp_name = trim($_GET['type']); 
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		if($comp_name)
		{
		   $SQR=pg_query($conn,"select  comp_index from parameter.supplier_d where(sup_id like '$strup%' or                            
		                   sup_id like '$strlw%' or sup_id like '$strfir%')");
		}
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				//$valu=$rows->description;
				$comp_index=$rows->comp_index;
				$company=getAfield($conn,"company_name","parameter.company_m","where comp_index=$comp_index");
				$return_arr[$i]=trim($company);
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>