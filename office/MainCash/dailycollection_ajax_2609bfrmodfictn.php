<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$id=getdbdate($id);
	//$extra=0;
	$extra=$_GET['extra_data'];
	$shift_id=$_GET['shift_id'];
	$push_array=array();
	
	switch($condition)
	{
		case 'amount':
		{   
		   $push_array=array("amount");
	       $select_amnt="select sum(total) as totalamnt from counter.sales_m where bill_date='$id' and counter_index=$extra and shift='$shift_id' and scheme_type is null and cancel_flag!=3";
					 $res=pg_query($conn,$select_amnt);
					while($row=pg_fetch_object($res))	 
					{
						  $tot=$row->totalamnt;
						  $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where counter_index=$extra ) and refund_date='$id' and shift='$shift_id'");
						   $net=$tot - $refund;
						   
						  $array=array($tot,$refund,$net);
						  array_push($push_array,$array);
					}
					//echo $tot;
	        break;
		}
		default : break ;
	}		
	echo json_encode($push_array);
?>
