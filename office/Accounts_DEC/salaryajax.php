<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	switch($GloId)
	{
		case 'auto_basic':
		 {  
			if($fn)
			{
			  	$empid=getAfield($conn,"emp_id","parameter.employee_m","where  emp_name='$fn'");
                $basic=getAfield($conn,"basic","parameter.employee_m","where  emp_id='$empid'");

			}
			print("$GloId|@|$basic.00");
			break;
		}	

		default : break ;
	}
	
?>
