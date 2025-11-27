<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		$SQR=pg_query($conn,"select distinct order_id,supplier_index from godown.godown_order_m where order_id like '$strup%' or order_id like '$strlw%' or order_id like '$strfir%'  order by order_id desc limit 15 ");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu1=$rows->order_id;
				$supplier_index=$rows->supplier_index;
				$valu2=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
				$valu=$valu1."**".$valu2;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			echo json_encode($return_arr);
		}
	}
?>