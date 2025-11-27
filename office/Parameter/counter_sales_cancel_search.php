<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$counter_index =  trim($_GET['counter_id']);
	if($term )
	{
		$return_arr = array();
		$SQR=pg_query($conn,"SELECT billno FROM counter.sales_m where (billno like '%$term%' or billno like '%$term%' or billno like '%$term%') and  cancel_flag!=3 and scheme_type='L' and paystatus='1' order by  billno asc limit 8");
		//$SQR=pg_query($conn,"SELECT billno FROM counter.sales_m where (billno like '%$strup%' or billno like '%$strlw%' or billno like '%$strfir%') and  cancel_flag!=3 and counter_index in(select counter_index from parameter.counter_m where counter_id='Counter1') order by  billno asc limit 8");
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