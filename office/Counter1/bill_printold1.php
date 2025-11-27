<html>
<head>
<title>BIll Payment</title>
</head>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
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

<link type="text/css" rel="stylesheet" href="../css/style.css">
<body >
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
{
	//$style1="font-family:verdana;";
	//$linestyle1="font-size:1px;width:100%;color:#000000;";
	//$ColCount=8;
	//$LastLnSpanCount=$ColCount-2;
	
	print("<table width=\"769px\" height=\"15px\" border=\"0\">
	     <tr height=\"110px\"></tr>
		 <tr><td width=\"5%\"></td>
		 <td width=\"18%\"><font size=\"1px\" style=\"font-family:verdana;\">$billdt</font></td>
		 <td width=\"10%\">
		 </td><td width=\"8%\" align=\"center\" ><font size=\"0.7px\">$patient</font></td></tr>
		 <tr><td width=\"5%\"></td>
		 <td width=\"18%\"><font size=\"1px\" style=\"font-family:verdana;\">$billno</font></td>
		 <td width=\"10%\">
         </td><td width=\"8%\" align=\"center\"><font size=\"1px\">$doctor</font></td>
		 </tr>
</table>

<table   border=\"0\" width=\"774.803149606px\" height=\"15px\">
<tr><td>&nbsp;</td>
</tr>
</table>");
	
	
	
	
	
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
					
			}
			$save_rupees=round(($mrp_tot_both-$toatl_amt),2); 

?>
<table border="1" class="billtable">

<table border="1"  height="15px">
  <tr height="110px"></tr>
		 <tr><td width="5%"></td>
		 <td width="18%"><font size="1" style="font-family:verdana;"><?php print($billdt);?> </font></td>
		 <td width="10%">
		 </td><td width="8%" align="center" ><font size="0.7"><?php print($patient);?></font></td></tr>
		 <tr><td width="5%"></td>
		 <td width="18%"><font size="1" style="font-family:verdana;"><?php print($billno);?> </font></td>
		 <td width="10%">
		 </td><td width="8%" align="center"><font size="1"><?php print($doctor);?> </font></td> 
   </tr>
</table>

<table   border="0" width="774.803149606px" height="15px">
<tr><td>&nbsp;</td>
</tr>
</table>

<!--<table width="774.803149606px" border="1">-->
 	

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

   
	   <!--<td width="15%">&nbsp;</td>-->
	   
	   <?php
	   if($rowscount==10)
	   { //echo "=10";
	   	    $M=$M+1;
	   ?>
	   <table width="774.803149606px" border="0">
	   <tr>
	   <td width="4%" class="billtd"><div align="left"><?php print($quantity);?></div></td>
	   <td width="25%" class="billtd"><div align="left"><?php print($description);?></div></td>
	   <td width="8%" class="billtd"><div align="center"><?php print($comp_id);?></div></td>
	   <td width="8%" class="billtd"><div align="center"><?php print($Exp_month);?></div></td>
	   <td width="10%" class="billtd"><div align="center"><?php print($batch_id);?></div></td>
	   <td width="8%" class="billtd"><div align="center"><?php print($mrp);?></div></td>
	   <td width="6%" class="billtd"><div align="center"><?php print($rate);?></div></td>
	   <td width="9%" class="billtd"><div align="center"><?php print($amount);?></div></td>
	   </tr>
	   </table>
	          <?php
				     if($M%10==0)
					 {
					    ?>
			   <table  width="774.803149606px" border="0" height="15">
				 <tr>
				 </tr>
				</table>
				
				<table width="774.803149606px" border="0">
				 <tr>
				  <td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
				  <td width="92%"><div align="right"><strong></strong></div></td><td width="8%"><font size="1" style="font-family:verdana;">
					<div align="center"><strong><?php print($toatl_amt);?></strong></div></font></td>
				  </tr>
				</table>
				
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
				   <table width="774.803149606px" border="0">
				   <tr>
				   <td width="4%" class="billtd"><div align="left"><?php print($quantity);?></div></td>
				   <td width="25%" class="billtd"><div align="left"><?php print($description);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($comp_id);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($Exp_month);?></div></td>
				   <td width="10%" class="billtd"><div align="center"><?php print($batch_id);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($mrp);?></div></td>
				   <td width="6%" class="billtd"><div align="center"><?php print($rate);?></div></td>
				   <td width="9%" class="billtd"><div align="center"><?php print($amount);?></div></td>
				   </tr>
				  </table>
				 <?php
				     if($L%10==0)
					 {
					    ?>
					 	<table  width="774.803149606px" border="0" height="15">
						 <tr>
						 </tr>
						</table>
						
						<table width="774.803149606px" border="0">
						 <tr>
						  <td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
						  <td width="92%"><div align="right"><strong></strong></div></td><td width="8%"><font size="1" style="font-family:verdana;">
							<div align="center"><strong><?php print($toatl_amt);?></strong></div></font></td>
						  </tr>
						</table>
					   <?php
					   $L=0;
					   DispHead($billdt,$patient,$billno,$doctor);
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
				   <table width="774.803149606px" border="0">
				   <tr>
				   <td width="4%" class="billtd"><div align="left"><?php print($quantity);?></div></td>
				   <td width="25%" class="billtd"><div align="left"><?php print($description);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($comp_id);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($Exp_month);?></div></td>
				   <td width="10%" class="billtd"><div align="center"><?php print($batch_id);?></div></td>
				   <td width="8%" class="billtd"><div align="center"><?php print($mrp);?></div></td>
				   <td width="6%" class="billtd"><div align="center"><?php print($rate);?></div></td>
				   <td width="9%" class="billtd"><div align="center"><?php print($amount);?></div></td>
				   </tr>
				   </table>
				  <?php
	        }
		    if($new_rowcount==$rowscount)
		    {
		      for($k=0;$k<$null_values;$k++)
			  {
			    //echo "null=".$k;
			  ?>
			      <table width="774.803149606px" border="0">
			       <tr>
			       <td width="4%" class="billtd"><div align="left">&nbsp;</div></td>
				   <td width="25%" class="billtd"><div align="left">&nbsp;</div></td>
				   <td width="8%" class="billtd"><div align="center">&nbsp;</div></td>
				   <td width="8%" class="billtd"><div align="center">&nbsp;</div></td>
				   <td width="10%" class="billtd"><div align="center">&nbsp;</div></td>
				   <td width="8%" class="billtd"><div align="center">&nbsp;</div></td>
				   <td width="6%" class="billtd"><div align="center">&nbsp;</div></td>
				   <td width="9%" class="billtd"><div align="center">&nbsp;</div></td>
				   </tr>
				   </table>
				  
				  <?php 
			    }
				?>
						<table  width="774.803149606px" border="0" height="15">
								 <tr>
								 </tr>
								</table>
								
								<table width="774.803149606px" border="0">
								 <tr>
								  <td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
								  <!--<td width="92%"><div align="right"><strong></strong></div></td>--><td width="8%"><font size="1" style="font-family:verdana;">
									<div align="left"><strong><?php print($toatl_amt);?></strong></div></font></td>
								  </tr>
								</table>
			<?php
		   }
	    }
		?>
	   
		
		
  <?php
 }		
		$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");
		$save_rupees=($mrp_tot_both-$toatl_amt);
  ?>
<!--<tr height="160px"></tr>-->


<!--<table  width="774.803149606px" border="0" height="15">
 <tr>
 </tr>
</table>

<table width="774.803149606px" border="0">
 <tr>
  <td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
  <td width="92%"><div align="right"><strong></strong></div></td><td width="8%"><font size="1" style="font-family:verdana;">
    <div align="center"><strong><?php print($toatl_amt);?></strong></div></font></td>
  </tr>
</table>-->
<!--<tr>
    <td colspan="8" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
</tr>-->

</table>
</body>
</html>





