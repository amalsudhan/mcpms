<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id1=$_GET['id'];
	$id=getdbdate($id1);
	//$extra=0;
	$extra=$_GET['extra_data'];
	$shift_id=$_GET['shift_id'];
	$push_array=array();
	
	switch($condition)
	{
		case 'amount':
		{   
		   $push_array=array("amount");
	       $select_amnt="select count(total) as totalamnt from counter.sales_m where bill_date='2017-03-10' and counter_index=8 and shift='1'";
			$res=pg_query($conn,$select_amnt);
					while($row=pg_fetch_object($res))	 
					{
						  $tot=10000;
						  $array=array($tot);
						  array_push($push_array,$array);
					}
					//echo $tot;
	        break;
		}
		default : break ;
	}		
	echo json_encode($push_array);
?>
