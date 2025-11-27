<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$sup_id = trim($_GET['funct']); 
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		if($sup_id)
		$SQR=pg_query($conn," select DISTINCT comp_id,company_name from parameter.company_m where  comp_id in (select comp_id from parameter.supplier_d where sup_id='$sup_id') and (comp_id like 
'$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%')  ORDER BY comp_id asc");
		else
		$SQR=pg_query($conn," select DISTINCT comp_id,company_name from parameter.company_m where  comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%' ORDER BY comp_id asc");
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