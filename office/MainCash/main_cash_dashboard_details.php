<?php
	// Suppress warnings but allow fatal errors to show
	error_reporting(E_ALL);
	ini_set('display_errors', 0);
	ini_set('log_errors', 1);
	
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	$conn=dbconnect();
	
	// Check database connection
	if(!$conn) {
		echo '<p style="text-align:center; padding:20px; color:red;">Database connection failed. Please try again.</p>';
		exit;
	}
	
	$type = isset($_POST['type']) ? test_input($_POST['type']) : '';
	$date = isset($_POST['date']) ? test_input($_POST['date']) : '';
	$date_from = isset($_POST['date_from']) ? test_input($_POST['date_from']) : '';
	$date_to = isset($_POST['date_to']) ? test_input($_POST['date_to']) : '';
	$scheme_id = isset($_POST['scheme_id']) ? intval($_POST['scheme_id']) : 0;
	$scheme_name = isset($_POST['scheme_name']) ? test_input($_POST['scheme_name']) : '';
	
	$db_date = '';
	$db_from = '';
	$db_to = '';
	// Handle date - it might come as YYYY-MM-DD from database or dd/mm/YYYY from display
	if($date) {
		if(strpos($date, '/') !== false) {
			$db_date = getdbdate($date);
		} else {
			$db_date = $date; // Already in database format
		}
	}
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	if(!$type) {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid parameters.</p>';
		exit;
	}
	
	// For payments, we need scheme_id instead of date
	if($type == 'payments' && !$scheme_id) {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid scheme ID.</p>';
		exit;
	}
	
	// For other types, we need date or date range
	if($type != 'payments' && !$db_date && (!$db_from || !$db_to)) {
		echo '<p style="text-align:center; padding:20px; color:red;">Date or date range is required.</p>';
		exit;
	}
	
	// Receipts Details
	if($type == 'receipts') {
		// If date is provided, use it; otherwise use date range
		$date_condition = '';
		if($db_date) {
			$date_condition = "dr.rdate = '$db_date'";
		} else if($db_from && $db_to) {
			$date_condition = "dr.rdate >= '$db_from' AND dr.rdate <= '$db_to'";
		} else {
			echo '<p style="text-align:center; padding:20px; color:red;">Date or date range is required.</p>';
			exit;
		}
		
		$detail_qry = "SELECT dr.receipt_index, dr.refno, dr.rtype, dr.rdate, dr.amount, 
							dr.particulars, dr.remarks, dr.status,
							COALESCE(cm.cname, '') as scheme_name,
							dr.scheme_id
						FROM accounts.daily_receipt_d dr
						LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
						WHERE $date_condition
						AND dr.status != 'cancelled'
						ORDER BY dr.rtype, dr.receipt_index DESC";
		
		$res = pg_query($conn, $detail_qry);
		if(!$res) {
			echo '<p style="text-align:center; padding:20px; color:red;">Database query error: ' . htmlspecialchars(pg_last_error($conn)) . '</p>';
			exit;
		}
		$total_amount = 0;
		$count = 0;
		
		if($res && pg_num_rows($res) > 0) {
			echo '<table class="data-table" style="font-size:13px; width:100%;">';
			echo '<thead><tr>
					<th>S.No</th>
					<th>Ref No</th>
					<th>Type</th>
					<th>Date</th>
					<th>Scheme</th>
					<th>Particulars</th>
					<th>Amount</th>
					<th>Status</th>
					<th>Remarks</th>
				</tr></thead><tbody>';
			
			$sno = 1;
			while($row = pg_fetch_object($res)) {
				$total_amount += floatval($row->amount);
				$count++;
				echo '<tr>';
				echo '<td>'.$sno++.'</td>';
				echo '<td>'.htmlspecialchars($row->refno ? $row->refno : '-').'</td>';
				echo '<td>'.htmlspecialchars($row->rtype).'</td>';
				echo '<td>'.getdisplaydate($row->rdate).'</td>';
				echo '<td>'.htmlspecialchars($row->scheme_name ? $row->scheme_name : '-').'</td>';
				echo '<td>'.htmlspecialchars($row->particulars ? $row->particulars : '-').'</td>';
				echo '<td align="right"><strong>&#8377; '.number_format($row->amount, 2).'</strong></td>';
				echo '<td>'.htmlspecialchars($row->status).'</td>';
				echo '<td>'.htmlspecialchars($row->remarks ? $row->remarks : '-').'</td>';
				echo '</tr>';
			}
			
			echo '<tr style="background-color:#c8e6c9; font-weight:bold;">
					<td colspan="6" align="right">Total ('.$count.' records):</td>
					<td align="right">&#8377; '.number_format($total_amount, 2).'</td>
					<td colspan="2"></td>
				</tr>';
			echo '</tbody></table>';
		} else {
			echo '<p style="text-align:center; padding:20px; color:#666;">No receipt records found for this date.</p>';
		}
	}
	
	// Expenses Details
	else if($type == 'expenses') {
		$detail_qry = "SELECT expense_index, edate, etype, amount, particulars, remarks
						FROM accounts.daily_expense_d 
						WHERE edate = '$db_date'
						ORDER BY etype, expense_index DESC";
		
		$res = pg_query($conn, $detail_qry);
		$total_amount = 0;
		$count = 0;
		
		if($res && pg_num_rows($res) > 0) {
			echo '<table class="data-table" style="font-size:13px; width:100%;">';
			echo '<thead><tr>
					<th>S.No</th>
					<th>Date</th>
					<th>Type</th>
					<th>Particulars</th>
					<th>Amount</th>
					<th>Remarks</th>
				</tr></thead><tbody>';
			
			$sno = 1;
			while($row = pg_fetch_object($res)) {
				$total_amount += floatval($row->amount);
				$count++;
				echo '<tr>';
				echo '<td>'.$sno++.'</td>';
				echo '<td>'.getdisplaydate($row->edate).'</td>';
				echo '<td>'.htmlspecialchars($row->etype).'</td>';
				echo '<td>'.htmlspecialchars($row->particulars ? $row->particulars : '-').'</td>';
				echo '<td align="right"><strong>&#8377; '.number_format($row->amount, 2).'</strong></td>';
				echo '<td>'.htmlspecialchars($row->remarks ? $row->remarks : '-').'</td>';
				echo '</tr>';
			}
			
			echo '<tr style="background-color:#ffcdd2; font-weight:bold;">
					<td colspan="4" align="right">Total ('.$count.' records):</td>
					<td align="right">&#8377; '.number_format($total_amount, 2).'</td>
					<td></td>
				</tr>';
			echo '</tbody></table>';
		} else {
			echo '<p style="text-align:center; padding:20px; color:#666;">No expense records found for this date.</p>';
		}
	}
	
	// Collections Details (Counter-wise and Shift-wise)
	else if($type == 'collections') {
		// If date is provided, use it; otherwise use date range
		$date_condition = '';
		if($db_date) {
			$date_condition = "dc.collection_date = '$db_date'";
		} else if($db_from && $db_to) {
			$date_condition = "dc.collection_date >= '$db_from' AND dc.collection_date <= '$db_to'";
		} else {
			echo '<p style="text-align:center; padding:20px; color:red;">Date or date range is required.</p>';
			exit;
		}
		
		$detail_qry = "SELECT dc.collection_id, dc.collection_date, dc.counter_index, dc.counter_id, 
							dc.shift_index, dc.amount, dc.created,
							COALESCE(cm.counter_name, 'Unknown') as counter_name,
							CASE 
								WHEN dc.shift_index = '1' THEN 'Shift 1'
								WHEN dc.shift_index = '2' THEN 'Shift 2'
								WHEN dc.shift_index = '3' THEN 'Shift 3'
								WHEN dc.shift_index = '4' THEN 'Shift 4'
								ELSE 'Unknown'
							END as shift_name
						FROM accounts.daily_collection dc
						LEFT JOIN parameter.counter_m cm ON dc.counter_index = cm.counter_index
						WHERE $date_condition
						ORDER BY dc.collection_date DESC, dc.counter_id, dc.shift_index";
		
		$res = pg_query($conn, $detail_qry);
		if(!$res) {
			echo '<p style="text-align:center; padding:20px; color:red;">Database query error: ' . htmlspecialchars(pg_last_error($conn)) . '</p>';
			exit;
		}
		$total_amount = 0;
		$count = 0;
		$counter_totals = array();
		
		if($res && pg_num_rows($res) > 0) {
			echo '<h3 style="margin-top:0; color:#333;">Counter-wise & Shift-wise Collection Details</h3>';
			echo '<table class="data-table" style="font-size:13px; width:100%;">';
			echo '<thead><tr>
					<th>S.No</th>
					<th>Counter ID</th>
					<th>Counter Name</th>
					<th>Shift</th>
					<th>Amount</th>
					<th>Collection Time</th>
				</tr></thead><tbody>';
			
			$sno = 1;
			$current_counter = '';
			while($row = pg_fetch_object($res)) {
				$total_amount += floatval($row->amount);
				$count++;
				
				// Track counter totals
				if(!isset($counter_totals[$row->counter_id])) {
					$counter_totals[$row->counter_id] = array(
						'name' => $row->counter_name,
						'total' => 0
					);
				}
				$counter_totals[$row->counter_id]['total'] += floatval($row->amount);
				
				// Add separator row for new counter
				if($current_counter != '' && $current_counter != $row->counter_id) {
					echo '<tr style="background-color:#f0f0f0;"><td colspan="6"></td></tr>';
				}
				$current_counter = $row->counter_id;
				
				echo '<tr>';
				echo '<td>'.$sno++.'</td>';
				echo '<td>'.htmlspecialchars($row->counter_id).'</td>';
				echo '<td>'.htmlspecialchars($row->counter_name).'</td>';
				echo '<td>'.htmlspecialchars($row->shift_name).'</td>';
				echo '<td align="right"><strong>&#8377; '.number_format($row->amount, 2).'</strong></td>';
				echo '<td>'.($row->created ? date('d/m/Y H:i:s', strtotime($row->created)) : '-').'</td>';
				echo '</tr>';
			}
			
			// Counter-wise totals
			if(count($counter_totals) > 0) {
				echo '<tr style="background-color:#e3f2fd; font-weight:bold;"><td colspan="6">Counter-wise Totals:</td></tr>';
				foreach($counter_totals as $counter_id => $counter_data) {
					echo '<tr style="background-color:#e3f2fd;">
							<td colspan="3" align="right"><strong>'.$counter_data['name'].' ('.$counter_id.'):</strong></td>
							<td></td>
							<td align="right"><strong>&#8377; '.number_format($counter_data['total'], 2).'</strong></td>
							<td></td>
						</tr>';
				}
			}
			
			echo '<tr style="background-color:#c8e6c9; font-weight:bold;">
					<td colspan="4" align="right">Grand Total ('.$count.' records):</td>
					<td align="right">&#8377; '.number_format($total_amount, 2).'</td>
					<td></td>
				</tr>';
			echo '</tbody></table>';
		} else {
			echo '<p style="text-align:center; padding:20px; color:#666;">No collection records found for this date.</p>';
		}
	}
	
	// Daily Close Details (Counter-wise and Shift-wise)
	else if($type == 'close') {
		// If date is provided, use it; otherwise use date range
		$date_condition = '';
		if($db_date) {
			$date_condition = "dcd.cdate = '$db_date'";
		} else if($db_from && $db_to) {
			$date_condition = "dcd.cdate >= '$db_from' AND dcd.cdate <= '$db_to'";
		} else {
			echo '<p style="text-align:center; padding:20px; color:red;">Date or date range is required.</p>';
			exit;
		}
		
		$detail_qry = "SELECT dcd.cdate, dcd.counter_index, dcd.counter_id,
							dcd.shift1, dcd.shift2, dcd.shift3, dcd.shift4,
							(dcd.shift1 + dcd.shift2 + dcd.shift3 + dcd.shift4) as total_closed,
							COALESCE(cm.counter_name, 'Unknown') as counter_name
						FROM accounts.daily_collection_d dcd
						LEFT JOIN parameter.counter_m cm ON dcd.counter_index = cm.counter_index
						WHERE $date_condition
						ORDER BY dcd.cdate DESC, dcd.counter_id";
		
		$res = pg_query($conn, $detail_qry);
		if(!$res) {
			echo '<p style="text-align:center; padding:20px; color:red;">Database query error: ' . htmlspecialchars(pg_last_error($conn)) . '</p>';
			exit;
		}
		$total_closed = 0;
		$shift1_total = 0;
		$shift2_total = 0;
		$shift3_total = 0;
		$shift4_total = 0;
		$count = 0;
		
		if($res && pg_num_rows($res) > 0) {
			echo '<h3 style="margin-top:0; color:#333;">Counter-wise & Shift-wise Daily Close Details</h3>';
			echo '<table class="data-table" style="font-size:13px; width:100%;">';
			echo '<thead><tr>
					<th>S.No</th>
					<th>Counter ID</th>
					<th>Counter Name</th>
					<th style="text-align: right;">Shift 1</th>
					<th style="text-align: right;">Shift 2</th>
					<th style="text-align: right;">Shift 3</th>
					<th style="text-align: right;">Shift 4</th>
					<th style="text-align: right;">Total Closed</th>
				</tr></thead><tbody>';
			
			$sno = 1;
			while($row = pg_fetch_object($res)) {
				$shift1 = floatval($row->shift1);
				$shift2 = floatval($row->shift2);
				$shift3 = floatval($row->shift3);
				$shift4 = floatval($row->shift4);
				$row_total = floatval($row->total_closed);
				
				$total_closed += $row_total;
				$shift1_total += $shift1;
				$shift2_total += $shift2;
				$shift3_total += $shift3;
				$shift4_total += $shift4;
				$count++;
				
				echo '<tr>';
				echo '<td>'.$sno++.'</td>';
				echo '<td>'.htmlspecialchars($row->counter_id).'</td>';
				echo '<td>'.htmlspecialchars($row->counter_name).'</td>';
				echo '<td align="right">&#8377; '.number_format($shift1, 2).'</td>';
				echo '<td align="right">&#8377; '.number_format($shift2, 2).'</td>';
				echo '<td align="right">&#8377; '.number_format($shift3, 2).'</td>';
				echo '<td align="right">&#8377; '.number_format($shift4, 2).'</td>';
				echo '<td align="right"><strong>&#8377; '.number_format($row_total, 2).'</strong></td>';
				echo '</tr>';
			}
			
			echo '<tr style="background-color:#c8e6c9; font-weight:bold;">
					<td colspan="3" align="right">Grand Total ('.$count.' counters):</td>
					<td align="right">&#8377; '.number_format($shift1_total, 2).'</td>
					<td align="right">&#8377; '.number_format($shift2_total, 2).'</td>
					<td align="right">&#8377; '.number_format($shift3_total, 2).'</td>
					<td align="right">&#8377; '.number_format($shift4_total, 2).'</td>
					<td align="right">&#8377; '.number_format($total_closed, 2).'</td>
				</tr>';
			echo '</tbody></table>';
		} else {
			echo '<p style="text-align:center; padding:20px; color:#666;">No close records found for this date.</p>';
		}
	}
	
	// Payment Details (Active and Consolidated)
	else if($type == 'payments') {
		// Get payment master records
		$payment_master_qry = "SELECT lpm.lp_index, lpm.billno_from, lpm.billno_to, 
									lpm.cheque_no, lpm.cheque_date, lpm.total, 
									lpm.status, lpm.created,
									COALESCE(cm.cname, 'Unknown') as scheme_name
								FROM counter.lp_payment_m lpm
								LEFT JOIN parameter.lp_customer_m cm ON lpm.scheme_index = cm.customer_index
								WHERE lpm.scheme_index = $scheme_id
								AND ((lpm.created::date >= '$db_from' AND lpm.created::date <= '$db_to') 
									OR (lpm.cheque_date >= '$db_from' AND lpm.cheque_date <= '$db_to')
									OR (lpm.created IS NULL AND lpm.cheque_date IS NULL))
								AND (lpm.status IS NULL OR lpm.status = '' OR lpm.status != 'cancelled')
								ORDER BY lpm.lp_index DESC";
		
		$master_res = pg_query($conn, $payment_master_qry);
		if(!$master_res) {
			echo '<p style="text-align:center; padding:20px; color:red;">Database query error: ' . htmlspecialchars(pg_last_error($conn)) . '</p>';
			exit;
		}
		$total_active = 0;
		$total_consolidated = 0;
		$total_payment = 0;
		$count = 0;
		
		if($master_res && pg_num_rows($master_res) > 0) {
			echo '<h3 style="margin-top:0; color:#333;">Payment Details - ' . htmlspecialchars($scheme_name) . '</h3>';
			echo '<h4 style="color:#666; margin-top:10px;">Payment Master Records</h4>';
			echo '<table class="data-table" style="font-size:13px; width:100%;">';
			echo '<thead><tr>
					<th>S.No</th>
					<th>Bill From</th>
					<th>Bill To</th>
					<th>Cheque No</th>
					<th>Cheque Date</th>
					<th>Status</th>
					<th style="text-align: right;">Amount</th>
					<th>Created</th>
				</tr></thead><tbody>';
			
			$sno = 1;
			while($row = pg_fetch_object($master_res)) {
				$amount = floatval($row->total);
				$status = $row->status ? $row->status : 'active';
				
				if($status == 'active' || $status == '' || $status == NULL) {
					$total_active += $amount;
				} else if($status == 'consolidated') {
					$total_consolidated += $amount;
				}
				$total_payment += $amount;
				$count++;
				
				$status_display = $status == 'consolidated' ? '<span style="color:#FF9800; font-weight:bold;">Consolidated</span>' : '<span style="color:#2196F3; font-weight:bold;">Active</span>';
				
				echo '<tr>';
				echo '<td>'.$sno++.'</td>';
				echo '<td>'.htmlspecialchars($row->billno_from).'</td>';
				echo '<td>'.htmlspecialchars($row->billno_to).'</td>';
				echo '<td>'.htmlspecialchars($row->cheque_no ? $row->cheque_no : '-').'</td>';
				echo '<td>'.($row->cheque_date ? getdisplaydate($row->cheque_date) : '-').'</td>';
				echo '<td>'.$status_display.'</td>';
				echo '<td align="right"><strong>&#8377; '.number_format($amount, 2).'</strong></td>';
				echo '<td>'.($row->created ? date('d/m/Y H:i:s', strtotime($row->created)) : '-').'</td>';
				echo '</tr>';
			}
			
			echo '<tr style="background-color:#c8e6c9; font-weight:bold;">
					<td colspan="6" align="right">Total ('.$count.' records):</td>
					<td align="right">&#8377; '.number_format($total_payment, 2).'</td>
					<td></td>
				</tr>';
			echo '</tbody></table>';
			
			// Get payment detail records (bill-wise breakdown)
			if($count > 0) {
				echo '<h4 style="color:#666; margin-top:20px;">Bill-wise Payment Details</h4>';
				$payment_detail_qry = "SELECT lpd.lp_index, lpd.bill_index, lpd.billno, lpd.amount, lpd.listorder,
											lpm.status, lpm.cheque_no, lpm.cheque_date,
											sm.total as bill_total, sm.bill_date, sm.patient
										FROM counter.lp_payment_d lpd
										INNER JOIN counter.lp_payment_m lpm ON lpd.lp_index = lpm.lp_index
										LEFT JOIN counter.sales_m sm ON lpd.bill_index = sm.bill_index
										WHERE lpm.scheme_index = $scheme_id
										AND ((lpm.created::date >= '$db_from' AND lpm.created::date <= '$db_to') 
											OR (lpm.cheque_date >= '$db_from' AND lpm.cheque_date <= '$db_to')
											OR (lpm.created IS NULL AND lpm.cheque_date IS NULL))
										AND (lpm.status IS NULL OR lpm.status = '' OR lpm.status != 'cancelled')
										ORDER BY lpm.lp_index DESC, lpd.listorder";
				
				$detail_res = pg_query($conn, $payment_detail_qry);
				if($detail_res && pg_num_rows($detail_res) > 0) {
					echo '<table class="data-table" style="font-size:13px; width:100%;">';
					echo '<thead><tr>
							<th>S.No</th>
							<th>Payment ID</th>
							<th>Bill No</th>
							<th>Bill Date</th>
							<th>Patient</th>
							<th>Bill Total</th>
							<th style="text-align: right;">Payment Amount</th>
							<th>Cheque No</th>
							<th>Status</th>
						</tr></thead><tbody>';
					
					$detail_sno = 1;
					$detail_total = 0;
					$current_lp_index = '';
					while($detail_row = pg_fetch_object($detail_res)) {
						$detail_total += floatval($detail_row->amount);
						
						// Add separator for new payment group
						if($current_lp_index != '' && $current_lp_index != $detail_row->lp_index) {
							echo '<tr style="background-color:#f0f0f0;"><td colspan="9"></td></tr>';
						}
						$current_lp_index = $detail_row->lp_index;
						
						$status_display = ($detail_row->status == 'consolidated') ? '<span style="color:#FF9800; font-weight:bold;">Consolidated</span>' : '<span style="color:#2196F3; font-weight:bold;">Active</span>';
						
						echo '<tr>';
						echo '<td>'.$detail_sno++.'</td>';
						echo '<td>'.$detail_row->lp_index.'</td>';
						echo '<td>'.htmlspecialchars($detail_row->billno).'</td>';
						echo '<td>'.($detail_row->bill_date ? getdisplaydate($detail_row->bill_date) : '-').'</td>';
						echo '<td>'.htmlspecialchars($detail_row->patient ? $detail_row->patient : '-').'</td>';
						echo '<td align="right">&#8377; '.number_format(floatval($detail_row->bill_total), 2).'</td>';
						echo '<td align="right"><strong>&#8377; '.number_format($detail_row->amount, 2).'</strong></td>';
						echo '<td>'.htmlspecialchars($detail_row->cheque_no ? $detail_row->cheque_no : '-').'</td>';
						echo '<td>'.$status_display.'</td>';
						echo '</tr>';
					}
					
					echo '<tr style="background-color:#c8e6c9; font-weight:bold;">
							<td colspan="6" align="right">Total ('.$detail_sno-1.' bills):</td>
							<td align="right">&#8377; '.number_format($detail_total, 2).'</td>
							<td colspan="2"></td>
						</tr>';
					echo '</tbody></table>';
				} else {
					echo '<p style="text-align:center; padding:20px; color:#666;">No bill details found for this payment.</p>';
				}
			}
		} else {
			echo '<p style="text-align:center; padding:20px; color:#666;">No payment records found for this scheme.</p>';
		}
	}
	
	else {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid request type.</p>';
	}
?>

