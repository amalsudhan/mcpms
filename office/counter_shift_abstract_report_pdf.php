<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Untitled Document</title>
</head>

<body>

</body>
</html>
<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
//$counter_index=$_REQUEST['counter_index'];
//$shiftid=$_REQUEST['shiftid'];
/******************************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
	
$date1=$_REQUEST['datep1'];
if($date1)
 $db_from=getdbdate($date1);
 
 
$date2=$_REQUEST['datep2'];
if($date2)
 $db_to=getdbdate($date2);


 $countr_indx=$_REQUEST['counter'];
 $shift_id=$_REQUEST['shift_id'];


/******************************************************************/


$date_from=date_create($db_from);
$date_to=date_create($db_to);
$diff=date_diff($date_from,$date_to);
$days=$diff->format("%R%a days");
echo $days=$days+1;
//echo "<br>";
$start_date=$db_from;


for($i=0;$i<1;$i++)
{
//echo "HAI".$i;
//echo "<br>";
 $selqry1="SELECT sum(total) as tot 
  FROM counter.sales_m where counter_index='$countr_indx' and cancel_flag!=3 
   and shift='1' and scheme_type is null and bill_date='$start_date'and (counter_sale_holdstatus 
   is null  or counter_sale_holdstatus!=0)";
   
   $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$amount1=$rowresult1->tot;
					if($amount1)
					{
						echo $amount1=$amount1;
					}
					else
					{
					 $amount1=0.00;
					}
					
					
					
					
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$start_date' and  counter_index= '$counter_index"' and shift='1'';
					//$selRfndqry1=$selRfndqry." and shift='1'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					$refamount1=$rowrfndres1->rfnd_tot;
					if($refamount1)
					{
						echo $refamount1=$refamount1;
					}
					else
					{
					 $refamount1=0.00;
					}
  //$start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
//$start_date;

}

$pdf->output();
?>





