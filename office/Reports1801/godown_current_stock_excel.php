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
$show_type = $_SESSION['show_type'];
 $sup_index = $_SESSION['sup_index']; 
$invoice_index_qry ="select invoice_index from godown.purchase_invoice_m where invoice_date";
		$qry = "select  product_index,batch_id,sr ,sum((qty + free +replaced)*cast(pack as integer)) as purchase ,
		case when product_index is not null then (select description from parameter.product_m where product_index = godown.purchase_invoice_d.product_index ) end as 
		product
		 from godown.purchase_invoice_d where  invoice_index in( select invoice_index from godown.purchase_invoice_m where app_status = 3 ";
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date);
				$dbtodate = getdbdate($to_date);
				$qry .= " and invoice_date between '$dbfrmdate' and '$dbtodate' ";
				$main_title = "Stock Register Between ".$frm_date." and ".$to_date;
				
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
				
				//echo $ob_date;
		}
		if($sup_index)
		{
				$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where sup_index = $sup_index )";
				$comp_name =  getAfield($conn,"comp_index","parameter.supplier_d","where sup_index = $sup_index ");
				$sub_title = "Company :".$comp_name;
		}
		if($comp_index )
		{
				$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";
				$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
				$sub_title = "Company :".$comp_name;
		}
		
		if($product_index)
		{
				$qry .= " and product_index = $product_index ";
				$prod_name =  getAfield($conn,"description","parameter.product_m","where product_index = $product_index ");
				$sub_title .= " ,Product Name : ". $prod_name;
		}
		$qry .= " )group By product_index, batch_id , sr";?>
		<div  ><p><h1><?php echo $main_title;  ?> </h1></p></div>
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <tr  class ="search_result_tbl" >
  	  <th scope="col">SL.No.</th>
    <th scope="col">Item Name</th>
	 <th scope="col">Batch ID</th>
    <th scope="col">OB</th>
    <th scope="col">Purchase</th>
    <th scope="col">Sales</th>
    <th scope="col">Bad Stock </th>
    <th scope="col">CB</th>
	
  </tr>
  <?php 
 
							
if($qry)
{
		$rslt = pg_query($qry);
		$sl =0;
		$ob = 0;
		$sq	 = 0;
		$dq = 0;
		if(pg_num_rows($rslt))
		{
		while($rslt_row = pg_fetch_object($rslt))
		{
				
				$product_index = $rslt_row -> product_index;
				$product =  $rslt_row -> product;
				$batch_id = $rslt_row -> batch_id;
				$sr = $rslt_row -> sr;
				$purchase = $rslt_row -> purchase;
				$dbobdate = getdbdate($ob_date);

				$ob_qry =pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as ob from godown.purchase_invoice_d where invoice_index in (select invoice_index from 
				godown.purchase_invoice_m where app_status = 3 and invoice_date < '$dbobdate ' )  and product_index = $product_index and batch_id = '$batch_id' and sr = '$sr' ");
				if($ob_data = pg_fetch_object($ob_qry))
				$ob1= $ob_data -> ob;
				$ob = $ob+$ob1;
				
				$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in (select bill_index from counter.sales_m where bill_date between '$dbfrmdate'  and  '$dbtodate' )  and
				product_index = $product_index and batch_id = '$batch_id' and mrp ='$sr' ");
				if($selled_qty = pg_fetch_object($saled_qry))
						$sq1 = $selled_qty -> sq;
						$sq = $sq + $sq1;
				
				$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
				cdamage_index from counter.counter_damaged_stock_m where cdamage_date between '$dbfrmdate'  and  '$dbtodate' ) and
				product_index = $product_index and batch_id = '$batch_id' and rate ='$sr'");
		 		if($dam_qty = pg_fetch_object($dam_qry))
						$dq1 = $dam_qty -> dq;
						$dq = $dq+ $dq1;
						$cb = ($ob+ $purchase )-($sq + $dq);
				
				
		  ?>
		  <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
			<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $ob; ?></td>
			<td scope="col"><?php echo $purchase;?></td>
			<td scope="col"><?php echo $sq;?></td>
			<td scope="col"><?php echo $dq;?></td>
			<td scope="col"><?php echo $cb;?></td>
					
		  </tr><?php }
		  }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
?>
</table>
