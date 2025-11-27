<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	$conn=dbconnect();
	
	$scheme_id = isset($_POST['scheme_id']) ? intval($_POST['scheme_id']) : 0;
	$scheme_name = isset($_POST['scheme_name']) ? test_input($_POST['scheme_name']) : '';
	$date_from = isset($_POST['date_from']) ? test_input($_POST['date_from']) : '';
	$date_to = isset($_POST['date_to']) ? test_input($_POST['date_to']) : '';
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	if(!$db_from || !$db_to) {
		echo '<p style="text-align:center; padding:20px; color:red;">Invalid date range.</p>';
		exit;
	}
	
	// Build query based on scheme_id
	if($scheme_id > 0) {
		// Specific scheme
		if($scheme_name == 'Cash Receipts') {
			$qry = "SELECT dr.receipt_index, dr.refno, dr.rtype, dr.rdate, dr.amount, 
						dr.particulars, dr.remarks, dr.status,
						COALESCE(cm.cname, '') as scheme_name
					FROM accounts.daily_receipt_d dr
					LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
					WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
					AND dr.status != 'cancelled' 
					AND dr.rtype = 'Cash'
					ORDER BY dr.rdate DESC, dr.receipt_index DESC";
		} else {
			$qry = "SELECT dr.receipt_index, dr.refno, dr.rtype, dr.rdate, dr.amount, 
						dr.particulars, dr.remarks, dr.status,
						COALESCE(cm.cname, '') as scheme_name
					FROM accounts.daily_receipt_d dr
					LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
					WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
					AND dr.status != 'cancelled' 
					AND dr.scheme_id = $scheme_id
					ORDER BY dr.rdate DESC, dr.receipt_index DESC";
		}
	} else {
		// No scheme (other types)
		$qry = "SELECT dr.receipt_index, dr.refno, dr.rtype, dr.rdate, dr.amount, 
					dr.particulars, dr.remarks, dr.status,
					COALESCE(cm.cname, '') as scheme_name
				FROM accounts.daily_receipt_d dr
				LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
				WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
				AND dr.status != 'cancelled' 
				AND (dr.scheme_id IS NULL OR dr.scheme_id = 0)
				AND dr.rtype != 'Cash'
				ORDER BY dr.rdate DESC, dr.receipt_index DESC";
	}
	
	$res = pg_query($conn, $qry);
	$total_amount = 0;
	$count = 0;
	
	if($res && pg_num_rows($res) > 0) {
		echo '<table class="detail-table">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>S.No</th>';
		echo '<th>Ref. No</th>';
		echo '<th>Date</th>';
		echo '<th>Type</th>';
		echo '<th>Scheme</th>';
		echo '<th>Particulars</th>';
		echo '<th>Remarks</th>';
		echo '<th>Status</th>';
		echo '<th style="text-align:right;">Amount (₹)</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';
		
		$sno = 1;
		while($row = pg_fetch_object($res)) {
			$total_amount += floatval($row->amount);
			$count++;
			echo '<tr>';
			echo '<td>' . $sno++ . '</td>';
			echo '<td>' . htmlspecialchars($row->refno ? $row->refno : '-') . '</td>';
			echo '<td>' . getdisplaydate($row->rdate) . '</td>';
			echo '<td>' . htmlspecialchars($row->rtype) . '</td>';
			echo '<td>' . htmlspecialchars($row->scheme_name ? $row->scheme_name : '-') . '</td>';
			echo '<td>' . htmlspecialchars($row->particulars ? $row->particulars : '-') . '</td>';
			echo '<td>' . htmlspecialchars($row->remarks ? $row->remarks : '-') . '</td>';
			echo '<td>' . htmlspecialchars($row->status) . '</td>';
			echo '<td style="text-align:right; font-weight:bold;">' . number_format($row->amount, 2) . '</td>';
			echo '</tr>';
		}
		
		echo '</tbody>';
		echo '<tfoot>';
		echo '<tr style="background-color:#c8e6c9; font-weight:bold;">';
		echo '<td colspan="8" style="text-align:right;">Total (' . $count . ' records):</td>';
		echo '<td style="text-align:right;">₹ ' . number_format($total_amount, 2) . '</td>';
		echo '</tr>';
		echo '</tfoot>';
		echo '</table>';
	} else {
		echo '<p style="text-align:center; padding:20px; color:#666;">No detailed records found for this scheme.</p>';
	}
?>
