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
	// Get date filters
	$from_date = isset($_POST['txt_from_date']) ? getdbdate(test_input($_POST['txt_from_date'])) : '';
	$to_date = isset($_POST['txt_to_date']) ? getdbdate(test_input($_POST['txt_to_date'])) : '';
	$display_from_date = isset($_POST['txt_from_date']) ? test_input($_POST['txt_from_date']) : $curnt_date;
	$display_to_date = isset($_POST['txt_to_date']) ? test_input($_POST['txt_to_date']) : $curnt_date;

	// Message for correction action
	$correction_message = '';

	// Handle correction of invalid GST entries:
	// For any row with IGST>0 and (CGST>0 OR SGST>0):
	//  - If CGST = 0 and SGST > 0  => set CGST = SGST
	//  - If SGST = 0 and CGST > 0  => set SGST = CGST
	//  - In all such rows          => set IGST = 0
	if (isset($_POST['btn_correct']) && $from_date && $to_date) {
		$update_qry = "
			UPDATE godown.purchase_invoice_d pid
			SET 
				cgst = CASE 
					WHEN pid.igst::numeric > 0 
					  AND pid.cgst::numeric = 0 
					  AND pid.sgst::numeric > 0 
					THEN pid.sgst 
					ELSE pid.cgst 
				END,
				sgst = CASE 
					WHEN pid.igst::numeric > 0 
					  AND pid.sgst::numeric = 0 
					  AND pid.cgst::numeric > 0 
					THEN pid.cgst 
					ELSE pid.sgst 
				END,
				igst = '0'
			FROM godown.purchase_invoice_m pim
			WHERE pim.invoice_index = pid.invoice_index
			  AND pim.invoice_date BETWEEN '$from_date' AND '$to_date'
			  AND (
					pid.igst::numeric > 0 
					AND 
					(pid.cgst::numeric > 0 OR pid.sgst::numeric > 0)
			  )
		";
		$res_update = pg_query($conn, $update_qry);
		if ($res_update) {
			$affected = pg_affected_rows($res_update);
			$correction_message = "Correction completed. Total rows updated: ".$affected;
		} else {
			$correction_message = "Error while correcting invalid entries.";
		}
	}
?>
<!doctype html>
<html>
<head>
	<meta charset='utf-8'>
	<title>GST Error Report - Govt.Medical College Hospital</title>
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
		.gst-error-table {
			width: 100%;
			border-collapse: collapse;
		}
		.gst-error-table th, .gst-error-table td {
			border: 1px solid #ddd;
			padding: 8px;
			text-align: left;
		}
		.gst-error-table th {
			background-color: #4472C4;
			color: white;
		}
		.gst-error-table tr:nth-child(even) {
			background-color: #f2f2f2;
		}
		.gst-error-table tr:hover {
			background-color: #ddd;
		}
		.error-badge {
			background-color: #dc3545;
			color: white;
			padding: 3px 8px;
			border-radius: 3px;
			font-size: 11px;
		}
		.summary-box {
			background: #fff3cd;
			border: 1px solid #ffc107;
			padding: 15px;
			border-radius: 5px;
			margin-bottom: 20px;
		}
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
?>
<br><br><br><br>
<div class="report-container">
	<form id="frm" name="frm" method="post">
		<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
			<tr class="headerrow">
				<td colspan="6" align="center"><b>GST ERROR REPORT - INVALID GST ENTRIES</b></td>
			</tr>
			<tr>
				<td colspan="6">
					<fieldset class="fieldsetnew">
						<legend>Filter Options</legend>
						<table width="100%" border="0">
							<tr>
								<td width="15%" align="right">From Date <span class="mandatory">*</span></td>
								<td width="3%">:</td>
								<td width="20%">
									<input type="text" name="txt_from_date" id="txt_from_date" value="<?php echo $display_from_date; ?>" class="txtbox" maxlength="10">
									<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
									<script type="text/javascript">
										Calendar.setup({
											inputField: "txt_from_date",
											ifFormat: "%d/%m/%Y",
											button: "cal1"
										});
									</script>
								</td>
								<td width="15%" align="right">To Date <span class="mandatory">*</span></td>
								<td width="3%">:</td>
								<td width="20%">
									<input type="text" name="txt_to_date" id="txt_to_date" value="<?php echo $display_to_date; ?>" class="txtbox" maxlength="10">
									<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
									<script type="text/javascript">
										Calendar.setup({
											inputField: "txt_to_date",
											ifFormat: "%d/%m/%Y",
											button: "cal2"
										});
									</script>
								</td>
								<td width="24%">
									<input type="submit" name="btn_search" id="btn_search" class="button1m" value="Search">
									<input type="button" name="btn_clear" id="btn_clear" class="button1m" value="Clear" onclick="clearForm();">
									<input type="button" name="btn_export" id="btn_export" class="button1m" value="Export Excel" onclick="exportToExcel();">
									<input type="submit" name="btn_correct" id="btn_correct" class="button1m" value="Correct Invalid IGST" onclick="return confirmCorrect();">
								</td>
							</tr>
						</table>
						<br>
						<div style="background: #e7f3ff; padding: 10px; border-radius: 5px; border-left: 4px solid #0066cc;">
							<strong>Note:</strong> This report lists invoice entries with invalid GST combinations.<br>
							<ul style="margin: 5px 0 0 20px;">
								<li><strong>Valid Intra-State:</strong> CGST + SGST (IGST must be 0)</li>
								<li><strong>Valid Inter-State:</strong> IGST only (CGST & SGST must be 0)</li>
								<li><span class="warning-text">Invalid:</span> IGST with CGST or SGST together</li>
							</ul>
						</div>
					</fieldset>
				</td>
			</tr>
		</table>
		<?php if($correction_message) { ?>
		<div style="margin-top:10px; padding:8px; border-radius:4px; background-color:#e9f7ef; border:1px solid #28a745; color:#155724; font-weight:bold;">
			<?php echo htmlspecialchars($correction_message); ?>
		</div>
		<?php } ?>
	</form>

	<?php
	if(isset($_POST['btn_search']) && $from_date && $to_date) {
		// Query to find invalid GST entries
		// Invalid entries: IGST > 0 AND (CGST > 0 OR SGST > 0)
		$query = "SELECT 
					pim.invoice_index,
					pim.invoiceno,
					pim.invoice_date,
					pim.supplier,
					pim.amount,
					pid.product_index,
					pm.description AS productname,
					pid.batch_id,
					pid.cgst,
					pid.sgst,
					pid.igst,
					pid.ugst,
					pid.mrp,
					pid.supplier_rate,
					pid.qty
				FROM godown.purchase_invoice_m pim
				INNER JOIN godown.purchase_invoice_d pid ON pim.invoice_index = pid.invoice_index
				LEFT JOIN parameter.product_m pm ON pm.product_index = pid.product_index
				WHERE pim.invoice_date BETWEEN '$from_date' AND '$to_date'
				AND (
					(pid.igst::numeric > 0 AND pid.cgst::numeric > 0)
					OR
					(pid.igst::numeric > 0 AND pid.sgst::numeric > 0)
				)
				ORDER BY pim.invoice_date DESC, pim.invoiceno, pm.description";
		
		$result = pg_query($conn, $query);
		$total_errors = 0;
		$error_records = array();
		
		if($result) {
			while($row = pg_fetch_assoc($result)) {
				$error_records[] = $row;
				$total_errors++;
			}
		}
	?>
	
	<div class="summary-box">
		<h3 style="margin: 0 0 10px 0;">Summary</h3>
		<table>
			<tr>
				<td><strong>Date Range:</strong></td>
				<td><?php echo $display_from_date . ' to ' . $display_to_date; ?></td>
			</tr>
			<tr>
				<td><strong>Total Invalid Entries Found:</strong></td>
				<td><span class="error-badge"><?php echo $total_errors; ?></span></td>
			</tr>
		</table>
	</div>
	
	<?php if($total_errors > 0) { ?>
	<fieldset class="fieldsetnew">
		<legend>Invalid GST Entries</legend>
		<div style="overflow-x: auto;">
			<table id="gst_error_table" class="gst-error-table display" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th>S.No</th>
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
				<tbody>
					<?php 
					$sno = 1;
					foreach($error_records as $record) {
						$error_type = '';
						if($record['igst'] > 0 && ($record['cgst'] > 0 || $record['sgst'] > 0)) {
							$error_type = 'IGST with CGST/SGST';
						}
					?>
					<tr class="error-row">
						<td><?php echo $sno++; ?></td>
						<td><?php echo htmlspecialchars($record['invoiceno']); ?></td>
						<td><?php echo date('d/m/Y', strtotime($record['invoice_date'])); ?></td>
						<td><?php echo htmlspecialchars($record['supplier']); ?></td>
						<td><?php echo htmlspecialchars($record['productname']); ?></td>
						<td><?php echo htmlspecialchars($record['batch_id']); ?></td>
						<td><?php echo $record['qty']; ?></td>
						<td><?php echo number_format($record['mrp'], 2); ?></td>
						<td><?php echo number_format($record['supplier_rate'], 2); ?></td>
						<td class="<?php echo ($record['cgst'] > 0 && $record['igst'] > 0) ? 'warning-text' : ''; ?>">
							<?php echo number_format($record['cgst'], 2); ?>
						</td>
						<td class="<?php echo ($record['sgst'] > 0 && $record['igst'] > 0) ? 'warning-text' : ''; ?>">
							<?php echo number_format($record['sgst'], 2); ?>
						</td>
						<td class="<?php echo ($record['igst'] > 0) ? 'warning-text' : ''; ?>">
							<?php echo number_format($record['igst'], 2); ?>
						</td>
						<td><?php echo number_format($record['ugst'], 2); ?></td>
						<td><span class="error-badge"><?php echo $error_type; ?></span></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</fieldset>
	<?php } else { ?>
	<div style="text-align: center; padding: 50px; background: #d4edda; border: 1px solid #28a745; border-radius: 5px;">
		<h3 style="color: #28a745; margin: 0;">✓ No Invalid GST Entries Found</h3>
		<p style="margin: 10px 0 0 0;">All GST entries within the selected date range are valid.</p>
	</div>
	<?php } ?>
	
	<?php } ?>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		if($('#gst_error_table').length) {
			$('#gst_error_table').DataTable({
				"order": [[1, 'desc']],
				"pageLength": 25,
				"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
				"dom": 'Bfrtip',
				"buttons": ['copy', 'csv', 'excel', 'pdf', 'print']
			});
			
			$('#gst_error_table thead').css({
				'cursor': 'pointer',
				'font-size': 'small'
			});
			$('#gst_error_table tbody').css({
				'font-size': 'small'
			});
		}
	});
	
	function clearForm() {
		document.getElementById('txt_from_date').value = '<?php echo $curnt_date; ?>';
		document.getElementById('txt_to_date').value = '<?php echo $curnt_date; ?>';
	}
	
	function exportToExcel() {
		var table = document.getElementById('gst_error_table');
		if(!table) {
			alert('No data to export. Please search first.');
			return;
		}
		
		var html = table.outerHTML;
		var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
		var downloadLink = document.createElement("a");
		document.body.appendChild(downloadLink);
		downloadLink.href = url;
		downloadLink.download = 'GST_Error_Report_<?php echo date("Y-m-d"); ?>.xls';
		downloadLink.click();
		document.body.removeChild(downloadLink);
	}
	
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
	
	function confirmCorrect() {
		return confirm('Do you want to set IGST = 0 for all invalid entries in the selected date range?');
	}
	
	document.getElementById('frm').onsubmit = function() {
		return validateDates();
	};
</script>

</body>
</html>

