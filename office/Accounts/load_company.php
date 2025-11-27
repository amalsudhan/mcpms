<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$suid=trim($_GET['type']); 
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		if($suid)
		{
			$strupsp = strtoupper($suid);
		    $strlwsp = strtolower($suid);
		    $strfirsp = ucfirst($suid); 
			
			$SQR=pg_query($conn,"select distinct company_name,comp_id from parameter.company_m where 
			comp_id IN (select comp_id from  parameter.supplier_d where  sup_id='$suid') 
			and comp_id in (select comp_id from parameter.company_m where company_name like '$strup%' or company_name like '$strlw%')");
		
		}
		else
		{
		$SQR=pg_query($conn,"select distinct company_name,comp_id from parameter.company_m where company_name like '$strup%' 
		              or company_name like '$strlw%' or company_name like '$strfir%'");
		}
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu1=$rows->company_name;
				$valu2=$rows->comp_id;
				$valu=$valu2."***".$valu1;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>