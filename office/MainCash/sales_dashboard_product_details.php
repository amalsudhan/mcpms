<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	$conn=dbconnect();
	
	$product_id = isset($_POST['product_id']) ? test_input($_POST['product_id']) : '';
	$product_name = isset($_POST['product_name']) ? test_input($_POST['product_name']) : '';
	$date_from = isset($_POST['date_from']) ? test_input($_POST['date_from']) : '';
	$date_to = isset($_POST['date_to']) ? test_input($_POST['date_to']) : '';
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	if(!$product_id || !$db_from || !$db_to) {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid parameters.</p>';
		exit;
	}
	
	// Get detailed sales records for this product
	$detail_qry = "SELECT sm.billno, sm.bill_date, sm.bill_time, sm.counter_index,
						cm.counter_name, sd.quantity, sd.mrp, sd.amount,
						sd.batch_id
					FROM counter.sales_d sd
					INNER JOIN counter.sales_m sm ON sd.bill_index = sm.bill_index
					LEFT JOIN parameter.counter_m cm ON sm.counter_index = cm.counter_index
					WHERE sd.product_id = '$product_id'
					AND sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
					AND sm.cancel_flag != 3 
					AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
					ORDER BY sm.bill_date DESC, sm.bill_time DESC";
	
	$res = pg_query($conn, $detail_qry);
	$total_amount = 0;
	$total_quantity = 0;
	$count = 0;
	
	if($res && pg_num_rows($res) > 0) {
		echo '<table class="data-table" style="font-size:13px;">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>S.No</th>';
		echo '<th>Bill No</th>';
		echo '<th>Date</th>';
		echo '<th>Time</th>';
		echo '<th>Counter</th>';
		echo '<th>Batch ID</th>';
		echo '<th>Quantity</th>';
		echo '<th>MRP</th>';
		echo '<th style="text-align:right;">Amount (₹)</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';
		
		$sno = 1;
		while($row = pg_fetch_object($res)) {
			$total_amount += floatval($row->amount);
			$total_quantity += floatval($row->quantity);
			$count++;
			echo '<tr>';
			echo '<td>' . $sno++ . '</td>';
			echo '<td>' . htmlspecialchars($row->billno ? $row->billno : '-') . '</td>';
			echo '<td>' . getdisplaydate($row->bill_date) . '</td>';
			echo '<td>' . date('H:i:s', strtotime($row->bill_time)) . '</td>';
			echo '<td>' . htmlspecialchars($row->counter_name ? $row->counter_name : '-') . '</td>';
			echo '<td>' . htmlspecialchars($row->batch_id ? $row->batch_id : '-') . '</td>';
			echo '<td style="text-align:right;">' . number_format($row->quantity, 2) . '</td>';
			echo '<td style="text-align:right;">' . number_format($row->mrp, 2) . '</td>';
			echo '<td style="text-align:right; font-weight:bold;">' . number_format($row->amount, 2) . '</td>';
			echo '</tr>';
		}
		
		echo '</tbody>';
		echo '<tfoot>';
		echo '<tr style="background-color:#c8e6c9; font-weight:bold;">';
		echo '<td colspan="6" style="text-align:right;">Total (' . $count . ' transactions):</td>';
		echo '<td style="text-align:right;">' . number_format($total_quantity, 2) . '</td>';
		echo '<td></td>';
		echo '<td style="text-align:right;">₹ ' . number_format($total_amount, 2) . '</td>';
		echo '</tr>';
		echo '</tfoot>';
		echo '</table>';
	} else {
		echo '<p style="text-align:center; padding:20px; color:#666;">No sales records found for this product in the selected period.</p>';
	}
?>
