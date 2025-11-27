<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['main_qry'];
$title_stock=$_SESSION['title_exhast'];
$counter_index=$_REQUEST['counter_index'];
$fields_qry=$_SESSION['fields_qry'] ;
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'current_stock'.".xls");

?>
<table border=1>
	<tr><td colspan="4"><h2>HDS Paying Counter</h2></td></tr>
	<tr><td colspan="4"><h3><?php echo $title_stock ?></h2></td></tr>
	<th width="6%" scope="col">SL.No.</th>
    <th width="18%" scope="col">Item Name</th>
    <th width="4%" scope="col">Type</th>
    <th width="20%" scope="col">Chemical</th>
    <th width="11%" scope="col">Mfgr</th>
    <th width="5%" scope="col">Batch</th>
    <th width="6%" scope="col">Expiry</th>
	<th width="4%" scope="col">Qty</th>
   <?php
   			$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
					{?>
    <th width="4%" scope="col"><?php echo $row2 -> counter_name ;?></th>
	<?php }
	//pg_free_result( $dis_fields); ?>
	<th width="4%" scope="col">Total</th>
	<th width="10%" scope="col">Gdn.Re.Ord.</th>
	<th width="11%" scope="col">Count.Re.Ord.</th>
	 <th width="4%" scope="col">CR</th>
    <th width="4%" scope="col">SR</th>
    <th width="4%" scope="col">MRP</th>
    <th width="5%" scope="col">Cost</th>
  </tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		while($rslt_row=pg_fetch_object($pdf_qry))
		{
				$product_index= $rslt_row -> product_index;
				/*$product = $rslt_row -> product;
				$ptype = $rslt_row -> ptype;
				$chemical_name = $rslt_row -> chemical_name;
				$comp_index = $rslt_row -> comp_index;
				$comp_name = getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
				$batch_id = $rslt_row -> batch_id;
				$expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
				 $sel_price = round($rslt_row -> sel_price);
				$cr = round($rslt_row -> cr);
				$mrp = round($rslt_row -> mrp);
				
		*/
				
		  ?>
		  <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
			<!--<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $ptype; ?></td>
			<td scope="col"><?php echo $chemical_name;?></td>
			<td scope="col"><?php echo $comp_index;?></td>
			<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $expiry_date;?></td>-->
					<?php 
				/*if($counter_index)
				{
						if($counter_index == 1)
						{
								$quantity = $rslt_row -> quantity;
								$reorder= $rslt_row -> reorder_godown;
						}
						else
						{
								$quantity = $rslt_row -> counter_quantity;
								$reorder= $rslt_row -> reorder_counter;
						}
						$actual_qty =$quantity; ?>
						<td scope="col"><?php echo $quantity;?></td>
						<td scope="col"><?php echo $reorder;?></td>
						<?php 
				}
				else 
				{
						
						$dis_fields = pg_query($conn,$fields_qry);
						while($row4 = pg_fetch_object($dis_fields))
						{
								 $counter_id =strtolower( $row4 -> counter_id );
								 $counter_qty=$rslt_row -> $counter_id ;
								?>
								<td scope="col"><?php if($counter_qty)echo $counter_qty ; else echo "0";?></td>
								<?php 
						}
						pg_free_result( $dis_fields); 
						$tot_quantity =$rslt_row -> tot_quantity; 
						 $actual_qty = $tot_quantity;
						$reorder_godown =$rslt_row -> reorder_godown;
						$reorder_counter =$rslt_row -> reorder_counter;
						?>
						<td scope="col"><?php echo $tot_quantity;?></td>
						<td scope="col"><?php echo $reorder_godown;?></td>
						<td scope="col"><?php echo $reorder_counter;?></td><?php 
				}
			 $cost = $actual_qty * $sel_price;?>
			<!--<td scope="col"><?php echo $cr;?></td>
			<td scope="col"><?php echo $sel_price;?></td>
			<td scope="col"><?php echo $mrp;?></td>
			<td scope="col"><?php echo $cost;?></td>-->
		  </tr>
		*/
		

			
		}
		?>
		
		<?php
		
		}
		?>
	</table>