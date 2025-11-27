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
		   $SQl="SELECT sup_index, sup_id, supplier_name 
FROM parameter.supplier_m where sup_id not IN(select comp_id FROM parameter.company_m ) and supplier_name  like '$strup%' order by sup_id";
		   //echo $SQl;
		   $SQR=pg_query($conn,$SQl);
		    if($SQR)
		    {
				$i=0;
				while($obj=pg_fetch_object($SQR))
				{
					$valu1=$obj->sup_index;
					$valu2=$obj->sup_id;
					$valu3=$obj->supplier_name;
					$valu=$valu2."***".$valu3;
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