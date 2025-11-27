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

?>
<table border=1>
		<tr><td colspan="4"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="4"><h3>Stock Report Of <?php echo $cuntr_id;?></h2></td></tr>
		<tr >
				<th>Sl.No</th>
				<th>Item Name</th>
				<th>Type</th>
				<th>Chemical Name</th>
				<th>Mfgr</th>
				<th>Batch</th>
				<th>Expiry</th>
				<th>Quantity</th>
				<th>Reorder</th>
				<th>C.Rate</th>
				<th>SR</th>
				<th>MRP</th>
				<th>Cost</th>
				
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		$product_index=$Rows->product_index;
		$stock_godown_m_index=$Rows->stock_godown_m_index;
		$batch_id=$Rows->batch_id;
		$expiry=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry);
		if($counter_index==1)
		$qty=$Rows->quantity;
		else
		$qty=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index=$stock_godown_m_index and counter_index=$counter_index");
		$cr=$Rows->cr;
		$sel_price=$Rows->sel_price;
		$mrp=$Rows->mrp;
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id,reorder_godown,reorder_counter from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
		 $chemical = $row ->chemical_name;
		 $comp_id = $row ->comp_id;
		if($counter_index==1)
		 {
		 $reorder=$row ->reorder_godown;
		 }
		 else
		 {
		  $reorder=$row ->reorder_counter;
		  }
		 $cost=$qty*$cr;
		  $totl_amnt=$totl_amnt+$cost;
				
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $chemical ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $qty ?></td>
			<td align="left"><?php echo $reorder ?></td>
			<td align="left"><?php echo $cr ?></td>
			<td align="left"><?php echo $sel_price ?></td>
			<td align="left"><?php echo $mrp ?></td>
			<td align="right"><?php echo $cost ?></td>
		</tr>
		<?php
			$sl++;
			
		}
		?>
		<tr>
			<td align="center" colspan="12"><b>Total Amount</b></td>
			<td align="right"><b><?php echo $totl_amnt ?></b></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>