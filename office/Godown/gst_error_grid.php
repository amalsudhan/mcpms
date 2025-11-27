<?php
/**
 * GST Error Report - Server-side Data Source
 * Lists invoice entries with invalid GST combinations
 * Invalid: IGST > 0 AND (CGST > 0 OR SGST > 0)
 */

if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");

$conn = dbconnect();

// Get date parameters
$from_date = isset($_GET['from_date']) ? test_input($_GET['from_date']) : '';
$to_date = isset($_GET['to_date']) ? test_input($_GET['to_date']) : '';

// DataTables parameters
$start = isset($_GET['iDisplayStart']) ? intval($_GET['iDisplayStart']) : 0;
$length = isset($_GET['iDisplayLength']) ? intval($_GET['iDisplayLength']) : 10;
$search = isset($_GET['sSearch']) ? test_input($_GET['sSearch']) : '';
$sort_col = isset($_GET['iSortCol_0']) ? intval($_GET['iSortCol_0']) : 0;
$sort_dir = isset($_GET['sSortDir_0']) && strtolower($_GET['sSortDir_0']) == 'desc' ? 'DESC' : 'ASC';

// Column mapping for sorting
$columns = array(
    0 => 'pi.invoiceno',
    1 => 'pi.invoicedate',
    2 => 'pi.supplierid',
    3 => 'pid.productname',
    4 => 'pid.batchid',
    5 => 'pid.quantity',
    6 => 'pid.mrp',
    7 => 'pid.supplierrate',
    8 => 'pid.cgst',
    9 => 'pid.sgst',
    10 => 'pid.igst',
    11 => 'pid.ugst'
);

$sort_column = isset($columns[$sort_col]) ? $columns[$sort_col] : 'pi.invoicedate';

// Build WHERE clause
$where_conditions = array();
$where_conditions[] = "(pid.igst > 0 AND (pid.cgst > 0 OR pid.sgst > 0))";

if($from_date && $to_date) {
    $from_db = getdbdate($from_date);
    $to_db = getdbdate($to_date);
    $where_conditions[] = "pi.invoicedate BETWEEN '$from_db' AND '$to_db'";
}

if($search) {
    $search_condition = "(
        pi.invoiceno ILIKE '%$search%' OR 
        pi.supplierid ILIKE '%$search%' OR 
        pid.productname ILIKE '%$search%' OR 
        pid.batchid ILIKE '%$search%'
    )";
    $where_conditions[] = $search_condition;
}

$where_clause = implode(' AND ', $where_conditions);

// Count total records (without date filter for invalid entries)
$count_query_total = "SELECT COUNT(*) as cnt 
                      FROM godown.purchaseinvoice pi
                      INNER JOIN godown.purchaseinvoicedetails pid ON pi.invoiceindex = pid.invoiceindex
                      WHERE (pid.igst > 0 AND (pid.cgst > 0 OR pid.sgst > 0))";
$count_result_total = pg_query($conn, $count_query_total);
$total_records = 0;
if($count_result_total) {
    $count_row = pg_fetch_assoc($count_result_total);
    $total_records = $count_row['cnt'];
}

// Count filtered records
$count_query = "SELECT COUNT(*) as cnt 
                FROM godown.purchaseinvoice pi
                INNER JOIN godown.purchaseinvoicedetails pid ON pi.invoiceindex = pid.invoiceindex
                WHERE $where_clause";
$count_result = pg_query($conn, $count_query);
$filtered_records = 0;
if($count_result) {
    $count_row = pg_fetch_assoc($count_result);
    $filtered_records = $count_row['cnt'];
}

// Main query
$query = "SELECT 
            pi.invoiceindex,
            pi.invoiceno,
            pi.invoicedate,
            pi.supplierid,
            pi.totalamount,
            pid.productindex,
            pid.productname,
            pid.batchid,
            pid.cgst,
            pid.sgst,
            pid.igst,
            pid.ugst,
            pid.mrp,
            pid.supplierrate,
            pid.quantity
          FROM godown.purchaseinvoice pi
          INNER JOIN godown.purchaseinvoicedetails pid ON pi.invoiceindex = pid.invoiceindex
          WHERE $where_clause
          ORDER BY $sort_column $sort_dir
          LIMIT $length OFFSET $start";

$result = pg_query($conn, $query);

$data = array();
if($result) {
    while($row = pg_fetch_assoc($result)) {
        // Determine error type
        $error_type = '';
        $error_class = 'error-badge';
        
        if($row['igst'] > 0 && ($row['cgst'] > 0 || $row['sgst'] > 0)) {
            $error_type = 'IGST with CGST/SGST';
        }
        
        // Format date
        $invoice_date = date('d/m/Y', strtotime($row['invoicedate']));
        
        // Highlight conflicting values
        $cgst_display = number_format($row['cgst'], 2);
        $sgst_display = number_format($row['sgst'], 2);
        $igst_display = number_format($row['igst'], 2);
        $ugst_display = number_format($row['ugst'], 2);
        
        if($row['cgst'] > 0 && $row['igst'] > 0) {
            $cgst_display = '<span style="color:red;font-weight:bold;">' . $cgst_display . '</span>';
        }
        if($row['sgst'] > 0 && $row['igst'] > 0) {
            $sgst_display = '<span style="color:red;font-weight:bold;">' . $sgst_display . '</span>';
        }
        if($row['igst'] > 0 && ($row['cgst'] > 0 || $row['sgst'] > 0)) {
            $igst_display = '<span style="color:red;font-weight:bold;">' . $igst_display . '</span>';
        }
        
        $error_badge = '<span class="' . $error_class . '" style="background-color:#dc3545;color:white;padding:3px 8px;border-radius:3px;font-size:11px;">' . $error_type . '</span>';
        
        $data[] = array(
            htmlspecialchars($row['invoiceno']),
            $invoice_date,
            htmlspecialchars($row['supplierid']),
            htmlspecialchars($row['productname']),
            htmlspecialchars($row['batchid']),
            $row['quantity'],
            number_format($row['mrp'], 2),
            number_format($row['supplierrate'], 2),
            $cgst_display,
            $sgst_display,
            $igst_display,
            $ugst_display,
            $error_badge
        );
    }
}

// Output JSON response for DataTables
$output = array(
    "sEcho" => intval($_GET['sEcho']),
    "iTotalRecords" => $total_records,
    "iTotalDisplayRecords" => $filtered_records,
    "aaData" => $data
);

echo json_encode($output);
?>

