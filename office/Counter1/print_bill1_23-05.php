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
/*.page {
        width: 210mm;
        min-height: 10mm;
       border: 1px #D3D3D3 solid;
        border-radius: 0px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }*/
</style>
<body>
<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
//require("../PDF/fpdf.php");	
$conn=dbconnect();
/***************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/***************************************/

function DispHead($billdt,$patient,$billno,$doctor)
{//echo ".";
	
	print("<table width=\"100%\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
	     <tr height=\"92px\">
		 <td >&nbsp;</td>
		 <td>&nbsp;</td>
         <td>&nbsp;</td>
         <td>&nbsp;</td> 
		 </tr>
		 
         <tr>
        <td width=\"11%\">&nbsp;</td>
        <td width=\"33%\"></td>
        <td width=\"7%\">&nbsp;</td>
        <td width=\"49%\">&nbsp;</td>
       </tr>
	  
      <tr>
        <td>&nbsp;</td>
        <td class=\"billfont\">$billdt</td>
        <td>&nbsp;</td>
        <td class=\"billfont\">$patient</td>
      </tr>
	  
      <tr>
        <td>&nbsp;</td>
        <td class=\"billfont\">$billno</td>
        <td>&nbsp;</td>
        <td class=\"billfont\">$doctor</td>
      </tr>
	  
    </table>
  
  <tr height=\"25px\">
    <td colspan=\"9\">&nbsp;</td>
  </tr>");




}

$billindex=$_REQUEST['billid'];
$mrp_tot_both=0;
//echo "hii".$billno;
$patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
$doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
$billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");  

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
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$mrp=$mrp1/$packet;
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each; 
					
			}//height="381px" 
			$save_rupees=round(($mrp_tot_both-$toatl_amt),2); 
?>
 <!--<div class="page">-->
<table width="793.7px" border="0" cellspacing="0" cellpadding="0" align="left">
  <tr>
    <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr height="63.5px" >
        <td >&nbsp;</td>
        <td>&nbsp;</td>
       <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
     <tr>
        <td width="11%">&nbsp;</td>
        <td width="33%"></td>
        <td width="7%">&nbsp;</td>
        <td width="49%">&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td class="billfont"><?php print($billdt);?></td>
        <td>&nbsp;</td>
        <td class="billfont"><?php print($patient);?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td class="billfont"><?php print($billno);?></td>
        <td>&nbsp;</td>
        <td class="billfont"><?php print($doctor);?></td>
      </tr>
    </table></td>
  </tr>
  <tr height="35px">
    <td >&nbsp;</td>
  </tr>
  <tr>
    <td> <table width="100%"  border="0" cellspacing="0" cellpadding="0">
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
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price = '$rate' " );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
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
							   
								  <tr height="2">
									<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="34%" class="billfont"><?php print($description);?></td>
									<td width="7%" class="billfont"><?php print($comp_id);?></td>
									<td width="7.5%" class="billfont"><?php print($Exp_month);?></td>
									<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
									<td width="7%" class="billfont"><?php print($mrp);?></td>
									<td width="6%" class="billfont"><?php print($rate);?></td>
									<td width="9.5%" class="billfont"><?php print($amount);?></td>
									<td width="16%" class="billfont">&nbsp;</td>
								  </tr>
							  
							   
						<?php
							 if($M%10==0)
						     {
					    ?>
				                 <!--
								        <tr>
										 <td>&nbsp;</td>
										</tr>-->
										 
										 <tr>
											 <td colspan="9">
												<table width="100%" border="0">
												 <tr height="80px">
												  <td  width="14%" align="center" colspan="7" class="billfont">You Have Saved Rupees <?php print($save_rupees);?>/-</td>
												  <td width="5%" class="billfont">
													<div align="left"><strong><?php print($toatl_amt);?></strong></div></td>
												  </tr>
												</table>
											</td>
								  	    </tr>
										
										<tr>
													<td colspan="9">
														<table width="100%" border="0">
														 <tr>
															  <td  width="14%" align="center" colspan="7" class="billfont"></td>
															  <td width="5%" class="billfont"><div align="left"><strong><?php print($employ_name);?></strong></div></td>
														  </tr>
														</table>
													</td>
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
				                     
										  <tr>
											<td width="4.5%" class="billfont"><?php print($quantity);?></td>
											<td width="34%" class="billfont"><?php print($description);?></td>
											<td width="7%" class="billfont"><?php print($comp_id);?></td>
											<td width="7.5%" class="billfont"><?php print($Exp_month);?></td>
											<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
											<td width="7%" class="billfont"><?php print($mrp);?></td>
											<td width="6%" class="billfont"><?php print($rate);?></td>
											<td width="9.5%" class="billfont"><?php print($amount);?></td>
											<td width="16.5%" class="billfont">&nbsp;</td>
										  </tr>
							       
									 <?php
									 if($L%10==0)
									 {
										?>
										
										  <tr>
										 <td>&nbsp;</td>
										</tr>
				                              <tr>
													<td colspan="9">
														<table width="100%" border="0">
														 <tr>
														  <td  width="14%" align="center" colspan="7" class="billfont"><?php print("");?></td>
														  <td width="5%" class="billfont">
															<div align="left"><strong><?php print("Continue..");?></strong></div></td>
														  </tr>
														</table>
													</td>
										    </tr>
											<tr>
													<td colspan="9">
														<table width="100%" border="0">
														 <tr>
															  <td  width="14%" align="center" colspan="7" class="billfont"></td>
															  <td width="5%" class="billfont"><div align="left"><strong><?php print($employ_name);?></strong></div></td>
														  </tr>
														</table>
													</td>
										    </tr>
											
											<tr>
											<td colspan="9">
											
											
											<?php
											   $L=0;
											  DispHead($billdt,$patient,$billno,$doctor);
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
								  <tr>
									<td width="4.5%" class="billfont"><?php print($quantity);?></td>
									<td width="34%" class="billfont"><?php print($description);?></td>
									<td width="7%" class="billfont"><?php print($comp_id);?></td>
									<td width="7.5%" class="billfont"><?php print($Exp_month);?></td>
									<td width="9.5%" class="billfontbatch"><?php print($batch_id);?></td>
									<td width="7%" class="billfont"><?php print($mrp);?></td>
									<td width="6%" class="billfont"><?php print($rate);?></td>
									<td width="9.5%" class="billfont"><?php print($amount);?></td>
									<td width="16.5%" class="billfont">&nbsp;</td>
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
											<!--<tr>
											 <td>&nbsp;</td>
											</tr>-->
											<!--<tr>
													<td colspan="9">
														<table width="100%" border="0">
														 <tr>
														  <td  width="14%" align="center" colspan="7" class="billfont">You Have Saved Rupees <?php print($save_rupees);?>/-</td>
														  <td width="5%" class="billfont">
															<div align="left"><strong><?php print($toatl_amt);?></strong></div></td>
														  </tr>
														</table>
													</td>
										    </tr>
											
											<tr>
													<td colspan="9">
														<table width="100%" border="0">
														 <tr>
															  <td  width="14%" align="center" colspan="7" class="billfont"></td>
															  <td width="5%" class="billfont"><div align="left"><strong><?php print($employ_name);?></strong></div></td>
														  </tr>
														</table>
													</td>
										    </tr>-->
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
</td>
</tr>
											
											<tr>
													<td colspan="9">
														<table width="100%" border="0">
														
														 <tr height="30px">
														  <td  width="14%" align="center" colspan="7" class="billfontsave" valign="bottom">You Have Saved Rupees <?php print($save_rupees);?>/-</td>
														  <td width="5%" class="billfontsave">
															<div align="left"><?php print($toatl_amt);?></div></td>
														  </tr>
														   <tr>
															  <td  width="14%" align="center" colspan="7" class="billfontsave"></td>
															  <td width="5%" class="billfontsave"><div align="left"><?php print($employ_name);?></div></td>
														  </tr>
														</table>
													</td>
										    </tr>
											
											
</table>
<!--</div>-->

</body>
</html>
<?php
echo  "<script type='text/javascript'>";
echo "window.print();";
echo "</script>";
?>
<?php

echo  "<script type='text/javascript'>";						 
//echo "window.close();";
//echo "window.onfocus=function(){ window.close();}";
//echo "setTimeout(function () { window.close(); }, 100);";
echo "</script>";
?>