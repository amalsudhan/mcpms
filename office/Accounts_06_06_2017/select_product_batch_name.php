<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
    $company=$_GET['company'];
	if($term)
	{
		
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term);
		//echo $strup;
		//echo"type==".$type;
		$return_arr = array();
		$SQR=pg_query($conn,"select description from parameter.product_m where  comp_id='$company' and description like '$strup%' 
		             order by product_id ASC limit 20 ");
			
			/*echo "select product_id from parameter.product_m where  comp_id='$company' and product_id like '$strup%' or 
		                  product_id like '$strlw%' or product_id like '$strfir%' order by product_id ASC limit 20";	*/		  
	    if($SQR)
		{
		  $i=0;
		  while($rows=pg_fetch_object($SQR))
		  {
			$valu=$rows->description;
			$return_arr[$i]=trim($valu);
			$i++;
		  }
		  echo json_encode($return_arr);
		}
	}
?>