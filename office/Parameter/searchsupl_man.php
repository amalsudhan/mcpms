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
		
		$SQR=pg_query($conn,"select supplier_name,sup_index from parameter.supplier_m where upper(sup_id) like '$strup%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$supindex=$rows->sup_index;
				$supName=trim($rows->supplier_name);
				//$return_arr[$i]=trim($valu);
				
				
				$tempArray = array(
                 'id' => $supindex,'value' => $supName);
           		 $results[] = $tempArray;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($results);
		}
	}
?>