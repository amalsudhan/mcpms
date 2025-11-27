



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
//require("../PDF/fpdf.php");	
$conn=dbconnect();
/***************************************/
$CurUsId=getCurUserId();
/*$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
		 $employe1=split(" ",$employ_name);
		 $employ_name=$employe1[0];
		 
	}*/
/***************************************/

function DispHead($billdt,$patient,$billno,$doctor,$department)
{//echo "qqqqqqqqqqqqqqqqqqq";
	
	print("<table width=\"869.29px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\" align=\"left\">
 <tr height=\"56px\">
    <td>
	<table width=\"100%\"   height=\"49px\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
	     <tr height=\"160px\">
		 <td >&nbsp;</td>
		 </tr>
		
		 <tr height=\"43px\">
		 <td >&nbsp;</td>
		 <td>&nbsp;</td>
         <td>&nbsp;</td>
         <td>&nbsp;</td> 
		 </tr>
		 
         <tr height=\"21px\">
        <td width=\"10%\">&nbsp;</td>
        <td width=\"33%\"></td>
        <td width=\"35%\">&nbsp;</td>
        <td width=\"49%\" class=\"billfontop\">$patient</td>
       </tr>
	  
      <tr height=\"21px\">
        <td>&nbsp;</td>
        <td class=\"billfontop\">$billdt</td>
        <td>&nbsp;</td>
        <td class=\"billfontop\">$doctor</td>
      </tr>
	  
      <tr height=\"29px\">
        <td>&nbsp;</td>
        <td class=\"billnumberfont\">$billno</td>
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
             <table width=\"100%\"  border=\"0\" cellspacing=\"0\" cellpadding=\"0\"> 
");

}

?>
<?php
//$billindex=$_REQUEST['billid'];

$bill_no1=$_REQUEST['bill_no'];
$billname=explode("/",$bill_no1);
$counter_name=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$billname[0]");
$bill_no=$counter_name.'/'.$billname[1];
$billindex=getAfield($conn,"bill_index","counter.sales_m","where billno='$bill_no'");

$user_id=getAfield($conn,"userid","counter.sales_m","where bill_index=$billindex");
$employ_name=getAfield($conn,"employeename","security.userdetails","where userid=$user_id");
$employe1=split(" ",$employ_name);
$employ_name=$employe1[0];

$mrp_tot_both=0;
//echo "hii".$billno;
$patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
$doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
$department=getAfield($conn,"department","counter.sales_m ","where bill_index=$billindex" );
$billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");  

$crate_time1=getAfield($conn,"created","counter.sales_m","where bill_index='$billindex'");

$date=$crate_time1;
        $year=substr($date,0,4);
		$month=substr($date,5,2);
		$day=substr($date,8,2);
		$time=substr($date,11,8);
$date1=$day."-".$month."-".$year." ".$time;
		
//$date2 = '19:24:15 06/13/2013'; 
$time1=date('d-m-Y h:i:s a ', strtotime($date1));
//echo "<br>"."Actual time======".$time2;

$date=date("d-m-Y");
$time=date("h:i:sa"); 

//$billdt=$date." ".$time;
$billdt=$time1;

$bill_date=getAfield($conn,"bill_date","counter.sales_m","where bill_index='$billindex'");    
$cessdate='2019-07-31';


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
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$rate'" );	
					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index" );	
					$mrp2=$mrp1/$packet;
					$mrp=round($mrp2,2);
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each; 
					
			}//height="381px" 
			$save_rupees=round(($mrp_tot_both-$toatl_amt),2); 
?>
<body><table width="869.29px"  border="0" cellspacing="0" cellpadding="0" align="left">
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
					  </tr>
					  <tr height="21px">
						<td width="10%">&nbsp;</td>
						<td width="33%" class="billfontop">&nbsp;</td>
						<td width="35%">&nbsp;</td>
						<td width="49%" class="billfontop"><?php print($patient);?></td>
					  </tr >
					  <tr height="27px">
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billdt);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($doctor);?></td>
					  </tr>
					  <tr height="33px">
						<td>&nbsp;</td>
						<td class="billnumberfont"><?php print($billno);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($department);?></td>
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
				$sql_bill="select product_index,batch_id,amount,mrp,quantity,created,cgst, sgst, igst, ugst from counter.sales_d where bill_index=$billindex order by oid asc";
				$sl=1;
				$i=0;
				$L=0;
				$M=0;
				$new_rowcount=0;
				$cess_amnt_tot=0;
				
				$qury_row=pg_query($conn,$sql_bill);
				$rowscount = pg_num_rows($qury_row);   // total rows
				$rowscount_dup = $rowscount;   // total rows duplicate value
				$rowscountdup=$rowscount;
				while($row=pg_fetch_object($qury_row))
				{
					//echo $rowscount;
					$firstloop=0;
					$product_index=$row->product_index;
					$hsn_code=getAfield($conn,"hsn_code","parameter.product_m","where product_index=$product_index");
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($row->batch_id);
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity;
					$quantity=(int)$quantity;
					$create_dt=$row->created;
					
					$sel_rate=($amount/$quantity);
					$sr=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$rate'" );
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'  and sel_price='$rate'" );	
					
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index" );
					
					$new_sr=$sr*$packet;

					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp2=$mrp1/$packet;
					$mrp=round($mrp2,2);
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each;

					//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' and  sr='$new_sr' and mrp='$mrp1'" );	
					//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
					$cgst=$row->cgst;
					$sgst=$row->sgst;
					$igst=$row->igst;
					$ugst=$row->ugst;
					$gst_rate=$cgst+$sgst+$igst+$ugst;
					
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					$amount_without_tax=$quantity * $sr;
					
					if($gst_rate==12 || $gst_rate==18 || $gst_rate==28 )
					{
					 $cess_amnt=(($amount_without_tax*1)/100);
					 $cess_amnt=round(($cess_amnt),2);
					 $cess_amnt_tot=$cess_amnt_tot+$cess_amnt;
					}
					
					$taxable_amount=$taxable_amount+$amount_without_tax;
					$tot_gst_each=$amount_without_tax * $gst_rate/100;
					$tot_gst=round(($tot_gst+$tot_gst_each),2);
					$cgst=round(($tot_gst/2),2);
					$sgst=round(($tot_gst/2),2);
					$pay_amount1=$taxable_amount+$tot_gst;
					$pay_amount=round($pay_amount1,2);
					if($gst_rate==5)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_fiv=$total_amnt_all_fiv + $total_amnt;
					$gst_five=$total_amnt_fiv * $gst_rate/100;
					$cgst_five=round(($gst_five /2),2);
					$sgst_five=round(($gst_five /2),2);
					}
					if($gst_rate==12)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_twlv=$total_amnt_twlv + $total_amnt;
					$gst_twlv=$total_amnt_twlv * $gst_rate/100;
					$cgst_twlv=round(($gst_twlv /2),2);
					$sgst_twlv=round(($gst_twlv /2),2);
					}
					if($gst_rate==18)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_eightn=$total_amnt_eightn + $total_amnt;
					$gst_eightn=$total_amnt_eightn * $gst_rate/100;
					$cgst_eightn=round(($gst_eightn /2),2);
					$sgst_eightn=round(($gst_eightn /2),2);
					}
					if($gst_rate==28)
					{
					$total_amnt=$quantity * $sr;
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








				
				?>
				
			     
			 <?php
					  if($rowscountdup>10)
					   {//echo ">10";
						 $i=$i+1;
							   if($i<=100)
								{
								 $L=$L+1;
								 ?>
			                         <tr height="20px">
									<td width="6.5%" class="billfontbatch" align="left"><?php print($hsn_code);?></td>
									<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="31%" class="billfont" align="left"><?php print($description.",".$ptype);?></td>
									<td width="8.5%" class="billfontbatch" align="left"><?php print($comp_id);?></td>
									<td width="9.25%" class="billfontbatch" align="left"><?php print($batch_id);?></td>
									<td width="6.75%" class="billfont" align="left"><?php print($Exp_month);?></td>
									<td width="8%" class="billfont" align="left"><?php print($mrp);?></td>
									<td width="10%" class="billfont" align="left"><?php print($sr);?></td>
									<td width="3.5%" class="billfont" align="left"><?php print($gst_rate);?></td>
									<td width="8%" class="billfont" align="left"><?php print($amount_without_tax);?></td>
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
											  DispHead($billdt,$patient,$billno,$doctor,$department);
											  $firstloop=1;
											  ?>
											 <!-- </td>
											</tr>-->
											<?php
										}
				 // $i=$i-$rowcount;
				                    }
							if($i%10==0)
							{
							 //echo "i=".$i;
							    $rowscountdup=($rowscount-($i));
							}
	   
	                   }
		         ?>
				 
				  <?php
				  if($rowscountdup==10 &&  $firstloop!=1)
				   { //echo "=10";
				    
						 $M=$M+1;
				   ?>
						   <tr height="20px">
									<td width="6.5%" class="billfontbatch" align="left"><?php print($hsn_code);?></td>
									<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="31%" class="billfont" align="left"><?php print($description.",".$ptype);?></td>
									<td width="8.5%" class="billfontbatch" align="left"><?php print($comp_id);?></td>
									<td width="9.25%" class="billfontbatch" align="left"><?php print($batch_id);?></td>
									<td width="6.75%" class="billfont" align="left"><?php print($Exp_month);?></td>
									<td width="8%" class="billfont" align="left"><?php print($mrp);?></td>
									<td width="10%" class="billfont" align="left"><?php print($sr);?></td>
									<td width="3.5%" class="billfont" align="left"><?php print($gst_rate);?></td>
									<td width="8%" class="billfont" align="left"><?php print($amount_without_tax);?></td>
									
					  		      </tr>
				<?php
					 if($M%10==0)
					 {
					 ?>
					</table>
					</td>
				  </tr>
				  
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
				      <td width="7%" class="billnumberfont" align="left">
					You Have Saved Rupees <?php print($save_rupees); ?>/- 	
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<?php 
							if($bill_date>$cessdate)
							{
								//echo "cess affected";
								$pay_amount=$pay_amount+$cess_amnt_tot;
							}
							else
							{
								//echo "cess not affected";
								$cess_amnt_tot=0.00;
							}
						?>
						<?php print("Cess: ".$cess_amnt_tot); ?>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($employ_name); ?>
						
					  <?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");print($pay_amount);?></td>  
				 </tr>
				 
  </table>
				   <!--<tr>
					<td  align="center" colspan="3"  class="billfontop">&nbsp;</td>
				  </tr>
  
				     <!--<tr>
				    <td align="center" colspan="3" class="billfontoptot" valign=""><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;You Have Saved Rupees <?php print($save_rupees); ?>/- &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($toatl_amt); ?></td>
					
				  </tr>-->
				  
				  
				  
				  
				  
				  
				  
				  
				     <?php
					  $M=0;
					  }
				   }
				   ?>
				
				 <?php
					  if($rowscountdup<10 &&  $firstloop!=1)
					   {//echo "<10";
						//echo "hiiii";
							 //echo "no null=".$no_null=$rowscount_dup-10;  //2
							 $null_values=10-$rowscountdup;  //8
							 //echo "rowcount".$rowscount;
							 $new_rowcount=$new_rowcount+1;  //1,2
							  if($new_rowcount<=$rowscountdup)
							  {
								   ?>     
				                  <tr height="20px">
								  
									<td width="6.5%" class="billfontbatch" align="left"><?php print($hsn_code);?></td>
									<td width="5%" class="billfont" align="center"><?php print($quantity);?></td>
									<td width="31%" class="billfont" align="left"><?php print($description.",".$ptype);?></td>
									<td width="8.5%" class="billfontbatch" align="left"><?php print($comp_id);?></td>
									<td width="9.25%" class="billfontbatch" align="left"><?php print($batch_id);?></td>
									<td width="6.75%" class="billfont" align="left"><?php print($Exp_month);?></td>
									<td width="8%" class="billfont" align="left"><?php print($mrp);?></td>
									<td width="10%" class="billfont" align="left"><?php print($sr);?></td>
									<td width="3.5%" class="billfont" align="left"><?php print($gst_rate);?></td>
									<td width="8%" class="billfont" align="left"><?php print($amount_without_tax);?></td>
									<!--<td width="8%" class="billfont" align="left"><?php print($amount_without_tax);?></td>-->
									
					  		      </tr>
								 <?php
								}
								if($new_rowcount==$rowscountdup)
								{
									  for($k=0;$k<$null_values;$k++)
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
				    </tr>
  
				  <tr>
				    <td align="center" colspan="3" class="billfontoptot" valign=""><?php print($employ_name); ?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;You Have Saved Rupees <?php print($save_rupees); ?>/- &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
				      <td width="7%" class="billnumberfont" align="left">
					You Have Saved Rupees <?php print($save_rupees); ?>/- 	
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<?php 
							if($bill_date>$cessdate)
							{
								//echo "cess affected";
								$pay_amount=$pay_amount+$cess_amnt_tot;
							}
							else
							{
								//echo "cess not affected";
								$cess_amnt_tot=0.00;
							}
						?>
						<?php print("Cess: ".$cess_amnt_tot); ?>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php print($employ_name); ?>
					  <?php print("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");print($pay_amount);?></td>  
				 </tr>
				 
				 
				  				
				  
				  
				  
				  <?php
				  } 
			}
			?>
			
		
			
			
			<?php			            
			}
				   ?>
					
			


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