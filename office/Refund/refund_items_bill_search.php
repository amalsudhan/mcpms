<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$counter_name =  trim($_REQUEST['counter_name']); 
	//$counter_name ="";
	if($term )
	{
		$term = $counter_name."/".$term;
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		$SQR=pg_query($conn,"SELECT billno
				   FROM counter.sales_m where billno like '%$strup%' or billno like '%$strlw%' or billno like '%$strfir%' order by  billno asc limit 8");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=split("/",$rows->billno);
				$return_arr[$i]=trim($valu[1]);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
	}
?>