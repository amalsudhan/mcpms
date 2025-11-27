<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();
	$conn = dbconnect();
	$fn=$_GET['fn'];
	if($fn)
	{ 
	  $SQl=pg_query($conn,"select * from accounts.daily_expense_d where expense_index='$fn'");
	  if($SQl)
	  {   
	       $res=pg_fetch_object($SQl);
		   $issuedate=$res->edate;
		   $issuedate=getdisplaydate($issuedate);
		   $person=$res->person;
		   $amount=$res->amount;
		   $dat_array=array($issuedate,$person,$amount);
				     
	 }
	echo json_encode($dat_array);
 }	
?>
