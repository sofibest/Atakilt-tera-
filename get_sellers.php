<?php
// get_sellers.php
require_once 'config.php';

header('Content-Type: application/json');

$block = $_GET['block'] ?? '';
$class = $_GET['class'] ?? '';

// Validate inputs
if (empty($block) || empty($class)) {
    echo json_encode(['error' => 'Block and Class are required']);
    exit();
}

$sql = "SELECT s.*, COUNT(p.id) as product_count 
        FROM sellers s 
        LEFT JOIN products p ON s.id = p.seller_id 
        WHERE s.block = ? AND s.class_number = ? 
        GROUP BY s.id";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("ss", $block, $class);
$stmt->execute();
$result = $stmt->get_result();

$sellers = [];
while ($row = $result->fetch_assoc()) {
    $sellers[] = $row;
}

echo json_encode($sellers);
?>