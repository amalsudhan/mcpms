<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
    //$pro_str=$_SESSION['pro_auto'];
//echo $pro_str;
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
/*		if($pro_str==1)
		{
*/	   $SQR=pg_query($conn,"select description  from parameter.product_m  
      where description like '$strup%' or description like '$strlw%' or description like '$strfir%' order by description");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				$valu=$rows->description;
				$return_arr[$i]=trim($valu);
				//$return_arr[] =$chemical_name;
				$i++;
			}
			 echo json_encode($return_arr);
		}
		//}
	}
?>