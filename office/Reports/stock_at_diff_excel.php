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
$db_from=getdbdate($date2);
$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['qry_stock_diff'];
$title_stock=$_SESSION['title_stock_diff'];
$counter_index=$_REQUEST['counter_index'];
$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock_at_diff'.".xls");
$item=$_REQUEST['item']; 
$type=$_REQUEST['type'];
$chem=$_REQUEST['chem'];
$mfgr=$_REQUEST['mfgr'];
$batch=$_REQUEST['batch'];
$expi=$_REQUEST['expi'];
$cr=$_REQUEST['cr'];
$qty=$_REQUEST['qty'];
$reorder=$_REQUEST['reorder'];
$sr=$_REQUEST['sr'];
$mrptype=$_REQUEST['mrp'];
$cost=$_REQUEST['cost'];
$countrow=0;
?>
<table border=1>
		<tr><td colspan="13"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="13"><h3>Stock Report Of <?php echo $cuntr_id;?></h2></td></tr>
		<tr >
				<th>Sl.No</th>
				<?php 
				if($item==1) {?>
				<th>Item Name</th>
				<?php $countrow++;} ?>
				<?php if($type==2) { ?>
				<th>Type</th>
				<?php $countrow++;} ?>
				<?php if($chem==4) { ?>
				<th>Chemical Name</th>
				<?php $countrow++;} ?>
				<?php if($mfgr==3) { ?>
				<th>Mfgr</th>
				<?php $countrow++;} ?>
				<?php if($batch==5) { ?>
				<th>Batch</th>
				<?php $countrow++;} ?>
				<?php if($expi==6) { ?>
				<th>Expiry</th>
				<?php $countrow++;} ?>
				<?php if($qty==7) { ?>
				<th>Quantity</th>
				<?php $countrow++;} ?>
				<?php if($reorder==8) { ?>
				<th>Reorder</th>
				<?php $countrow++;} ?>
				<?php if($cr==9) { ?>
				<th>C.Rate</th>
				<?php $countrow++;} ?>
				<?php if($sr==10) { ?>
				<th>SR</th>
				<?php $countrow++;} ?>
				<?php if($mrptype==11) { ?>
				<th>MRP</th>
				<?php $countrow++;} ?>
				<?php if($cost==12) { ?>
				<th>Cost</th>
				<?php $countrow++;} ?>
				
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows_l=pg_fetch_object($pdf_qry))
		{
		
		$product_index=$Rows_l->product_index;
		if($counter_index==1)
		$qry_pdt="select  * from godown.stock_godown_m where stock_godown_m_index is not null and quantity > 0 and product_index=$product_index";
		else
		$qry_pdt="select * from godown.stock_godown_m where stock_godown_m_index is not null and stock_godown_m_index in
					(select stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_index' and counter_quantity - sales_quantity >0) 
				and product_index =$product_index";
		$rslt=pg_query($qry_pdt);
		if(pg_num_rows($rslt))
		{
				
		while($Rows=pg_fetch_object($rslt))
		{
		$stock_godown_m_index=$Rows->stock_godown_m_index;
		$batch_id=trim($Rows->batch_id);
		$expiry=$Rows->expiry_date;
		$dis_exp=getdisplayexpiry($expiry);
		if($counter_index==1)
		$qty_new=$Rows->quantity;
		else
		$qty_new=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index=$stock_godown_m_index and counter_index=$counter_index");
		$cr_new=$Rows->cr;
		$sel_price1=$Rows->sel_price;
		$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
		$sel_price=$sel_price1+($sel_price1 * $gst_rate/100);
		$sel_price=round($sel_price,2);
		$mrp_new=round(($Rows->mrp/$Rows->packet),2);
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id,reorder_godown,reorder_counter from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
		 $chemical = $row ->chemical_name;
		 $comp_id = $row ->comp_id;
		if($counter_index==1)
		 {
		 $reordernew=$row ->reorder_godown;
		 }
		 else
		 {
		  $reordernew=$row ->reorder_counter;
		  }
		  $costnew=$qty_new*$cr_new;
		  $totl_amnt=$totl_amnt+$costnew;
				
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<?php 
				if($item==1) { ?>
			<td align="left"><?php echo $desc ?></td>
			<?php } ?>
			<?php 
				if($type==2) { ?>
			<td align="left"><?php echo $ptype ?></td>
			<?php } ?>
			<?php 
				if($chem==4) { ?>
			<td align="left"><?php echo $chemical ?></td>
			<?php } ?>
			<?php 
				if($mfgr==3) { ?>
			<td align="left"><?php echo $comp_id ?></td>
			<?php } ?>
			<?php 
				if($batch==5) { ?>
			<td align="left"><?php echo $batch_id ?></td>
			<?php } ?>
			<?php 
				if($expi==6) { ?>
			<td align="left"><?php echo $dis_exp ?></td>
			<?php } ?>
			<?php 
				if($qty==7) { ?>
			<td align="left"><?php echo $qty_new ?></td>
			<?php } ?>
			<?php 
				if($reorder==8) { ?>
			<td align="left"><?php echo $reordernew ?></td>
			<?php } ?>
			<?php 
				if($cr==9) { ?>
			<td align="left"><?php echo $cr_new ?></td>
			<?php } ?>
			<?php 
				if($sr==10) { ?>
			<td align="left"><?php echo $sel_price ?></td>
			<?php } ?>
			<?php 
				if($mrptype==11) { ?>
			<td align="left"><?php echo $mrp_new ?></td>
			<?php } ?>
			<?php 
				if($cost==12) { ?>
			<td align="right"><?php echo $costnew ?></td>
			<?php } ?>
		</tr>
		<?php
			$sl++;
			
		}
		}
		}
		?>
		<?php if($cost==12) 
		{
		?>
		<tr>
			<td align="center" colspan=<?php echo $countrow; ?>><b>Total Amount</b></td>
			<td align="right"><b><?php echo $totl_amnt ?></b></td>
		<?php } ?>
			
		</tr>
		<?php
		
		}
		?>
	</table>