<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	$conn = dbconnect();
	$curnt_date = date('d/m/Y');
	$cur_userid = getCurUserId();
	$roleid = $_SESSION['user_role'];
	
	if(isset($_REQUEST['pstr']))
		$encripted_menuidies = $_REQUEST['pstr'];
	else
		$encripted_menuidies = isset($_SESSION['pster_excel']) ? $_SESSION['pster_excel'] : '';
	$_SESSION['pster_excel'] = $encripted_menuidies;
	
	$flagfunc = check_permission($encripted_menuidies, $conn, $cur_userid, $roleid);
?>
<!doctype html>
<html>
<head>
	<meta charset='utf-8'>
	<title>GST Error Admin Report - Govt.Medical College Hospital</title>
	<link rel="stylesheet" href="../css/jquery.css">
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	
	<style type="text/css">
		@import url("../js/jscalendar/calendar-win2k-cold-2.css");
	</style>
	<style type="text/css">
		@import url("../css/mcpmsstyle.css");
	</style>
	<style type="text/css">
		.mandatory { color: red; }
		.error-row { background-color: #ffcccc !important; }
		.warning-text { color: #cc0000; font-weight: bold; }
		.report-container {
			margin: 20px auto;
			width: 95%;
		}
		.filter-section {
			background: #f5f5f5;
			padding: 15px;
			border-radius: 5px;
			margin-bottom: 20px;
		}
		.summary-box {
			background: #fff3cd;
			border: 1px solid #ffc107;
			padding: 15px;
			border-radius: 5px;
			margin-bottom: 20px;
		}
		.info-box {
			background: #e7f3ff;
			padding: 10px;
			border-radius: 5px;
			border-left: 4px solid #0066cc;
			margin-top: 10px;
		}
		.success-box {
			text-align: center;
			padding: 50px;
			background: #d4edda;
			border: 1px solid #28a745;
			border-radius: 5px;
		}
		.error-badge {
			background-color: #dc3545;
			color: white;
			padding: 3px 8px;
			border-radius: 3px;
			font-size: 11px;
		}
		.btn-group {
			margin: 10px 0;
		}
		.btn-group button {
			margin-right: 5px;
		}
		#gst_error_grid thead th {
			background-color: #4472C4;
			color: white;
		}
		#gst_error_grid tbody tr:hover {
			background-color: #e8f4ff;
		}
		.loading-overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(255,255,255,0.8);
			display: none;
			z-index: 9999;
			text-align: center;
			padding-top: 200px;
		}
		@media print {
			.no-print { display: none !important; }
			.report-container { width: 100% !important; }
		}
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
?>
<br><br><br><br>
<?php
if($flagfunc) {
?>

<div class="loading-overlay" id="loadingOverlay">
	<img src="../images/processing.gif" width="50" height="50"><br>
	<h3>Loading Data...</h3>
</div>

<div class="report-container">
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>GST ERROR ADMIN REPORT - INVALID GST ENTRIES</b></td>
		</tr>
		<tr>
			<td colspan="6">
				<fieldset class="fieldsetnew">
					<legend>Filter Options</legend>
					<table width="100%" border="0">
						<tr>
							<td width="12%" align="right">From Date <span class="mandatory">*</span></td>
							<td width="3%">:</td>
							<td width="18%">
								<input type="text" name="txt_from_date" id="txt_from_date" value="<?php echo $curnt_date; ?>" class="txtbox" maxlength="10">
								<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
								<script type="text/javascript">
									Calendar.setup({
										inputField: "txt_from_date",
										ifFormat: "%d/%m/%Y",
										button: "cal1"
									});
								</script>
							</td>
							<td width="12%" align="right">To Date <span class="mandatory">*</span></td>
							<td width="3%">:</td>
							<td width="18%">
								<input type="text" name="txt_to_date" id="txt_to_date" value="<?php echo $curnt_date; ?>" class="txtbox" maxlength="10">
								<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
								<script type="text/javascript">
									Calendar.setup({
										inputField: "txt_to_date",
										ifFormat: "%d/%m/%Y",
										button: "cal2"
									});
								</script>
							</td>
							<td width="34%" class="no-print">
								<input type="button" name="btn_search" id="btn_search" class="button1m" value="Search" onclick="loadGSTErrors();">
								<input type="button" name="btn_clear" id="btn_clear" class="button1m" value="Clear" onclick="clearForm();">
								<input type="button" name="btn_print" id="btn_print" class="button1m" value="Print" onclick="window.print();">
								<input type="button" name="btn_export" id="btn_export" class="button1m" value="Export Excel" onclick="exportToExcel();">
							</td>
						</tr>
					</table>
					<div class="info-box">
						<strong>Note:</strong> This report lists invoice entries with invalid GST combinations.<br>
						<ul style="margin: 5px 0 0 20px;">
							<li><strong>Valid Intra-State:</strong> CGST + SGST only (IGST must be 0)</li>
							<li><strong>Valid Inter-State:</strong> IGST only (CGST & SGST must be 0)</li>
							<li><span class="warning-text">Invalid:</span> IGST together with CGST or SGST</li>
						</ul>
					</div>
				</fieldset>
			</td>
		</tr>
	</table>

	<div id="summary_section" class="summary-box" style="display:none;">
		<h3 style="margin: 0 0 10px 0;">Summary</h3>
		<table>
			<tr>
				<td><strong>Date Range:</strong></td>
				<td id="date_range_display"></td>
			</tr>
			<tr>
				<td><strong>Total Invalid Entries Found:</strong></td>
				<td><span class="error-badge" id="total_errors_display">0</span></td>
			</tr>
		</table>
	</div>

	<div id="results_section" style="display:none;">
		<fieldset class="fieldsetnew">
			<legend>Invalid GST Entries</legend>
			<div style="overflow-x: auto;">
				<table id="gst_error_grid" class="display" cellspacing="0" width="100%">
					<thead>
						<tr>
							<th>Invoice No</th>
							<th>Invoice Date</th>
							<th>Supplier ID</th>
							<th>Product Name</th>
							<th>Batch ID</th>
							<th>Qty</th>
							<th>MRP</th>
							<th>Supplier Rate</th>
							<th>CGST</th>
							<th>SGST</th>
							<th>IGST</th>
							<th>UGST</th>
							<th>Error Type</th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<th>Invoice No</th>
							<th>Invoice Date</th>
							<th>Supplier ID</th>
							<th>Product Name</th>
							<th>Batch ID</th>
							<th>Qty</th>
							<th>MRP</th>
							<th>Supplier Rate</th>
							<th>CGST</th>
							<th>SGST</th>
							<th>IGST</th>
							<th>UGST</th>
							<th>Error Type</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</fieldset>
	</div>

	<div id="no_results_section" class="success-box" style="display:none;">
		<h3 style="color: #28a745; margin: 0;">✓ No Invalid GST Entries Found</h3>
		<p style="margin: 10px 0 0 0;">All GST entries within the selected date range are valid.</p>
	</div>

	<div id="initial_message" style="text-align: center; padding: 50px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 5px; margin-top: 20px;">
		<h3 style="color: #6c757d; margin: 0;">Select Date Range and Click Search</h3>
		<p style="margin: 10px 0 0 0;">Please select the From Date and To Date, then click the Search button to view invalid GST entries.</p>
	</div>
</div>

<script type="text/javascript">
	var gstErrorTable = null;

	function validateDates() {
		var fromDate = document.getElementById('txt_from_date').value;
		var toDate = document.getElementById('txt_to_date').value;
		
		if(!fromDate) {
			alert('Please select From Date');
			document.getElementById('txt_from_date').focus();
			return false;
		}
		if(!toDate) {
			alert('Please select To Date');
			document.getElementById('txt_to_date').focus();
			return false;
		}
		return true;
	}

	function loadGSTErrors() {
		if(!validateDates()) return;

		var fromDate = $('#txt_from_date').val();
		var toDate = $('#txt_to_date').val();

		$('#loadingOverlay').show();
		$('#initial_message').hide();
		$('#no_results_section').hide();
		$('#results_section').hide();
		$('#summary_section').hide();

		// Destroy existing DataTable if exists
		if(gstErrorTable !== null) {
			gstErrorTable.destroy();
			$('#gst_error_grid').empty();
			// Rebuild header
			$('#gst_error_grid').html('<thead><tr>' +
				'<th>Invoice No</th>' +
				'<th>Invoice Date</th>' +
				'<th>Supplier ID</th>' +
				'<th>Product Name</th>' +
				'<th>Batch ID</th>' +
				'<th>Qty</th>' +
				'<th>MRP</th>' +
				'<th>Supplier Rate</th>' +
				'<th>CGST</th>' +
				'<th>SGST</th>' +
				'<th>IGST</th>' +
				'<th>UGST</th>' +
				'<th>Error Type</th>' +
				'</tr></thead><tfoot><tr>' +
				'<th>Invoice No</th>' +
				'<th>Invoice Date</th>' +
				'<th>Supplier ID</th>' +
				'<th>Product Name</th>' +
				'<th>Batch ID</th>' +
				'<th>Qty</th>' +
				'<th>MRP</th>' +
				'<th>Supplier Rate</th>' +
				'<th>CGST</th>' +
				'<th>SGST</th>' +
				'<th>IGST</th>' +
				'<th>UGST</th>' +
				'<th>Error Type</th>' +
				'</tr></tfoot>');
		}

		// Initialize DataTable with server-side processing
		gstErrorTable = $('#gst_error_grid').DataTable({
			"processing": true,
			"serverSide": true,
			"ajax": {
				"url": "gst_error_grid.php?from_date=" + fromDate + "&to_date=" + toDate,
				"dataSrc": function(json) {
					$('#loadingOverlay').hide();
					
					if(json.iTotalDisplayRecords > 0) {
						$('#summary_section').show();
						$('#results_section').show();
						$('#no_results_section').hide();
						$('#date_range_display').text(fromDate + ' to ' + toDate);
						$('#total_errors_display').text(json.iTotalDisplayRecords);
					} else {
						$('#summary_section').show();
						$('#results_section').hide();
						$('#no_results_section').show();
						$('#date_range_display').text(fromDate + ' to ' + toDate);
						$('#total_errors_display').text('0');
					}
					
					return json.aaData;
				}
			},
			"order": [[1, 'desc']],
			"pageLength": 25,
			"lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
			"columnDefs": [
				{ "orderable": false, "targets": 12 }
			]
		});

		$('#gst_error_grid thead').css({
			'cursor': 'pointer',
			'font-size': 'small'
		});
		$('#gst_error_grid tbody, tfoot').css({
			'font-size': 'small'
		});
	}

	function clearForm() {
		var today = '<?php echo $curnt_date; ?>';
		document.getElementById('txt_from_date').value = today;
		document.getElementById('txt_to_date').value = today;
		
		$('#initial_message').show();
		$('#summary_section').hide();
		$('#results_section').hide();
		$('#no_results_section').hide();
		
		if(gstErrorTable !== null) {
			gstErrorTable.destroy();
			gstErrorTable = null;
		}
	}

	function exportToExcel() {
		var fromDate = $('#txt_from_date').val();
		var toDate = $('#txt_to_date').val();
		
		if(!validateDates()) return;
		
		window.location.href = 'gst_error_export.php?from_date=' + fromDate + '&to_date=' + toDate;
	}

	$(document).ready(function() {
		// Enable Enter key to trigger search
		$('#txt_from_date, #txt_to_date').keypress(function(e) {
			if(e.which == 13) {
				loadGSTErrors();
			}
		});
	});
</script>

<?php
} else {
	print("<script>alert('Not Sufficient Privilege!!');</script>");
}
?>
</body>
</html>

