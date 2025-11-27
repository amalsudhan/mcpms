<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$comp=trim($_REQUEST['comp']); 
	$dis=trim($_REQUEST['dist']); 
	
	//echo "hai==".$comp;
	$str="";
	$str.="<option value=''>--Select --</option>";
	if($dis && $comp )
	{
		$strup = strtoupper($dis);
		$sql="select product_index,description from  parameter.product_m where comp_index =$comp order by description  asc";
	 	$res=pg_query($conn,$sql);
		if($res)
		{
		  while($row=pg_fetch_object($res))
		  {
		    $pid=$row->product_index;
			$des=$row->description;
		    $str.="<option value='$pid'>$des</option>";
		  }
		}
	echo  json_encode($str);
	}
?>
