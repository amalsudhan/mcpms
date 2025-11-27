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
$conn=dbconnect();
$billindex=$_REQUEST['billid'];
$mrp_tot_both=0;
$toatl_amt=0;
//echo "hii".$billno;
/***************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/***************************************/


$mrp_tot_both=0;
$m=1;
$patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
$doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
$billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
$date=date("d-m-Y");
$time=date("h:i:sa"); 
$billdt=$date." ".$time;
$sql_bill_data="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by listorder asc";
	$sl=1;
	$qury_row_data=pg_query($conn,$sql_bill_data);
		while($rows=pg_fetch_object($qury_row_data))
			{
					$product_index=$rows->product_index;
				    $description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($rows->batch_id);
					$amount=$row-s>amount;
					$rate=$rows->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$rows->quantity;
					$quantity=(int)$quantity;
					$refund_qty_qry_1 = pg_query($conn, "select sum (qty_returned) as qty_ret from counter.refund_d where refund_index  in
				   (select refund_index from counter.refund_m where billno = '$billno' ) and product_index = $product_index and batch_id ='$batch_id' ");
				 	// if($ret_qty_row_data = pg_fetch_object($refund_qty_qry_1)) 
					while($rows=pg_fetch_object($refund_qty_qry_1))
					{
					$ret_qty = $ret_qty_row_data ->qty_ret;
					$sold_qtyext =  $quantity - $ret_qty; 
					}
					/*$refund_index=getAfield($conn,"max(refund_index)","counter.refund_m","where bill_index=$billindex"); 
					$ref_dep_index=getAfield($conn,"max(refund_dep_index)","counter.refund_d","where refund_index='$refund_index' and product_index='$product_index' and batch_id='$batch_id'"); 
					if($ref_dep_index)
					$sold_qty=getAfield($conn,"sold_qty-qty_returned","counter.refund_d","where refund_dep_index='$ref_dep_index' and product_index='$product_index' and batch_id='$batch_id'");
					else
					$sold_qty=$sold_qtyext;*/
					$refund_index=getAfield($conn,"max(refund_index)","counter.refund_m","where bill_index=$billindex"); 
					$qty=getAfield($conn,"qty_returned","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					$sold_qtyext =  $quantity - $qty; 
					$ref_dep_index=getAfield($conn,"max(refund_dep_index)","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					if($ref_dep_index)
					$sold_qty=getAfield($conn,"sold_qty-qty_returned","counter.refund_d","where refund_dep_index=$ref_dep_index and product_index='$product_index' and batch_id='$batch_id'");
					else
					$sold_qty=$sold_qtyext;
					$create_dt=$rows->created;
					//$sel_rate=($amount/$quantity);
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					//$mrp=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=round(($mrp1/$packet),2);
					$newamount=$sold_qty * $rate;
					$toatl_amt+=$newamount;
				}
				
				
				$toatl_amt=0;
$sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by listorder asc";
	$sl=1;
	$qury_row=pg_query($conn,$sql_bill);
	$k = pg_num_rows($qury_row); // for number of rows of result
		while($row=pg_fetch_object($qury_row))
			{
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($row->batch_id);
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity; 
					$quantity=(int)$quantity;
					$refund_index=getAfield($conn,"max(refund_index)","counter.refund_m","where bill_index=$billindex"); 
					$qty=getAfield($conn,"qty_returned","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					$sold_qtyext =  $quantity - $qty; 
					$ref_dep_index=getAfield($conn,"max(refund_dep_index)","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					if($ref_dep_index)
					$sold_qty=getAfield($conn,"sold_qty-qty_returned","counter.refund_d","where refund_dep_index=$ref_dep_index and product_index='$product_index' and batch_id='$batch_id'");
					else
					$sold_qty=$sold_qtyext;
					$create_dt=$row->created;
					//$sel_rate=($amount/$quantity);
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					//$mrp=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=round(($mrp1/$packet),2);
					$mrp_tot_each=$sold_qty*$mrp;
					//$mrp_tot_both+=$mrp_tot_each;
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					
					 $newamount=$sold_qty * $rate;
					 $toatl_amt+=$newamount;
				}
				
				
function DispHead($billdt,$patient,$billno,$doctor)
{//echo ".";
	
	print("<table width=\"771px\"  border=\"1\" cellspacing=\"0\" cellpadding=\"0\" align=\"left\">
 <tr height=\"56px\">
    <td>
	
	
	
	<table width=\"100%\"   height=\"49px\"  border=\"1\" cellspacing=\"0\" cellpadding=\"0\">
	     <tr height=\"31px\">
		 <td >&nbsp;</td>
		 </tr>
		
		 <tr height=\"43px\">
			 <td >&nbsp;</td>
			 <td>&nbsp;</td>
			 <td>&nbsp;</td>
			 <td>&nbsp;</td> 
			 <td>&nbsp;</td> 
		 </tr>
		 
		 
         <tr>
			<td width=\"11%\"></td>
			<td width=\"33%\">&nbsp;</td>
			<td width=\"7%\">&nbsp;</td>
			<td width=\"30%\">&nbsp;</td> 
			<td width=\"19%\"><strong>D</strong></td> 
       </tr>
	  
      <tr>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billdt</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$patient</td>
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

?>

 <?php
				$sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by listorder asc";
				$sl=1;
				$i=0;
				$L=0;
				$M=0;
				
				$Z=0;
				$H=0;
				 $tot_Blank=0;
				 $D=0;
				$new_rowcount=0;
				
				$rowscount=0;
				
				
											
				 $qury_row=pg_query($conn,$sql_bill);	
				 $rowscount = pg_num_rows($qury_row);   // total rows
				 $rowscount_dup = $rowscount;   // total rows duplicate value
				 ?>
			
			<table width="771px"  border="1" cellspacing="0" cellpadding="0" align="left">
 <tr height="56px">
    <td>
	 <table width="100%" height="49px" border="1" cellspacing="0" cellpadding="0">
			  		 <tr height="26px">
						<td>&nbsp;</td>
					  </tr>
					  <tr height="43px" >
						<td width="11%">&nbsp;</td>
						<td width="33%">&nbsp;</td>
						<td width="7%">&nbsp;</td>
						<td width="30%">&nbsp;</td>
						<td width="19%"></td>
					  </tr>
					    <!--<tr>
							<td width="11%">&nbsp;</td>
							<td width="33%">&nbsp;</td>
							<td width="7%">&nbsp;</td>
							<td width="30%">&nbsp;</td>
							<td  width="19%" align="left"><strong>D</strong></td>
      					</tr>-->
					  <tr>
						    <td width="11%">&nbsp;</td>
							<td width="33%"></td>
							<td width="7%">&nbsp;</td>
							 <td width="30%">&nbsp;</td>
							<td width="19%"><strong>D</strong></td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billdt);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($patient);?></td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billno);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($doctor);?></td>
						<td>&nbsp;</td>
					  </tr>
			</table>
	</td>
  </tr>
  
<tr  class="billfontblank">
    <td valign="bottom">&nbsp;</td>
  </tr>
  
  <tr>
   <td>
   
    <table width="100%"  border="1" cellspacing="0" cellpadding="0"> 
	<?php
			$print_array = array();
			$rowscount=0;
				 while($row=pg_fetch_object($qury_row))
				{
				    $firstloop=0;
					//$H=$H+1; 
					$product_index=$row->product_index;
					 $description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($row->batch_id);
					
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity; 
					$quantity=(int)$quantity;
					
					$refund_index=getAfield($conn,"max(refund_index)","counter.refund_m","where bill_index=$billindex"); 
					$qty=getAfield($conn,"qty_returned","counter.refund_d","where refund_index=$refund_index and product_index='$product_index'  and batch_id='$batch_id'"); 
					$sold_qtyext =  $quantity - $qty; 
					$ref_dep_index=getAfield($conn,"max(refund_dep_index)","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					if($ref_dep_index)
					$sold_qty=getAfield($conn,"sold_qty-qty_returned","counter.refund_d","where refund_dep_index=$ref_dep_index and product_index='$product_index' and batch_id='$batch_id'");
					else
					$sold_qty=$sold_qtyext;
					
					$create_dt=$row->created;
					//$sel_rate=($amount/$quantity);
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'" );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=round(($mrp1/$packet),2);
					$mrp_tot_each=$sold_qty*$mrp;
					//$mrp_tot_both+=$mrp_tot_each;
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					
					$newamount=$sold_qty * $rate;
					if($sold_qty>0)
						{
							$print_array[] = array($sold_qty,$description,$comp_id,$Exp_month,$batch_id,$mrp,$rate,$newamount);
							$rowscount=$rowscount+1;
					   }
	}
			    $L=0;
				$M=0;
				$new_rowcount=0;
				$Next_K=0;
			
			for ($k=0; $k<$rowscount; $k++) 
			{
			
			 if($rowscount==10)
				   { //echo "=10";
						$M=$M+1;
				   ?>
						   <tr height="15px">
										<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][0]);?></td>
										<td width="36%" class="billfont"><?php print_r($print_array[$k][1]);?></td>
										<td width="6.75%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?></td>
										<td width="7.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
										<td width="9.5%" class="billfontbatch"><?php print_r($print_array[$k][4]);?></td>
										<td width="10%" class="billfont" align="center"><?php print_r($print_array[$k][5]);?></td>
										<td width="8.5%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
										<td width="11.5%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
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
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>
				     <?php
					  $M=0;
					  }
				   }
				   
				   
				   
				   
				   
				   
				   
				    
					  if($rowscount>10)
					   {//echo ">10";
						 echo "i==". $i=$i+1;
							   if($i<=10)
								{
								 $L=$L+1;
								   if($Next_K>9)
											   {
											   ?>
												  <tr height="15px">
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$Next_K][0]);?></td>
													<td width="36%" class="billfont"><?php print_r($print_array[$Next_K][1]);?></td>
													<td width="6.75%" class="billfont" align="left"><?php print_r($print_array[$Next_K][2]);?></td>
													<td width="7.5%" class="billfont"><?php print_r($print_array[$Next_K][3]);?></td>
													<td width="9.5%" class="billfontbatch"><?php print_r($print_array[$Next_K][4]);?></td>
													<td width="10%" class="billfont" align="center"><?php print_r($print_array[$Next_K][5]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$Next_K][6]);?></td>
													<td width="11.5%" class="billfont"><?php print_r($print_array[$Next_K][7]);?></td>
													<td width="6.5%" class="billfont">&nbsp;</td>
											   </tr>
											   <?php
											   $Next_K++;
											   }
											   
											     if($k>=0 && $Next_K==0)
											   {
													 ?>
														 <tr height="15px">
															<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][0]);?></td>
															<td width="36%" class="billfont"><?php print_r($print_array[$k][1]);?></td>
															<td width="6.75%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?></td>
															<td width="7.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
															<td width="9.5%" class="billfontbatch"><?php print_r($print_array[$k][4]);?></td>
															<td width="10%" class="billfont" align="center"><?php print_r($print_array[$k][5]);?></td>
															<td width="8.5%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
															<td width="11.5%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
															<td width="6.5%" class="billfont">&nbsp;</td>
													   </tr>
								   <?php
								            }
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
											  DispHead($billdt,$patient,$billno,$doctor);
											  
											    
										}
				                    }
							else 
							{   echo "next k==".$Next_K=$k;
							    echo "new row count==".$rowscount=($rowscount-($i-1));
							    $k=0;
							    $i=0;
								
							}
	   
	                   }
					   
					    if($rowscount<10 )
					   {//echo "<10";
						   //echo "k=".$k;
							 //echo "no null=".$no_null=$rowscount_dup-10;  //2
							 $null_values=10-$rowscount;  //8
							 //echo "rowcount".$rowscount;
							 $new_rowcount=$new_rowcount+1;  //1,2
							  if($new_rowcount<=$rowscount)
							  {
					?>
										  <?php
											   if($Next_K>9)
											   {
											   ?>
												  <tr height="15px">
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$Next_K][0]);?></td>
													<td width="36%" class="billfont"><?php print_r($print_array[$Next_K][1]);?></td>
													<td width="6.75%" class="billfont" align="left"><?php print_r($print_array[$Next_K][2]);?></td>
													<td width="7.5%" class="billfont"><?php print_r($print_array[$Next_K][3]);?></td>
													<td width="9.5%" class="billfontbatch"><?php print_r($print_array[$Next_K][4]);?></td>
													<td width="10%" class="billfont" align="center"><?php print_r($print_array[$Next_K][5]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$Next_K][6]);?></td>
													<td width="11.5%" class="billfont"><?php print_r($print_array[$Next_K][7]);?></td>
													<td width="6.5%" class="billfont">&nbsp;</td>
											   </tr>
											   <?php
											   $Next_K++;
											   }
											   ?>
											   
											 <?php  
											   if($k>=0 && $Next_K==0)
											   {
											   ?>
											   <tr height="15px">
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][0]);?></td>
													<td width="36%" class="billfont"><?php print_r($print_array[$k][1]);?></td>
													<td width="6.75%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?></td>
													<td width="7.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
													<td width="9.5%" class="billfontbatch"><?php print_r($print_array[$k][4]);?></td>
													<td width="10%" class="billfont" align="center"><?php print_r($print_array[$k][5]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
													<td width="11.5%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
													<td width="6.5%" class="billfont">&nbsp;</td>
					  		       			   </tr>
								        <?php
											   }
					         }
								if($new_rowcount==$rowscount)
								{
									  for($a=0;$a<$null_values;$a++)
									  {
									  ?>
									   <tr height="15px">
										   <td width="5%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="36%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="7%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="7.5%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="9.5%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="9%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="8.5%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="11.5%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="7%" class="billfont"><div align="center">&nbsp;</div></td>
										</tr>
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
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>
				  <?php
				  } 
			}
 
			}?>
	
    	
	
	
	
	
	
	