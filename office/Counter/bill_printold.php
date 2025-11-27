<html>
<head></head>
<body>
 <?php
 
    if(!isset($_SESSION)) session_start();
    include("../Functions/commonfns.php");
    $conn=dbconnect();
    $billindex=$_REQUEST['billid'];
    $mrp_tot_both=0;
	
    $patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
    $doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
    $billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
	$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");
    $date=date("d-m-Y");
    $time=date("h:i:sa"); 
    $billdt=$date." ".$time;
 ?>
<!------------------------------------Display  Billdate,patient name,billno,doctor--------------------------------------------------> 

<table border="0">
      <tr height="70"></tr>
	     <tr>
            <td width="5%"></td><td width="18%"><font size="1" style="font-family:verdana;"><?php print($billdt);?> </font></td>
             <td width="10%"></td><td width="8%" align="center" ><font size="0.7"><?php print($patient);?></font></td>
        </tr>
	   <tr>
          <td width="5%"></td><td width="18%"><font size="1" style="font-family:verdana;"><?php print($billno);?> </font></td>
           <td width="10%"></td><td width="8%" align="center"><font size="1"><?php print($doctor);?> </font></td> 
      </tr>
</table>
<!---------------------------------------------------------------------------------------------------------------------------------> 
<table  border="0">
<?php
     $sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex 
	            order by oid asc";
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
		
		$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index
		                                and batch_id = '$batch_id' and sel_price = '$rate' " );	
										
		$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index =$Stock_godown_index " );
		
		$mrp=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
		
		$mrp_tot_each=$quantity*$mrp;
		$mrp_tot_both+=$mrp_tot_each;
		
		$month = date("m",strtotime($expiry_date));
		$year = date("y",strtotime($expiry_date)); 
		$Exp_month =$month."-".$year; 
?>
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
  <?php
  }		
  $save_rupees=round(($mrp_tot_both-$toatl_amt),2); 
  ?>
</table>
<!-------------------------------------------------------------------------------------------------------------------------->
<table  width="774.803149606px" border="0" height="15">
 <tr> </tr>
</table>
<!-------------------------------------------------------------------------------------------------------------------------->
<table width="99%" border="0" height="2%">
  <tr>
	<td  width="92%" align="center"><font size="1" style="font-family:verdana;">You Have Saved Rupees 
	   <?php print($save_rupees);?></font>
    </td>
    <td width="92%"><div align="right"><strong></strong></div></td>
    <td width="8%"><font size="1" style="font-family:verdana;"><div align="center"><strong>
      <?php print($toatl_amt);?></strong></div></font>
   </td>
 </tr>
</table>
<!-------------------------------------------------------------------------------------------------------------------------->
</body>
</html>