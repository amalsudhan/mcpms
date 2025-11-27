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
				$gender=getAfield($conn,"gender","parameter.employee_m","where  emp_id='$empid'");
				if($gender==1)
				{
					$str="Male";
				}
				else if($gender==2)
				{
				  $str="Female";
				}
				else
				{
				 $str="";
				}
				$blood=getAfield($conn,"blood_group","parameter.employee_m","where  emp_id='$empid'");
  

			}
			print("$GloId|@|$basic.00|@|$str|@|$blood");
			break;
		}	

		default : break ;
	}
	
?>
