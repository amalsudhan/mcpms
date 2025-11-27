<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$sup_id=$_REQUEST['supplier_id'];
	//print($sup_id);
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	//$comp_index=getAfield($conn,"comp_index","parameter.supplier_d","where sup_index='102'");
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		$SQR=pg_query($conn,"select a.description,a.ptype,a.product_index,a.comp_id from parameter.product_m a,godown.stock_godown_m b where( a.description like '$strup%' or  a.description like '$strlw%' or a.description like '$strfir%') and a.comp_index in 
		(select comp_index from parameter.supplier_d where sup_index=$sup_index) and  a.product_index=b.product_index and a.reorder_godown>=b.quantity and a.reorder_godown>0 and b.quantity>0 group by a.product_index order by a.description");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				//$valu=$rows->description;
				$product_index=$rows->product_index;
				$description1=$rows->description;
				$ptype=$rows->ptype;
				$comp_id=$rows->comp_id;
				$description=$description1.",".$ptype;
				//$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
				//$valu=$description."-".$product_index."-".$ptype."(Company :".$comp_id.")";
				//$return_arr[$i]=trim($valu);
				$tempArray = array(
                 'id' => $product_index,
                'value' => $description
           			 );
				 $results[] = $tempArray;
				
				$i++;
			}
			 echo json_encode($results);
		}
	}
?>