<?php
function dbconnect()
{
	$conn=pg_connect("dbname=mcpms user=mcpms password=mcpms@12_3 host=localhost");//localhost210.212.24.5
	//$conn=0;
	//$connection=pg_connect("dbname=agriboard user=agri password=agri host=localhost");//keltron.org
	if(!$conn) 
	{
		print("Connection Failed");
		return 0;
	}
	
	else return($conn);
}

 $conn=dbconnect();
$term=trim($_REQUEST['changes']);

if($term)
	{
		//$strup = strtoupper($term);
		//$strlw = strtolower($term);
		//$strfir = ucfirst($term); 
		$return_arr = array();
		
		//$SQR=pg_query($conn,"select description,ptype,product_index,comp_id from parameter.product_m where(description like '$strup%' or description like '$strlw%' or description like '$strfir%') and comp_index in 
		//(select comp_index from parameter.supplier_d where sup_index=$sup_index)");
		$q="select ptype,comp_id,case_qty from parameter.product_m where product_index=$term";
		// and product_index in
			///(select distinct(product_index) from godown.godown_order_d where order_index='$fn')");
		
		$SQR=pg_query($conn,$q);
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($row=pg_fetch_object($SQR))
			{
					$ptype=$row->ptype; 
					$comp_id=$row->comp_id; 
					$case_qty=$row->case_qty; 
					$dat_array="$ptype,$comp_id,$case_qty";
			}
			
			// echo json_encode($results);
			
		}
	}



echo json_encode("$dat_array");
?>