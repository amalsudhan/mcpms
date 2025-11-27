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
header("Content-Disposition: attachment; filename=Daily_Receipt_Dashboard_Abstract_".date('Ymd_His').".xls");

?>
<table border=1>
	<tr><td colspan="4" align="center"><h3>HDS Paying Counter</h3></td></tr>
	<tr><td colspan="4" align="center"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
	<tr><td colspan="4" align="Left"><b>Daily Receipt Collection Dashboard - Abstract Report</b></td></tr>
	<tr><td colspan="4" align="Left"><b>Period: <?php echo $date_from; ?> to <?php echo $date_to; ?></b></td></tr>
	<tr><td colspan="4"></td></tr>
	
	<?php
	// Get total amount
	$total_qry = "SELECT COALESCE(SUM(amount), 0) as total FROM accounts.daily_receipt_d 
				   WHERE rdate >= '$db_from' AND rdate <= '$db_to' 
				   AND status != 'cancelled'";
	$total_res = pg_query($conn, $total_qry);
	$total_amount = 0;
	if($total_res) {
		$total_row = pg_fetch_object($total_res);
		$total_amount = $total_row->total ? $total_row->total : 0;
	}
	?>
	
	<tr>
		<td colspan="3" align="left" style="font-weight:bold; font-size:14px; padding:10px;">Total Amount Collected:</td>
		<td align="right" style="font-weight:bold; font-size:14px; padding:10px;">₹ <?php echo number_format($total_amount, 2); ?></td>
	</tr>
	<tr><td colspan="4"></td></tr>
	
	<tr class="search_result_tbl">
		<th width="10%" height="32" scope="col" style="background:#4CAF50; color:white; padding:8px;">S.No</th>
		<th width="60%" scope="col" style="background:#4CAF50; color:white; padding:8px;">Scheme Name</th>
		<th width="30%" scope="col" style="background:#4CAF50; color:white; padding:8px; text-align:right;">Amount (₹)</th>
	</tr>
	
	<?php
	$scheme_data = array();
	
	// Get scheme-wise breakdown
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
				'scheme_name' => $scheme_row->scheme_name,
				'amount' => floatval($scheme_row->scheme_total)
			);
		}
	}
	
	// Get Cash receipts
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
				'scheme_name' => 'Cash Receipts',
				'amount' => $cash_total
			);
		}
	}
	
	// Get receipts without scheme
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
					'scheme_name' => $noscheme_row->rtype . ' (No Scheme)',
					'amount' => floatval($noscheme_row->noscheme_total)
				);
			}
		}
	}
	
	$sno = 1;
	foreach($scheme_data as $scheme) {
	?>
	<tr>
		<td align="left" height="35" scope="col"><?php echo $sno++; ?></td>
		<td align="left" scope="col"><?php echo htmlspecialchars($scheme['scheme_name']); ?></td>
		<td align="right" scope="col"><?php echo number_format($scheme['amount'], 2); ?></td>
	</tr>
	<?php
	}
	?>
	
	<tr style="background-color:#c8e6c9;">
		<td colspan="2" align="right" style="font-weight:bold; padding:10px;">Total:</td>
		<td align="right" style="font-weight:bold; padding:10px;">₹ <?php echo number_format($total_amount, 2); ?></td>
	</tr>
	<tr><td colspan="4"></td></tr>
	<tr><td colspan="4" align="center" style="font-size:11px; color:#666;">Generated on: <?php echo date('d/m/Y H:i:s'); ?></td></tr>
</table>
