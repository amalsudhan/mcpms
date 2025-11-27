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
					$QRY = pg_query($conn,"SELECT expense_index, edate, etype, amount, person, remarks, refno,status
  					FROM accounts.daily_expense_d where expense_index =  $id");
					
					if($row =  pg_fetch_object($QRY))
					{
							$expense_index  = $row -> expense_index;
							$etype = $row -> etype;
							$edate =  getdisplaydate($row -> edate);
							$amount  = $row ->amount;
							$person  = $row ->person;
							$remarks  = $row ->remarks;
							$refno  = $row ->refno;
							$status = $row -> status;
							$array = array ($expense_index,$etype,$edate,$amount,$person,$remarks,$refno,$status);
							array_push($push_array,$array);
					}
					
					break;
		}
			case 'Edit_collection':
		 { 
		       $push_array=array("Edit_collection");
			   
			    
				
				$QRY = pg_query($conn,"SELECT collection_id,collection_date,shift_index,counter_index,amount,updateflg 
  					FROM accounts.daily_collection where collection_id = $id"); 
					
					if($rows=pg_fetch_object($QRY))
					{
						$collection_id=$rows->collection_id;
						$shift_index=$rows->shift_index;
						$date1=$rows->collection_date;
						$date2=getdisplaydate($date1);
				         //$shift_value=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shift_index");
						 
						  $counter=$rows->counter_index;
						   $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where bill_date='$date1' and counter_index=$counter and shift='$shift_index')");
						
						
						  $amount=$rows->amount;
						  $new_amt=$amount+$refund;
						  $upflg=$rows->updateflg;
						$array = array($collection_id,$date2,$shift_index,$counter,$amount,$upflg,$refund,$new_amt);
						array_push($push_array,$array);
					}
					break;
			}
				case 'Edit_receipt':
		 { 
		       $push_array=array("Edit_receipt");
			   
			    
				
				$QRY = pg_query($conn,"SELECT receipt_index,rtype,rdate,particulars,refno,amount,remarks,status,scheme_id
  					FROM accounts.daily_receipt_d where receipt_index = $id"); 
					
					if($rows=pg_fetch_object($QRY))
					{
						$receipt_index=$rows->receipt_index;
						$rtype=$rows->rtype;
						$date1=$rows->rdate;
						$date2=getdisplaydate($date1);
						  $particulars=$rows->particulars;
						    $refno=$rows->refno;
						  $amount=$rows->amount;
						  $remarks=$rows->remarks;
						  $status=$rows->status;
						  $scheme_id=$rows->scheme_id;
						$array = array($receipt_index,$rtype,$date2,$particulars,$refno,$amount,$remarks,$status,$scheme_id);
						array_push($push_array,$array);
					}
					break;
			}
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
