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
		
		$SQR=pg_query($conn,"select sup_id,supplier_name from parameter.supplier_m where upper(sup_id) like '$strup%'");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=trim($rows->sup_id);
				$supName=$rows->supplier_name;
				//$supNamewithVal="$valu";
				$supNamewithVal=$valu."***".$supName;
				$tempArray = array(
                 'id' => $valu,
                'value' => $supNamewithVal
           			 );
				$return_arr[]=$tempArray;
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>