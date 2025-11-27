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
	$roleid=$_SESSION['user_role'];
	
	if($_REQUEST['pstr'])
	{
		$encripted_menuidies=$_REQUEST['pstr'];
		$_SESSION['menuidrcpt']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidrcpt'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	
	// Get date range from POST
	$date_from=isset($_POST['dated_from']) && trim($_POST['dated_from']) ? test_input($_POST['dated_from']) : '';
	$date_to=isset($_POST['dated_to']) && trim($_POST['dated_to']) ? test_input($_POST['dated_to']) : '';
	
	$db_from = '';
	$db_to = '';
	if($date_from) $db_from = getdbdate($date_from);
	if($date_to) $db_to = getdbdate($date_to);
	
	$total_sales = 0;
	$total_bills = 0;
	$top_products = array();
	$counter_sales = array();
	$daily_trends = array();
	$top_products_by_qty = array();
	$counter_daily_sales = array();
	$shift_sales = array();
	
	// Fetch data if dates are provided
	if($db_from && $db_to) {
		// Store dates in session for Excel export
		$_SESSION['sales_dashboard_date_from'] = $date_from;
		$_SESSION['sales_dashboard_date_to'] = $date_to;
		$_SESSION['sales_dashboard_db_from'] = $db_from;
		$_SESSION['sales_dashboard_db_to'] = $db_to;
		
		// Get total sales amount
		$total_qry = "SELECT COALESCE(SUM(total), 0) as total_sales, 
					   COUNT(*) as total_bills
					   FROM counter.sales_m 
					   WHERE bill_date >= '$db_from' AND bill_date <= '$db_to' 
					   AND cancel_flag != 3 
					   AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)";
		$total_res = pg_query($conn, $total_qry);
		if($total_res) {
			$total_row = pg_fetch_object($total_res);
			$total_sales = $total_row->total_sales ? floatval($total_row->total_sales) : 0;
			$total_bills = $total_row->total_bills ? intval($total_row->total_bills) : 0;
		}
		
		// Get top products by revenue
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
						 LIMIT 15";
		$top_prod_res = pg_query($conn, $top_prod_qry);
		if($top_prod_res) {
			while($row = pg_fetch_object($top_prod_res)) {
				$top_products[] = array(
					'product_id' => $row->product_id,
					'product_name' => $row->product_name,
					'total_revenue' => floatval($row->total_revenue),
					'total_quantity' => floatval($row->total_quantity),
					'mrp' => floatval($row->mrp)
				);
			}
		}
		
		// Get top products by quantity
		$top_qty_qry = "SELECT sd.product_id, 
							COALESCE(p.description, 'Unknown Product') as product_name,
							COALESCE(SUM(sd.quantity), 0) as total_quantity,
							COALESCE(SUM(sd.amount), 0) as total_revenue
						 FROM counter.sales_d sd
						 LEFT JOIN parameter.product_m p ON sd.product_id = p.product_id
						 WHERE sd.bill_index IN (
							 SELECT bill_index FROM counter.sales_m 
							 WHERE bill_date >= '$db_from' AND bill_date <= '$db_to'
							 AND cancel_flag != 3 
							 AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
						 )
						 GROUP BY sd.product_id, p.description
						 HAVING COALESCE(SUM(sd.quantity), 0) > 0
						 ORDER BY total_quantity DESC
						 LIMIT 15";
		$top_qty_res = pg_query($conn, $top_qty_qry);
		if($top_qty_res) {
			while($row = pg_fetch_object($top_qty_res)) {
				$top_products_by_qty[] = array(
					'product_id' => $row->product_id,
					'product_name' => $row->product_name,
					'total_quantity' => floatval($row->total_quantity),
					'total_revenue' => floatval($row->total_revenue)
				);
			}
		}
		
		// Get counter-wise sales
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
		if($counter_res) {
			while($row = pg_fetch_object($counter_res)) {
				$counter_sales[] = array(
					'counter_index' => $row->counter_index,
					'counter_name' => $row->counter_name,
					'total' => floatval($row->counter_total),
					'bill_count' => intval($row->bill_count)
				);
			}
		}
		
		// Get daily sales trends
		$daily_qry = "SELECT bill_date,
							COALESCE(SUM(total), 0) as daily_total,
							COUNT(*) as daily_bills
					   FROM counter.sales_m
					   WHERE bill_date >= '$db_from' AND bill_date <= '$db_to'
					   AND cancel_flag != 3 
					   AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)
					   GROUP BY bill_date
					   ORDER BY bill_date ASC";
		$daily_res = pg_query($conn, $daily_qry);
		if($daily_res) {
			while($row = pg_fetch_object($daily_res)) {
				$daily_trends[] = array(
					'date' => $row->bill_date,
					'total' => floatval($row->daily_total),
					'bills' => intval($row->daily_bills)
				);
			}
		}
		
		// Get counter-wise daily sales
		$counter_daily_qry = "SELECT sm.bill_date,
									sm.counter_index,
									COALESCE(cm.counter_name, 'Unknown Counter') as counter_name,
									COALESCE(SUM(sm.total), 0) as daily_total,
									COUNT(*) as daily_bills
							   FROM counter.sales_m sm
							   LEFT JOIN parameter.counter_m cm ON sm.counter_index = cm.counter_index
							   WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
							   AND sm.cancel_flag != 3 
							   AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
							   GROUP BY sm.bill_date, sm.counter_index, cm.counter_name
							   ORDER BY sm.bill_date ASC, sm.counter_index ASC";
		$counter_daily_res = pg_query($conn, $counter_daily_qry);
		if($counter_daily_res) {
			while($row = pg_fetch_object($counter_daily_res)) {
				$counter_daily_sales[] = array(
					'date' => $row->bill_date,
					'counter_index' => $row->counter_index,
					'counter_name' => $row->counter_name,
					'total' => floatval($row->daily_total),
					'bills' => intval($row->daily_bills)
				);
			}
		}
		
		// Get shift-wise sales
		$shift_qry = "SELECT sm.shift,
							COALESCE(SUM(sm.total), 0) as shift_total,
							COUNT(*) as shift_bills,
							COUNT(DISTINCT sm.counter_index) as counter_count
					   FROM counter.sales_m sm
					   WHERE sm.bill_date >= '$db_from' AND sm.bill_date <= '$db_to'
					   AND sm.cancel_flag != 3 
					   AND (sm.counter_sale_holdstatus IS NULL OR sm.counter_sale_holdstatus = 0)
					   AND sm.shift IS NOT NULL
					   GROUP BY sm.shift
					   ORDER BY sm.shift ASC";
		$shift_res = pg_query($conn, $shift_qry);
		if($shift_res) {
			while($row = pg_fetch_object($shift_res)) {
				$shift_sales[] = array(
					'shift' => $row->shift,
					'total' => floatval($row->shift_total),
					'bills' => intval($row->shift_bills),
					'counter_count' => intval($row->counter_count)
				);
			}
		}
	}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Sales Analytics Dashboard - Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall() {
			window.parent.location.href='sales_dashboard.php';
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
		
		function showProductDetails(productId, productName, dateFrom, dateTo) {
			document.getElementById('modalLoading').style.display = 'block';
			document.getElementById('modalDetailsContent').style.display = 'none';
			document.getElementById('detailModal').style.display = 'block';
			document.getElementById('modalTitle').innerHTML = 'Product Sales Details - ' + productName;
			
			$.ajax({
				url: 'sales_dashboard_product_details.php',
				type: 'POST',
				data: {
					product_id: productId,
					product_name: productName,
					date_from: dateFrom,
					date_to: dateTo
				},
				success: function(response) {
					document.getElementById('modalLoading').style.display = 'none';
					document.getElementById('modalDetailsContent').innerHTML = response;
					document.getElementById('modalDetailsContent').style.display = 'block';
				},
				error: function() {
					document.getElementById('modalLoading').style.display = 'none';
					document.getElementById('modalDetailsContent').innerHTML = '<p style="text-align:center; padding:20px; color:red;">Error loading details. Please try again.</p>';
					document.getElementById('modalDetailsContent').style.display = 'block';
				}
			});
		}
		
		function showCounterDetails(counterIndex, counterName, dateFrom, dateTo) {
			document.getElementById('modalLoading').style.display = 'block';
			document.getElementById('modalDetailsContent').style.display = 'none';
			document.getElementById('detailModal').style.display = 'block';
			document.getElementById('modalTitle').innerHTML = 'Counter Sales Details - ' + counterName;
			
			$.ajax({
				url: 'sales_dashboard_counter_details.php',
				type: 'POST',
				data: {
					counter_index: counterIndex,
					counter_name: counterName,
					date_from: dateFrom,
					date_to: dateTo
				},
				success: function(response) {
					document.getElementById('modalLoading').style.display = 'none';
					document.getElementById('modalDetailsContent').innerHTML = response;
					document.getElementById('modalDetailsContent').style.display = 'block';
				},
				error: function() {
					document.getElementById('modalLoading').style.display = 'none';
					document.getElementById('modalDetailsContent').innerHTML = '<p style="text-align:center; padding:20px; color:red;">Error loading details. Please try again.</p>';
					document.getElementById('modalDetailsContent').style.display = 'block';
				}
			});
		}
		
		function closeModal() {
			document.getElementById('detailModal').style.display = 'none';
		}
		
		function exportExcel() {
			var dateFrom = document.getElementById('dated_from').value;
			var dateTo = document.getElementById('dated_to').value;
			
			if(!dateFrom || !dateTo) {
				alert("Please select date range first");
				return;
			}
			
			window.open('sales_dashboard_excel.php?date_from=' + encodeURIComponent(dateFrom) + '&date_to=' + encodeURIComponent(dateTo));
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
	.stats-container {
		display: flex;
		gap: 20px;
		margin: 20px 0;
		flex-wrap: wrap;
	}
	.dashboard-stat {
		flex: 1;
		min-width: 250px;
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		border-radius: 10px;
		padding: 25px;
		box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		color: white;
		text-align: center;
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
		margin: 15px 0;
		text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
	}
	.dashboard-stat.blue {
		background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
	}
	.dashboard-stat.green {
		background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
	}
	.chart-container {
		margin: 25px 0;
		padding: 25px;
		background: white;
		border-radius: 10px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		clear: both;
		overflow: hidden;
	}
	.chart-wrapper {
		position: relative;
		height: 400px;
		margin-top: 20px;
		width: 100%;
		clear: both;
	}
	.chart-container-large {
		margin: 25px 0;
		padding: 25px;
		background: white;
		border-radius: 10px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		clear: both;
		overflow: hidden;
	}
	.chart-wrapper-large {
		position: relative;
		height: 500px;
		margin-top: 20px;
		width: 100%;
		clear: both;
	}
	.data-table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	}
	.data-table th {
		background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
		color: white;
		padding: 12px;
		text-align: left;
		border: 1px solid #ddd;
		font-weight: bold;
	}
	.data-table td {
		padding: 10px;
		border: 1px solid #ddd;
	}
	.data-table tr:nth-child(even) {
		background-color: #f8f9fa;
	}
	.data-table tr:hover {
		background-color: #e3f2fd;
		cursor: pointer;
		transform: scale(1.01);
		transition: all 0.2s;
	}
	.amount-cell {
		text-align: right;
		font-weight: bold;
		color: #2E7D32;
	}
	.export-buttons {
		text-align: center;
		margin: 20px 0;
		padding: 15px;
		background: #f5f5f5;
		border-radius: 8px;
	}
	.export-btn {
		background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
		color: white;
		border: none;
		padding: 12px 25px;
		margin: 0 10px;
		border-radius: 5px;
		cursor: pointer;
		font-size: 14px;
		font-weight: bold;
		box-shadow: 0 2px 5px rgba(0,0,0,0.2);
		transition: all 0.3s;
	}
	.export-btn:hover {
		background: linear-gradient(135deg, #45a049 0%, #4CAF50 100%);
		transform: translateY(-2px);
		box-shadow: 0 4px 8px rgba(0,0,0,0.3);
	}
	.modal {
		display: none;
		position: fixed;
		z-index: 1000;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto;
		background-color: rgba(0,0,0,0.5);
	}
	.modal-content {
		background-color: #fefefe;
		margin: 3% auto;
		padding: 0;
		border: 1px solid #888;
		width: 95%;
		max-width: 1400px;
		border-radius: 10px;
		box-shadow: 0 4px 20px rgba(0,0,0,0.3);
		max-height: 90vh;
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
	.close:hover {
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
	.section-title {
		font-size: 20px;
		font-weight: bold;
		color: #333;
		margin: 30px 0 15px 0;
		padding-bottom: 10px;
		border-bottom: 3px solid #4CAF50;
	}
	.dashboard-section {
		margin: 30px 0;
		clear: both;
		overflow: hidden;
	}
	.dashboard-row {
		display: block;
		width: 100%;
		clear: both;
		margin-bottom: 30px;
	}
	.dashboard-col {
		display: block;
		width: 100%;
		margin-bottom: 20px;
	}
	@media (min-width: 1200px) {
		.dashboard-col-half {
			width: 48%;
			float: left;
			margin-right: 2%;
		}
		.dashboard-col-half:last-child {
			margin-right: 0;
		}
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
			<td align="center"><b>Sales Analytics Dashboard</b></td>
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
		
		<!-- Export Button -->
		<tr>
			<td>
				<div class="export-buttons">
					<button type="button" class="export-btn" onclick="exportExcel()">
						📊 Download Sales Report (Excel)
					</button>
				</div>
			</td>
		</tr>
		
		<!-- Summary Stats -->
		<tr>
			<td>
				<div class="stats-container">
					<div class="dashboard-stat">
						<h3>Total Sales</h3>
						<div class="amount">&#8377; <?php echo number_format($total_sales, 2); ?></div>
						<p>Period: <?php echo $date_from; ?> to <?php echo $date_to; ?></p>
					</div>
					<div class="dashboard-stat blue">
						<h3>Total Bills</h3>
						<div class="amount"><?php echo number_format($total_bills); ?></div>
						<p>Average: &#8377; <?php echo $total_bills > 0 ? number_format($total_sales / $total_bills, 2) : '0.00'; ?></p>
					</div>
					<div class="dashboard-stat green">
						<h3>Products Sold</h3>
						<div class="amount"><?php echo count($top_products); ?>+</div>
						<p>Active Products</p>
					</div>
				</div>
			</td>
		</tr>
		
		<!-- Daily Sales Trend Chart -->
		<?php if(count($daily_trends) > 0) { ?>
		<tr>
			<td>
				<div class="chart-container">
					<div class="section-title">Daily Sales Trend (Overall)</div>
					<div class="chart-wrapper">
						<canvas id="dailyTrendChart"></canvas>
					</div>
				</div>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Counter-wise Daily Sales Comparison -->
		<?php if(count($counter_daily_sales) > 0 && count($counter_sales) > 0) { ?>
		<tr>
			<td>
				<div class="chart-container-large">
					<div class="section-title">Counter-wise Daily Sales Comparison</div>
					<div class="chart-wrapper-large">
						<canvas id="counterDailyChart"></canvas>
					</div>
				</div>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Shift-wise Sales Analysis -->
		<?php if(count($shift_sales) > 0) { ?>
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<legend>Shift-wise Sales Analysis</legend>
					<div class="dashboard-row">
						<div class="dashboard-col">
							<div class="chart-container">
								<div class="chart-wrapper">
									<canvas id="shiftChart"></canvas>
								</div>
							</div>
						</div>
						<div class="dashboard-col">
							<table class="data-table">
								<thead>
									<tr>
										<th width="10%">S.No</th>
										<th width="30%">Shift</th>
										<th width="20%" style="text-align:right;">Total Sales (₹)</th>
										<th width="20%" style="text-align:right;">Bills Count</th>
										<th width="20%" style="text-align:right;">Avg per Bill (₹)</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									$sno = 1;
									$shift_total = 0;
									$shift_bills_total = 0;
									foreach($shift_sales as $shift) { 
										$avg = $shift['bills'] > 0 ? ($shift['total'] / $shift['bills']) : 0;
										$shift_total += $shift['total'];
										$shift_bills_total += $shift['bills'];
									?>
									<tr>
										<td><?php echo $sno++; ?></td>
										<td><strong>Shift <?php echo htmlspecialchars($shift['shift']); ?></strong></td>
										<td class="amount-cell"><?php echo number_format($shift['total'], 2); ?></td>
										<td style="text-align:right;"><?php echo number_format($shift['bills']); ?></td>
										<td class="amount-cell"><?php echo number_format($avg, 2); ?></td>
									</tr>
									<?php } ?>
									<tr style="background-color:#c8e6c9; font-weight:bold;">
										<td colspan="2" style="text-align:right;">Total:</td>
										<td class="amount-cell">&#8377; <?php echo number_format($shift_total, 2); ?></td>
										<td style="text-align:right;"><?php echo number_format($shift_bills_total); ?></td>
										<td class="amount-cell">&#8377; <?php echo $shift_bills_total > 0 ? number_format($shift_total / $shift_bills_total, 2) : '0.00'; ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</fieldset>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Counter-wise Comparison -->
		<?php if(count($counter_sales) > 0) { ?>
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<legend>Counter-wise Sales Comparison (Click to view details)</legend>
					<div class="chart-container">
						<div class="chart-wrapper">
							<canvas id="counterChart"></canvas>
						</div>
					</div>
					<table class="data-table">
						<thead>
							<tr>
								<th width="10%">S.No</th>
								<th width="40%">Counter Name</th>
								<th width="15%" style="text-align:right;">Total Sales (₹)</th>
								<th width="15%" style="text-align:right;">Bills Count</th>
								<th width="20%" style="text-align:right;">Average per Bill (₹)</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$sno = 1;
							foreach($counter_sales as $counter) { 
								$avg = $counter['bill_count'] > 0 ? ($counter['total'] / $counter['bill_count']) : 0;
							?>
							<tr onclick="showCounterDetails('<?php echo $counter['counter_index']; ?>', '<?php echo htmlspecialchars($counter['counter_name'], ENT_QUOTES); ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')">
								<td><?php echo $sno++; ?></td>
								<td><?php echo htmlspecialchars($counter['counter_name']); ?></td>
								<td class="amount-cell"><?php echo number_format($counter['total'], 2); ?></td>
								<td style="text-align:right;"><?php echo number_format($counter['bill_count']); ?></td>
								<td class="amount-cell"><?php echo number_format($avg, 2); ?></td>
							</tr>
							<?php } ?>
							<tr style="background-color:#c8e6c9; font-weight:bold;">
								<td colspan="2" style="text-align:right;">Total:</td>
								<td class="amount-cell">&#8377; <?php echo number_format($total_sales, 2); ?></td>
								<td style="text-align:right;"><?php echo number_format($total_bills); ?></td>
								<td class="amount-cell">&#8377; <?php echo $total_bills > 0 ? number_format($total_sales / $total_bills, 2) : '0.00'; ?></td>
							</tr>
						</tbody>
					</table>
				</fieldset>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Top Selling Products by Revenue -->
		<?php if(count($top_products) > 0) { ?>
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<legend>Top Selling Products by Revenue (Click to view details)</legend>
					<div class="chart-container">
						<div class="chart-wrapper">
							<canvas id="topProductsChart"></canvas>
						</div>
					</div>
					<table class="data-table">
						<thead>
							<tr>
								<th width="5%">S.No</th>
								<th width="50%">Product Name</th>
								<th width="15%" style="text-align:right;">Quantity</th>
								<th width="15%" style="text-align:right;">Revenue (₹)</th>
								<th width="15%" style="text-align:right;">Avg Price (₹)</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$sno = 1;
							foreach($top_products as $product) { 
								$avg_price = $product['total_quantity'] > 0 ? ($product['total_revenue'] / $product['total_quantity']) : 0;
							?>
							<tr onclick="showProductDetails('<?php echo htmlspecialchars($product['product_id'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($product['product_name'], ENT_QUOTES); ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')">
								<td><?php echo $sno++; ?></td>
								<td><?php echo htmlspecialchars($product['product_name']); ?></td>
								<td style="text-align:right;"><?php echo number_format($product['total_quantity'], 2); ?></td>
								<td class="amount-cell"><?php echo number_format($product['total_revenue'], 2); ?></td>
								<td class="amount-cell"><?php echo number_format($avg_price, 2); ?></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</fieldset>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Top Selling Products by Quantity -->
		<?php if(count($top_products_by_qty) > 0) { ?>
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<legend>Top Selling Products by Quantity</legend>
					<table class="data-table">
						<thead>
							<tr>
								<th width="5%">S.No</th>
								<th width="50%">Product Name</th>
								<th width="15%" style="text-align:right;">Quantity</th>
								<th width="15%" style="text-align:right;">Revenue (₹)</th>
								<th width="15%" style="text-align:right;">Avg Price (₹)</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$sno = 1;
							foreach($top_products_by_qty as $product) { 
								$avg_price = $product['total_quantity'] > 0 ? ($product['total_revenue'] / $product['total_quantity']) : 0;
							?>
							<tr onclick="showProductDetails('<?php echo htmlspecialchars($product['product_id'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($product['product_name'], ENT_QUOTES); ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')">
								<td><?php echo $sno++; ?></td>
								<td><?php echo htmlspecialchars($product['product_name']); ?></td>
								<td style="text-align:right;"><?php echo number_format($product['total_quantity'], 2); ?></td>
								<td class="amount-cell"><?php echo number_format($product['total_revenue'], 2); ?></td>
								<td class="amount-cell"><?php echo number_format($avg_price, 2); ?></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</fieldset>
			</td>
		</tr>
		<?php } ?>
		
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
	
	<!-- Chart Scripts -->
	<?php if($db_from && $db_to) { ?>
	<script>
		<?php if(count($daily_trends) > 0) { ?>
		// Daily Trend Chart
		var dailyCtx = document.getElementById('dailyTrendChart').getContext('2d');
		var dailyLabels = <?php echo json_encode(array_map(function($d) { return getdisplaydate($d['date']); }, $daily_trends)); ?>;
		var dailySales = <?php echo json_encode(array_column($daily_trends, 'total')); ?>;
		var dailyBills = <?php echo json_encode(array_column($daily_trends, 'bills')); ?>;
		
		new Chart(dailyCtx, {
			type: 'line',
			data: {
				labels: dailyLabels,
				datasets: [{
					label: 'Sales Amount (₹)',
					data: dailySales,
					borderColor: 'rgb(76, 175, 80)',
					backgroundColor: 'rgba(76, 175, 80, 0.1)',
					yAxisID: 'y',
					tension: 0.4
				}, {
					label: 'Number of Bills',
					data: dailyBills,
					borderColor: 'rgb(33, 150, 243)',
					backgroundColor: 'rgba(33, 150, 243, 0.1)',
					yAxisID: 'y1',
					tension: 0.4
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					title: {
						display: true,
						text: 'Daily Sales Trend',
						font: { size: 16, weight: 'bold' }
					},
					legend: {
						display: true,
						position: 'top'
					}
				},
				scales: {
					y: {
						type: 'linear',
						display: true,
						position: 'left',
						beginAtZero: true,
						ticks: {
							callback: function(value) {
								return '₹' + value.toLocaleString('en-IN');
							}
						}
					},
					y1: {
						type: 'linear',
						display: true,
						position: 'right',
						beginAtZero: true,
						grid: {
							drawOnChartArea: false
						}
					}
				}
			}
		});
		<?php } ?>
		
		<?php if(count($counter_sales) > 0) { ?>
		// Counter Chart
		var counterCtx = document.getElementById('counterChart').getContext('2d');
		var counterLabels = <?php echo json_encode(array_column($counter_sales, 'counter_name')); ?>;
		var counterData = <?php echo json_encode(array_column($counter_sales, 'total')); ?>;
		
		var colors = [];
		for(var i = 0; i < counterData.length; i++) {
			colors.push('hsl(' + (i * 360 / counterData.length) + ', 70%, 60%)');
		}
		
		new Chart(counterCtx, {
			type: 'bar',
			data: {
				labels: counterLabels,
				datasets: [{
					label: 'Sales Amount (₹)',
					data: counterData,
					backgroundColor: colors,
					borderColor: colors.map(c => c.replace('60%', '50%')),
					borderWidth: 2
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					title: {
						display: true,
						text: 'Counter-wise Sales Comparison',
						font: { size: 16, weight: 'bold' }
					},
					legend: {
						display: false
					}
				},
				scales: {
					y: {
						beginAtZero: true,
						ticks: {
							callback: function(value) {
								return '₹' + value.toLocaleString('en-IN');
							}
						}
					}
				}
			}
		});
		<?php } ?>
		
		<?php if(count($top_products) > 0) { ?>
		// Top Products Chart
		var topProdCtx = document.getElementById('topProductsChart').getContext('2d');
		var topProdLabels = <?php echo json_encode(array_map(function($p) { return strlen($p['product_name']) > 30 ? substr($p['product_name'], 0, 30) + '...' : $p['product_name']; }, $top_products)); ?>;
		var topProdData = <?php echo json_encode(array_column($top_products, 'total_revenue')); ?>;
		
		new Chart(topProdCtx, {
			type: 'bar',
			data: {
				labels: topProdLabels,
				datasets: [{
					label: 'Revenue (₹)',
					data: topProdData,
					backgroundColor: 'rgba(76, 175, 80, 0.8)',
					borderColor: 'rgba(76, 175, 80, 1)',
					borderWidth: 2
				}]
			},
			options: {
				indexAxis: 'y',
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					title: {
						display: true,
						text: 'Top Products by Revenue',
						font: { size: 16, weight: 'bold' }
					},
					legend: {
						display: false
					}
				},
				scales: {
					x: {
						beginAtZero: true,
						ticks: {
							callback: function(value) {
								return '₹' + value.toLocaleString('en-IN');
							}
						}
					}
				}
			}
		});
		<?php } ?>
		
		<?php if(count($counter_daily_sales) > 0 && count($counter_sales) > 0) { ?>
		// Counter-wise Daily Sales Chart
		var counterDailyCtx = document.getElementById('counterDailyChart').getContext('2d');
		
		// Group data by date and counter
		var counterDailyData = <?php echo json_encode($counter_daily_sales); ?>;
		var uniqueDates = [...new Set(counterDailyData.map(d => d.date))].sort();
		var uniqueCounters = <?php echo json_encode(array_column($counter_sales, 'counter_name')); ?>;
		var counterIndices = <?php echo json_encode(array_column($counter_sales, 'counter_index')); ?>;
		
		// Create datasets for each counter
		var datasets = [];
		var colorPalette = [
			'rgba(76, 175, 80, 0.8)', 'rgba(33, 150, 243, 0.8)', 'rgba(156, 39, 176, 0.8)',
			'rgba(255, 152, 0, 0.8)', 'rgba(244, 67, 54, 0.8)', 'rgba(0, 188, 212, 0.8)',
			'rgba(255, 87, 34, 0.8)', 'rgba(63, 81, 181, 0.8)', 'rgba(139, 195, 74, 0.8)',
			'rgba(121, 85, 72, 0.8)'
		];
		
		for(var i = 0; i < uniqueCounters.length; i++) {
			var counterIndex = counterIndices[i];
			var counterName = uniqueCounters[i];
			var data = [];
			
			for(var j = 0; j < uniqueDates.length; j++) {
				var found = counterDailyData.find(d => d.date === uniqueDates[j] && d.counter_index == counterIndex);
				data.push(found ? found.total : 0);
			}
			
			datasets.push({
				label: counterName,
				data: data,
				backgroundColor: colorPalette[i % colorPalette.length],
				borderColor: colorPalette[i % colorPalette.length].replace('0.8', '1'),
				borderWidth: 2,
				fill: false
			});
		}
		
		var dateLabels = uniqueDates.map(d => {
			var dateObj = new Date(d);
			return (dateObj.getDate()) + '/' + (dateObj.getMonth() + 1);
		});
		
		new Chart(counterDailyCtx, {
			type: 'line',
			data: {
				labels: dateLabels,
				datasets: datasets
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					title: {
						display: true,
						text: 'Counter-wise Daily Sales Comparison',
						font: { size: 16, weight: 'bold' }
					},
					legend: {
						display: true,
						position: 'right'
					}
				},
				scales: {
					y: {
						beginAtZero: true,
						ticks: {
							callback: function(value) {
								return '₹' + value.toLocaleString('en-IN');
							}
						}
					}
				}
			}
		});
		<?php } ?>
		
		<?php if(count($shift_sales) > 0) { ?>
		// Shift Chart
		var shiftCtx = document.getElementById('shiftChart').getContext('2d');
		var shiftLabels = <?php echo json_encode(array_map(function($s) { return 'Shift ' . $s['shift']; }, $shift_sales)); ?>;
		var shiftData = <?php echo json_encode(array_column($shift_sales, 'total')); ?>;
		var shiftBills = <?php echo json_encode(array_column($shift_sales, 'bills')); ?>;
		
		var shiftColors = ['rgba(76, 175, 80, 0.8)', 'rgba(33, 150, 243, 0.8)', 'rgba(156, 39, 176, 0.8)', 'rgba(255, 152, 0, 0.8)'];
		
		new Chart(shiftCtx, {
			type: 'doughnut',
			data: {
				labels: shiftLabels,
				datasets: [{
					label: 'Sales Amount (₹)',
					data: shiftData,
					backgroundColor: shiftColors.slice(0, shiftData.length),
					borderColor: shiftColors.slice(0, shiftData.length).map(c => c.replace('0.8', '1')),
					borderWidth: 2
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					title: {
						display: true,
						text: 'Shift-wise Sales Distribution',
						font: { size: 16, weight: 'bold' }
					},
					legend: {
						display: true,
						position: 'bottom'
					},
					tooltip: {
						callbacks: {
							label: function(context) {
								var label = context.label || '';
								var value = context.parsed || 0;
								var total = context.dataset.data.reduce((a, b) => a + b, 0);
								var percentage = ((value / total) * 100).toFixed(1);
								return label + ': ₹' + value.toLocaleString('en-IN') + ' (' + percentage + '%)';
							}
						}
					}
				}
			}
		});
		<?php } ?>
	</script>
	<?php } ?>
	
<?php 
} else {
	print("<script>alert('Not Sufficient Privilege!!');</script>");
}
?>
</form>
</body>
</html>
