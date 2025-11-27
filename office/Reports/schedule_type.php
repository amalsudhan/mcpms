<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$type=$_GET['type'];
	if($term)
	{
		
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term);
		//echo $strup;
		//echo"type==".$type;
		$return_arr = array();

		if($type==1)
		{
		   $SQl="select distinct description,ptype,comp_id from parameter.product_m where (description  like '$strup%' or 
		                  description like '$strlw%' or description like '$strfir%') and (schedule!=0 or schedule!=NULL) ORDER BY description asc  limit 20";
		   //echo $SQl;
		   $SQR=pg_query($conn,$SQl);
		    if($SQR)
		    {
				$i=0;
				while($obj=pg_fetch_object($SQR))
				{
					$valu1=$obj->description;
					$valu2=$obj->ptype;
					$valu3=$obj->comp_id;
					$valu=$valu1."***".$valu2."***".$valu3;
					//echo "value=".$rows->Description;
					$return_arr[$i]=trim($valu);
					//$return_arr[$i]="ddddgg";
					$i++;
				}
				 echo json_encode($return_arr);
		    }
		}
		
		
	}
?>