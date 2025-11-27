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
	$date = new DateTime($id);
			  $date->modify('-1 day');
			  $prev_date=$date->format('Y-m-d');	

	switch($condition)
	{
		case 'amount':
		{   
		   $push_array=array("amount");
		   if($shift_id==3)
		   {
		     $select_amnt="select sum(total) as totalamnt from counter.sales_m where created  between  '$prev_date 18:00:00'::timestamp and  '$id 08:00:00' and counter_index=$extra and shift='$shift_id' and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) ";
			}
			 else
			 {
	       		$select_amnt="select sum(total) as totalamnt from counter.sales_m where bill_date='$id' and counter_index=$extra and shift='$shift_id' and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)";
		   	}
					 $res=pg_query($conn,$select_amnt);
					while($row=pg_fetch_object($res))	 
					{
						  $tot=$row->totalamnt;
						  if($shift_id==3)
						  {
						  $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where counter_index=$extra ) and created between  '$prev_date 18:00:00'::timestamp and  '$id 08:00:00'  and shift='$shift_id'");
						}
						else
						{
						 $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where counter_index=$extra ) and refund_date='$id' and shift='$shift_id'");
						}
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
