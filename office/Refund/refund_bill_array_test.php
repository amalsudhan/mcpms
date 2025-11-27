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
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td width="10%">&nbsp;</td>
						<td width="33%" class="billfontop">&nbsp;</td>
						<td width="14%">&nbsp;</td>
						<td width="49%">&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($billdt);?></td>
						<td>&nbsp;</td>
						<td class="billfontop"><?php print($patient);?></td>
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
   
    <table width="100%"  border="1" cellspacing="0" cellpadding="0"> 
	<?php
	$i=0;$j=0;
			 $d = array();
			
				 while($row=pg_fetch_object($qury_row))
				{ 
				     //$e[$i][$j]=$d[$i][$j];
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
					        $d[$i][1]=$description;
							$d[$i][1]=$description;
							
						   
						   
						//$refund_bill = array($i => $sold_qty, $description,$comp_id,$Exp_month,$batch_id,$mrp,$rate,$newamount);
						//print_r($refund_bill);
						$i=$i+1;
						 $j=$j+1;
						
	                }
	                
						/*for ($j=0;$j<=$i-1;$j++)
						{
							for ($m=0;$m<=$k;$m++)
							print($refund_bill[$j][$m]); 
						}*/
	}
	 echo "1.".$d[0][0];
	 echo "<br>";
	 echo "2.".$d[1][1];
	

	
	?>
	
	
	
	
	<?php
 
   
/*for ($i= 0; $i< 4; $i++) 
{
  echo "<p><b>Row number $i</b></p>";
  echo "<ul>";
  for ($j = 0; $j<8; $j++)
   {
    echo "<li>".$cars[$i][$j]."</li>";
   }
  echo "</ul>";
}*/





			
	?>