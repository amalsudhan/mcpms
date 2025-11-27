<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra = $_GET['extra'];

	$push_array=array();
	switch($condition)
	{
		
		case 'LoadScheme':
		{   
					$push_array=array("LoadScheme");
					$QRY =pg_query($conn,"select scheme_index from counter.sales_m where billno='$id' and scheme_type='L' and paystatus=1 and cancel_flag!=3");
					
					/* $QRY=pg_query($conn,"SELECT bill_index,bill_date,
				   FROM counter.sales_m where counter_index = '$extra'  and  billno = '$id'  "); */
				   if(pg_num_rows($QRY))
					{
							while($row=pg_fetch_object($QRY))
							{
									$cindex=$row->scheme_index;
									$scheme_name=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index='$cindex'");
									
									$array =  array($cindex,$scheme_name);
									array_push($push_array,$array);
							}
					}
					else
					{
							$array = array ("EMPTY");
							array_push($push_array,$array);
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
