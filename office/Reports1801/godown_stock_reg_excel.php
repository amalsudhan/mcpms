<?php
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stock details'.".xls"); 

$qry = $_SESSION['main_qry'];
$counter_index = $_GET['counter_type'];
$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";
?>

<!doctype html>
<html >
	<head>
		<title>MCPMS</title>
		<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
		<script type="text/javascript">
	</script>
	</head>
	
	<body>
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">

  <tr  class ="search_result_tbl" >
  	  <th scope="col">SL.No.</th>
    <th scope="col">Item Name</th>
    <th scope="col">Type</th>
    <th scope="col">Chemical</th>
    <th scope="col">Mfgr</th>
    <th scope="col">Batch</th>
    <th scope="col">Expiry</th>
	<?php if($counter_index){?>
    <th scope="col">Qty</th>
    <th scope="col">Reorder</th>
	<?php }
			else {
			$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
					{?>
    <th scope="col"><?php echo $row2 -> counter_name ;?></th>
	<?php }
	pg_free_result( $dis_fields); ?>
	<th scope="col">Total</th>
	<th scope="col">Gdn.Re.Ord.</th>
	<th scope="col">Count.Re.Ord.</th>
	<?php }?>
    <th scope="col">CR</th>
    <th scope="col">SR</th>
    <th scope="col">MRP</th>
    <th scope="col">Cost</th>
  </tr>
  <?php 
  if($counter_index )
  {
  $data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp";
							
							
							if($counter_index && $counter_index == 1) ////case of godown
							{
									$data_qry .= " ,quantity ,case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown";
							}
							else  //////////////////case of counters
							{
									$data_qry .= " ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index )
									 end as counter_quantity,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter";
							}
							$data_qry .=" FROM godown.stock_godown_m ";
		}
		else
		{
				$data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp,
							case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter ,tot_quantity
									 ";
									 $dis_fields = pg_query($conn,$fields_qry);
							while($row3 = pg_fetch_object($dis_fields))
							{
									$counter_index2 = $row3 -> counter_index;
									$counter_id = $row3 -> counter_id;
									if($counter_index2 == 1)
									{
											$data_qry .= " ,quantity as  $counter_id";
									}
									else
									{
									$data_qry .= "  ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index2 )
									 end as $counter_id ";
									 }
							}
							pg_free_result( $dis_fields);
							 $data_qry .=" FROM godown.stock_godown_m  ";
		}
		 if($select_field)
		{
				switch($select_field)
				{
						case "product" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd%' )) ";
							break;
						}
						case "ptype" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd%' )) ";
							break;
						}
						case "chemical" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(chemical) like lower('$key_wrd%' )) ";
							break;
						}
						case "mfg" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in ( select comp_index from parameter.company_m where lower(company_name) like lower('$key_wrd%' ))) ";
							break;
						}
						case "batch" :
						{
							$data_qry .="  where batch_id  lower(batch_id) like lower('$key_wrd%' ) ";
							break;
						}
						case "exp" :
						{
							$data_qry .="  where to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%' ) ";
							break;
						}
						
						
						default : break;
				}
				
		} 
							//echo $data_qry;
							$rslt = pg_query($data_qry);
							$sl =0;
if(pg_num_rows($rslt))
{
		while($rslt_row = pg_fetch_object($rslt))
		{
				
				$product = $rslt_row -> product;
				$ptype = $rslt_row -> ptype;
				$chemical_name = $rslt_row -> chemical_name;
				$comp_index = $rslt_row -> comp_index;
				$comp_name = getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
				$batch_id = $rslt_row -> batch_id;
				$expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
				$sel_price = round($rslt_row -> sel_price);
				$cr = round($rslt_row -> cr);
				$mrp = round($rslt_row -> mrp);
				
		
				
		  ?>
		  <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
			<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $ptype; ?></td>
			<td scope="col"><?php echo $chemical_name;?></td>
			<td scope="col"><?php echo $comp_name;?></td>
			<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $expiry_date;?></td>
					<?php 
			if($counter_index)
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
			<td scope="col"><?php echo $cr;?></td>
			<td scope="col"><?php echo $sel_price;?></td>
			<td scope="col"><?php echo $mrp;?></td>
			<td scope="col"><?php echo $cost;?></td>
		  </tr><?php }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
?>
</table>

	</body>

</html>