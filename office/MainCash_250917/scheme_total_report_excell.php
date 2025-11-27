<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
//$reportQry=$_SESSION['rcp_qry'];
//$main_title=$_SESSION['title'];
//$rtype=$_SESSION['rtype'];
$date1=$_REQUEST['date1'];
if($date1)
		  $db_from=getdbdate($date1);
$date2=$_REQUEST['date2'];
if($date2)
		  $db_to=getdbdate($date2);
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'receipt_excel'.".xls");

?>
<table border="1">

		
        <tr>
		<td colspan="3" align="center"> <h3><?php echo "HDS PAYING COUNTER"; ?></h3></td>
		</tr>
		 <tr>
		<td colspan="3" align="center"> <h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td>
		</tr>
		<?php
		if($date1 && $date2)
		{?>
		 <td colspan="3" align="Left"><b><?php echo "Scheme Wise Total Report of Date Between $date1 and $date2"; ?></b></td>
		 <?php 
		}
		?>
		</tr>
       <tr>
	   <td  align="left"> <h3><?php echo "Sl No"; ?></h3></td>
	    <td  align="left"> <h3><?php echo "Scheme Name"; ?></h3></td>
		 <td align="right"> <h3><?php echo "Amount"; ?></h3></td>
	   </tr>
	    <?php 
		$slno=1;
		$selschemeqry="select customer_index,cname from parameter.lp_customer_m where cname like '%MCH%' or cname like '%SAT%'";
					   $schemeresult=pg_query($conn,$selschemeqry);
					   while($row1=pg_fetch_object($schemeresult))
					   {
						$sum=0;
					    $scheme_name=$row1->cname; 
						$scheme_id=$row1->customer_index; 
						
						$sel="SELECT sum(amount)as amt FROM accounts.daily_receipt_d where rdate between '$db_from' and '$db_to' and scheme_id=$scheme_id;";
							  $res=pg_query($conn,$sel);
							  $row=pg_fetch_object($res);
							  $sum=$row->amt;
							  $total=$total+$sum;
							  if($sum>0)
							  {
							  ?>
							   <tr>
							   <td width="100" align="left" scope="col"><?php echo $slno;?></td>
							   <td width="100" align="left" scope="col"><?php echo $scheme_name;?></td>
							   <td width="100" align="right" scope="col"><?php echo $sum;?></td> 
							   </tr>
							  <?php
							  $slno++;
							  }
						
					   }
					   ?>
					   <!--<tr>
					   		<td width="100" align="left" scope="col" height="18"></td>
					   </tr>-->
					    <tr>
						   <td colspan="2" width="100" align="right" scope="col"><?php echo Total?></td>
						   <td width="100" align="right" scope="col"><?php echo $total;?></td> 
					   </tr> 
      
		<tr >
		
		</tr>
		
   
</table>