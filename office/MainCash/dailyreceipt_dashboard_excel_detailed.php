<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date_from = isset($_GET['date_from']) ? test_input($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? test_input($_GET['date_to']) : '';

if(!$date_from || !$date_to) {
	$date_from = isset($_SESSION['dashboard_date_from']) ? $_SESSION['dashboard_date_from'] : date('d/m/Y');
	$date_to = isset($_SESSION['dashboard_date_to']) ? $_SESSION['dashboard_date_to'] : date('d/m/Y');
}

$db_from = getdbdate($date_from);
$db_to = getdbdate($date_to);

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=Daily_Receipt_Dashboard_Detailed_".date('Ymd_His').".xls");

?>
<table border=1>
	<tr><td colspan="9" align="center"><h3>HDS Paying Counter</h3></td></tr>
	<tr><td colspan="9" align="center"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
	<tr><td colspan="9" align="Left"><b>Daily Receipt Collection Dashboard - Detailed Report</b></td></tr>
	<tr><td colspan="9" align="Left"><b>Period: <?php echo $date_from; ?> to <?php echo $date_to; ?></b></td></tr>
	<tr><td colspan="9"></td></tr>
	
	<tr class="search_result_tbl">
		<th width="5%" height="32" scope="col" style="background:#4CAF50; color:white; padding:8px;">S.No</th>
		<th width="12%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Ref. No</th>
		<th width="10%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Date</th>
		<th width="10%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Type</th>
		<th width="15%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Scheme</th>
		<th width="20%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Particulars</th>
		<th width="15%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Remarks</th>
		<th width="8%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Status</th>
		<th width="10%" scope="col" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Amount (₹)</th>
	</tr>
	
	<?php
	// Get all detailed records
	$detail_qry = "SELECT dr.receipt_index, dr.refno, dr.rtype, dr.rdate, dr.amount, 
						dr.particulars, dr.remarks, dr.status,
						COALESCE(cm.cname, '') as scheme_name
					FROM accounts.daily_receipt_d dr
					LEFT JOIN parameter.lp_customer_m cm ON dr.scheme_id = cm.customer_index
					WHERE dr.rdate >= '$db_from' AND dr.rdate <= '$db_to' 
					AND dr.status != 'cancelled'
					ORDER BY dr.rdate DESC, dr.receipt_index DESC";
	
	$detail_res = pg_query($conn, $detail_qry);
	$total_amount = 0;
	$sno = 1;
	
	if($detail_res && pg_num_rows($detail_res) > 0) {
		while($row = pg_fetch_object($detail_res)) {
			$total_amount += floatval($row->amount);
			$scheme_display = '';
			if($row->rtype == 'Cash') {
				$scheme_display = 'Cash';
			} else {
				$scheme_display = $row->scheme_name ? $row->scheme_name : ($row->scheme_id ? 'Unknown' : '-');
			}
	?>
	<tr>
		<td align="left" height="35" scope="col"><?php echo $sno++; ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($row->refno ? $row->refno : '-'); ?></td>
		<td align="left" scope="col"><?php echo getdisplaydate($row->rdate); ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($row->rtype); ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($scheme_display); ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($row->particulars ? $row->particulars : '-'); ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($row->remarks ? $row->remarks : '-'); ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($row->status); ?></td>
		<td align="right" scope="col"><?php echo number_format($row->amount, 2); ?></td>
	</tr>
	<?php
		}
	} else {
	?>
	<tr>
		<td colspan="9" align="center" style="padding:20px; color:#666;">No records found for the selected period.</td>
	</tr>
	<?php
	}
	?>
	
	<tr style="background-color:#c8e6c9;">
		<td colspan="8" align="right" style="font-weight:bold; padding:10px;">Total (<?php echo ($sno-1); ?> records):</td>
		<td align="right" style="font-weight:bold; padding:10px;">₹ <?php echo number_format($total_amount, 2); ?></td>
	</tr>
	<tr><td colspan="9"></td></tr>
	<tr><td colspan="9" align="center" style="font-size:11px; color:#666;">Generated on: <?php echo date('d/m/Y H:i:s'); ?></td></tr>
</table>
