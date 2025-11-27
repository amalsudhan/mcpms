<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_to=getdbdate($date2);
$qnty_grater=$_REQUEST['qnty_grater'];
$txt_value=$_REQUEST['txt_value'];
$counter_sel=$_REQUEST['counter_sel'];
$qry_newprd=$_SESSION['qry_newprd'];
$title_exhast=$_SESSION['title_exhast'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'company_wise_sales'.".xls");

?>
<table border=1>
		<tr><td colspan="8"><h2><center>HDS Paying Counter</h2></td></tr></center>
		<tr><td colspan="8"><h3>Company Wise Sales Report <?php echo $date1." To ".$date2  ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<?php if(!$counter_sel) ?><th>Counter</th>
				<th>Description</th>
				<th> Type</th>
				<th>Company</th>
				<th>SR</th>
				<th>Tax</th>
				<th> Quantity</th>
				<th> Counter Qnty</th>
				<th> Reorder</th>
				<th>Amount</th>
				
				
				
		</tr>
		<?php
		$sl=1;
		$pdf_qry=pg_query($conn,$qry_newprd); 
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		
		while($Rows=pg_fetch_object($pdf_qry))
		{
		
		
		
		
					 		$product_index = $Rows ->product_index;
							$description = $Rows ->description;
							$ptype = $Rows ->ptype;
							$comp_id1 = $Rows ->comp_id;
							if($txt_value)
							{
							$comp_id=$txt_value;
							}
							else
							{
							$comp_id=$comp_id1;
							}
							
							if($product_index)
							{
							//$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index'");
							//$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to'");
							if(!$counter_sel)
							{
							$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index'");
							$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to'");
							$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
							(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
							$reorder=getAfield($conn,"sum(reorder_level) ","parameter.reorder_level","where product_id in(select product_id from parameter.product_m where product_index=$product_index)");
							$counter_name=getAfield($conn,"counter_id","counter.sales_d","where product_index='$product_index'");
							}
							else
							{
							$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index' and counter_index=$counter_sel");
							$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to' and counter_index=$counter_sel");
							$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
							(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index and counter_index=$counter_sel)");
							$reorder=getAfield($conn,"sum(reorder_level) ","parameter.reorder_level","where product_id in(select product_id from parameter.product_m where product_index=$product_index) and counter_index='$counter_sel'");
							}
							$quantity=(int)$quantity;
							$sql_bill="select cgst, sgst, igst, ugst from godown.purchase_invoice_d where
										 product_index='$product_index' order by order_index Desc limit 1";
							$qury_row=pg_query($conn,$sql_bill);
								while($row=pg_fetch_object($qury_row))
								{
								$cgst=$row->cgst;
								$sgst=$row->sgst;
								$igst=$row->igst;
								$ugst=$row->ugst;
								$gst=$cgst+$sgst+$igst+$ugst;
								}				
													
																
							
							
							  $mrp=$mrp1+($mrp1*$gst/100);												
							  $amount=round(($quantity*$mrp),2);
							 
							
							
							}
							
							
							
												
												 ?>
												
										
										
					
					    
						<?php
						if($qnty_grater<=$quantity)
						{
						//$sl++;
						$amount2=$amount2+$amount;
						?>
						
						
						
						
					
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<?php if(!$counter_sel) ?><td align="left"><?php echo $counter_name ?></td>
			<td align="left"><?php echo $description ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $mrp1 ?></td>
			<td align="left"><?php echo $gst ?></td>
			<td align="left"><?php echo $quantity ?></td>
			<td align="left"><?php echo $counter_qty ?></td>
			<td align="left"><?php echo $reorder ?></td>
			<td align="left"><?php echo $amount ?></td>		
			
			</tr>
			<?php
						$sl++;
						}
						
						
						
					?>
					
		<?php
			
		
		}
		?>
			<tr>
			<td align="center" colspan=7><b>Total Amount</b></td>
			<td align="right"><b><?php echo $amount2 ?></b></td>
		<?php } ?>
			
		</tr>
		
	</table>