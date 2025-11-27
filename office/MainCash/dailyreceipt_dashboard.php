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
	
	$total_amount = 0;
	$scheme_data = array();
	$chart_data = array();
	
	// Fetch data if dates are provided
	if($db_from && $db_to) {
		// Store dates in session for Excel export
		$_SESSION['dashboard_date_from'] = $date_from;
		$_SESSION['dashboard_date_to'] = $date_to;
		$_SESSION['dashboard_db_from'] = $db_from;
		$_SESSION['dashboard_db_to'] = $db_to;
		
		// Get total amount collected in the period
		$total_qry = "SELECT COALESCE(SUM(amount), 0) as total FROM accounts.daily_receipt_d 
					   WHERE rdate >= '$db_from' AND rdate <= '$db_to' 
					   AND status != 'cancelled'";
		$total_res = pg_query($conn, $total_qry);
		if($total_res) {
			$total_row = pg_fetch_object($total_res);
			$total_amount = $total_row->total ? $total_row->total : 0;
		}
		
		// Get scheme-wise breakdown for receipts with scheme_id
		$scheme_qry = "SELECT dr.scheme_id, 
							COALESCE(SUM(dr.amount), 0) as scheme_total,
							COALESCE(cm.cname, 'Unknown Scheme') as scheme_name
					   FROM accounts.daily_receipt_d dr
					   LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
					   WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
					   AND dr.status != 'cancelled'
					   AND dr.scheme_id IS NOT NULL
					   AND dr.scheme_id != 0
					   GROUP BY dr.scheme_id, cm.cname
					   HAVING COALESCE(SUM(dr.amount), 0) > 0
					   ORDER BY scheme_total DESC, cm.cname";
		$scheme_res = pg_query($conn, $scheme_qry);
		if($scheme_res) {
			while($scheme_row = pg_fetch_object($scheme_res)) {
				$scheme_data[] = array(
					'scheme_id' => $scheme_row->scheme_id,
					'scheme_name' => $scheme_row->scheme_name,
					'amount' => floatval($scheme_row->scheme_total)
				);
				$chart_data[] = array(
					'label' => $scheme_row->scheme_name,
					'value' => floatval($scheme_row->scheme_total)
				);
			}
		}
		
		// Get Cash receipts (which typically don't have scheme_id, but check all Cash receipts)
		$cash_qry = "SELECT COALESCE(SUM(amount), 0) as cash_total 
					 FROM accounts.daily_receipt_d 
					 WHERE rdate >= '$db_from' AND rdate <= '$db_to' 
					 AND status != 'cancelled' 
					 AND rtype = 'Cash'";
		$cash_res = pg_query($conn, $cash_qry);
		if($cash_res) {
			$cash_row = pg_fetch_object($cash_res);
			$cash_total = $cash_row ? floatval($cash_row->cash_total) : 0;
			if($cash_total > 0) {
				$scheme_data[] = array(
					'scheme_id' => 0,
					'scheme_name' => 'Cash Receipts',
					'amount' => $cash_total
				);
				$chart_data[] = array(
					'label' => 'Cash Receipts',
					'value' => $cash_total
				);
			}
		}
		
		// Get receipts without scheme (for other types that might not have scheme)
		$noscheme_qry = "SELECT COALESCE(SUM(amount), 0) as noscheme_total,
							dr.rtype
						 FROM accounts.daily_receipt_d dr
						 WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
						 AND dr.status != 'cancelled'
						 AND (dr.scheme_id IS NULL OR dr.scheme_id = 0)
						 AND dr.rtype != 'Cash'
						 GROUP BY dr.rtype
						 HAVING COALESCE(SUM(amount), 0) > 0";
		$noscheme_res = pg_query($conn, $noscheme_qry);
		if($noscheme_res) {
			while($noscheme_row = pg_fetch_object($noscheme_res)) {
				if($noscheme_row->noscheme_total > 0) {
					$scheme_data[] = array(
						'scheme_id' => 0,
						'scheme_name' => $noscheme_row->rtype . ' (No Scheme)',
						'amount' => floatval($noscheme_row->noscheme_total)
					);
					$chart_data[] = array(
						'label' => $noscheme_row->rtype . ' (No Scheme)',
						'value' => floatval($noscheme_row->noscheme_total)
					);
				}
			}
		}
	}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Daily Receipt Dashboard - Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall() {
			window.parent.location.href='dailyreceipt_dashboard.php';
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
		
		function showDetails(schemeId, schemeName, dateFrom, dateTo) {
			// Show loading
			document.getElementById('modalLoading').style.display = 'block';
			document.getElementById('modalDetailsContent').style.display = 'none';
			document.getElementById('detailModal').style.display = 'block';
			document.getElementById('modalTitle').innerHTML = 'Detailed Records - ' + schemeName;
			
			// Fetch detailed records via AJAX
			$.ajax({
				url: 'dailyreceipt_dashboard_details.php',
				type: 'POST',
				data: {
					scheme_id: schemeId,
					scheme_name: schemeName,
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
		
		function exportExcel(type) {
			var dateFrom = document.getElementById('dated_from').value;
			var dateTo = document.getElementById('dated_to').value;
			
			if(!dateFrom || !dateTo) {
				alert("Please select date range first");
				return;
			}
			
			if(type == 'abstract') {
				window.open('dailyreceipt_dashboard_excel_abstract.php?date_from=' + encodeURIComponent(dateFrom) + '&date_to=' + encodeURIComponent(dateTo));
			} else if(type == 'detailed') {
				window.open('dailyreceipt_dashboard_excel_detailed.php?date_from=' + encodeURIComponent(dateFrom) + '&date_to=' + encodeURIComponent(dateTo));
			}
		}
		
		// Close modal when clicking outside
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
		padding: 25px;
		margin: 15px 0;
		text-align: center;
		box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		color: white;
	}
	.dashboard-stat h3 {
		margin: 5px 0;
		color: white;
		font-size: 20px;
		font-weight: normal;
	}
	.dashboard-stat .amount {
		font-size: 42px;
		font-weight: bold;
		color: white;
		margin: 15px 0;
		text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
	}
	.dashboard-stat p {
		margin: 10px 0 0 0;
		color: rgba(255,255,255,0.9);
		font-size: 14px;
	}
	.scheme-table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	}
	.scheme-table th {
		background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
		color: white;
		padding: 12px;
		text-align: left;
		border: 1px solid #ddd;
		font-weight: bold;
	}
	.scheme-table td {
		padding: 12px;
		border: 1px solid #ddd;
	}
	.scheme-table tr:nth-child(even) {
		background-color: #f8f9fa;
	}
	.scheme-table tr:hover {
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
	.export-btn:active {
		transform: translateY(0);
	}
	.chart-container {
		margin: 20px 0;
		padding: 20px;
		background: white;
		border-radius: 10px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	}
	/* Modal Styles */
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
		margin: 5% auto;
		padding: 0;
		border: 1px solid #888;
		width: 90%;
		max-width: 1200px;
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
	.detail-table {
		width: 100%;
		border-collapse: collapse;
		font-size: 13px;
	}
	.detail-table th {
		background: #4CAF50;
		color: white;
		padding: 10px;
		text-align: left;
		border: 1px solid #ddd;
	}
	.detail-table td {
		padding: 8px;
		border: 1px solid #ddd;
	}
	.detail-table tr:nth-child(even) {
		background-color: #f8f9fa;
	}
	.clickable-row {
		cursor: pointer;
	}
	.clickable-row:hover {
		background-color: #e3f2fd !important;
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
			<td align="center"><b>Daily Receipt Collection Dashboard</b></td>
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
		
		<!-- Export Buttons -->
		<tr>
			<td>
				<div class="export-buttons">
					<button type="button" class="export-btn" onclick="exportExcel('abstract')">
						📊 Download Abstract (Excel)
					</button>
					<button type="button" class="export-btn" onclick="exportExcel('detailed')">
						📋 Download Detailed (Excel)
					</button>
				</div>
			</td>
		</tr>
		
		<!-- Total Amount Display -->
		<tr>
			<td>
				<div class="dashboard-stat">
					<h3>Total Amount Collected</h3>
					<div class="amount">&#8377; <?php echo number_format($total_amount, 2); ?></div>
					<p>Period: <?php echo $date_from; ?> to <?php echo $date_to; ?></p>
				</div>
			</td>
		</tr>
		
		<!-- Chart Section -->
		<?php if(count($chart_data) > 0) { ?>
		<tr>
			<td>
				<div class="chart-container">
					<canvas id="collectionChart" width="400" height="200"></canvas>
				</div>
			</td>
		</tr>
		<?php } ?>
		
		<!-- Scheme-wise Breakdown Table -->
		<tr>
			<td>
				<fieldset class="fieldsetnew">
					<legend>Scheme-wise Collection Breakdown (Click on any row to view details)</legend>
					<?php if(count($scheme_data) > 0) { ?>
						<table class="scheme-table">
							<thead>
								<tr>
									<th width="5%">S.No</th>
									<th width="65%">Scheme Name</th>
									<th width="30%" style="text-align: right;">Amount (&#8377;)</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$sno = 1;
								foreach($scheme_data as $scheme) { 
									$scheme_id_attr = $scheme['scheme_id'] == 0 ? '0' : $scheme['scheme_id'];
									$scheme_name_attr = htmlspecialchars($scheme['scheme_name'], ENT_QUOTES);
								?>
								<tr class="clickable-row" onclick="showDetails('<?php echo $scheme_id_attr; ?>', '<?php echo $scheme_name_attr; ?>', '<?php echo $date_from; ?>', '<?php echo $date_to; ?>')">
									<td><?php echo $sno++; ?></td>
									<td><?php echo htmlspecialchars($scheme['scheme_name']); ?></td>
									<td class="amount-cell"><?php echo number_format($scheme['amount'], 2); ?></td>
								</tr>
								<?php } ?>
								<tr style="background-color: #c8e6c9; font-weight: bold;">
									<td colspan="2" style="text-align: right;">Total:</td>
									<td class="amount-cell">&#8377; <?php echo number_format($total_amount, 2); ?></td>
								</tr>
							</tbody>
						</table>
					<?php } else { ?>
						<p style="text-align: center; padding: 20px; color: #666;">
							No collection data found for the selected period.
						</p>
					<?php } ?>
				</fieldset>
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
	
	<!-- Chart Script -->
	<?php if(count($chart_data) > 0) { ?>
	<script>
		var ctx = document.getElementById('collectionChart').getContext('2d');
		var chartData = <?php echo json_encode($chart_data); ?>;
		
		var labels = chartData.map(item => item.label.length > 20 ? item.label.substring(0, 20) + '...' : item.label);
		var values = chartData.map(item => item.value);
		
		var colors = [
			'rgba(76, 175, 80, 0.8)',
			'rgba(33, 150, 243, 0.8)',
			'rgba(156, 39, 176, 0.8)',
			'rgba(255, 152, 0, 0.8)',
			'rgba(244, 67, 54, 0.8)',
			'rgba(0, 188, 212, 0.8)',
			'rgba(255, 87, 34, 0.8)',
			'rgba(63, 81, 181, 0.8)'
		];
		
		new Chart(ctx, {
			type: 'bar',
			data: {
				labels: labels,
				datasets: [{
					label: 'Amount Collected (₹)',
					data: values,
					backgroundColor: colors.slice(0, values.length),
					borderColor: colors.slice(0, values.length).map(c => c.replace('0.8', '1')),
					borderWidth: 2
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: true,
				plugins: {
					legend: {
						display: false
					},
					title: {
						display: true,
						text: 'Scheme-wise Collection Distribution',
						font: {
							size: 16,
							weight: 'bold'
						}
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