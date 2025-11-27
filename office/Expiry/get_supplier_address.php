<?php
include("../Functions/commonfns.php");

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database
$conn = dbconnect();
if (!$conn) {
    echo json_encode(['error' => 'Failed to connect to database']);
    exit;
}

// Get and sanitize supplier name
$supplierName = isset($_GET['supplier']) ? trim($_GET['supplier']) : '';

if (empty($supplierName)) {
    echo json_encode(['error' => 'Supplier name is required']);
    exit;
}

// Prepare SQL query
$sql = "SELECT address, city, state, pincode 
        FROM supplier_m 
        WHERE supplier_name = :supplier_name 
        LIMIT 1";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':supplier_name', $supplierName, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo json_encode($result);
    } else {
        echo json_encode([
            'address' => '',
            'city'    => '',
            'state'   => '',
            'pincode' => '',
            'message' => 'No supplier found'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode(['error' => 'Query failed', 'details' => $e->getMessage()]);
}
?>