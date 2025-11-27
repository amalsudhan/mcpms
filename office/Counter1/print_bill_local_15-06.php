<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Govt.Medical College Hospital</title>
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
<body>
<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
//require("../PDF/fpdf.php");	
$conn= dbconnect();
//$billindex=$_REQUEST['billid']; 
/***************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/***************************************/

function DispHead($billdt,$patient,$billno,$doctor,$ip_num,$scheme_name)
{//echo ".";
	
	print("<table width=\"771px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\" align=\"left\">
 <tr height=\"56px\">
    <td>
	
	
	
	<table width=\"100%\"   height=\"49px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
	     <tr height=\"31px\">
		 <td >&nbsp;</td>
		 </tr>
		
		 <tr height=\"43px\">
		 <td >&nbsp;</td>
		 <td>&nbsp;</td>
         <td>&nbsp;</td>
         <td>&nbsp;</td> 
		 </tr>
		 
         <tr>
        <td width=\"10%\">&nbsp;</td>
        <td width=\"33%\" class=\"billfontop\">$ip_num</td>
        <td width=\"12%\">&nbsp;</td>
        <td width=\"49%\">&nbsp;</td>
       </tr>
	  
      <tr>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billdt</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$patient&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$scheme_name</td>
      </tr>
	  
      <tr>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billno</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$doctor</td>
      </tr>
	  
    </table>
	
	</td>
  </tr>
  
	<tr  class=\"billfontblank\">
		<td valign=\"bottom\">&nbsp;</td>
	 </tr>
	 
	  <tr>
      <td>
             <table width=\"100%\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\"> ");




}

$billindex=$_REQUEST['billid'];

$m=1;
$mrp_tot_both=0;
$status=getAfield($conn,"paystatus","counter.sales_m","where bill_index=$billindex");
				if($status==1)
				{
				 $status_name="Not Paid";
				}
				else if($status==2)
				{
				$status_name="By Cheque";
				}
				else if($status==3)
				{
				$status_name="By Cash";
				}
$local_qry = pg_query($conn, "select patient,doctor,billno,total,ip_num,scheme_index from counter.sales_m where bill_index=$billindex" );
if($local_qry_row = pg_fetch_object($local_qry)) 
$patient = $local_qry_row ->patient;
$doctor = $local_qry_row ->doctor;
$billno = $local_qry_row ->billno;
$toatl_amt = $local_qry_row ->total;
$ip_num = $local_qry_row ->ip_num;
$scheme_index = $local_qry_row ->scheme_index; 
$scheme_name=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$scheme_index");
$date=date("d-m-Y");
$time=date("h:i:sa"); 
$billdt=$date." ".$time;
$sql_bill_data="select product_index,batch_id,mrp,quantity from counter.sales_d where bill_index=$billindex order by oid asc";
$sl=1;
$qury_row_data=pg_query($conn,$sql_bill_data);
		while($rows=pg_fetch_object($qury_row_data))
			{
					$product_index=$rows->product_index;
					$batch_id=$rows->batch_id;
					$rate=$rows->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$rows->quantity;
					$quantity=(int)$quantity;
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' " );	
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=$mrp1/$packet;
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each; 
					
			}
			$save_rupees=round(($mrp_tot_both-$toatl_amt),2); 
?>


<table width="771px"  border="0" cellspacing="0" cellpadding="0" align="left">
 <tr height="56px">
    <td>
	<table width="100%" height="49px" border="0" cellspacing="0" cellpadding="0">
			  		 <tr height="26px">
						<td>&nbsp;</td>
					  </tr>
					  <tr height="43px" >
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td width="10%">&nbsp;</td>
						<td width="33%" class="billfontop"><?php print($ip_num);?></td>
						<td width="14%">&nbsp;</td>
						<td width="49%">&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billdt);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($patient);?><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");?><?php print($scheme_name);?></td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billno);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($doctor);?></td>
					  </tr>
			</table>
	</td>
  </tr>
  
<tr  class="billfontblank">
    <td valign="bottom">&nbsp;</td>
  </tr>
  
  <tr>
   <td>
   
   <table width="100%"  border="0" cellspacing="0" cellpadding="0">
	           <?php
				$sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by oid asc";
				$sl=1;
				$i=0;
				$L=0;
				$M=0;
				$new_rowcount=0;
				
				$qury_row=pg_query($conn,$sql_bill);
				$rowscount = pg_num_rows($qury_row);   // total rows
				$rowscount_dup = $rowscount;   // total rows duplicate value
				while($row=pg_fetch_object($qury_row))
				{
					//echo $rowscount;
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=$row->batch_id;
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity;
					$quantity=(int)$quantity;
					$create_dt=$row->created;
					$sel_rate=($amount/$quantity);
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=round(($mrp1/$packet),2);
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each; 
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
				?>
				
				
				<?php
				   if($rowscount==10)
				   { //echo "=10";
						$M=$M+1;
				   ?>
							   
								   <tr height="15px">
									<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="36%" class="billfont"><?php print($description);?></td>
									<td width="6.75%" class="billfont" align="left"><?php print($comp_id);?></td>
									<td width="7.5%" class="billfont"><?php print($Exp_month);?></td>
									<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
									<td width="10%" class="billfont" align="right"><?php print($mrp);?></td>
									<td width="8.5%" class="billfont" align="right"><?php print($rate);?></td>
									<td width="11.5%" class="billfont" align="right"><?php print($amount);?></td>
									<td width="6.5%" class="billfont">&nbsp;</td>
					  		    </tr>
							  
							   
						<?php
							 if($M%10==0)
						     {
					    ?>
				                 
								        </table>
					</td>
				  </tr>
  
				  <tr>
					<td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
				  </tr>
  
				     <tr>
				    <td align="center" colspan="3" class="billfontoptot" valign="bottom"><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;You Have Saved Rupees<?php print($save_rupees); ?>/- &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>
									<?php
							  $M=0;
							  }
							  ?>
							
				   <!--<td width="15%">&nbsp;</td>-->
					<?php
					}
				   ?>
				   
				   
				   
				   
				   
				   
				    <?php
					  if($rowscount>10)
					   {//echo ">10";
						 $i=$i+1;
							   if($i<=10)
								{
								 $L=$L+1;
								 ?>
				                     
								    <tr height="15px">
										<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
										<td width="36%" class="billfont"><?php print($description);?></td>
										<td width="6.75%" class="billfont" align="left"><?php print($comp_id);?></td>
										<td width="7.5%" class="billfont"><?php print($Exp_month);?></td>
										<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
										<td width="10%" class="billfont" align="right"><?php print($mrp);?></td>
										<td width="8.5%" class="billfont" align="right"><?php print($rate);?></td>
										<td width="11.5%" class="billfont" align="right"><?php print($amount);?></td>
										<td width="6.5%" class="billfont">&nbsp;</td>
					  		       </tr>
							       
									 <?php
									 if($L%10==0)
									 {
										?>
										
										  </table>
									</td>
								 </tr>
  
									<tr>
									  <td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
									</tr>
  
									  <tr>
									   <td  align="center" class="billfontop" valign="bottom"><?php print("Continue..");?>/-</td>
									  </tr> 
								</table>
											<?php
											   $L=0;
											  DispHead($billdt,$patient,$billno,$doctor,$ip_num,$scheme_name);
											  ?>
											  </td>
											</tr>
											<?php
										}
				 // $i=$i-$rowcount;
				                    }
							else 
							{
							 //echo "i=".$i;
							   $rowscount=($rowscount-($i-1));
							}
	   
	                   }
		         ?>
		
				
				
				
				
				
				
				
				 <?php
					  if($rowscount<10)
					   {//echo "<10";
						
							 //echo "no null=".$no_null=$rowscount_dup-10;  //2
							 $null_values=10-$rowscount;  //8
							 //echo "rowcount".$rowscount;
							 $new_rowcount=$new_rowcount+1;  //1,2
							  if($new_rowcount<=$rowscount)
							  {
								   ?>  
						    <!-- <tr>
							 <td>
							   <table width="100%"  border="1" cellspacing="0" cellpadding="0">-->
								   <tr height="15px">
									<td width="4%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="35.5%" class="billfont"><?php print($description);?></td>
									<td width="7%" class="billfont" align="left"><?php print($comp_id);?></td>
									<td width="8.5%" class="billfont"><?php print($Exp_month);?></td>
									<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
									<td width="9.5%" class="billfont" align="right"><?php print($mrp);?></td>
									<td width="8.5%" class="billfont" align="right"><?php print($rate);?></td>
									<td width="11.5%" class="billfont" align="right"><?php print($amount);?></td>
									<td width="6.5%" class="billfont">&nbsp;</td>
					  		      </tr>
							   <!--</table>
							   </td>
							   </tr>-->
						   
						   <?php
								}
								if($new_rowcount==$rowscount)
								{
									  for($k=0;$k<$null_values;$k++)
									  {
										//echo "null=".$k;
									  ?>
										 <!--<table width="100%" border="0">-->
										   <tr>
										   <td width="4%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="25%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="8%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="8%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="10%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="8%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="6%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="9%" class="billfont"><div align="center">&nbsp;</div></td>
										   </tr>
										   <!--</table>-->
					  
											  <?php 
											}
											?>
											</table>
					    </td>
				     </tr>
  
				    <tr>
					  <td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
				    </tr>
  
				  <tr>
				    <td align="center" colspan="3" class="billfontoptot" valign="bottom"><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;You Have Saved Rupees<?php print($save_rupees); ?>/- &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>
									<?php
									  } 
								}
										?>
						           
						   
						   
						   
						   
						   
								
				<?php }	?>					
   <!--</td>
  </tr>-->
  <!--<tr>
            <td>
				<table width="100" border="0">
				 <tr>
				  <td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
				  <td width="8%"><font size="1" style="font-family:verdana;">
					<div align="left"><strong><?php print($toatl_amt);?></strong></div></font></td>
				  </tr>
				</table>
			</td>
  </tr>-->
  <?php
 
  ?>
    </table>
</table>


</body>
</html>
<?php
echo  "<script type='text/javascript'>";
//echo "window.print();";
echo "</script>";
?>
<?php

echo  "<script type='text/javascript'>";						 
//echo "window.close();";
//echo "window.onfocus=function(){ window.close();}";
//echo "setTimeout(function () { window.close(); }, 100);";
echo "</script>";
?>