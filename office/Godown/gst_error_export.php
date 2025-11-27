<?php
/**
 * GST Error Report - Excel Export
 * Exports invalid GST entries to Excel format
 */

if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");

$conn = dbconnect();

// Get date parameters
$from_date = isset($_GET['from_date']) ? test_input($_GET['from_date']) : '';
$to_date = isset($_GET['to_date']) ? test_input($_GET['to_date']) : '';

if(!$from_date || !$to_date) {
    die('Invalid date parameters');
}

$from_db = getdbdate($from_date);
$to_db = getdbdate($to_date);

// Query to get all invalid GST entries
$query = "SELECT 
            pi.invoiceno,
            pi.invoicedate,
            pi.supplierid,
            pi.totalamount,
            pid.productname,
            pid.batchid,
            pid.quantity,
            pid.mrp,
            pid.supplierrate,
            pid.cgst,
            pid.sgst,
            pid.igst,
            pid.ugst
          FROM godown.purchaseinvoice pi
          INNER JOIN godown.purchaseinvoicedetails pid ON pi.invoiceindex = pid.invoiceindex
          WHERE pi.invoicedate BETWEEN '$from_db' AND '$to_db'
          AND (pid.igst > 0 AND (pid.cgst > 0 OR pid.sgst > 0))
          ORDER BY pi.invoicedate DESC, pi.invoiceno, pid.productname";

$result = pg_query($conn, $query);

// Set headers for Excel download
$filename = "GST_Error_Report_" . date('Y-m-d_H-i-s') . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Start Excel output
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>

<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #4472C4; color: white; font-weight: bold; }
        .header-row { background-color: #4472C4; color: white; }
        .error-cell { background-color: #ffcccc; color: #cc0000; font-weight: bold; }
        .title { font-size: 16px; font-weight: bold; text-align: center; }
        .subtitle { font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="14" class="title">GST ERROR REPORT - INVALID GST ENTRIES</td>
        </tr>
        <tr>
            <td colspan="14" class="subtitle">Date Range: <?php echo $from_date . ' to ' . $to_date; ?></td>
        </tr>
        <tr>
            <td colspan="14" class="subtitle">Generated on: <?php echo date('d/m/Y H:i:s'); ?></td>
        </tr>
        <tr><td colspan="14">&nbsp;</td></tr>
        <tr class="header-row">
            <th>S.No</th>
            <th>Invoice No</th>
            <th>Invoice Date</th>
            <th>Supplier ID</th>
            <th>Product Name</th>
            <th>Batch ID</th>
            <th>Quantity</th>
            <th>MRP</th>
            <th>Supplier Rate</th>
            <th>CGST</th>
            <th>SGST</th>
            <th>IGST</th>
            <th>UGST</th>
            <th>Error Type</th>
        </tr>
        <?php
        $sno = 1;
        $total_records = 0;
        
        if($result) {
            while($row = pg_fetch_assoc($result)) {
                $total_records++;
                
                // Determine error type
                $error_type = '';
                if($row['igst'] > 0 && ($row['cgst'] > 0 || $row['sgst'] > 0)) {
                    $error_type = 'IGST with CGST/SGST';
                }
                
                // Check which cells should be highlighted
                $cgst_class = ($row['cgst'] > 0 && $row['igst'] > 0) ? 'error-cell' : '';
                $sgst_class = ($row['sgst'] > 0 && $row['igst'] > 0) ? 'error-cell' : '';
                $igst_class = ($row['igst'] > 0 && ($row['cgst'] > 0 || $row['sgst'] > 0)) ? 'error-cell' : '';
                
                $invoice_date = date('d/m/Y', strtotime($row['invoicedate']));
        ?>
        <tr>
            <td><?php echo $sno++; ?></td>
            <td><?php echo htmlspecialchars($row['invoiceno']); ?></td>
            <td><?php echo $invoice_date; ?></td>
            <td><?php echo htmlspecialchars($row['supplierid']); ?></td>
            <td><?php echo htmlspecialchars($row['productname']); ?></td>
            <td><?php echo htmlspecialchars($row['batchid']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo number_format($row['mrp'], 2); ?></td>
            <td><?php echo number_format($row['supplierrate'], 2); ?></td>
            <td class="<?php echo $cgst_class; ?>"><?php echo number_format($row['cgst'], 2); ?></td>
            <td class="<?php echo $sgst_class; ?>"><?php echo number_format($row['sgst'], 2); ?></td>
            <td class="<?php echo $igst_class; ?>"><?php echo number_format($row['igst'], 2); ?></td>
            <td><?php echo number_format($row['ugst'], 2); ?></td>
            <td><?php echo $error_type; ?></td>
        </tr>
        <?php
            }
        }
        ?>
        <tr><td colspan="14">&nbsp;</td></tr>
        <tr>
            <td colspan="14"><strong>Total Invalid Entries: <?php echo $total_records; ?></strong></td>
        </tr>
    </table>
</body>
</html>

