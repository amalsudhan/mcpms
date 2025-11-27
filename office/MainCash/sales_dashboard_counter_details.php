<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	$conn=dbconnect();
	
	$counter_index = isset($_POST['counter_index']) ? intval($_POST['counter_index']) : 0;
	$counter_name = isset($_POST['counter_name']) ? test_input($_POST['counter_name']) : '';
	$date_from = isset($_POST['date_from']) ? test_input($_POST['date_from']) : '';
	$date_to = isset($_POST['date_to']) ? test_input($_POST['date_to']) : '';
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	if(!$counter_index || !$db_from || !$db_to) {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid parameters.</p>';
		exit;
	}
	
	// Get detailed sales records for this counter
	$detail_qry = "SELECT sm.bill_index, sm.billno, sm.bill_date, sm.bill_time, sm.total,
						sd.product_id, p.description as product_name,
						sd.quantity, sd.mrp, sd.amount
					FROM counter.sales_m sm
					INNER JOIN counter.sales_d sd ON sm.bill_index = sd.bill_index
					LEFT JOIN parameter.product_m p ON sd.product_id = p.product_id
					WHERE sm.counter_index = $counter_index
					AND sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
					AND sm.cancel_flag != 3 
					AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
					ORDER BY sm.bill_date DESC, sm.bill_time DESC, sm.bill_index DESC";
	
	$res = pg_query($conn, $detail_qry);
	$total_amount = 0;
	$count = 0;
	$current_bill = '';
	$bill_items = array();
	
	if($res && pg_num_rows($res) > 0) {
		echo '<table class="data-table" style="font-size:13px;">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>S.No</th>';
		echo '<th>Bill No</th>';
		echo '<th>Date</th>';
		echo '<th>Time</th>';
		echo '<th>Product Name</th>';
		echo '<th>Quantity</th>';
		echo '<th>MRP</th>';
		echo '<th style="text-align:right;">Amount (₹)</th>';
		echo '<th style="text-align:right;">Bill Total (₹)</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';
		
		$sno = 1;
		$all_rows = array();
		while($row = pg_fetch_object($res)) {
			$all_rows[] = $row;
		}
		
		// Process rows and group by bill
		$bill_groups = array();
		foreach($all_rows as $row) {
			$bill_key = $row->bill_index;
			if(!isset($bill_groups[$bill_key])) {
				$bill_groups[$bill_key] = array(
					'billno' => $row->billno,
					'bill_date' => $row->bill_date,
					'bill_time' => $row->bill_time,
					'bill_total' => floatval($row->total),
					'items' => array()
				);
			}
			$bill_groups[$bill_key]['items'][] = $row;
		}
		
		foreach($bill_groups as $bill_group) {
			$first_item = true;
			foreach($bill_group['items'] as $row) {
				$total_amount += floatval($row->amount);
				$count++;
				
				echo '<tr>';
				echo '<td>' . $sno++ . '</td>';
				echo '<td>' . htmlspecialchars($row->billno ? $row->billno : '-') . '</td>';
				echo '<td>' . getdisplaydate($row->bill_date) . '</td>';
				echo '<td>' . date('H:i:s', strtotime($row->bill_time)) . '</td>';
				echo '<td>' . htmlspecialchars($row->product_name ? $row->product_name : ($row->product_id ? $row->product_id : '-')) . '</td>';
				echo '<td style="text-align:right;">' . number_format($row->quantity, 2) . '</td>';
				echo '<td style="text-align:right;">' . number_format($row->mrp, 2) . '</td>';
				echo '<td style="text-align:right; font-weight:bold;">' . number_format($row->amount, 2) . '</td>';
				if($first_item) {
					$rowspan = count($bill_group['items']);
					echo '<td rowspan="' . $rowspan . '" style="text-align:right; font-weight:bold; background-color:#fff3cd; vertical-align:middle;">₹ ' . number_format($bill_group['bill_total'], 2) . '</td>';
					$first_item = false;
				}
				echo '</tr>';
			}
		}
		
		echo '</tbody>';
		echo '<tfoot>';
		echo '<tr style="background-color:#c8e6c9; font-weight:bold;">';
		echo '<td colspan="7" style="text-align:right;">Grand Total (' . $count . ' items):</td>';
		echo '<td style="text-align:right;">₹ ' . number_format($total_amount, 2) . '</td>';
		echo '<td></td>';
		echo '</tr>';
		echo '</tfoot>';
		echo '</table>';
	} else {
		echo '<p style="text-align:center; padding:20px; color:#666;">No sales records found for this counter in the selected period.</p>';
	}
?>
