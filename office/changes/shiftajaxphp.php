<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	switch($GloId)
	{
		
		case 'Load_shift':
		 {   
			$SQR=pg_query($conn,"select shift_value,shift_id from parameter.shifttime where shift_id in (select shiftid from parameter.counter_shift where counter_index='$fn') order by shift_id asc");
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$shift_name=$rows->shift_value;
							$shift_id=$rows->shift_id;
											
							$loop.=$shift_id."|~%|~".$shift_name."|*%|*";
							
						}
						
					}
								
			print("$GloId|@|$loop");
			break;
	 	}
		
		default : break ;
	}		
	
	
?>
