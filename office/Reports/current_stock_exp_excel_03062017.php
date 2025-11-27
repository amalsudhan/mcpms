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
$qry_newprd=$_SESSION['qry_newprd_rprt'];
$title_exhast=$_SESSION['title_exhast'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'new_prdct'.".xls");
$item=$_REQUEST['item']; 
$type=$_REQUEST['type'];
$chem=$_REQUEST['chem'];
$mfgr=$_REQUEST['mfgr'];
$batch=$_REQUEST['batch'];
$expi=$_REQUEST['expi'];
$cr=$_REQUEST['cr'];
$qty=$_REQUEST['qty'];
$price=$_REQUEST['price'];
$group=$_REQUEST['group'];
$costtype=$_REQUEST['cost'];
$countrow=0;
?>
<table border=1>
		<tr><td colspan="4"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="4"><h3><?php echo $title_exhast ?></h2></td></tr>
		<tr >
				
				<th>Sl No.</th>
				<?php 
				if($item==1) {?>
				<th>Item Name</th>
				<?php $countrow++;} ?>
				<?php 
				if($type==2) { ?>
				<th>Type</th>
				<?php $countrow++; } ?>
				<?php 
				if($chem==3) { ?>
				<th>Chemical Name</th>
				<?php $countrow++; } ?>
				<?php 
				if($mfgr==4) { ?>
				<th>Mfgr</th>
				<?php $countrow++; } ?>
				<?php 
				if($batch==5) { ?>
				<th>Batch</th>
				<?php $countrow++; } ?>
				<?php 
				if($expi==6) { ?>
				<th>Expiry</th>
				<?php  $countrow++; } ?>
				<?php 
				if($cr==7) { ?>
				<th>C.Rate</th>
				<?php $countrow++; } ?>
				<?php 
				if($qty==8) { ?>
				<th>Quantity</th>
				<?php $countrow++; } ?>
				<?php 
				if($price==9) { ?>
				<th>Price Revision</th>
				<?php $countrow++; } ?>
				<?php 
				if($group==11) { ?>
				<th>Group</th>
				<?php $countrow++; } ?>
				<?php 
				if($costtype==10) { ?>
				<th>Cost</th>
				<?php $countrow++; } ?>
				
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd); 
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$rate=$Rows->rate;
		$qty_received=$Rows->qty_received;
		$xreceipt_dep_index=$Rows->xreceipt_dep_index;
		$xreceipt_index=$Rows->xreceipt_index;
		$groupnew=getAfield($conn,"ptype","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_index");
		$pricerevision=getAfield($conn,"pricerevision","godown.stock_godown_m","where product_index='$product_index'");
		$cost=$rate * $qty_received;
		$tot_amnt=$tot_amnt+$cost;
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
			$chemical_name = $row ->chemical_name;
			 $comp_id = $row ->comp_id;
					
				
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
				if($chem==3) { ?>
			<td align="left"><?php echo $chemical_name ?></td>
			<?php } ?>
			<?php 
				if($mfgr==4) { ?>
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
				if($cr==7) { ?>
			<td align="left"><?php echo $rate ?></td>
			<?php } ?>
			<?php 
				if($qty==8) { ?>
			<td align="left"><?php echo $qty_received ?></td>
			<?php } ?>
			<?php 
				if($price==9) { ?>
			<td align="left"><?php echo $pricerevision ?></td>
			<?php } ?>
			<?php 
				if($group==11) { ?>
			<td align="left"><?php echo $groupnew ?></td>
			<?php } ?>
			<?php 
				if($costtype==10) { ?>
			<td align="right"><?php echo $cost ?></td>
			<?php } ?>
			
		</tr>
		<?php
			$sl++;
			
		}
		?>
		<?php if($costtype==10) 
		{
		?>
		<tr>
			<td align="center" colspan=<?php echo $countrow; ?>><b>Total Amount</b></td>
			<td align="right"><b><?php echo $tot_amnt ?></b></td>
		<?php } ?>
			
		</tr>
		<?php
		
		}
		?>
	</table>