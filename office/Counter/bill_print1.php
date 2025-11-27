<html>
<head>
<title>BIll Payment</title>
</head>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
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
$billindex=$_REQUEST['billid'];
$mrp_tot_both=0;
//echo "hii".$billno;
$patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
$doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
$billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
$date=date("d-m-Y");
$time=date("h:i:sa"); 
$billdt=$date." ".$time;
?>
<table style='width:100%' height="15%" border="0">
	<tr><td></td><td></td></tr>
	<tr><td></td><td></td></tr>
	<tr><td></td><td></td></tr>
	<tr><td></td><td></td></tr>
	<tr><td></td><td></td></tr>
  <tr>
   	<td height="108">
	<table style='width:100%' border="0">
	 <tr></tr><td width="5%"></td><td width="15%"><font size="1" style="font-family:verdana;"><?php print($billdt);?> </font></td><td width="2%"></td><td width="15%" align="left" ><font size="1"><?php print($patient);?></font></td></tr>
	 <tr><td width="5%"></td><td width="15%"><font size="1" style="font-family:verdana;"><?php print($billno);?> </font></td><td width="2%"></td><td width="15%" align="left"><font size="1"><?php print($doctor);?> </font></td> </tr>
	</table></td>
  </tr>
</table>
 <tr><td height="3%"></td></tr>
 <table style='width:90%' border="0" height="15%">
 <?php
$sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by oid asc";
			$sl=1;
			$qury_row=pg_query($conn,$sql_bill);
			while($row=pg_fetch_object($qury_row))
			{
					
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

  <tr>
   <td><div><font size="1" style="font-family:verdana;"><?php print($quantity);?></font></div></td>
   <td width="30%"><div align="left"><font size="1" style="font-family:verdana;"><?php print($description);?></font></div></td>
   <td width="15%"><div align="left"><font size="1" style="font-family:verdana;"><?php print($comp_id);?></font></div></td>
   <td width="10%"><div align="center"><font size="1" style="font-family:verdana;"><?php print($Exp_month);?></font></div></td>
   <td width="10%"><div align="center"><font size="1" style="font-family:verdana;"><?php print($batch_id);?></font></div></td>
   <td width="10%"><div align="center"><font size="1" style="font-family:verdana;"><?php print($mrp);?></font></div></td>
    <td width="5%"><div align="center"><font size="1" style="font-family:verdana;"><?php print($rate);?></font></div></td>
  <td width="10%"><div align="center"><font size="1" style="font-family:verdana;"><?php print($amount);?></font></div></td>
  
		 
  </tr>
  <?php
  }		
		$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");
		$save_rupees=($mrp_tot_both-$toatl_amt);
  ?>
  <tr>
    <td colspan="7"><div align="left"><strong></strong></div></td><td><font size="1" style="font-family:verdana;"><div align="center"><strong><?php print($toatl_amt);?></strong></div></font></td>
  </tr>
</table>
 <tr>
    <td colspan="8" ><font size="1" style="font-family:verdana;">You Have Saved Rupees <?php print($save_rupees);?>/-</font></td>
</tr>
</body>
</html>





