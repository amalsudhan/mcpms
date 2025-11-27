<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
	if($_REQUEST['pstr'])
	{
		$encripted_menuidies=$_REQUEST['pstr'];
		$_SESSION['menuidmaincash']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidmaincash'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	
	// Get date range from POST
	$date_from=isset($_POST['dated_from']) && trim($_POST['dated_from']) ? test_input($_POST['dated_from']) : '';
	$date_to=isset($_POST['dated_to']) && trim($_POST['dated_to']) ? test_input($_POST['dated_to']) : '';
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	// Initialize data arrays
	$daily_receipts = array();
	$daily_expenses = array();
	$daily_collections = array();
	$daily_close_status = array();
	$opening_balance_data = array();
	$scheme_payments = array();
	$scheme_amount_receipts = array();
	$summary_data = array();
	
	// Fetch data if dates are provided
	if($db_from && $db_to) {
		// Store dates in session for Excel export
		$_SESSION['maincash_dashboard_date_from'] = $date_from;
		$_SESSION['maincash_dashboard_date_to'] = $date_to;
		$_SESSION['maincash_dashboard_db_from'] = $db_from;
		$_SESSION['maincash_dashboard_db_to'] = $db_to;
		
		// 1. Daily Receipts Summary
		$receipts_qry = "SELECT rdate, 
							COALESCE(SUM(CASE WHEN rtype='Cash' THEN amount ELSE 0 END), 0) as cash_amount,
							COALESCE(SUM(CASE WHEN rtype='Cheque' AND status='Cleared' THEN amount ELSE 0 END), 0) as cheque_cleared,
							COALESCE(SUM(CASE WHEN rtype='Cheque' AND status='pending' THEN amount ELSE 0 END), 0) as cheque_pending,
							COALESCE(SUM(CASE WHEN rtype IN ('Rtgs','Neft') THEN amount ELSE 0 END), 0) as rtgs_neft,
							COALESCE(SUM(amount), 0) as total_receipts,
							COUNT(*) as receipt_count
						FROM accounts.daily_receipt_d 
						WHERE rdate >= '$db_from' AND rdate <= '$db_to' 
						AND status != 'cancelled'
						GROUP BY rdate
						ORDER BY rdate DESC";
		$receipts_res = pg_query($conn, $receipts_qry);
		if($receipts_res) {
			while($row = pg_fetch_object($receipts_res)) {
				$daily_receipts[] = array(
					'date' => $row->rdate,
					'cash' => floatval($row->cash_amount),
					'cheque_cleared' => floatval($row->cheque_cleared),
					'cheque_pending' => floatval($row->cheque_pending),
					'rtgs_neft' => floatval($row->rtgs_neft),
					'total' => floatval($row->total_receipts),
					'count' => intval($row->receipt_count)
				);
			}
		}
		
		// 2. Daily Expenses Summary
		$expenses_qry = "SELECT edate,
							COALESCE(SUM(CASE WHEN etype='Main' THEN amount ELSE 0 END), 0) as main_expense,
							COALESCE(SUM(CASE WHEN etype='Petty' THEN amount ELSE 0 END), 0) as petty_expense,
							COALESCE(SUM(CASE WHEN etype='Refund' THEN amount ELSE 0 END), 0) as refund_expense,
							COALESCE(SUM(amount), 0) as total_expenses,
							COUNT(*) as expense_count
						FROM accounts.daily_expense_d 
						WHERE edate >= '$db_from' AND edate <= '$db_to'
						GROUP BY edate
						ORDER BY edate DESC";
		$expenses_res = pg_query($conn, $expenses_qry);
		if($expenses_res) {
			while($row = pg_fetch_object($expenses_res)) {
				$daily_expenses[] = array(
					'date' => $row->edate,
					'main' => floatval($row->main_expense),
					'petty' => floatval($row->petty_expense),
					'refund' => floatval($row->refund_expense),
					'total' => floatval($row->total_expenses),
					'count' => intval($row->expense_count)
				);
			}
		}
		
		// 3. Daily Collections Summary
		$collections_qry = "SELECT collection_date,
								COALESCE(SUM(amount), 0) as total_collection,
								COUNT(DISTINCT counter_index) as counter_count,
								COUNT(*) as collection_count
							FROM accounts.daily_collection 
							WHERE collection_date >= '$db_from' AND collection_date <= '$db_to'
							GROUP BY collection_date
							ORDER BY collection_date DESC";
		$collections_res = pg_query($conn, $collections_qry);
		if($collections_res) {
			while($row = pg_fetch_object($collections_res)) {
				$daily_collections[] = array(
					'date' => $row->collection_date,
					'total' => floatval($row->total_collection),
					'counter_count' => intval($row->counter_count),
					'count' => intval($row->collection_count)
				);
			}
		}
		
		// 4. Daily Close Status
		$close_qry = "SELECT cdate,
							COALESCE(SUM(shift1 + shift2 + shift3 + shift4), 0) as total_closed,
							COUNT(DISTINCT counter_id) as counter_count
						FROM accounts.daily_collection_d 
						WHERE cdate >= '$db_from' AND cdate <= '$db_to'
						GROUP BY cdate
						ORDER BY cdate DESC";
		$close_res = pg_query($conn, $close_qry);
		if($close_res) {
			while($row = pg_fetch_object($close_res)) {
				$daily_close_status[] = array(
					'date' => $row->cdate,
					'total' => floatval($row->total_closed),
					'counter_count' => intval($row->counter_count)
				);
			}
		}
		
		// 5. Opening/Closing Balance
		$balance_qry = "SELECT c_date,
							COALESCE(opening_bal, 0) as opening_bal,
							COALESCE(sales_tot_amount, 0) as sales,
							COALESCE(cash_recp_amount, 0) as cash_receipts,
							COALESCE(exp_tot_amount, 0) as expenses,
							COALESCE(closing_bal, 0) as closing_bal
						FROM accounts.opening_balance 
						WHERE c_date >= '$db_from' AND c_date <= '$db_to'
						ORDER BY c_date DESC";
		$balance_res = pg_query($conn, $balance_qry);
		if($balance_res) {
			while($row = pg_fetch_object($balance_res)) {
				$opening_balance_data[] = array(
					'date' => $row->c_date,
					'opening' => floatval($row->opening_bal),
					'sales' => floatval($row->sales),
					'cash_receipts' => floatval($row->cash_receipts),
					'expenses' => floatval($row->expenses),
					'closing' => floatval($row->closing_bal)
				);
			}
		}
		
		// 6. Scheme-wise Payments (Active and Consolidated)
		// Active Payments (status = 'active' or not cancelled)
		$scheme_pay_qry = "SELECT lpm.scheme_index,
								COALESCE(cm.cname, 'Unknown') as scheme_name,
								COALESCE(SUM(CASE WHEN lpm.status = 'active' OR (lpm.status IS NULL OR lpm.status = '' OR lpm.status != 'cancelled') THEN lpm.total ELSE 0 END), 0) as active_payment,
								COALESCE(SUM(CASE WHEN lpm.status = 'consolidated' THEN lpm.total ELSE 0 END), 0) as consolidated_payment,
								COALESCE(SUM(lpm.total), 0) as total_payment,
								COUNT(*) as payment_count
							FROM counter.lp_payment_m lpm
							LEFT JOIN parameter.lp_customer_m cm ON lpm.scheme_index = cm.customer_index
							WHERE (lpm.created::date >= '$db_from' OR lpm.cheque_date >= '$db_from' OR (lpm.created IS NULL AND lpm.cheque_date IS NULL))
							AND (lpm.created::date <= '$db_to' OR lpm.cheque_date <= '$db_to' OR (lpm.created IS NULL AND lpm.cheque_date IS NULL))
							AND (lpm.status IS NULL OR lpm.status = '' OR lpm.status != 'cancelled')
							GROUP BY lpm.scheme_index, cm.cname
							HAVING COALESCE(SUM(lpm.total), 0) > 0
							ORDER BY total_payment DESC";
		$scheme_pay_res = pg_query($conn, $scheme_pay_qry);
		if($scheme_pay_res) {
			while($row = pg_fetch_object($scheme_pay_res)) {
				$scheme_payments[] = array(
					'scheme_id' => $row->scheme_index,
					'scheme_name' => $row->scheme_name,
					'active' => floatval($row->active_payment),
					'consolidated' => floatval($row->consolidated_payment),
					'total' => floatval($row->total_payment),
					'count' => intval($row->payment_count)
				);
			}
		}
		
		// 7. Scheme Amount Receipts
		$scheme_amt_qry = "SELECT effective_date,
								COALESCE(SUM(CASE WHEN scheme_type=1 THEN amount ELSE 0 END), 0) as local_purchase,
								COALESCE(SUM(CASE WHEN scheme_type=2 THEN amount ELSE 0 END), 0) as poor_patient,
								COALESCE(SUM(amount), 0) as total_amount,
								COUNT(*) as receipt_count
							FROM counter.scheme_amount_receipt 
							WHERE effective_date >= '$db_from' AND effective_date <= '$db_to'
							AND cancel_flag != 1
							GROUP BY effective_date
							ORDER BY effective_date DESC";
		$scheme_amt_res = pg_query($conn, $scheme_amt_qry);
		if($scheme_amt_res) {
			while($row = pg_fetch_object($scheme_amt_res)) {
				$scheme_amount_receipts[] = array(
					'date' => $row->effective_date,
					'local_purchase' => floatval($row->local_purchase),
					'poor_patient' => floatval($row->poor_patient),
					'total' => floatval($row->total_amount),
					'count' => intval($row->receipt_count)
				);
			}
		}
		
		// 8. Overall Summary
		$total_receipts = 0;
		$total_expenses = 0;
		$total_collections = 0;
		$total_close = 0;
		$total_scheme_payments = 0;
		$total_scheme_amounts = 0;
		$total_active_payments = 0;
		$total_consolidated_payments = 0;
		
		foreach($daily_receipts as $r) $total_receipts += $r['total'];
		foreach($daily_expenses as $e) $total_expenses += $e['total'];
		foreach($daily_collections as $c) $total_collections += $c['total'];
		foreach($daily_close_status as $cs) $total_close += $cs['total'];
		foreach($scheme_payments as $sp) {
			$total_scheme_payments += $sp['total'];
			$total_active_payments += $sp['active'];
			$total_consolidated_payments += $sp['consolidated'];
		}
		foreach($scheme_amount_receipts as $sa) $total_scheme_amounts += $sa['total'];
		
		$summary_data = array(
			'total_receipts' => $total_receipts,
			'total_expenses' => $total_expenses,
			'total_collections' => $total_collections,
			'total_close' => $total_close,
			'total_scheme_payments' => $total_scheme_payments,
			'total_scheme_amounts' => $total_scheme_amounts,
			'total_active_payments' => $total_active_payments,
			'total_consolidated_payments' => $total_consolidated_payments
		);
	}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Main Cash Dashboard - Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall() {
			window.parent.location.href='main_cash_dashboard.php';
		}
		
		function fullvalid() {
			var date1s = document.getElementById("dated_from").value;
			var date2s = document.getElementById("dated_to").value;
			
			if(!document.getElementById("dated_from").value) {
				alert("Please Select From Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			else if(!document.getElementById("dated_to").value) {
				alert("Please Select To Date");
				document.getElementById("dated_to").focus();
				return false;
			}
			
			if(date1s && date2s) {
				dateFirst = date1s.split('/');
				dateSecond = date2s.split('/');
				var D1 = new Date(dateFirst[2], dateFirst[1]-1, dateFirst[0]);
				var D2 = new Date(dateSecond[2], dateSecond[1]-1, dateSecond[0]);
				
				if(D1 > D2) {
					alert("Please Enter A Valid Date Range. From Date should be less than or equal to To Date");
					document.getElementById("dated_from").focus();
					return false;
				}
			}
			return true;
		}
		
		function showReceiptDetails(date, dateFrom, dateTo) {
			try {
				// Check if jQuery is available
				if(typeof jQuery === 'undefined' && typeof $ === 'undefined') {
					alert('jQuery is not loaded. Please refresh the page.');
					console.error('jQuery is not available');
					return;
				}
				
				var modal = document.getElementById('detailModal');
				var loading = document.getElementById('modalLoading');
				var content = document.getElementById('modalDetailsContent');
				var title = document.getElementById('modalTitle');
				
				if(!modal || !loading || !content || !title) {
					alert('Modal elements not found. Please refresh the page.');
					console.error('Missing modal elements:', {modal: !!modal, loading: !!loading, content: !!content, title: !!title});
					return;
				}
				
				// Show modal and loading
				modal.style.display = 'block';
				modal.classList.add('show');
				loading.style.display = 'block';
				loading.classList.remove('hidden');
				content.style.display = 'none';
				title.innerHTML = 'Receipt Details - ' + date;
				
				var $ = jQuery || window.$;
				$.ajax({
					url: 'main_cash_dashboard_details.php',
					type: 'POST',
					data: {
						type: 'receipts',
						date: date,
						date_from: dateFrom,
						date_to: dateTo
					},
					success: function(response) {
						if(!response || response.trim() === '') {
							loading.style.display = 'none';
							content.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">No data available for the selected criteria.</p>';
							content.style.display = 'block';
							return;
						}
						loading.style.display = 'none';
						loading.classList.add('hidden');
						content.innerHTML = response;
						content.style.display = 'block';
					},
					error: function(xhr, status, error) {
						loading.style.display = 'none';
						var errorMsg = 'Error loading details. ';
						if(xhr.responseText) {
							errorMsg += 'Response: ' + xhr.responseText.substring(0, 200);
						} else {
							errorMsg += 'Status: ' + status + ', Error: ' + error;
						}
						content.innerHTML = '<p style="text-align:center; padding:20px; color:red;">' + errorMsg + '</p>';
						content.style.display = 'block';
						console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
					}
				});
			} catch(e) {
				alert('Error: ' + e.message);
				console.error('Error in showReceiptDetails:', e);
			}
		}
		
		function showExpenseDetails(date, dateFrom, dateTo) {
			try {
				if(typeof jQuery === 'undefined' && typeof $ === 'undefined') {
					alert('jQuery is not loaded. Please refresh the page.');
					return;
				}
				
				var modal = document.getElementById('detailModal');
				var loading = document.getElementById('modalLoading');
				var content = document.getElementById('modalDetailsContent');
				var title = document.getElementById('modalTitle');
				
				if(!modal || !loading || !content || !title) {
					alert('Modal elements not found. Please refresh the page.');
					return;
				}
				
				modal.style.display = 'block';
				modal.classList.add('show');
				loading.style.display = 'block';
				loading.classList.remove('hidden');
				content.style.display = 'none';
				title.innerHTML = 'Expense Details - ' + date;
				
				var $ = jQuery || window.$;
				$.ajax({
					url: 'main_cash_dashboard_details.php',
					type: 'POST',
					data: {
						type: 'expenses',
						date: date,
						date_from: dateFrom,
						date_to: dateTo
					},
					success: function(response) {
						if(!response || response.trim() === '') {
							loading.style.display = 'none';
							content.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">No data available for the selected criteria.</p>';
							content.style.display = 'block';
							return;
						}
						loading.style.display = 'none';
						loading.classList.add('hidden');
						content.innerHTML = response;
						content.style.display = 'block';
					},
					error: function(xhr, status, error) {
						loading.style.display = 'none';
						var errorMsg = 'Error loading details. ';
						if(xhr.responseText) {
							errorMsg += 'Response: ' + xhr.responseText.substring(0, 200);
						} else {
							errorMsg += 'Status: ' + status + ', Error: ' + error;
						}
						content.innerHTML = '<p style="text-align:center; padding:20px; color:red;">' + errorMsg + '</p>';
						content.style.display = 'block';
						console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
					}
				});
			} catch(e) {
				alert('Error: ' + e.message);
				console.error('Error in showExpenseDetails:', e);
			}
		}
		
		function showCollectionDetails(date, dateFrom, dateTo) {
			try {
				if(typeof jQuery === 'undefined' && typeof $ === 'undefined') {
					alert('jQuery is not loaded. Please refresh the page.');
					return;
				}
				
				var modal = document.getElementById('detailModal');
				var loading = document.getElementById('modalLoading');
				var content = document.getElementById('modalDetailsContent');
				var title = document.getElementById('modalTitle');
				
				if(!modal || !loading || !content || !title) {
					alert('Modal elements not found. Please refresh the page.');
					return;
				}
				
				modal.style.display = 'block';
				modal.classList.add('show');
				loading.style.display = 'block';
				loading.classList.remove('hidden');
				content.style.display = 'none';
				title.innerHTML = 'Collection Details (Counter & Shift-wise) - ' + date;
				
				var $ = jQuery || window.$;
				$.ajax({
					url: 'main_cash_dashboard_details.php',
					type: 'POST',
					data: {
						type: 'collections',
						date: date,
						date_from: dateFrom,
						date_to: dateTo
					},
					success: function(response) {
						if(!response || response.trim() === '') {
							loading.style.display = 'none';
							content.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">No data available for the selected criteria.</p>';
							content.style.display = 'block';
							return;
						}
						loading.style.display = 'none';
						loading.classList.add('hidden');
						content.innerHTML = response;
						content.style.display = 'block';
					},
					error: function(xhr, status, error) {
						loading.style.display = 'none';
						var errorMsg = 'Error loading details. ';
						if(xhr.responseText) {
							errorMsg += 'Response: ' + xhr.responseText.substring(0, 200);
						} else {
							errorMsg += 'Status: ' + status + ', Error: ' + error;
						}
						content.innerHTML = '<p style="text-align:center; padding:20px; color:red;">' + errorMsg + '</p>';
						content.style.display = 'block';
						console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
					}
				});
			} catch(e) {
				alert('Error: ' + e.message);
				console.error('Error in showCollectionDetails:', e);
			}
		}
		
		function showPaymentDetails(schemeId, schemeName, dateFrom, dateTo) {
			try {
				if(typeof jQuery === 'undefined' && typeof $ === 'undefined') {
					alert('jQuery is not loaded. Please refresh the page.');
					return;
				}
				
				var modal = document.getElementById('detailModal');
				var loading = document.getElementById('modalLoading');
				var content = document.getElementById('modalDetailsContent');
				var title = document.getElementById('modalTitle');
				
				if(!modal || !loading || !content || !title) {
					alert('Modal elements not found. Please refresh the page.');
					return;
				}
				
				modal.style.display = 'block';
				modal.classList.add('show');
				loading.style.display = 'block';
				loading.classList.remove('hidden');
				content.style.display = 'none';
				title.innerHTML = 'Payment Details - ' + schemeName;
				
				var $ = jQuery || window.$;
				$.ajax({
					url: 'main_cash_dashboard_details.php',
					type: 'POST',
					data: {
						type: 'payments',
						scheme_id: schemeId,
						scheme_name: schemeName,
						date_from: dateFrom,
						date_to: dateTo
					},
					success: function(response) {
						if(!response || response.trim() === '') {
							loading.style.display = 'none';
							content.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">No data available for the selected criteria.</p>';
							content.style.display = 'block';
							return;
						}
						loading.style.display = 'none';
						loading.classList.add('hidden');
						content.innerHTML = response;
						content.style.display = 'block';
					},
					error: function(xhr, status, error) {
						loading.style.display = 'none';
						var errorMsg = 'Error loading details. ';
						if(xhr.responseText) {
							errorMsg += 'Response: ' + xhr.responseText.substring(0, 200);
						} else {
							errorMsg += 'Status: ' + status + ', Error: ' + error;
						}
						content.innerHTML = '<p style="text-align:center; padding:20px; color:red;">' + errorMsg + '</p>';
						content.style.display = 'block';
						console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
					}
				});
			} catch(e) {
				alert('Error: ' + e.message);
				console.error('Error in showPaymentDetails:', e);
			}
		}
		
		function showCloseDetails(date, dateFrom, dateTo) {
			try {
				if(typeof jQuery === 'undefined' && typeof $ === 'undefined') {
					alert('jQuery is not loaded. Please refresh the page.');
					return;
				}
				
				var modal = document.getElementById('detailModal');
				var loading = document.getElementById('modalLoading');
				var content = document.getElementById('modalDetailsContent');
				var title = document.getElementById('modalTitle');
				
				if(!modal || !loading || !content || !title) {
					alert('Modal elements not found. Please refresh the page.');
					return;
				}
				
				modal.style.display = 'block';
				modal.classList.add('show');
				loading.style.display = 'block';
				loading.classList.remove('hidden');
				content.style.display = 'none';
				title.innerHTML = 'Daily Close Details (Counter & Shift-wise) - ' + date;
				
				var $ = jQuery || window.$;
				$.ajax({
					url: 'main_cash_dashboard_details.php',
					type: 'POST',
					data: {
						type: 'close',
						date: date,
						date_from: dateFrom,
						date_to: dateTo
					},
					success: function(response) {
						if(!response || response.trim() === '') {
							loading.style.display = 'none';
							content.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">No data available for the selected criteria.</p>';
							content.style.display = 'block';
							return;
						}
						loading.style.display = 'none';
						loading.classList.add('hidden');
						content.innerHTML = response;
						content.style.display = 'block';
					},
					error: function(xhr, status, error) {
						loading.style.display = 'none';
						var errorMsg = 'Error loading details. ';
						if(xhr.responseText) {
							errorMsg += 'Response: ' + xhr.responseText.substring(0, 200);
						} else {
							errorMsg += 'Status: ' + status + ', Error: ' + error;
						}
						content.innerHTML = '<p style="text-align:center; padding:20px; color:red;">' + errorMsg + '</p>';
						content.style.display = 'block';
						console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
					}
				});
			} catch(e) {
				alert('Error: ' + e.message);
				console.error('Error in showCloseDetails:', e);
			}
		}
		
		function closeModal() {
			var modal = document.getElementById('detailModal');
			if(modal) {
				modal.style.display = 'none';
				modal.classList.remove('show');
			}
		}
		
		window.onclick = function(event) {
			var modal = document.getElementById('detailModal');
			if (event.target == modal) {
				closeModal();
			}
		}
	</script>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory {
		color:red;
	}
	.dashboard-stat {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		border: 2px solid #667eea;
		border-radius: 10px;
		padding: 20px;
		margin: 10px 0;
		text-align: center;
		box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		color: white;
	}
	.dashboard-stat h3 {
		margin: 5px 0;
		color: white;
		font-size: 18px;
		font-weight: normal;
	}
	.dashboard-stat .amount {
		font-size: 36px;
		font-weight: bold;
		color: white;
		margin: 10px 0;
		text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
	}
	.stat-card {
		background: white;
		border: 1px solid #ddd;
		border-radius: 8px;
		padding: 15px;
		margin: 10px 0;
		box-shadow: 0 2px 5px rgba(0,0,0,0.1);
	}
	.stat-card h4 {
		margin: 0 0 10px 0;
		color: #333;
		font-size: 16px;
		border-bottom: 2px solid #4CAF50;
		padding-bottom: 5px;
	}
	.data-table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 10px;
		font-size: 13px;
	}
	.data-table th {
		background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
		color: white;
		padding: 10px;
		text-align: left;
		border: 1px solid #ddd;
		font-weight: bold;
	}
	.data-table td {
		padding: 8px;
		border: 1px solid #ddd;
	}
	.data-table tr:nth-child(even) {
		background-color: #f8f9fa;
	}
	.data-table tr:hover {
		background-color: #e3f2fd;
	}
	.amount-cell {
		text-align: right;
		font-weight: bold;
		color: #2E7D32;
	}
	.chart-container {
		margin: 20px 0;
		padding: 20px;
		background: white;
		border-radius: 10px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	}
	.summary-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
		gap: 15px;
		margin: 20px 0;
	}
	.summary-item {
		background: white;
		border-left: 4px solid #4CAF50;
		padding: 15px;
		border-radius: 5px;
		box-shadow: 0 2px 5px rgba(0,0,0,0.1);
	}
	.summary-item h5 {
		margin: 0 0 10px 0;
		color: #666;
		font-size: 14px;
	}
	.summary-item .value {
		font-size: 24px;
		font-weight: bold;
		color: #2E7D32;
	}
	.clickable-row {
		cursor: pointer;
	}
	.clickable-row:hover {
		background-color: #e3f2fd !important;
		transform: scale(1.01);
		transition: all 0.2s;
	}
	/* Modal Styles */
	.modal {
		display: none;
		position: fixed;
		z-index: 10000;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto;
		background-color: rgba(0,0,0,0.5);
	}
	.modal.show {
		display: block !important;
	}
	.modal-content {
		background-color: #fefefe;
		margin: 5% auto;
		padding: 0;
		border: 1px solid #888;
		width: 90%;
		max-width: 1400px;
		border-radius: 10px;
		box-shadow: 0 4px 20px rgba(0,0,0,0.3);
		max-height: 85vh;
		display: flex;
		flex-direction: column;
	}
	.modal-header {
		padding: 20px;
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		border-radius: 10px 10px 0 0;
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
	.modal-header h2 {
		margin: 0;
		font-size: 22px;
	}
	.close {
		color: white;
		font-size: 28px;
		font-weight: bold;
		cursor: pointer;
		background: rgba(255,255,255,0.2);
		border-radius: 50%;
		width: 35px;
		height: 35px;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s;
	}
	.close:hover,
	.close:focus {
		background: rgba(255,255,255,0.3);
		transform: rotate(90deg);
	}
	.modal-body {
		padding: 20px;
		overflow-y: auto;
		flex: 1;
	}
	.loading-spinner {
		text-align: center;
		padding: 40px;
		display: block;
	}
	.loading-spinner.hidden {
		display: none !important;
	}
	.spinner {
		border: 4px solid #f3f3f3;
		border-top: 4px solid #667eea;
		border-radius: 50%;
		width: 40px;
		height: 40px;
		animation: spin 1s linear infinite;
		margin: 0 auto;
	}
	@keyframes spin {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
?>
<br><br><br><br>
<form id="frm" name="frm" method="post" action="">
<?php
if($flagfunc) {
?>
	<table width="95%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td align="center"><b>Main Cash Management Dashboard</b></td>
		</tr>
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<table width="100%">
						<tr>
							<td colspan="4"><legend>Date Range Selection</legend></td>
						</tr>
						<tr>
							<td width="15%" align="left">From Date <span class="mandatory">*</span></td>
							<td width="3%">:</td>
							<td width="35%">
								<input type="text" name="dated_from" id="dated_from" 
									value="<?php echo $date_from ? $date_from : $curnt_date; ?>" 
									class="textboxsmall1" onBlur="checkDate(this);" 
									autofocus="autofocus" maxlength="10">
								<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
								<script type="text/javascript">
								Calendar.setup({
									inputField : "dated_from",
									ifFormat : "%d/%m/%Y",
									button : "cal1"
								}); 
								</script>
							</td>
							<td width="47%">&nbsp;</td>
						</tr>
						<tr>
							<td width="15%" align="left">To Date <span class="mandatory">*</span></td>
							<td width="3%">:</td>
							<td width="35%">
								<input type="text" name="dated_to" id="dated_to" 
									value="<?php echo $date_to ? $date_to : $curnt_date; ?>" 
									class="textboxsmall1" onBlur="checkDate(this);" maxlength="10">
								<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
								<script type="text/javascript">
								Calendar.setup({
									inputField : "dated_to",
									ifFormat : "%d/%m/%Y",
									button : "cal2"
								}); 
								</script>
							</td>
							<td width="47%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td></td>
							<td align="left">
								<input type="submit" name="butn_show" id="butn_show" 
									class="button1m" value="Show" onClick="return fullvalid();"/>
								<input type="reset" name="butn_clear" id="butn_clear" 
									class="button1m" value="Clear" onClick="return resetall();"/>
							</td>
							<td>&nbsp;</td>
						</tr>
					</table>
				</fieldset>
			</td>
		</tr>
		
		<?php if($db_from && $db_to) { ?>
		
		<!-- Overall Summary -->
		<tr>
			<td>
				<div class="summary-grid">
					<div class="summary-item">
						<h5>Total Receipts</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_receipts'], 2); ?></div>
					</div>
					<div class="summary-item">
						<h5>Total Expenses</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_expenses'], 2); ?></div>
					</div>
					<div class="summary-item">
						<h5>Total Collections</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_collections'], 2); ?></div>
					</div>
					<div class="summary-item">
						<h5>Total Closed</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_close'], 2); ?></div>
					</div>
					<div class="summary-item">
						<h5>Scheme Payments (Total)</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_scheme_payments'], 2); ?></div>
					</div>
					<div class="summary-item" style="border-left-color: #2196F3;">
						<h5>Active Payments</h5>
						<div class="value" style="color: #2196F3;">&#8377; <?php echo number_format($summary_data['total_active_payments'], 2); ?></div>
					</div>
					<div class="summary-item" style="border-left-color: #FF9800;">
						<h5>Consolidated Payments</h5>
						<div class="value" style="color: #FF9800;">&#8377; <?php echo number_format($summary_data['total_consolidated_payments'], 2); ?></div>
					</div>
					<div class="summary-item">
						<h5>Scheme Amounts</h5>
						<div class="value">&#8377; <?php echo number_format($summary_data['total_scheme_amounts'], 2); ?></div>
					</div>
				</div>
			</td>
		</tr>
		
		<!-- Daily Receipts Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Daily Receipts Summary</h4>
					<?php if(count($daily_receipts) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Cash</th>
									<th style="text-align: right;">Cheque (Cleared)</th>
									<th style="text-align: right;">Cheque (Pending)</th>
									<th style="text-align: right;">RTGS/NEFT</th>
									<th style="text-align: right;">Total</th>
									<th>Count</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$receipts_total = 0;
								foreach($daily_receipts as $rec) { 
									$receipts_total += $rec['total'];
									$rec_date_display = getdisplaydate($rec['date']);
								?>
								<tr class="clickable-row" onclick="showReceiptDetails('<?php echo $rec['date']; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')" title="Click to view detailed receipts">
									<td><?php echo $rec_date_display; ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($rec['cash'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($rec['cheque_cleared'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($rec['cheque_pending'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($rec['rtgs_neft'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($rec['total'], 2); ?></td>
									<td><?php echo $rec['count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td>Total</td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_receipts, 'cash')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_receipts, 'cheque_cleared')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_receipts, 'cheque_pending')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_receipts, 'rtgs_neft')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($receipts_total, 2); ?></td>
									<td><?php echo array_sum(array_column($daily_receipts, 'count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No receipt data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Daily Expenses Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Daily Expenses Summary</h4>
					<?php if(count($daily_expenses) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Main</th>
									<th style="text-align: right;">Petty</th>
									<th style="text-align: right;">Refund</th>
									<th style="text-align: right;">Total</th>
									<th>Count</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$expenses_total = 0;
								foreach($daily_expenses as $exp) { 
									$expenses_total += $exp['total'];
									$exp_date_display = getdisplaydate($exp['date']);
								?>
								<tr class="clickable-row" onclick="showExpenseDetails('<?php echo $exp['date']; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')" title="Click to view detailed expenses">
									<td><?php echo $exp_date_display; ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($exp['main'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($exp['petty'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($exp['refund'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($exp['total'], 2); ?></td>
									<td><?php echo $exp['count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #ffcdd2; font-weight: bold;">
									<td>Total</td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_expenses, 'main')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_expenses, 'petty')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($daily_expenses, 'refund')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($expenses_total, 2); ?></td>
									<td><?php echo array_sum(array_column($daily_expenses, 'count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No expense data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Daily Collections Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Daily Collections Summary</h4>
					<?php if(count($daily_collections) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Total Collection</th>
									<th>Counters</th>
									<th>Collection Count</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$collections_total = 0;
								foreach($daily_collections as $col) { 
									$collections_total += $col['total'];
									$col_date_display = getdisplaydate($col['date']);
								?>
								<tr class="clickable-row" onclick="showCollectionDetails('<?php echo $col['date']; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')" title="Click to view counter & shift-wise details">
									<td><?php echo $col_date_display; ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($col['total'], 2); ?></td>
									<td><?php echo $col['counter_count']; ?></td>
									<td><?php echo $col['count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td>Total</td>
									<td class="amount-cell">&#8377; <?php echo number_format($collections_total, 2); ?></td>
									<td><?php echo array_sum(array_column($daily_collections, 'counter_count')); ?></td>
									<td><?php echo array_sum(array_column($daily_collections, 'count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No collection data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Daily Close Status Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Daily Close Status</h4>
					<?php if(count($daily_close_status) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Total Closed</th>
									<th>Counters Closed</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$close_total = 0;
								foreach($daily_close_status as $cs) { 
									$close_total += $cs['total'];
									$cs_date_display = getdisplaydate($cs['date']);
								?>
								<tr class="clickable-row" onclick="showCloseDetails('<?php echo $cs['date']; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')" title="Click to view counter & shift-wise close details">
									<td><?php echo $cs_date_display; ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($cs['total'], 2); ?></td>
									<td><?php echo $cs['counter_count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td>Total</td>
									<td class="amount-cell">&#8377; <?php echo number_format($close_total, 2); ?></td>
									<td><?php echo array_sum(array_column($daily_close_status, 'counter_count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No close data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Opening/Closing Balance Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Opening/Closing Balance</h4>
					<?php if(count($opening_balance_data) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Opening</th>
									<th style="text-align: right;">Sales</th>
									<th style="text-align: right;">Cash Receipts</th>
									<th style="text-align: right;">Expenses</th>
									<th style="text-align: right;">Closing</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($opening_balance_data as $bal) { ?>
								<tr>
									<td><?php echo getdisplaydate($bal['date']); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($bal['opening'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($bal['sales'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($bal['cash_receipts'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($bal['expenses'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($bal['closing'], 2); ?></td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No balance data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Scheme Payments Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Scheme-wise Payments (Active & Consolidated)</h4>
					<?php if(count($scheme_payments) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>S.No</th>
									<th>Scheme Name</th>
									<th style="text-align: right;">Active</th>
									<th style="text-align: right;">Consolidated</th>
									<th style="text-align: right;">Total Payment</th>
									<th>Payment Count</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$sno = 1;
								$scheme_pay_total = 0;
								$active_total = 0;
								$consolidated_total = 0;
								foreach($scheme_payments as $sp) { 
									$scheme_pay_total += $sp['total'];
									$active_total += $sp['active'];
									$consolidated_total += $sp['consolidated'];
									$scheme_name_attr = htmlspecialchars($sp['scheme_name'], ENT_QUOTES);
								?>
								<tr class="clickable-row" onclick="showPaymentDetails('<?php echo $sp['scheme_id']; ?>', '<?php echo $scheme_name_attr; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')" title="Click to view detailed payments">
									<td><?php echo $sno++; ?></td>
									<td><?php echo htmlspecialchars($sp['scheme_name']); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sp['active'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sp['consolidated'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sp['total'], 2); ?></td>
									<td><?php echo $sp['count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td colspan="2" style="text-align: right;">Total:</td>
									<td class="amount-cell">&#8377; <?php echo number_format($active_total, 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($consolidated_total, 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($scheme_pay_total, 2); ?></td>
									<td><?php echo array_sum(array_column($scheme_payments, 'count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No scheme payment data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<!-- Scheme Amount Receipts Section -->
		<tr>
			<td>
				<div class="stat-card">
					<h4>Scheme Amount Receipts</h4>
					<?php if(count($scheme_amount_receipts) > 0) { ?>
						<table class="data-table">
							<thead>
								<tr>
									<th>Date</th>
									<th style="text-align: right;">Local Purchase</th>
									<th style="text-align: right;">Poor Patient</th>
									<th style="text-align: right;">Total</th>
									<th>Count</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$scheme_amt_total = 0;
								foreach($scheme_amount_receipts as $sa) { 
									$scheme_amt_total += $sa['total'];
								?>
								<tr>
									<td><?php echo getdisplaydate($sa['date']); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sa['local_purchase'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sa['poor_patient'], 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($sa['total'], 2); ?></td>
									<td><?php echo $sa['count']; ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td>Total</td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($scheme_amount_receipts, 'local_purchase')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format(array_sum(array_column($scheme_amount_receipts, 'poor_patient')), 2); ?></td>
									<td class="amount-cell">&#8377; <?php echo number_format($scheme_amt_total, 2); ?></td>
									<td><?php echo array_sum(array_column($scheme_amount_receipts, 'count')); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">No scheme amount receipt data found for the selected period.</p>
					<?php } ?>
				</div>
			</td>
		</tr>
		
		<?php } ?>
	</table>
	
	<!-- Modal for Detailed Records -->
	<div id="detailModal" class="modal">
		<div class="modal-content">
			<div class="modal-header">
				<h2 id="modalTitle">Detailed Records</h2>
				<span class="close" onclick="closeModal()">&times;</span>
			</div>
			<div class="modal-body">
				<div id="modalLoading" class="loading-spinner">
					<div class="spinner"></div>
					<p>Loading details...</p>
				</div>
				<div id="modalDetailsContent" style="display:none;"></div>
			</div>
		</div>
	</div>
	
<?php 
} else {
	print("<script>alert('Not Sufficient Privilege!!');</script>");
}
?>
</form>
</body>
</html>


