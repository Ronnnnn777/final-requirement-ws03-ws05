<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db_conn.php";

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Sorting option from URL
$sort = $_GET["sort"] ?? "newest_to_oldest";

// Allowed sorting options
$sortOptions = [
    "highest_to_lowest" => "total_amount DESC",
    "lowest_to_highest" => "total_amount ASC",
    "newest_to_oldest" => "transaction_date DESC",
    "oldest_to_newest" => "transaction_date ASC",
    "a_to_z" => "customer_name ASC",
    "z_to_a" => "customer_name DESC"
];

// Validate sort option
if (!array_key_exists($sort, $sortOptions)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid sorting option"]);
    exit;
}

// Safe ORDER BY from whitelist
$orderBy = $sortOptions[$sort];

$sql = "SELECT transaction_id, customer_name, product_name,
               quantity, total_amount, transaction_date
        FROM transactions
        ORDER BY $orderBy";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed"]);
    exit;
}

$transactions = [];

while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

echo json_encode($transactions, JSON_PRETTY_PRINT);

$conn->close();
?>
