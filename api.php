<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get POST data
$input = file_get_contents('php://input');
if (!empty($input)) {
    parse_str($input, $_POST);
}

$snack = $_POST['snack'] ?? '';
$price = $_POST['price'] ?? '';
$cash = $_POST['cash'] ?? '';
$quantity = $_POST['quantity'] ?? '';

// Initialize response array
$response = [
    'success' => false,
    'error' => '',
    'snack' => $snack,
    'quantity' => $quantity,
    'total_cost' => 0,
    'cash' => $cash,
    'change' => 0
];

// Log received data for debugging
error_log("Received data - Snack: $snack, Price: $price, Cash: $cash, Quantity: $quantity");

// Check for empty fields
if (empty($snack) || empty($price) || empty($cash) || empty($quantity)) {
    $response['error'] = 'All fields are required. Please fill in all inputs.';
    echo json_encode($response);
    exit;
}

// Validate data types
if (!is_numeric($price) || !is_numeric($cash) || !is_numeric($quantity)) {
    $response['error'] = 'Invalid data format. Price, cash, and quantity must be numbers.';
    echo json_encode($response);
    exit;
}

// Convert to proper data types
$price = floatval($price);
$cash = floatval($cash);
$quantity = intval($quantity);

// Validate positive values
if ($price <= 0 || $cash < 0 || $quantity <= 0) {
    $response['error'] = 'Price and quantity must be positive values. Cash cannot be negative.';
    echo json_encode($response);
    exit;
}

// Calculate total cost
$total_cost = $price * $quantity;
$response['total_cost'] = number_format($total_cost, 2, '.', '');

// Check if cash is sufficient
if ($cash < $total_cost) {
    $response['error'] = 'Insufficient cash. Please provide enough money for your purchase.';
    echo json_encode($response);
    exit;
}

// Calculate change
$change = $cash - $total_cost;
$response['change'] = number_format($change, 2, '.', '');
$response['cash'] = number_format($cash, 2, '.', '');

// Transaction successful
$response['success'] = true;
$response['error'] = '';

// Log successful transaction
error_log("Successful transaction - Snack: $snack, Total: $total_cost, Cash: $cash, Change: $change");

echo json_encode($response);
?>