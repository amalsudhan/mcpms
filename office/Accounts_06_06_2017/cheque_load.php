<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	$push_array=array();
	switch($condition)
	{
		case 'Edit_cheque':
		{   
					$push_array=array("Edit_cheque");
					$qry=pg_query($conn,"SELECT refno,comp_id,chq_no,chq_date,dd_no,commission,bank,issue_date,amount,remarks FROM accounts.cheque_d where refno_index='$id''");
			if($rows=pg_fetch_object($qry))
			{
					$refno_index=$row->refno_index;
					$refno=$row->refno; 
					$sup_id=$row->comp_id; 
					$cheqno=$row->chq_no; 
					$ch_date=$row->chq_date; 
					$ddno=$row->dd_no; 
					$ddcom=$row->commission; 
					$bank=$row->bank; 
					$is_date=$row->issue_date; 
					$amnt=$row->amount; 
					$remarks=$row->remarks; 
					$dat_array=array($refno,$sup_id,$cheqno,$ch_date,$ddno,$ddcom,$bank,$is_date,$amnt,$remarks);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			// print("$GloId|@|$str|@|$totamount|@|$fn");
			break;
	 	}
			/*case 'Edit_collection':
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
						  $amount=$rows->amount;
						  $upflg=$rows->updateflg;
						$array = array($collection_id,$date2,$shift_index,$counter,$amount,$upflg);
						array_push($push_array,$array);
					}
					break;
			}
				case 'Edit_receipt':
		 { 
		       $push_array=array("Edit_receipt");
			   
			    
				
				$QRY = pg_query($conn,"SELECT receipt_index,rtype,rdate,particulars,refno,amount,remarks,status 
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
						$array = array($receipt_index,$rtype,$date2,$particulars,$refno,$amount,$remarks,$status);
						array_push($push_array,$array);
					}
					break;
			}*/
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
