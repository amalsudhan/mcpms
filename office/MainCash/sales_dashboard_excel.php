<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date_from = isset($_GET['date_from']) ? test_input($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? test_input($_GET['date_to']) : '';

if(!$date_from || !$date_to) {
	$date_from = isset($_SESSION['sales_dashboard_date_from']) ? $_SESSION['sales_dashboard_date_from'] : date('d/m/Y');
	$date_to = isset($_SESSION['sales_dashboard_date_to']) ? $_SESSION['sales_dashboard_date_to'] : date('d/m/Y');
}

$db_from = getdbdate($date_from);
$db_to = getdbdate($date_to);

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=Sales_Dashboard_Report_".date('Ymd_His').".xls");

// Get summary data
$total_qry = "SELECT COALESCE(SUM(total), 0) as total_sales, COUNT(*) as total_bills
			   FROM counter.sales_m 
			   WHERE bill_date >= '$db_from' AND bill_date <= '$db_to' 
			   AND cancel_flag != 3 
			   AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)";
$total_res = pg_query($conn, $total_qry);
$total_sales = 0;
$total_bills = 0;
if($total_res) {
	$total_row = pg_fetch_object($total_res);
	$total_sales = $total_row->total_sales ? floatval($total_row->total_sales) : 0;
	$total_bills = $total_row->total_bills ? intval($total_row->total_bills) : 0;
}

?>
<table border=1>
	<tr><td colspan="10" align="center"><h3>HDS Paying Counter</h3></td></tr>
	<tr><td colspan="10" align="center"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
	<tr><td colspan="10" align="Left"><b>Sales Analytics Dashboard Report</b></td></tr>
	<tr><td colspan="10" align="Left"><b>Period: <?php echo $date_from; ?> to <?php echo $date_to; ?></b></td></tr>
	<tr><td colspan="10"></td></tr>
	
	<tr>
		<td colspan="5" align="left" style="font-weight:bold; font-size:14px; padding:10px;">Total Sales:</td>
		<td align="right" style="font-weight:bold; font-size:14px; padding:10px;">₹ <?php echo number_format($total_sales, 2); ?></td>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td colspan="5" align="left" style="font-weight:bold; font-size:14px; padding:10px;">Total Bills:</td>
		<td align="right" style="font-weight:bold; font-size:14px; padding:10px;"><?php echo number_format($total_bills); ?></td>
		<td colspan="4"></td>
	</tr>
	<tr>
		<td colspan="5" align="left" style="font-weight:bold; font-size:14px; padding:10px;">Average per Bill:</td>
		<td align="right" style="font-weight:bold; font-size:14px; padding:10px;">₹ <?php echo $total_bills > 0 ? number_format($total_sales / $total_bills, 2) : '0.00'; ?></td>
		<td colspan="4"></td>
	</tr>
	<tr><td colspan="10"></td></tr>
	
	<!-- Counter-wise Summary -->
	<tr><td colspan="10" style="background:#4CAF50; color:white; padding:10px; font-weight:bold; font-size:14px;">COUNTER-WISE SALES SUMMARY</td></tr>
	<tr class="search_result_tbl">
		<th width="5%" style="background:#4CAF50; color:white; padding:8px;">S.No</th>
		<th width="25%" style="background:#4CAF50; color:white; padding:8px;">Counter Name</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Total Sales (₹)</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Bills Count</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Average per Bill (₹)</th>
		<th colspan="5"></th>
	</tr>
	
	<?php
	$counter_qry = "SELECT sm.counter_index,
						COALESCE(cm.counter_name, 'Unknown Counter') as counter_name,
						COALESCE(SUM(sm.total), 0) as counter_total,
						COUNT(*) as bill_count
					FROM counter.sales_m sm
					LEFT JOIN parameter.counter_m cm ON sm.counter_index = cm.counter_index
					WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
					AND sm.cancel_flag != 3 
					AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
					GROUP BY sm.counter_index, cm.counter_name
					HAVING COALESCE(SUM(sm.total), 0) > 0
					ORDER BY counter_total DESC";
	$counter_res = pg_query($conn, $counter_qry);
	$sno = 1;
	if($counter_res) {
		while($row = pg_fetch_object($counter_res)) {
			$avg = $row->bill_count > 0 ? ($row->counter_total / $row->bill_count) : 0;
	?>
	<tr>
		<td><?php echo $sno++; ?></td>
		<td><?php echo htmlspecialchars($row->counter_name); ?></td>
		<td align="right"><?php echo number_format($row->counter_total, 2); ?></td>
		<td align="right"><?php echo number_format($row->bill_count); ?></td>
		<td align="right"><?php echo number_format($avg, 2); ?></td>
		<td colspan="5"></td>
	</tr>
	<?php
		}
	}
	?>
	<tr style="background-color:#c8e6c9; font-weight:bold;">
		<td colspan="2" align="right">Total:</td>
		<td align="right">₹ <?php echo number_format($total_sales, 2); ?></td>
		<td align="right"><?php echo number_format($total_bills); ?></td>
		<td align="right">₹ <?php echo $total_bills > 0 ? number_format($total_sales / $total_bills, 2) : '0.00'; ?></td>
		<td colspan="5"></td>
	</tr>
	<tr><td colspan="10"></td></tr>
	
	<!-- Top Products by Revenue -->
	<tr><td colspan="10" style="background:#4CAF50; color:white; padding:10px; font-weight:bold; font-size:14px;">TOP PRODUCTS BY REVENUE</td></tr>
	<tr class="search_result_tbl">
		<th width="5%" style="background:#4CAF50; color:white; padding:8px;">S.No</th>
		<th width="40%" style="background:#4CAF50; color:white; padding:8px;">Product Name</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Quantity</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Revenue (₹)</th>
		<th width="15%" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Avg Price (₹)</th>
		<th colspan="5"></th>
	</tr>
	
	<?php
	$top_prod_qry = "SELECT sd.product_id, 
						COALESCE(p.description, 'Unknown Product') as product_name,
						COALESCE(SUM(sd.amount), 0) as total_revenue,
						COALESCE(SUM(sd.quantity), 0) as total_quantity,
						sd.mrp
					 FROM counter.sales_d sd
					 LEFT JOIN parameter.product_m p ON sd.product_id = p.product_id
					 WHERE sd.bill_index IN (
						 SELECT bill_index FROM counter.sales_m 
						 WHERE bill_date >= '$db_from' AND bill_date <= '$db_to'
						 AND cancel_flag != 3 
						 AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
					 )
					 GROUP BY sd.product_id, p.description, sd.mrp
					 HAVING COALESCE(SUM(sd.amount), 0) > 0
					 ORDER BY total_revenue DESC
					 LIMIT 50";
	$top_prod_res = pg_query($conn, $top_prod_qry);
	$sno = 1;
	if($top_prod_res) {
		while($row = pg_fetch_object($top_prod_res)) {
			$avg_price = $row->total_quantity > 0 ? ($row->total_revenue / $row->total_quantity) : 0;
	?>
	<tr>
		<td><?php echo $sno++; ?></td>
		<td><?php echo htmlspecialchars($row->product_name); ?></td>
		<td align="right"><?php echo number_format($row->total_quantity, 2); ?></td>
		<td align="right"><?php echo number_format($row->total_revenue, 2); ?></td>
		<td align="right"><?php echo number_format($avg_price, 2); ?></td>
		<td colspan="5"></td>
	</tr>
	<?php
		}
	}
	?>
	<tr><td colspan="10"></td></tr>
	<tr><td colspan="10" align="center" style="font-size:11px; color:#666;">Generated on: <?php echo date('d/m/Y H:i:s'); ?></td></tr>
</table>
