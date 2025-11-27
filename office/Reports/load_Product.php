<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$comp=trim($_REQUEST['funct']); 
	//echo "hai==".$comp;
	$str="";
	$str.="<option value=''>--Select --</option>";
	if($comp)
	{
		$strup = strtoupper($comp);
		$sql="select product_index,description,ptype from  parameter.product_m where comp_index ='$strup' order by description  asc";
	 	$res=pg_query($conn,$sql);
		if($res)
		{
		  while($row=pg_fetch_object($res))
		  {
		    $pid=$row->product_index;
			$des1=$row->description;
			$type=$row->ptype;
			$des=$des1."***".$type;
		    $str.="<option value='$pid'>$des</option>";
		  }
		}
		echo $str;
	//echo  json_encode($str);
	}
?>
