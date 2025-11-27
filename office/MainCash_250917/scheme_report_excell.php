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
$scheme_sel=$_REQUEST['scheme_sel'];
$type_sel=$_REQUEST['type_sel'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'receipt_excel'.".xls");

?>
<table border=1>

		
        <tr>
		<td colspan="4" align="center"> <h3><?php echo "HDS PAYING COUNTER"; ?></h3></td>
		</tr>
		 <tr>
		<td colspan="4" align="center"> <h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td>
		</tr>
		<?php
		if($date1 && $date2)
		{
		?>
		<tr>
		<td colspan="4" align="left"> <h3><?php echo "Scheme Wise Report of Date Between $date1 and $date2"; ?></h3></td>
		</tr>
		<?php
		}
		
		if($scheme_sel)
			{
			         $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_sel";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 ?>
					 <tr>
					 <td colspan="4" align="left"> <h3><?php echo "Scheme Name: $scheme_name"; ?></h3></td>
					 </tr>
			<?php
			}
			if($type_sel)
			{
			?>
			<tr>
			 <td colspan="4" align="left"> <h3><?php echo "Status: $type_sel"; ?></h3></td>
			 </tr>
			<?php
			}
			
		
		
		/*if($date1 && $date2)
		{?>
		 <td colspan="4" align="Left"><b><?php echo "Scheme Wise Total Report of Date Between $date1 and $date2"; ?></b></td>>
		 <?php 
		}*/
		?>
		</tr>
		
		<tr>
	   <td  align="left"> <h3><?php echo "Sl No"; ?></h3></td>
	   <td  align="left"> <h3><?php echo "Date"; ?></h3></td>
	    <td  align="left"> <h3><?php echo "Scheme Name"; ?></h3></td>
		 <td align="right"> <h3><?php echo "Amount"; ?></h3></td>
	   </tr>
	   
	   
	   <?php
			//echo "ddddddd";
			if($scheme_sel && $type_sel )  //&& date_from && date_to
			{
			  $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and status='$type_sel' and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=$row->rdate;
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					 $total=$total+$amount;
					 
					 ?>
					 <tr>
					     <td align="left" scope="col"><?php echo getdisplaydate($date);?></td>   
						 <td align="left" scope="col"><?php echo $scheme_name;?></td>                   
						 <td align="left" scope="col"><?php echo $status; ?></td>
						 <td align="right" scope="col"><?php echo $amount ?></td>
			        </tr>
				<?php 
			  }
			}?>
			
			
			
			<?php
			if($scheme_sel  && !($type_sel))    //&& $date_from && $date_to
			{
			  $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=$row->rdate;
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					 $total=$total+$amount;
					 
					 ?>
					 <tr>
					     <td align="left" scope="col"><?php echo getdisplaydate($date);?></td>   
						 <td align="left" scope="col"><?php echo $scheme_name;?></td>                   
						 <td align="left" scope="col"><?php echo $status; ?></td>
						 <td align="right" scope="col"><?php echo $amount ?></td>

			        </tr>
				<?php 
			  }
			}?>
       
		
		    <tr>
				<td width="100" align="right" scope="col" height="18" colspan="4"></td>
			</tr>
			
			<tr>
			 <td colspan="3" align="Right" scope="col" colspan="3"><?php echo Total?></td>   
             <td align="right" scope="col"><?php echo $total;?></td>
		   </tr>
		
   
</table>