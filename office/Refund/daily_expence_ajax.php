<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$push_array=array();
	switch($condition)
	{
		case 'LoadDailyExpense':
		{   
					$push_array=array("LoadDailyExpense");
					$QRY = pg_query($conn,"SELECT refund_exp_index, edate, amount, remarks
  					FROM counter.refund_exp_d where refund_exp_index =  $id");
					
					if($row =  pg_fetch_object($QRY))
					{
							$refund_exp_index  = $row -> refund_exp_index;
							$edate =  getdisplaydate($row -> edate);
							$date=getdbdate($edate);
							$amount  = $row ->amount;
							$remarks  = $row ->remarks;
							$sel_amnt="SELECT sum(amount) as amt FROM counter.refund_exp_d where edate='$date'";//28-12-2016
										$result=pg_query($conn,$sel_amnt);
										if(pg_num_rows($result))
											 {
												 $row_val=pg_fetch_object($result);
												 $total_amount=$row_val->amt;
											}
							$array = array ($refund_exp_index, $edate ,$amount,$remarks, $total_amount);
							array_push($push_array,$array);
					}
					
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
