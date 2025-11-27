<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$counter_indx=8;
	switch($GloId)
	{
		
		case 'Edit_mis':
		 {  
		 	
			if($fn)
			{
			
			
				$SQR=pg_query($conn,"select * from accounts.mis_details  where mis_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$mis_index=$rows->mis_index;							
							$refno=$rows->refno;
                 			$name=$rows->cheq_recvr;                                                  
							$amount=$rows->amount;
							$remarks=$rows->remarks;
							$mi_date=$rows->mi_date;
							$mi_date=getdisplaydate($mi_date);
							$approveflg=$rows->approveflg;
							
						}
					}
					
			}

			print("$GloId|@|$refno|~%|~$mis_index|~%|~$name|~%|~$amount|~%|~$remarks|~%|~$mi_date|~%|~$approveflg");
	
			break;
	 	}
		
		 
	default : break ;
	}	
?>
