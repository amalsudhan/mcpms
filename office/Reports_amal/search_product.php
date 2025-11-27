<?php
	include("../Functions/commonfns.php");
	$conn = dbconnect();
	
	$term = trim($_GET['term']); 
	$sup_id = trim($_GET['type']);
	if($sup_id && $term )
	{ 
	  $sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	 if($term)
	 {
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		if($sup_index)
		{
		   $SQR=pg_query($conn,"select distinct description,ptype,comp_id from parameter.product_m where(description like '$strup%' or  description like '$strlw%' or description like '$strfir%') and comp_index in 
		                   (select comp_index from parameter.supplier_d where sup_index=$sup_index) limit 15");
		}
		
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
				//$description=$description1."**".$ptype."**".$comp_id;
				$description=$description1."***".$ptype."***".$comp_id;
				//$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
				//$valu=$description."-".$product_index."-".$ptype."(Company :".$comp_id.")";
				//$return_arr[$i]=trim($valu);
				$tempArray = array(
                 'id' => $product_index,
                'value' => $description
           			 );
				 $results[]=$tempArray;
				
				$i++;
			}
			 echo json_encode($results);
		}
	}
 }
else
 {
 	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		$SQR=pg_query($conn,"select distinct description,ptype,comp_id from parameter.product_m where description like '$strup%' or description like '$strlw%' or description like '$strfir%' limit 15");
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
				$description=$description1."***".$ptype."***".$comp_id;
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
 }
?>