<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	$push_array=array();
	switch($condition)
	{
		case 'LoadRefundIssue':
		{   
					$push_array=array("LoadRefundIssue");
					$QRY =pg_query($conn,"SELECT edate, person, amount
				   	FROM accounts.daily_expense_d where refno ='$id' ");
					if($row=pg_fetch_object($QRY))
					{
							$person = $row  -> person;
							$amount = $row -> amount;
							$edate = getdisplaydate($row -> edate);
							$array =  array($edate,$person,$amount);
							array_push($push_array,$array);
					}
					
					break;
		}
		case 'LoadCashReceipt':
		{   
					$push_array=array("LoadCashReceipt");
					$QRY =pg_query($conn,"SELECT  refno_index,rdate, amount,receipt_id,refno,
					case when refno is not null then (select edate from accounts.daily_expense_d where refno = accounts.cash_to_refund_d.refno)end as issue_date,
					case when refno is not null then (select person from accounts.daily_expense_d where refno = accounts.cash_to_refund_d.refno)end as person,
					case when refno is not null then (select amount from accounts.daily_expense_d where refno = accounts.cash_to_refund_d.refno)end as issue_amount
					FROM accounts.cash_to_refund_d
					where refno_index ='$id' ");
					if($row=pg_fetch_object($QRY))
					{
							$refno_index = $row ->refno_index;
							$receipt_id = $row -> receipt_id;
							$refno = $row  -> refno;
							//$refedate = $row  -> edate;
							//if($refedate)  $refedatedisp=getdisplaydate($refedate); else $refedatedisp="";
							$recei_amount = $row -> amount;
							$rdate = getdisplaydate($row -> rdate);
							$issue_date = getdisplaydate($row -> issue_date);
							$person = $row  -> person;
							$issue_amount = $row -> issue_amount;
							$refnowithdate="$refno $issue_date";
							$array =  array($refno_index,$receipt_id,$rdate,$refnowithdate,$issue_date,$person,$issue_amount,$recei_amount);
							array_push($push_array,$array);
					}
					
					break;
		}
		
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
