<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock details'.".xls");  

 $frm_date = $_SESSION['frm_date'] ;
 $to_date = $_SESSION['to_date'];
 $comp_index = $_SESSION['comp_index'] ;
 $product_index = $_SESSION['prod_index'];
 $radvalue = $_SESSION['show_type'];
 $sup_index = $_SESSION['sup_index'];
 $qry=$_SESSION['qry_gow'];
 $main_title=$_SESSION['title'];


 if($frm_date <= $to_date )
 $ob_date = $frm_date;
 else
 $ob_date = $to_date;
 $dbfrmdate = getdbdate($frm_date);
 $dbtodate = getdbdate($to_date); 
 ?>
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
 <?php
	if($radvalue==1)
	{
	?>
<tr><td colspan="8"><center><h3>HDS Paying Counter</h3></center></td></tr>
<tr><td colspan="8"><center><h4>Medical College Hospital, Trivandrum</h4></center></td></tr>
<tr><td colspan="8"><h4><?php echo $main_title; ?></h4></td></tr>
<?php
}
else
{
?>
<tr><td colspan="7"><center><h3>HDS Paying Counter</h3></center></td></tr>
<tr><td colspan="7"><center><h4>Medical College Hospital, Trivandrum</h4></center></td></tr>
<tr><td colspan="7"><h4><?php echo $main_title; ?></h4></td></tr>
<?php 
}
?>
  <tr  class ="search_result_tbl" >
  	<th align="left">SL.No.</th>
    <th align="left">Item Name</th>
	 <th align="left">Type</th>
    <th align="left">OB</th>
    <th align="left">Purchase</th>
    <th align="left">Sales</th>
    <th align="left">Bad Stock </th>
    <th align="right">CB</th>
    <?php
	if($radvalue==1)
	{
	?>
	  <!--<th align="right">Cost</th>-->
    <?php
    }
   ?>
  </tr>
  <?php 
if($qry)
{
		$rslt = pg_query($qry);
		if(pg_num_rows($rslt))
		{
		$grand_cost=0;
			$grand_cb=0;
		  while($rslt_row = pg_fetch_object($rslt))
		  {
				
			$product_index=$rslt_row -> product_index;
			//$purchase=$rslt_row ->purchase;
			$dbobdate=getdbdate($ob_date);
			$ob =0;
			
			 $product=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'" 
			 ,"order by description asc"); 
			 $type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'" 
			 ,"order by description asc");
			 
			/******************************************************************************************************/
			/*$sql_purchase=pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as purchase
		     from godown.purchase_invoice_d where product_index=$product_index and invoice_index IN 
	 		( select invoice_index from godown.purchase_invoice_m 
			 where app_status =3 and rec_date>='$dbfrmdate '   and rec_date <='$dbtodate' )");
						
			$res_p=pg_fetch_object($sql_purchase);
		    $purchase=$res_p->purchase;*/
			/****************************************************************************************************/
			$sql=pg_query($conn,"select CR/cast(pack as integer) as cr FROM godown.purchase_invoice_d   where product_index =$product_index");
			$res=pg_fetch_object($sql);
		    $cr=$res->cr;
		   /******************************************************************************************************/
			
			$purchase=0;
			$sql_purchase=pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as purchase
			from godown.purchase_invoice_d where product_index=$product_index and invoice_index IN 
			( select invoice_index from godown.purchase_invoice_m 
			where app_status =3 and rec_date>='$dbfrmdate '   and rec_date <='$dbtodate' )");
			
			$res_p=pg_fetch_object($sql_purchase);
			$purchase1=$res_p->purchase;
			
			$purchase=$purchase+$purchase1;
			$purchase=round($purchase,2);
			$purchase_cost=round(($purchase * $cr),2);
			
			
		
		 /******************************************************************************************************/
			$sq =0;
			$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in
			(select bill_index from counter.sales_m where bill_date>='$dbfrmdate'  and  bill_date<='$dbtodate' )
			and product_index = $product_index ");
			
			$selled_qty = pg_fetch_object($saled_qry);
			$sq1 = $selled_qty ->sq;
			$sq=$sq+$sq1;
			
			$sq=round($sq,2);
			$sq_cost=round(($sq * $cr),2);
		/******************************************************************************************************/

			$dq=0;
			$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
			cdamage_index from counter.counter_damaged_stock_m where cdamage_date>='$dbfrmdate'  and  cdamage_date<='$dbtodate' )
			and product_index = $product_index");
			$dam_qty = pg_fetch_object($dam_qry);
			$dq1=$dam_qty ->dq;
			$dq=$dq+$dq1;
			$dq=round($dq,2);
			$dq_cost= round(($dq * $cr),2);
		/******************************************************************************************************/
		
		/**************finding different CR for Different Batch wise******************************************/
			$current_balance_batch_tot=0;
		    $cost1_batch_tot=0;
		    //$sql_cr="select distinct(batch_id) as batch_id,(CR/cast(pack as integer)) as cr_batch from godown.purchase_invoice_d where product_index=$product_index";
			/*$sql_cr="select distinct(batch_id) as batch_id from godown.purchase_invoice_d where product_index=$product_index";
			$rslt_cr=pg_query($sql_cr);
			while($rslt_row_cr=pg_fetch_object($rslt_cr))
			{
				$batch_id=$rslt_row_cr -> batch_id;
				
				//echo "==cr_batch=".$cr_batch=getAfield($conn,"(CR/cast(pack as integer)) as cr_batch","godown.purchase_invoice_d"," where product_index=$product_index and batch_id='$batch_id'");
				$sql_max_cr="select MAX(CR/cast(pack as integer))  as cr_batch from godown.purchase_invoice_d  where product_index=$product_index and batch_id='$batch_id'";
				$rslt_max_cr=pg_query($sql_max_cr);
				$rslt_row_max_cr=pg_fetch_object($rslt_max_cr);
				$cr_batch=$rslt_row_max_cr -> cr_batch;

				$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
				(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index and batch_id='$batch_id')");
				$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index and batch_id='$batch_id'");
				$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and batch_id='$batch_id' and issue_index in 
				(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
				$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
				$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				if($current_balance_batch>0)
				{
					$cost1_batch=$current_balance_batch*$cr_batch;
					$cost1_batch_tot=$cost1_batch_tot+$cost1_batch;  
				}
				
				
			}*/
			$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
			(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index )");
			$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index ");
			$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in 
			(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
			$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
			$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				
			//$current_balance_batch_tot;
			//$cost_batch=round($cost1_batch_tot,2);
			$cost_batch=0;
		   /**************finding different CR for Different Batch wise******************************************/
		   
		/******************************************************************************************************/
			$ob=0;
			$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
			(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
			$godown_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index");
			$not_recpt_qty=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in (select issue_index from godown.counter_issue_m where issue_date between '$dbfrmdate' and '$dbtodate' and app_status='3' and status='P')");
			$current_balance=$counter_qty + $godown_qty + $not_recpt_qty;
			$ob=$current_balance-$purchase+$sq+$dq;
			
			$ob=$ob+$ob1;
			$ob=round($ob,2);
			$ob_cost=round(($ob * $cr),2);
			/***********************************************************************************************************/
          
			if($ob>0 ||  $current_balance>0 ||  $purchase>0 || $sq>0 || dq>0 )
			{
			$sl++;
			$cb1=($ob+$purchase)-($sq+$dq);
			$cost1=$cb1*$cr;
			//$purchase=round($purchase,2);
			//$cb=number_format($cb1,2);
			$grand_cb1=$grand_cb + $cb1;
			$grand_cb=round($grand_cb1,2);
			$cost=round($cost1,2);
			$grand_cost1=$grand_cost+$cost_batch;
			$grand_cost=round($grand_cost1,2);
				
		  ?>
		  <tr>
		  
            <?php
	        if($radvalue==1)
	        {
	       ?>
		   <td align="left"><?php echo $sl;?></td>
			<td align="left"><?php echo $product;?></td>
			<td align="left"><?php echo $type;?></td
			><td align="left"><?php echo $ob; ?></td>
			<td align="left"><?php echo $purchase;?></td>
			<td align="left"><?php echo $sq;?></td>
			<td align="left"><?php echo $dq;?></td>
			<td align="right"><?php echo $current_balance_batch_tot;?></td>
	        <!--<td align="right"><?php echo $cost_batch;?></td>-->
          <?php
           }
		     if($radvalue==2)
	        {
	       ?>
		   <td align="left"><?php echo $sl;?></td>
			<td align="left"><?php echo $product;?></td>
			<td align="left"><?php echo $type;?></td
			><td align="left"><?php echo $ob_cost; ?></td>
			<td align="left"><?php echo $purchase_cost;?></td>
			<td align="left"><?php echo $sq_cost;?></td>
			<td align="left"><?php echo $dq_cost;?></td>
			<td align="right"><?php echo $cb_cost;?></td>
	       <td align="right"><?php echo $cost;?></td>
          <?php
           }
           ?>
					
		  </tr><?php 
		  }
		  }
		     if($radvalue==1)
	        {
	       ?>
		   <!--<tr>
	       <td  colspan="7"align="right">Total Cost</td><td align="right"><?php echo $grand_cost;?></td>
		   </tr>-->
		   <?php
		  }
		 else
	        {
	       ?>
		   <tr>
	       <td  colspan="6"align="right">Total CB</td><td align="right"><?php echo $grand_cost;?></td>
		   </tr>
		   <?php
		  }
		  }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
?>
</table>
