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
		
		$SQR=pg_query($conn,"select comp_id,comp_index,company_name from parameter.company_m where upper(comp_id) like '$strup%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$comp_index=$rows->comp_index;
				$comp_index=$rows->comp_index;
				
				$company_id=$rows->comp_id;
				$company_name=$rows->company_name;
				$compnystr="$company_id **  $company_name";
				//$return_arr[$i]=trim($valu);
				
				
				$tempArray = array(
                 'id' => $comp_index,
                'value' => $compnystr
           			 );
           		 $results[] = $tempArray;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($results);
		}
	}
?>