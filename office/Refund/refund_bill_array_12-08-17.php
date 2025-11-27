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
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$rate' " );	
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
	
	print("<table width=\"869.29px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\" align=\"left\">
 <tr height=\"56px\">
    <td>
	
	
	
	<table width=\"100%\"   height=\"49px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
	     <tr height=\"160px\">
		 <td >&nbsp;</td>
		 </tr>
		
		 <tr height=\"43px\">
			 <td width=\"10%\">&nbsp;</td>
			 <td width=\"33%\">&nbsp;</td>
			 <td width=\"28%\">&nbsp;</td>
			 <td width=\"20%\">&nbsp;</td> 
			 <td width=\"10%\">&nbsp;</td> 
		 </tr>
		 
		 
         <tr height=\"21px\">
			<td width=\"10%\"></td>
			<td width=\"33%\">&nbsp;</td>
			<td width=\"28%\">&nbsp;</td>
			<td class=\"billfontop\">$patient</td> 
			<td width=\"10%\"><strong>D</strong></td> 
       </tr>
	  
      <tr height=\"21px\">
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billdt</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$doctor</td>
      </tr>
	  
      <tr height=\"29px\">
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billno</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$department</td>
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
			
			<table width="869.29px"  border="0" cellspacing="0" cellpadding="0" align="left">
 <tr height="56px">
    <td>
	 <table width="100%" height="49px" border="0" cellspacing="0" cellpadding="0">
			  		 <tr height="70px">
						<td>&nbsp;</td>
					  </tr>
					   <tr height="50px" >
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </trth="10%"></td>
					  </tr>
					    
					  <tr height="21px">
						    	<td width="10%">&nbsp;</td>
							<td width="33%"></td>
							<td width="28%">&nbsp;</td>
							 <td width="20%" class="billfontop"><?php print($patient);?></td>
							<td width="10%"><strong>D</strong></td>
					  </tr>
					  <tr height="21px">
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billdt);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($doctor);?></td>
						<td>&nbsp;</td>
					  </tr>
					  <tr height="29">
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billno);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($department);?></td>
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
   
    <table width="100%"  border="0" cellspacing="0" cellpadding="0"> 
	<?php
			$print_array = array();
			$rowscount=0;
				 while($row=pg_fetch_object($qury_row))
				{
				    $firstloop=0;
					//$H=$H+1; 
					$product_index=trim($row->product_index);
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
					 $hsn_code=getAfield($conn,"hsn_code","parameter.product_m","where product_index=$product_index");
					 $description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($row->batch_id);
					
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity; 
					$quantity=(int)$quantity;
					
					$sel_rate=($amount/$quantity);
					
					$refund_index=getAfield($conn,"max(refund_index)","counter.refund_m","where bill_index=$billindex"); 
					$qty=getAfield($conn,"qty_returned","counter.refund_d","where refund_index=$refund_index and product_index='$product_index'  and batch_id='$batch_id' "); 
					$sold_qtyext =  $quantity - $qty; 
					$ref_dep_index=getAfield($conn,"max(refund_dep_index)","counter.refund_d","where refund_index=$refund_index and product_index='$product_index' and batch_id='$batch_id'"); 
					if($ref_dep_index)
					$sold_qty=getAfield($conn,"sold_qty-qty_returned","counter.refund_d","where refund_dep_index=$ref_dep_index and product_index='$product_index' and batch_id='$batch_id'");
					else
					$sold_qty=$sold_qtyext;
					
					$create_dt=$row->created;
					//$sel_rate=($amount/$quantity);
					$sr=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$rate'" );
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id='$batch_id' and sel_price='$rate'" );	
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$new_sr=$sr*$packet;
					
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp2=$mrp1/$packet;
					$mrp=round($mrp2,2);
					//$mrp_tot_each=$quantity*$mrp;
					//$mrp_tot_both+=$mrp_tot_each;
					
					$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );


					/////////////////////////////////
						// Convert $billdt to Y-m-d for comparison
					$billdt_date = '';
					if (!empty($billdt)) {
						// Try to extract date part (assume format 'd-m-Y H:i:sa' or similar)
						$parts = preg_split('/\s+/', $billdt);
						if (count($parts) > 0) {
							$date_part = $parts[0];
							// Try d-m-Y
							$billdt_obj = DateTime::createFromFormat('d-m-Y', $date_part);
							if ($billdt_obj === false) {
								// Try Y-m-d
								$billdt_obj = DateTime::createFromFormat('Y-m-d', $date_part);
							}
							if ($billdt_obj !== false) {
								$billdt_date = $billdt_obj->format('Y-m-d');
							}
						}
					}
					$compare_date = '2025-09-22';
					if ($gst_rate == 12 && $billdt_date !== '' && $billdt_date > $compare_date) {
						$gst_rate = 5;
					}


					///////////////////////////////////	
					$mrp=round(($mrp1/$packet),2);
					$mrp_tot_each=$sold_qty*$mrp;
					//$mrp_tot_both+=$mrp_tot_each;
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					
					//$newamount=$sold_qty * $rate;
					$amount_without_tax=$sold_qty * $sr;
					
					$taxable_amount=$taxable_amount+$amount_without_tax;
					$tot_gst_each=$amount_without_tax * $gst_rate/100;
					$tot_gst=round(($tot_gst+$tot_gst_each),2);
					$cgst=round(($tot_gst/2),2);
					$sgst=round(($tot_gst/2),2);
					$pay_amount=$taxable_amount+$tot_gst;
					if($gst_rate==5)
					{
					$total_amnt=$sold_qtyext * $sr;
					$total_amnt_fiv=$total_amnt_all_fiv + $total_amnt;
					$gst_five=$total_amnt_fiv * $gst_rate/100;
					$cgst_five=round(($gst_five /2),2);
					$sgst_five=round(($gst_five /2),2);
					}
					if($gst_rate==12)
					{
					$total_amnt=$sold_qtyext * $sr;
					$total_amnt_twlv=$total_amnt_twlv + $total_amnt;
					$gst_twlv=$total_amnt_twlv * $gst_rate/100;
					$cgst_twlv=round(($gst_twlv /2),2);
					$sgst_twlv=round(($gst_twlv /2),2);
					}
					if($gst_rate==18)
					{
					$total_amnt=$sold_qtyext * $sr;
					$total_amnt_eightn=$total_amnt_eightn + $total_amnt;
					$gst_eightn=$total_amnt_eightn * $gst_rate/100;
					$cgst_eightn=round(($gst_eightn /2),2);
					$sgst_eightn=round(($gst_eightn /2),2);
					}
					if($gst_rate==28)
					{
					$total_amnt=$sold_qtyext * $sr;
					$total_amnt_twntyegt=$total_amnt_twntyegt + $total_amnt;
					$gst_twntyeght=$total_amnt_twntyegt * $gst_rate/100;
					$cgst_twntyeight=round(($gst_twntyeght /2),2);
					$sgst_twntyeight=round(($gst_twntyeght /2),2);
					}

					if($total_amnt_fiv<=0)
					{
						$total_amnt_fiv="0.00";
					}
					if($total_amnt_twlv<=0)
					{
						$total_amnt_twlv="0.00";
					}
					if($total_amnt_eightn<=0)
					{
						$total_amnt_eightn="0.00";
					}
					if($total_amnt_twntyegt<=0)
					{
						$total_amnt_twntyegt="0.00";
					}

					if($gst_five<=0)
					{
						$gst_five="0.00";
					}
					if($cgst_five<=0)
					{
						$cgst_five="0.00";
					}
					if($sgst_five<=0)
					{
						$sgst_five="0.00";
					}


					if($gst_twlv<=0)
					{
						$gst_twlv="0.00";
					}
					if($cgst_twlv<=0)
					{
						$cgst_twlv="0.00";
					}
					if($sgst_twlv<=0)
					{
						$sgst_twlv="0.00";
					}


					if($gst_eightn<=0)
					{
						$gst_eightn="0.00";
					}
					if($cgst_eightn<=0)
					{
						$cgst_eightn="0.00";
					}
					if($sgst_eightn<=0)
					{
						$sgst_eightn="0.00";
					}


					if($gst_twntyeght<=0)
					{
						$gst_twntyeght="0.00";
					}
					if($cgst_twntyeight<=0)
					{
						$cgst_twntyeight="0.00";
					}
					if($sgst_twntyeight<=0)
					{
						$sgst_twntyeight="0.00";
					}

					if($cgst<=0)
					{
						$cgst="0.00";
					}
					if($sgst<=0)
					{
						$sgst="0.00";
					}
					if($tot_gst<=0)
					{
						$tot_gst="0.00";
					}

				
					
					if($sold_qty>0)
						{
							$print_array[] = array($hsn_code,$sold_qty,$description,$comp_id,$Exp_month,$batch_id,$mrp,$rate,$gst_rate,$amount_without_tax,$ptype);
							$rowscount=$rowscount+1;
					   }
	}
			    $L=0;
				$M=0;
				$new_rowcount=0;
				$Next_K=0;
			    $rowscountdup=$rowscount;
			for ($k=0; $k<$rowscount; $k++) 
			{
			  $firstloop=0;
			  
			  
			  
			  
			  
			  // count=========================================10
			  
			  
			  
			  
			
			 if($rowscountdup==10)
				   { //echo "=10";
						$M=$M+1;
				   ?>
						   <tr height="20px">
													
													<td width="6.5%" class="billfontbatch" align="center"><?php print_r($print_array[$k][0]);?></td>
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][1]);?></td>
													<td width="31%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?><?php echo ",";?><?php print_r($print_array[$k][10]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
													<td width="9.25%" class="billfontbatch"><?php print_r($print_array[$k][5]);?></td>
													<td width="6.75%" class="billfont" align="center"><?php print_r($print_array[$k][4]);?></td>
													<td width="8%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
													<td width="10%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
													<td width="3.5%" class="billfont" align="center"><?php print_r($print_array[$k][8]);?></td>
													<td width="8%" class="billfont" align="center"><?php print_r($print_array[$k][9]);?></td>
													
							 </tr>
				<?php
					 if($M%10==0)
					 {
					 ?>
					</table>
					</td>
				  </tr>
  
				  <!--<tr>
					<td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
				  </tr>-->
  
				     <!--<tr>
				    <td align="center" colspan="3" class="billfontoptot" valign=""><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>-->
				  
				   <tr height="30px">
					<td></td>
				</tr>
				  
				  <tr height="23px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_fiv);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_twntyegt);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$taxable_amount);?></td>
				 </tr>
				 
				 
				 
				 
				 
				 
				 <tr height="25px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_five);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_twntyeight);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp; &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst);?></td>  
				 </tr>







				<tr height="10px">
					<td class="billfontgst" align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					  &nbsp;&nbsp;&nbsp; 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($sgst);?></td>
				</tr>
				 
				 
				 
				 
				 
				 
				 
				 
				
				 <tr height="28px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_five);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_twntyeight);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp; &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$tot_gst);?></td>  
				 </tr>
				 
				 
				 
				 
				 
				 
				  <tr height="25px">
				      <td width="7%" class="billfontgsttot" align="left">
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($employ_name); ?>
					  <?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");print($pay_amount);?></td>  
				 </tr>
				  
				     <?php
					  $M=0;
					  }
				   }
				   
				    
					
					
					                      // .......................................................................count>10................................................................................................
				   
				   
				   
				   
				   
				    
					  if($rowscountdup>10 && $forloop==0)
					   {//echo ">10";
						 $i=$i+1;
							   if($i<=100)
								{
								 $L=$L+1;
								   
											   
											     
													 ?>
												<tr height="20px">
													<td width="6.5%" class="billfontbatch" align="center"><?php print_r($print_array[$k][0]);?></td>
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][1]);?></td>
													<td width="31%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?><?php echo ",";?><?php print_r($print_array[$k][10]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
													<td width="9.25%" class="billfontbatch"><?php print_r($print_array[$k][5]);?></td>
													<td width="6.75%" class="billfont" align="center"><?php print_r($print_array[$k][4]);?></td>
													<td width="8%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
													<td width="10%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
													<td width="3.5%" class="billfont" align="center"><?php print_r($print_array[$k][8]);?></td>
													<td width="8%" class="billfont" align="center"><?php print_r($print_array[$k][9]);?></td>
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
  
									<!--   <tr>
									   <td  align="center" class="billfontop" valign=""><?php print("Continue..");?>/-</td>
									  </tr>  -->
									  
									   <tr height="75px">
									   <td  align="center" class="billfontop" valign="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print("Continue..");?>/-</td>
									  </tr> 
								</table>
			                      <?php
											   $L=0;
											  DispHead($billdt,$patient,$billno,$doctor);
											 $firstloop=1;
											    
										}
				                    }
							if($i%10==0)
							{   //echo "next k==".$Next_K=$k;
							    $rowscountdup=($rowscount-($i));
							   // $k=0;
							   //echo $i=0;
								
							}
	   
	                   }

 
					   if($rowscountdup<10 &&  $firstloop!=1)
						
					   {//echo "<10";
						   //echo "k=".$k;
							 //echo "no null=".$no_null=$rowscount_dup-10;  //2
							 $null_values=10-$rowscountdup;  //8
							 //echo "rowcount".$rowscount;
							 $new_rowcount=$new_rowcount+1;  //1,2
							  if($new_rowcount<=$rowscountdup)
							  {
					?>
										 
											   
											 <?php  
											   if($k>=0)
											   {
											   ?>
											   <tr height="20px">
													<td width="6.5%" class="billfontbatch" align="center"><?php print_r($print_array[$k][0]);?></td>
													<td width="5%" class="billfont" align="center"><?php print_r($print_array[$k][1]);?></td>
													<td width="31%" class="billfont" align="left"><?php print_r($print_array[$k][2]);?><?php echo ",";?><?php print_r($print_array[$k][10]);?></td>
													<td width="8.5%" class="billfont"><?php print_r($print_array[$k][3]);?></td>
													<td width="9.25%" class="billfontbatch"><?php print_r($print_array[$k][5]);?></td>
													<td width="6.75%" class="billfont" align="center"><?php print_r($print_array[$k][4]);?></td>
													<td width="8%" class="billfont"><?php print_r($print_array[$k][6]);?></td>
													<td width="10%" class="billfont"><?php print_r($print_array[$k][7]);?></td>
													<td width="3.5%" class="billfont" align="center"><?php print_r($print_array[$k][8]);?></td>
													<td width="8%" class="billfont" align="center"><?php print_r($print_array[$k][9]);?></td>
					  		              </tr>
								        <?php
											   }
					         }
								if($new_rowcount==$rowscountdup)
								{
									  for($a=0;$a<$null_values;$a++)
									  {
									  ?>
									  
									  
									  
									  
									  
									    <tr height="20px">
									       <td width="6.5%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="5%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="31%" class="billfont"><div align="left">&nbsp;</div></td>
										   <td width="8.5%" class="billfontbatch"><div align="center">&nbsp;</div></td>
										   <td width="9.25%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="6.75%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="8%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="10%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="3.5%" class="billfont"><div align="center">&nbsp;</div></td>
										   <td width="8%" class="billfont"><div align="center">&nbsp;</div></td>
										  
										</tr>
				                       <?php 
									  }
									  ?>
							</table>
					    </td>
				     </tr>
  
				   <!-- <tr>
					  <td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
				    </tr>-->
  
				  <!--<tr>
				    <td align="center" colspan="3" class="billfontoptot" valign=""><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;You Have Saved Rupees<?php print($save_rupees); ?>/- &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>-->
				  
				 <tr height="30px">
					<td></td>
				</tr>

				  
				 <tr height="23px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_fiv);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$total_amnt_twntyegt);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$taxable_amount);?></td>
				 </tr>
				 
				 
				 
				 
				 
				<tr height="25px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_five);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst_twntyeight);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp; &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$cgst);?></td>  
				 </tr>
				 
				 
				 
				 
				 
				 
				 
				 
				<tr height="10px">
					<td class="billfontgst" align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					  &nbsp;&nbsp;&nbsp; 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($sgst);?></td>
				</tr>
				 
				 
				 <tr height="28px">
				      <td width="7%" class="billfontgst" align="left"><?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.00");?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_five);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_twlv);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_eightn);?> 
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$sgst_twntyeight);?>
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp; &nbsp;&nbsp;<?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$tot_gst);?></td>  
				 </tr>
				 
				 
				 
				  <tr height="25px">
				      <td width="7%" class="billfontgsttot" align="left">					
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  
					 
					  &nbsp;&nbsp;&nbsp;<?php print($employ_name); ?>
					  <?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");print($pay_amount);?></td>  
				 </tr>
				  <?php
				  } 
			}
 
			}?>
	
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