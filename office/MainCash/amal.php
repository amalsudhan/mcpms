<?php
// Database connection
$conn = pg_connect("host=localhost dbname=mcpmsnew user=mcpms password=mcpms");


   // include("../Functions/commonfns.php");
   //  $conn = dbconnect();
// Function to get collection details
function getCollectionData($conn, $counter = null, $shift = null, $date = null) {
    $whereClause = "WHERE cancel_flag != 3 AND (counter_sale_holdstatus IS NULL OR counter_sale_holdstatus = 0)";

    if ($counter !== null) {
        $whereClause .= " AND counter_index = $counter";
    }

    if ($shift !== null) {
        $whereClause .= " AND shift = $shift";
    }

    if ($date !== null) {
        $whereClause .= " AND bill_date = '$date'";
    }

    $query = "SELECT counter_index, shift, SUM(total) AS totalamnt FROM counter.sales_m $whereClause GROUP BY counter_index, shift ORDER BY counter_index, shift";
    $result = pg_query($conn, $query);
    
    $data = [];
    while ($row = pg_fetch_assoc($result)) {
        $counter_id = $row['counter_index'];
        $shift_id = $row['shift'];
        $total = $row['totalamnt'];

        // Get refund details
        $refund_query = "SELECT SUM(refund_amount) AS total_refund FROM counter.refund_m WHERE bill_index IN 
                        (SELECT bill_index FROM counter.sales_m WHERE counter_index = $counter_id) 
                        AND shift = $shift_id";
        $refund_result = pg_query($conn, $refund_query);
        $refund_row = pg_fetch_assoc($refund_result);
        $refund = $refund_row['total_refund'] ?? 0;

        $net_amount = $total - $refund;
        
        $data[$counter_id][$shift_id] = [
            'total' => $total,
            'refund' => $refund,
            'net' => $net_amount
        ];
    }

    return $data;
}

// Fetch collection data
$collectionData = getCollectionData($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            margin-top: 30px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table {
            margin-bottom: 0;
        }
        .highlight {
            font-weight: bold;
            color: #d9534f;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center text-primary">Counter-Wise Shift-Wise Collection Report</h2>

    <?php foreach ($collectionData as $counterId => $shifts) { ?>
        <div class="card my-3">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Counter: <span class="highlight"><?php echo $counterId; ?></span></h4>
            </div>
            <div class="card-body">
                <?php foreach ($shifts as $shiftId => $details) { ?>
                    <div class="mb-3">
                        <h5 class="text-success">Shift: <span class="highlight"><?php echo $shiftId; ?></span></h5>
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Total Amount</th>
                                    <th>Total Refund</th>
                                    <th>Net Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Rs. <?php echo number_format($details['total'], 2); ?></td>
                                    <td>Rs. <?php echo number_format($details['refund'], 2); ?></td>
                                    <td><strong>Rs. <?php echo number_format($details['net'], 2); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
