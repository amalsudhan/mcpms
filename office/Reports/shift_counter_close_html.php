<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Govt.Medical College Hospital</title>
<style>
p.small {
    line-height:0.5%;
}
</style>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Untitled Document</title>
</head>

<script type="text/javascript" src="../css/mcpmsstyle.css"></script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<style type="text/css"> 
@import url("../css/mcpmsstyle.css"); 
</style>
<style type="text/css">
.error
{
		color:red;
}

</style>
<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();
/***************************************/
$counter_index=$_REQUEST['counter_index'];

$shiftid=$_REQUEST['shiftid'];
if($shiftid) $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shiftid");

$date1=$_REQUEST['userdat'];
$splitdate=explode('/',$date1);
 $newdate=$splitdate[0].'-'.$splitdate[1].'-'.$splitdate[2];
if($date1)
	$db_from=getdbdate($date1);

//$counter_index=8;
//$shiftid=1;
//$date1='03/02/2018';

$today=getdisplaydate(date("Y-m-d"));

/***************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
		 $employe1=split(" ",$employ_name);
		 $employ_name=$employe1[0];
	}
/***************************************/
?>

<?php
$date = new DateTime($newdate);
$date->modify('-1 day');
$prev_date=$date->format('Y-m-d');	

if($date1)
{
	if($shiftid=='3')
	{
		$qry="select batch_id,quantity,product_index,amount from counter.sales_d where bill_index IN (select bill_index from counter.sales_m where shift='$shiftid' and counter_index=$counter_index  and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created  between '$prev_date 18:00:00'::timestamp and  now()::timestamp and scheme_type is null and cancel_flag!='3')";
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
			$tot_amnt=0;
			$sumc=0;
	
			// while($Rows=pg_fetch_object($pdf_qry))
			// {
				$amount=$Rows->amount;
				$tot_amnt=getAfield($conn,"sum(total)","counter.sales_m"," where shift='$shiftid' and counter_index=$counter_index and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created  between 
				'$prev_date 18:00:00'::timestamp and  now()::timestamp and scheme_type is null and cancel_flag!='3'");
				$sales=$Rows->quantity;
				$sumc+=$count;
				$category=1;
			// }
	
			$refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
			(select bill_index  from counter.sales_m where counter_index=$counter_index and scheme_type is null and cancel_flag!='3') and created  between '$prev_date 18:00:00'::timestamp and  now()::timestamp and shift='$shiftid'");
			if($refund>0)
			{
				$refund=$refund;
			}
			else
			{
				$refund=0.00;
			}
			$net=$tot_amnt - $refund;
	
			$qry_bill_from="SELECT bill_index,billno FROM counter.sales_m where created  between '$prev_date 18:00:00'::timestamp and  now()::timestamp and counter_index='$counter_index' and shift='$shiftid'  and scheme_type is null and cancel_flag!='3' order by bill_index asc limit 1";
			$pdf_qry_from=pg_query($conn,$qry_bill_from);
			while($Rowfrom=pg_fetch_object($pdf_qry_from))
			{
				$billno_from=$Rowfrom->billno;
			}
	
			$qry_bill_to="SELECT bill_index,billno FROM counter.sales_m where created  between '$prev_date 18:00:00'::timestamp and  now()::timestamp and counter_index='$counter_index' and shift='$shiftid'  and scheme_type is null and cancel_flag!='3' order by bill_index desc limit 1";
			$pdf_qry_to=pg_query($conn,$qry_bill_to);
			while($Rowto=pg_fetch_object($pdf_qry_to))
			{
				$billno_to=$Rowto->billno;
			}
		}
	}
	else
	{
		$qry="select batch_id,quantity,product_index,amount from counter.sales_d where bill_index IN (select bill_index from counter.sales_m where shift='$shiftid' and counter_index=$counter_index  and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and 
		bill_date='$db_from' and scheme_type is null and cancel_flag!='3')";
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
			$tot_amnt=0;
			$sumc=0;
			while($Rows=pg_fetch_object($pdf_qry))
			{
				$amount=$Rows->amount;
				$tot_amnt=getAfield($conn,"sum(total)","counter.sales_m"," where shift='$shiftid' and counter_index=$counter_index and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and bill_date='$db_from' and scheme_type is null and cancel_flag!='3'");
				$sales=$Rows->quantity;
				$sumc+=$count;
				$category=1;
			}
			$refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
			(select bill_index  from counter.sales_m where  counter_index=$counter_index and  scheme_type is null and cancel_flag!='3') and  refund_date='$db_from' and shift='$shiftid'");
			if($refund>0)
			{
				$refund=$refund;
			}
			else
			{
				$refund=0.00;
			}
			$net=$tot_amnt - $refund;

			$qry_bill_from="SELECT bill_index,billno FROM counter.sales_m where bill_date='$db_from' and counter_index='$counter_index' and shift='$shiftid'  and scheme_type is null and cancel_flag!='3' order by bill_index asc limit 1";
			$pdf_qry_from=pg_query($conn,$qry_bill_from);
			while($Rowfrom=pg_fetch_object($pdf_qry_from))
			{
				$billno_from=$Rowfrom->billno;
			}
			$qry_bill_to="SELECT bill_index,billno FROM counter.sales_m where  bill_date='$db_from' and counter_index='$counter_index' and shift='$shiftid'  and scheme_type is null and cancel_flag!='3' order by bill_index desc limit 1";
			$pdf_qry_to=pg_query($conn,$qry_bill_to);
			while($Rowto=pg_fetch_object($pdf_qry_to))
			{
				$billno_to=$Rowto->billno;
			}
			//$pdf->Row(array("$date1","$Shiftval","$billno_from","$billno_to","$tot_amnt","$refund","$net"),0);
		}
	}
}
?>















	<body>
	<table width="869.29px"  border="0" cellspacing="0" cellpadding="0" align="left">
		
		 <tr height="70px">
			<td align="center"><h4>HDS PAYING COUNTER</h4>
                    <h5>Medical College Hospital, Trivandrum</h5>
			</td>
			
		  </tr>
		  <tr height="35px">
			<td align="left">Printed On:<?php echo $today;?></td>
		  </tr>
		  
		  <tr height="35px">
			<td align="left">Shift Wise Sales Reports Of <?php echo $Shiftval." On ".$date1;?></td>
		  </tr >
		  
		
		 </table>
		 
		 <table width="869.29px"  border="0" cellspacing="0" cellpadding="0" align="left">
		  <tr  height="35px">
			<td>Date</td>
			<td>Shift</td>
			<td>Bill Number From</td>
			<td>Bill Number To</td>
			<td>Sales</td>
			<td>Refund</td>
			<td>Balance</td>
		  </tr>
		  
		  <tr height="35px">
			<td  class="billfont"><?php echo $date1;?></td>
			<td  class="billfont"><?php echo $Shiftval;?></td>
			<td  class="billfont"><?php echo $billno_from;?></td>
			<td  class="billfont"><?php echo $billno_to;?></td>
			<td  class="billfont"><?php echo $tot_amnt;?></td>
			<td  class="billfont"><?php echo $refund;?></td>
			<td  class="billfont"><?php echo $net;?></td>
		  </tr>
		  
		</table>



	</body>
</html>