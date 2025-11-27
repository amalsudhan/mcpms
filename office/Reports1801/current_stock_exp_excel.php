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

?>
<table border=1>
		<tr><td colspan="4"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="4"><h3><?php echo $title_exhast ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Item Name</th>
				<th>Type</th>
				<th>Chemical Name</th>
				<th>Mfgr</th>
				<th>Batch</th>
				<th>Expiry</th>
				<th>C.Rate</th>
				<th>Quantity</th>
				<th>Price Revision</th>
				<th>Cost</th>
				<th>Group</th>
				
				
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
		$group=getAfield($conn,"ptype","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_dep_index");
		$pricerevision=getAfield($conn,"pricerevision","godown.stock_godown_m","where product_index='$product_index'");
		$cost=getAfield($conn,"mrp","godown.stock_godown_m","where product_index='$product_index'");
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
			$chemical_name = $row ->chemical_name;
			 $comp_id = $row ->comp_id;
				
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $chemical_name ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $rate ?></td>
			<td align="left"><?php echo $qty_received ?></td>
			<td align="left"><?php echo $pricerevision ?></td>
			<td align="left"><?php echo $cost ?></td>
			<td align="left"><?php echo $group ?></td>
			
		</tr>
		<?php
			$sl++;
			
		}
		?>
		
		<?php
		
		}
		?>
	</table>