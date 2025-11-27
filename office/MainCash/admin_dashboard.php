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
	
	// // Check if user has admin privileges (roleid 0 or 1 typically)
	// if($roleid > 1) {
	// 	print("<script>alert('Access Denied! Admin privileges required.');window.location.href='index.php';</script>");
	// 	exit;
	// }
	
	// Get date range from POST
	$date_from=isset($_POST['dated_from']) && trim($_POST['dated_from']) ? test_input($_POST['dated_from']) : '';
	$date_to=isset($_POST['dated_to']) && trim($_POST['dated_to']) ? test_input($_POST['dated_to']) : '';
	
	// Default to current month if not provided
	if(!$date_from) {
		$date_from = date('01/m/Y');
		$date_to = $curnt_date;
	}
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	// Initialize all data arrays
	$financial_summary = array();
	$sales_summary = array();
	$inventory_summary = array();
	$user_activity = array();
	$system_health = array();
	$module_stats = array();
	
	// Fetch data if dates are provided
	if($db_from && $db_to) {
		
		// ========== 1. FINANCIAL MODULE (MainCash) ==========
		// Total Receipts
		$receipts_qry = "SELECT COALESCE(SUM(amount), 0) as total_receipts,
							COUNT(*) as receipt_count,
							COALESCE(SUM(CASE WHEN rtype='Cash' THEN amount ELSE 0 END), 0) as cash_receipts,
							COALESCE(SUM(CASE WHEN rtype='Cheque' THEN amount ELSE 0 END), 0) as cheque_receipts
						FROM accounts.daily_receipt_d 
						WHERE rdate >= '$db_from' AND rdate <= '$db_to' 
						AND status != 'cancelled'";
		$receipts_res = pg_query($conn, $receipts_qry);
		$total_receipts = 0;
		$receipt_count = 0;
		if($receipts_res) {
			$row = pg_fetch_object($receipts_res);
			$total_receipts = floatval($row->total_receipts);
			$receipt_count = intval($row->receipt_count);
		}
		
		// Total Expenses
		$expenses_qry = "SELECT COALESCE(SUM(amount), 0) as total_expenses,
							COUNT(*) as expense_count
						FROM accounts.daily_expense_d 
						WHERE edate >= '$db_from' AND edate <= '$db_to'";
		$expenses_res = pg_query($conn, $expenses_qry);
		$total_expenses = 0;
		$expense_count = 0;
		if($expenses_res) {
			$row = pg_fetch_object($expenses_res);
			$total_expenses = floatval($row->total_expenses);
			$expense_count = intval($row->expense_count);
		}
		
		// Total Collections
		$collections_qry = "SELECT COALESCE(SUM(amount), 0) as total_collections,
								COUNT(*) as collection_count
							FROM accounts.daily_collection 
							WHERE collection_date >= '$db_from' AND collection_date <= '$db_to'";
		$collections_res = pg_query($conn, $collections_qry);
		$total_collections = 0;
		$collection_count = 0;
		if($collections_res) {
			$row = pg_fetch_object($collections_res);
			$total_collections = floatval($row->total_collections);
			$collection_count = intval($row->collection_count);
		}
		
		// Opening/Closing Balance
		$balance_qry = "SELECT COALESCE(SUM(opening_bal), 0) as total_opening,
							COALESCE(SUM(closing_bal), 0) as total_closing
						FROM accounts.opening_balance 
						WHERE c_date >= '$db_from' AND c_date <= '$db_to'";
		$balance_res = pg_query($conn, $balance_qry);
		$total_opening = 0;
		$total_closing = 0;
		if($balance_res) {
			$row = pg_fetch_object($balance_res);
			$total_opening = floatval($row->total_opening);
			$total_closing = floatval($row->total_closing);
		}
		
		$financial_summary = array(
			'total_receipts' => $total_receipts,
			'total_expenses' => $total_expenses,
			'total_collections' => $total_collections,
			'total_opening' => $total_opening,
			'total_closing' => $total_closing,
			'net_flow' => $total_receipts - $total_expenses,
			'receipt_count' => $receipt_count,
			'expense_count' => $expense_count,
			'collection_count' => $collection_count
		);
		
		// ========== 2. SALES MODULE (Counter) ==========
		// Total Sales
		$sales_qry = "SELECT COALESCE(SUM(total), 0) as total_sales,
						COUNT(*) as total_bills,
						COUNT(DISTINCT counter_index) as active_counters,
						COALESCE(AVG(total), 0) as avg_bill_amount
					FROM counter.sales_m 
					WHERE bill_date >= '$db_from' AND bill_date <= '$db_to' 
					AND cancel_flag != 3 
					AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)";
		$sales_res = pg_query($conn, $sales_qry);
		$total_sales = 0;
		$total_bills = 0;
		$active_counters = 0;
		$avg_bill_amount = 0;
		if($sales_res) {
			$row = pg_fetch_object($sales_res);
			$total_sales = floatval($row->total_sales);
			$total_bills = intval($row->total_bills);
			$active_counters = intval($row->active_counters);
			$avg_bill_amount = floatval($row->avg_bill_amount);
		}
		
		// Local Purchase Payments
		$lp_payments_qry = "SELECT COALESCE(SUM(total), 0) as total_lp_payments,
								COUNT(*) as lp_payment_count
							FROM counter.lp_payment_m 
							WHERE (created::date >= '$db_from' AND created::date <= '$db_to')
							OR (cheque_date >= '$db_from' AND cheque_date <= '$db_to')
							AND (status IS NULL OR status = '' OR status != 'cancelled')";
		$lp_payments_res = pg_query($conn, $lp_payments_qry);
		$total_lp_payments = 0;
		$lp_payment_count = 0;
		if($lp_payments_res) {
			$row = pg_fetch_object($lp_payments_res);
			$total_lp_payments = floatval($row->total_lp_payments);
			$lp_payment_count = intval($row->lp_payment_count);
		}
		
		// Refunds
		$refunds_qry = "SELECT COALESCE(SUM(amount), 0) as total_refunds,
						COUNT(*) as refund_count
					FROM counter.refund_m 
					WHERE refund_date >= '$db_from' AND refund_date <= '$db_to'";
		$refunds_res = pg_query($conn, $refunds_qry);
		$total_refunds = 0;
		$refund_count = 0;
		if($refunds_res) {
			$row = pg_fetch_object($refunds_res);
			$total_refunds = floatval($row->total_refunds);
			$refund_count = intval($row->refund_count);
		}
		
		// Top Products
		$top_products_qry = "SELECT sd.product_index, 
								COALESCE(p.description, 'Unknown') as product_name,
								COALESCE(SUM(sd.amount), 0) as product_revenue,
								COALESCE(SUM(sd.quantity), 0) as product_qty
							FROM counter.sales_d sd
							INNER JOIN counter.sales_m sm ON sd.bill_index = sm.bill_index
							LEFT JOIN parameter.product_m p ON sd.product_index = p.product_index
							WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
							AND sm.cancel_flag != 3 
							AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
							GROUP BY sd.product_index, p.description
							HAVING COALESCE(SUM(sd.amount), 0) > 0
							ORDER BY product_revenue DESC
							LIMIT 10";
		$top_products_res = pg_query($conn, $top_products_qry);
		$top_products = array();
		if($top_products_res) {
			while($row = pg_fetch_object($top_products_res)) {
				$top_products[] = array(
					'product_name' => $row->product_name,
					'revenue' => floatval($row->product_revenue),
					'quantity' => floatval($row->product_qty)
				);
			}
		}
		
		$sales_summary = array(
			'total_sales' => $total_sales,
			'total_bills' => $total_bills,
			'active_counters' => $active_counters,
			'avg_bill_amount' => $avg_bill_amount,
			'total_lp_payments' => $total_lp_payments,
			'lp_payment_count' => $lp_payment_count,
			'total_refunds' => $total_refunds,
			'refund_count' => $refund_count,
			'top_products' => $top_products
		);
		
		// ========== 3. INVENTORY MODULE (Godown) ==========
		// Stock Summary
		$stock_qry = "SELECT COUNT(DISTINCT product_index) as total_products,
						COUNT(DISTINCT batch_id) as total_batches,
						COALESCE(SUM(current_stock), 0) as total_stock_qty,
						COALESCE(SUM(current_stock * sel_price), 0) as total_stock_value
					FROM godown.stock_godown_m 
					WHERE current_stock > 0";
		$stock_res = pg_query($conn, $stock_qry);
		$total_products = 0;
		$total_batches = 0;
		$total_stock_qty = 0;
		$total_stock_value = 0;
		if($stock_res) {
			$row = pg_fetch_object($stock_res);
			$total_products = intval($row->total_products);
			$total_batches = intval($row->total_batches);
			$total_stock_qty = floatval($row->total_stock_qty);
			$total_stock_value = floatval($row->total_stock_value);
		}
		
		// Low Stock Items
		$low_stock_qry = "SELECT COUNT(*) as low_stock_count
						FROM godown.stock_godown_m 
						WHERE current_stock > 0 
						AND reorder_level > 0
						AND current_stock <= reorder_level";
		$low_stock_res = pg_query($conn, $low_stock_qry);
		$low_stock_count = 0;
		if($low_stock_res) {
			$row = pg_fetch_object($low_stock_res);
			$low_stock_count = intval($row->low_stock_count);
		}
		
		// Expiry Items (next 30 days)
		$expiry_date = date('Y-m-d', strtotime('+30 days'));
		$expiry_qry = "SELECT COUNT(*) as expiring_count
						FROM godown.stock_godown_m 
						WHERE expiry_date IS NOT NULL
						AND expiry_date <= '$expiry_date'
						AND expiry_date >= '$curnt_datedb'
						AND current_stock > 0";
		$expiry_res = pg_query($conn, $expiry_qry);
		$expiring_count = 0;
		if($expiry_res) {
			$row = pg_fetch_object($expiry_res);
			$expiring_count = intval($row->expiring_count);
		}
		
		$inventory_summary = array(
			'total_products' => $total_products,
			'total_batches' => $total_batches,
			'total_stock_qty' => $total_stock_qty,
			'total_stock_value' => $total_stock_value,
			'low_stock_count' => $low_stock_count,
			'expiring_count' => $expiring_count
		);
		
		// ========== 4. USER ACTIVITY ==========
		// Active Users
		$active_users_qry = "SELECT COUNT(DISTINCT userid) as active_users
							FROM security.activity_log 
							WHERE activity_date >= '$db_from' AND activity_date <= '$db_to'";
		$active_users_res = pg_query($conn, $active_users_qry);
		$active_users = 0;
		if($active_users_res) {
			$row = pg_fetch_object($active_users_res);
			$active_users = intval($row->active_users);
		}
		
		// Total Activities
		$activities_qry = "SELECT COUNT(*) as total_activities
							FROM security.activity_log 
							WHERE activity_date >= '$db_from' AND activity_date <= '$db_to'";
		$activities_res = pg_query($conn, $activities_qry);
		$total_activities = 0;
		if($activities_res) {
			$row = pg_fetch_object($activities_res);
			$total_activities = intval($row->total_activities);
		}
		
		// Online Users
		$online_users_qry = "SELECT COUNT(*) as online_users
							FROM security.userdetails 
							WHERE useronline = 't' AND userstatus = 1";
		$online_users_res = pg_query($conn, $online_users_qry);
		$online_users = 0;
		if($online_users_res) {
			$row = pg_fetch_object($online_users_res);
			$online_users = intval($row->online_users);
		}
		
		$user_activity = array(
			'active_users' => $active_users,
			'total_activities' => $total_activities,
			'online_users' => $online_users
		);
		
		// ========== 5. SYSTEM HEALTH ==========
		// Total Users
		$total_users_qry = "SELECT COUNT(*) as total_users
							FROM security.userdetails 
							WHERE userstatus = 1";
		$total_users_res = pg_query($conn, $total_users_qry);
		$total_users = 0;
		if($total_users_res) {
			$row = pg_fetch_object($total_users_res);
			$total_users = intval($row->total_users);
		}
		
		// Total Counters
		$total_counters_qry = "SELECT COUNT(*) as total_counters
								FROM parameter.counter_m 
								WHERE status = 1";
		$total_counters_res = pg_query($conn, $total_counters_qry);
		$total_counters = 0;
		if($total_counters_res) {
			$row = pg_fetch_object($total_counters_res);
			$total_counters = intval($row->total_counters);
		}
		
		// Total Schemes
		$total_schemes_qry = "SELECT COUNT(*) as total_schemes
								FROM parameter.lp_customer_m 
								WHERE customer_index IS NOT NULL";
		$total_schemes_res = pg_query($conn, $total_schemes_qry);
		$total_schemes = 0;
		if($total_schemes_res) {
			$row = pg_fetch_object($total_schemes_res);
			$total_schemes = intval($row->total_schemes);
		}
		
		$system_health = array(
			'total_users' => $total_users,
			'total_counters' => $total_counters,
			'total_schemes' => $total_schemes,
			'db_status' => $conn ? 'Connected' : 'Disconnected'
		);
		
		// ========== 6. DETAILED DATA ==========
		// Daily Office-wise Collections
		$office_collections_qry = "SELECT dc.collection_date,
									COALESCE(od.officename, 'Main Office') as office_name,
									COALESCE(od.officeid, 0) as office_id,
									COALESCE(SUM(dc.amount), 0) as total_collection,
									COUNT(*) as collection_count,
									COUNT(DISTINCT dc.counter_index) as counter_count
								FROM accounts.daily_collection dc
								LEFT JOIN parameter.counter_m cm ON dc.counter_index = cm.counter_index
								LEFT JOIN security.officedetails od ON (cm.office_id = od.officeid OR (cm.office_id IS NULL AND od.officeid = $sel_officeid))
								WHERE dc.collection_date >= '$db_from' AND dc.collection_date <= '$db_to'
								GROUP BY dc.collection_date, od.officename, od.officeid
								ORDER BY dc.collection_date DESC, od.officename";
		$office_collections_res = pg_query($conn, $office_collections_qry);
		$office_collections = array();
		if($office_collections_res) {
			while($row = pg_fetch_object($office_collections_res)) {
				$office_collections[] = array(
					'date' => $row->collection_date,
					'office_name' => $row->office_name,
					'office_id' => intval($row->office_id),
					'total_collection' => floatval($row->total_collection),
					'collection_count' => intval($row->collection_count),
					'counter_count' => intval($row->counter_count)
				);
			}
		}
		
		// Daily Sales Count (Detailed)
		$daily_sales_qry = "SELECT sm.bill_date,
								COALESCE(od.officename, 'Main Office') as office_name,
								COALESCE(od.officeid, 0) as office_id,
								COALESCE(cm.counter_name, 'Unknown Counter') as counter_name,
								sm.counter_index,
								COUNT(*) as sales_count,
								COALESCE(SUM(sm.total), 0) as sales_amount,
								COALESCE(AVG(sm.total), 0) as avg_bill_amount
							FROM counter.sales_m sm
							LEFT JOIN parameter.counter_m cm ON sm.counter_index = cm.counter_index
							LEFT JOIN security.officedetails od ON (cm.office_id = od.officeid OR (cm.office_id IS NULL AND od.officeid = $sel_officeid))
							WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
							AND sm.cancel_flag != 3 
							AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
							GROUP BY sm.bill_date, od.officename, od.officeid, cm.counter_name, sm.counter_index
							ORDER BY sm.bill_date DESC, od.officename, cm.counter_name";
		$daily_sales_res = pg_query($conn, $daily_sales_qry);
		$daily_sales = array();
		if($daily_sales_res) {
			while($row = pg_fetch_object($daily_sales_res)) {
				$daily_sales[] = array(
					'date' => $row->bill_date,
					'office_name' => $row->office_name,
					'office_id' => intval($row->office_id),
					'counter_name' => $row->counter_name,
					'counter_index' => intval($row->counter_index),
					'sales_count' => intval($row->sales_count),
					'sales_amount' => floatval($row->sales_amount),
					'avg_bill_amount' => floatval($row->avg_bill_amount)
				);
			}
		}
		
		// Daily Purchase Count (Local Purchase)
		$daily_purchase_qry = "SELECT sm.bill_date,
								COALESCE(od.officename, 'Main Office') as office_name,
								COALESCE(od.officeid, 0) as office_id,
								COALESCE(cm.counter_name, 'Unknown Counter') as counter_name,
								sm.counter_index,
								COALESCE(lpcm.cname, 'Unknown Scheme') as scheme_name,
								sm.scheme_index,
								COUNT(*) as purchase_count,
								COALESCE(SUM(sm.total), 0) as purchase_amount
							FROM counter.sales_m sm
							LEFT JOIN parameter.counter_m cm ON sm.counter_index = cm.counter_index
							LEFT JOIN security.officedetails od ON (cm.office_id = od.officeid OR (cm.office_id IS NULL AND od.officeid = $sel_officeid))
							LEFT JOIN parameter.lp_customer_m lpcm ON sm.scheme_index = lpcm.customer_index
							WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
							AND sm.scheme_type = 'L'
							AND sm.cancel_flag != 3 
							AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
							GROUP BY sm.bill_date, od.officename, od.officeid, cm.counter_name, sm.counter_index, lpcm.cname, sm.scheme_index
							ORDER BY sm.bill_date DESC, od.officename, cm.counter_name, lpcm.cname";
		$daily_purchase_res = pg_query($conn, $daily_purchase_qry);
		$daily_purchase = array();
		if($daily_purchase_res) {
			while($row = pg_fetch_object($daily_purchase_res)) {
				$daily_purchase[] = array(
					'date' => $row->bill_date,
					'office_name' => $row->office_name,
					'office_id' => intval($row->office_id),
					'counter_name' => $row->counter_name,
					'counter_index' => intval($row->counter_index),
					'scheme_name' => $row->scheme_name,
					'scheme_index' => intval($row->scheme_index),
					'purchase_count' => intval($row->purchase_count),
					'purchase_amount' => floatval($row->purchase_amount)
				);
			}
		}
		
		// ========== 7. MODULE STATISTICS ==========
		$module_stats = array(
			'financial' => array(
				'name' => 'Financial Management',
				'total_transactions' => $receipt_count + $expense_count + $collection_count,
				'total_amount' => $total_receipts + $total_collections
			),
			'sales' => array(
				'name' => 'Sales & Counter',
				'total_transactions' => $total_bills + $lp_payment_count + $refund_count,
				'total_amount' => $total_sales + $total_lp_payments
			),
			'inventory' => array(
				'name' => 'Inventory Management',
				'total_products' => $total_products,
				'total_value' => $total_stock_value
			)
		);
	}
?>
<html>
<link rel="stylesheet" href="css/jquery.css">
<link type="text/css" rel="stylesheet" href="css/extstyle.css">
<head>
	<title>Admin Dashboard - Govt.Medical College Hospital</title>
	<script src="js/jquery2.js"></script>
	<script type="text/javascript" src="js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="css/default_style.css">
	<link type="text/css" rel="stylesheet" href="css/extstyle.css">
	<style type="text/css">
	@import url("js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css">
	@import url("css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory {
		color:red;
	}
	.admin-dashboard {
		background: #f5f5f5;
		padding: 20px;
	}
	.dashboard-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		padding: 25px;
		border-radius: 10px;
		margin-bottom: 20px;
		box-shadow: 0 4px 15px rgba(0,0,0,0.1);
	}
	.dashboard-header h1 {
		margin: 0;
		font-size: 32px;
	}
	.dashboard-header p {
		margin: 10px 0 0 0;
		opacity: 0.9;
	}
	.module-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
		gap: 20px;
		margin-bottom: 30px;
	}
	.module-card {
		background: white;
		border-radius: 10px;
		padding: 25px;
		box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		transition: transform 0.3s, box-shadow 0.3s;
		border-left: 5px solid #667eea;
	}
	.module-card:hover {
		transform: translateY(-5px);
		box-shadow: 0 4px 20px rgba(0,0,0,0.15);
	}
	.module-card h3 {
		margin: 0 0 20px 0;
		color: #333;
		font-size: 20px;
		border-bottom: 2px solid #667eea;
		padding-bottom: 10px;
	}
	.stat-row {
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 12px 0;
		border-bottom: 1px solid #eee;
	}
	.stat-row:last-child {
		border-bottom: none;
	}
	.stat-label {
		color: #666;
		font-size: 14px;
	}
	.stat-value {
		font-weight: bold;
		font-size: 16px;
		color: #333;
	}
	.stat-value.amount {
		color: #2E7D32;
	}
	.stat-value.negative {
		color: #f44336;
	}
	.quick-links {
		background: white;
		border-radius: 10px;
		padding: 25px;
		box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		margin-top: 20px;
	}
	.quick-links h3 {
		margin: 0 0 20px 0;
		color: #333;
		font-size: 20px;
		border-bottom: 2px solid #667eea;
		padding-bottom: 10px;
	}
	.links-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
		gap: 15px;
	}
	.link-item {
		background: #f8f9fa;
		padding: 15px;
		border-radius: 5px;
		text-align: center;
		text-decoration: none;
		color: #333;
		transition: all 0.3s;
		border: 2px solid transparent;
	}
	.link-item:hover {
		background: #667eea;
		color: white;
		border-color: #667eea;
		transform: scale(1.05);
	}
	.summary-cards {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 20px;
		margin-bottom: 30px;
	}
	.summary-card {
		background: white;
		border-radius: 10px;
		padding: 20px;
		box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		text-align: center;
		border-top: 4px solid;
	}
	.summary-card.primary {
		border-top-color: #667eea;
	}
	.summary-card.success {
		border-top-color: #4CAF50;
	}
	.summary-card.warning {
		border-top-color: #FF9800;
	}
	.summary-card.danger {
		border-top-color: #f44336;
	}
	.summary-card h4 {
		margin: 0 0 10px 0;
		color: #666;
		font-size: 14px;
		text-transform: uppercase;
	}
	.summary-card .value {
		font-size: 32px;
		font-weight: bold;
		color: #333;
		margin: 10px 0;
	}
	.summary-card .value.amount {
		color: #2E7D32;
	}
	</style>
</head>
<body>
<?php
	MasterPageHeader("");
?>
<br><br><br><br>
<form id="frm" name="frm" method="post" action="">
	<div class="admin-dashboard">
		<div class="dashboard-header">
			<h1>🏥 Admin Dashboard</h1>
			<p>Comprehensive Overview of All System Modules | <?php echo date('d F Y, h:i A'); ?></p>
		</div>
		
		<table width="95%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
			<tr class="headerrow">
				<td align="center"><b>Date Range Selection</b></td>
			</tr>
			<tr>
				<td>
					<fieldset class="fieldsetnew">
						<table width="100%">
							<tr>
								<td width="15%" align="left">From Date <span class="mandatory">*</span></td>
								<td width="3%">:</td>
								<td width="35%">
									<input type="text" name="dated_from" id="dated_from" 
										value="<?php echo $date_from ? $date_from : date('01/m/Y'); ?>" 
										class="textboxsmall1" onBlur="checkDate(this);" 
										autofocus="autofocus" maxlength="10">
									<img src="images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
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
									<img src="images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
									<script type="text/javascript">
									Calendar.setup({
										inputField : "dated_to",
										ifFormat : "%d/%m/%Y",
										button : "cal2"
									}); 
									</script>
								</td>
								<td width="47%">
									<input type="submit" name="butn_search" value="Load Dashboard" class="buttonnew" onclick="return fullvalid();">
								</td>
							</tr>
						</table>
					</fieldset>
				</td>
			</tr>
		</table>
		
		<?php if($db_from && $db_to) { ?>
		
		<!-- Summary Cards -->
		<div class="summary-cards">
			<div class="summary-card primary">
				<h4>Total Sales</h4>
				<div class="value amount">&#8377; <?php echo number_format($sales_summary['total_sales'], 2); ?></div>
				<p style="margin:5px 0; color:#666; font-size:12px;"><?php echo number_format($sales_summary['total_bills']); ?> Bills</p>
			</div>
			<div class="summary-card success">
				<h4>Total Receipts</h4>
				<div class="value amount">&#8377; <?php echo number_format($financial_summary['total_receipts'], 2); ?></div>
				<p style="margin:5px 0; color:#666; font-size:12px;"><?php echo number_format($financial_summary['receipt_count']); ?> Transactions</p>
			</div>
			<div class="summary-card warning">
				<h4>Total Expenses</h4>
				<div class="value amount">&#8377; <?php echo number_format($financial_summary['total_expenses'], 2); ?></div>
				<p style="margin:5px 0; color:#666; font-size:12px;"><?php echo number_format($financial_summary['expense_count']); ?> Transactions</p>
			</div>
			<div class="summary-card danger">
				<h4>Net Cash Flow</h4>
				<div class="value amount" style="color: <?php echo $financial_summary['net_flow'] >= 0 ? '#2E7D32' : '#f44336'; ?>">
					&#8377; <?php echo number_format($financial_summary['net_flow'], 2); ?>
				</div>
				<p style="margin:5px 0; color:#666; font-size:12px;">Receipts - Expenses</p>
			</div>
		</div>
		
		<!-- Module Details Grid -->
		<div class="module-grid">
			<!-- Financial Module -->
			<div class="module-card">
				<h3>💰 Financial Management</h3>
				<div class="stat-row">
					<span class="stat-label">Total Receipts:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($financial_summary['total_receipts'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Expenses:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($financial_summary['total_expenses'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Collections:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($financial_summary['total_collections'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Opening Balance:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($financial_summary['total_opening'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Closing Balance:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($financial_summary['total_closing'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Net Flow:</span>
					<span class="stat-value amount" style="color: <?php echo $financial_summary['net_flow'] >= 0 ? '#2E7D32' : '#f44336'; ?>">
						&#8377; <?php echo number_format($financial_summary['net_flow'], 2); ?>
					</span>
				</div>
			</div>
			
			<!-- Sales Module -->
			<div class="module-card">
				<h3>🛒 Sales & Counter</h3>
				<div class="stat-row">
					<span class="stat-label">Total Sales:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($sales_summary['total_sales'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Bills:</span>
					<span class="stat-value"><?php echo number_format($sales_summary['total_bills']); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Active Counters:</span>
					<span class="stat-value"><?php echo $sales_summary['active_counters']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Avg Bill Amount:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($sales_summary['avg_bill_amount'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">LP Payments:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($sales_summary['total_lp_payments'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Refunds:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($sales_summary['total_refunds'], 2); ?></span>
				</div>
			</div>
			
			<!-- Inventory Module -->
			<div class="module-card">
				<h3>📦 Inventory Management</h3>
				<div class="stat-row">
					<span class="stat-label">Total Products:</span>
					<span class="stat-value"><?php echo number_format($inventory_summary['total_products']); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Batches:</span>
					<span class="stat-value"><?php echo number_format($inventory_summary['total_batches']); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Stock Quantity:</span>
					<span class="stat-value"><?php echo number_format($inventory_summary['total_stock_qty'], 0); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Stock Value:</span>
					<span class="stat-value amount">&#8377; <?php echo number_format($inventory_summary['total_stock_value'], 2); ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Low Stock Items:</span>
					<span class="stat-value" style="color: #FF9800;"><?php echo $inventory_summary['low_stock_count']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Expiring Soon:</span>
					<span class="stat-value" style="color: #f44336;"><?php echo $inventory_summary['expiring_count']; ?></span>
				</div>
			</div>
			
			<!-- User Activity -->
			<div class="module-card">
				<h3>👥 User Activity</h3>
				<div class="stat-row">
					<span class="stat-label">Active Users:</span>
					<span class="stat-value"><?php echo $user_activity['active_users']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Online Users:</span>
					<span class="stat-value" style="color: #4CAF50;"><?php echo $user_activity['online_users']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Activities:</span>
					<span class="stat-value"><?php echo number_format($user_activity['total_activities']); ?></span>
				</div>
			</div>
			
			<!-- System Health -->
			<div class="module-card">
				<h3>⚙️ System Health</h3>
				<div class="stat-row">
					<span class="stat-label">Total Users:</span>
					<span class="stat-value"><?php echo $system_health['total_users']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Counters:</span>
					<span class="stat-value"><?php echo $system_health['total_counters']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Total Schemes:</span>
					<span class="stat-value"><?php echo $system_health['total_schemes']; ?></span>
				</div>
				<div class="stat-row">
					<span class="stat-label">Database Status:</span>
					<span class="stat-value" style="color: #4CAF50;"><?php echo $system_health['db_status']; ?></span>
				</div>
			</div>
			
			<!-- Top Products -->
			<div class="module-card">
				<h3>🏆 Top Products</h3>
				<?php if(count($sales_summary['top_products']) > 0) { ?>
					<?php foreach(array_slice($sales_summary['top_products'], 0, 5) as $idx => $product) { ?>
					<div class="stat-row">
						<span class="stat-label" style="font-size:12px;"><?php echo ($idx+1) . '. ' . htmlspecialchars($product['product_name']); ?></span>
						<span class="stat-value amount" style="font-size:12px;">&#8377; <?php echo number_format($product['revenue'], 2); ?></span>
					</div>
					<?php } ?>
				<?php } else { ?>
					<p style="text-align:center; color:#666; padding:20px;">No product data available</p>
				<?php } ?>
			</div>
		</div>
		
		<!-- Detailed Sections -->
		<div style="margin-top: 30px;">
			<!-- Counter-wise Shift-wise Collections -->
			<div class="module-card" style="margin-bottom: 20px;">
				<h3>📊 Counter-wise Shift-wise Collections</h3>
				<?php
				$counter_shift_summary = array();
				
				// From sales (counter.sales_m)
				foreach($daily_sales as $ds) {
					$key = $ds['date'] . '|' . $ds['counter_name'] . '|Sales';
					if(!isset($counter_shift_summary[$key])) {
						$counter_shift_summary[$key] = array(
							'date' => $ds['date'],
							'counter_name' => $ds['counter_name'],
							'shift' => 'Sales',
							'bills' => 0,
							'sales_amount' => 0,
							'refund_amount' => 0,
							'net_amount' => 0
						);
					}
					$counter_shift_summary[$key]['bills'] += $ds['sales_count'];
					$counter_shift_summary[$key]['sales_amount'] += $ds['sales_amount'];
					$counter_shift_summary[$key]['net_amount'] += $ds['sales_amount'];
				}
				
				// From refunds (counter.refund_m)
				if($db_from && $db_to) {
					$refund_detail_qry = "SELECT refund_date, counter_index, COALESCE(SUM(amount),0) as refund_amount
										 FROM counter.refund_m
										 WHERE refund_date >= '$db_from' AND refund_date <= '$db_to'
										 GROUP BY refund_date, counter_index";
					$refund_detail_res = pg_query($conn, $refund_detail_qry);
					if($refund_detail_res) {
						while($r = pg_fetch_object($refund_detail_res)) {
							$counter_name = getAfield($conn, 'counter_name', 'parameter.counter_m', 'WHERE counter_index='.(int)$r->counter_index);
							if(!$counter_name) $counter_name = 'Unknown Counter';
							$key = $r->refund_date . '|' . $counter_name . '|Refund';
							if(!isset($counter_shift_summary[$key])) {
								$counter_shift_summary[$key] = array(
									'date' => $r->refund_date,
									'counter_name' => $counter_name,
									'shift' => 'Refund',
									'bills' => 0,
									'sales_amount' => 0,
									'refund_amount' => 0,
									'net_amount' => 0
								);
							}
							$counter_shift_summary[$key]['refund_amount'] += floatval($r->refund_amount);
							$counter_shift_summary[$key]['net_amount'] -= floatval($r->refund_amount);
						}
					}
				}
				?>
				<?php if(count($counter_shift_summary) > 0) { ?>
					<div style="overflow-x: auto;">
						<table class="data-table" style="width: 100%; font-size: 13px; border-collapse: collapse;">
							<thead>
								<tr style="background-color: #667eea; color: white;">
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Date</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Counter</th>
									<th style="padding: 10px; text-align: center; border: 1px solid #ddd;">Type</th>
									<th style="padding: 10px; text-align: center; border: 1px solid #ddd;">Bills</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Sales Amount</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Refund Amount</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Net Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$tot_bills = 0;
								$tot_sales_amt = 0;
								$tot_refund_amt = 0;
								$tot_net_amt = 0;
								$idx_row = 0;
								foreach($counter_shift_summary as $cs) {
									$tot_bills += $cs['bills'];
									$tot_sales_amt += $cs['sales_amount'];
									$tot_refund_amt += $cs['refund_amount'];
									$tot_net_amt += $cs['net_amount'];
								?>
								<tr style="background-color: <?php echo $idx_row++ % 2 == 0 ? '#f9f9f9' : '#ffffff'; ?>;">
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo getdisplaydate($cs['date']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($cs['counter_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($cs['shift']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: center;"><?php echo number_format($cs['bills']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right; color:#2E7D32;">
										&#8377; <?php echo number_format($cs['sales_amount'], 2); ?>
									</td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right; color:#f44336;">
										&#8377; <?php echo number_format($cs['refund_amount'], 2); ?>
									</td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right; font-weight:bold;">
										&#8377; <?php echo number_format($cs['net_amount'], 2); ?>
									</td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td colspan="3" style="padding: 10px; border: 1px solid #ddd; text-align: right;">Grand Total:</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><?php echo number_format($tot_bills); ?></td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: right; color:#2E7D32;">
										&#8377; <?php echo number_format($tot_sales_amt, 2); ?>
									</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: right; color:#f44336;">
										&#8377; <?php echo number_format($tot_refund_amt, 2); ?>
									</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: right;">
										&#8377; <?php echo number_format($tot_net_amt, 2); ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				<?php } else { ?>
					<p style="text-align: center; padding: 20px; color: #666;">No counter-wise data found for the selected period.</p>
				<?php } ?>
			</div>
			
			<!-- Daily Sales Count (Detailed) -->
			<div class="module-card" style="margin-bottom: 20px;">
				<h3>🛒 Daily Sales Count (Detailed - Office & Counter-wise)</h3>
				<?php if(count($daily_sales) > 0) { ?>
					<div style="overflow-x: auto;">
						<table class="data-table" style="width: 100%; font-size: 13px; border-collapse: collapse;">
							<thead>
								<tr style="background-color: #667eea; color: white;">
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Date</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Office Name</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Counter Name</th>
									<th style="padding: 10px; text-align: center; border: 1px solid #ddd;">Sales Count</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Sales Amount</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Avg Bill Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$sales_total_count = 0;
								$sales_total_amount = 0;
								$current_date_sales = '';
								foreach($daily_sales as $idx => $ds) { 
									$sales_total_count += $ds['sales_count'];
									$sales_total_amount += $ds['sales_amount'];
									
									// Add date separator
									if($current_date_sales != '' && $current_date_sales != $ds['date']) {
										echo '<tr style="background-color: #f0f0f0;"><td colspan="6"></td></tr>';
									}
									$current_date_sales = $ds['date'];
								?>
								<tr>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo getdisplaydate($ds['date']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($ds['office_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($ds['counter_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: center; font-weight: bold;">
										<?php echo number_format($ds['sales_count']); ?>
									</td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right; font-weight: bold; color: #2E7D32;">
										&#8377; <?php echo number_format($ds['sales_amount'], 2); ?>
									</td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right;">
										&#8377; <?php echo number_format($ds['avg_bill_amount'], 2); ?>
									</td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td colspan="3" style="padding: 10px; border: 1px solid #ddd; text-align: right;">Grand Total:</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
										<?php echo number_format($sales_total_count); ?>
									</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: right; color: #2E7D32;">
										&#8377; <?php echo number_format($sales_total_amount, 2); ?>
									</td>
									<td style="padding: 10px; border: 1px solid #ddd;"></td>
								</tr>
							</tbody>
						</table>
					</div>
				<?php } else { ?>
					<p style="text-align: center; padding: 20px; color: #666;">No sales data found for the selected period.</p>
				<?php } ?>
			</div>
			
			<!-- Daily Purchase Count (Detailed) -->
			<div class="module-card" style="margin-bottom: 20px;">
				<h3>🛍️ Daily Purchase Count (Detailed - Office, Counter & Scheme-wise)</h3>
				<?php if(count($daily_purchase) > 0) { ?>
					<div style="overflow-x: auto;">
						<table class="data-table" style="width: 100%; font-size: 13px; border-collapse: collapse;">
							<thead>
								<tr style="background-color: #667eea; color: white;">
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Date</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Office Name</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Counter Name</th>
									<th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Scheme Name</th>
									<th style="padding: 10px; text-align: center; border: 1px solid #ddd;">Purchase Count</th>
									<th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Purchase Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$purchase_total_count = 0;
								$purchase_total_amount = 0;
								$current_date_purchase = '';
								foreach($daily_purchase as $idx => $dp) { 
									$purchase_total_count += $dp['purchase_count'];
									$purchase_total_amount += $dp['purchase_amount'];
									
									// Add date separator
									if($current_date_purchase != '' && $current_date_purchase != $dp['date']) {
										echo '<tr style="background-color: #f0f0f0;"><td colspan="6"></td></tr>';
									}
									$current_date_purchase = $dp['date'];
								?>
								<tr>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo getdisplaydate($dp['date']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($dp['office_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($dp['counter_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($dp['scheme_name']); ?></td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: center; font-weight: bold;">
										<?php echo number_format($dp['purchase_count']); ?>
									</td>
									<td style="padding: 8px; border: 1px solid #ddd; text-align: right; font-weight: bold; color: #2E7D32;">
										&#8377; <?php echo number_format($dp['purchase_amount'], 2); ?>
									</td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td colspan="4" style="padding: 10px; border: 1px solid #ddd; text-align: right;">Grand Total:</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
										<?php echo number_format($purchase_total_count); ?>
									</td>
									<td style="padding: 10px; border: 1px solid #ddd; text-align: right; color: #2E7D32;">
										&#8377; <?php echo number_format($purchase_total_amount, 2); ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				<?php } else { ?>
					<p style="text-align: center; padding: 20px; color: #666;">No purchase data found for the selected period.</p>
				<?php } ?>
			</div>
		</div>
		
		<?php } ?>
		
		<!-- Quick Links -->
		<div class="quick-links">
			<h3>🔗 Quick Navigation</h3>
			<div class="links-grid">
				<a href="MainCash/main_cash_dashboard.php" class="link-item">Main Cash Dashboard</a>
				<a href="MainCash/sales_dashboard.php" class="link-item">Sales Dashboard</a>
				<a href="MainCash/dailyreceipt_dashboard.php" class="link-item">Receipt Dashboard</a>
				<a href="MainCash/dailyreceipt.php" class="link-item">Daily Receipts</a>
				<a href="MainCash/daily_expense.php" class="link-item">Daily Expenses</a>
				<a href="MainCash/dailycollection.php" class="link-item">Daily Collections</a>
				<a href="MainCash/dailyclose1.php" class="link-item">Daily Close</a>
				<a href="Counter/counter_sales.php" class="link-item">Counter Sales</a>
				<a href="Counter/local_purchase_bill_no_schemewise.php" class="link-item">Local Purchase</a>
				<a href="Counter/lp_payment.php" class="link-item">LP Payment</a>
				<a href="MainCash/scheme_amount_receipt.php" class="link-item">Scheme Amount Receipt</a>
				<a href="Parameter/" class="link-item">Parameter Settings</a>
				<a href="Security/" class="link-item">Security & Users</a>
				<a href="Reports/" class="link-item">Reports</a>
				<a href="Godown/" class="link-item">Godown/Inventory</a>
			</div>
		</div>
	</div>
</form>

<script>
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
</script>
</body>
</html>

