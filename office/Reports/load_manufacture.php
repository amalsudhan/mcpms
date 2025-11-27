<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =$_GET['man'];
	
	$str="<option  value='0' selected>--select--</option>";
				  
    $sql=pg_query($conn,"select comp_index,comp_id from parameter.supplier_d where sup_id='$fn' order by comp_id  asc");
   while($row=pg_fetch_object($sql))
   {
		$id=$row->comp_index;
		$des1=$row->comp_id;
		$name=getAfield($conn,"company_name","parameter.company_m ","where comp_index=$id");
		//$des=$des1."***".$name;
		$str.="<option value='$id' >$name</option>";
   }
   print $str;

	
?>
