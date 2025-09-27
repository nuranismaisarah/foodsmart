<?php
// Sambung DB
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foodsmart";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Ambil data form (POST)
$name = $_POST['name'] ?? '';
$contact = $_POST['contact'] ?? '';
$orderType = $_POST['orderType'] ?? '';
$instructions = empty($_POST['instructions']) ? '-' : $_POST['instructions'];
$totalPrice = isset($_POST['totalPrice']) ? floatval($_POST['totalPrice']) : 0;

// Get quantities
$qty_A = isset($_POST['qty_A']) ? intval($_POST['qty_A']) : 0;
$qty_B = isset($_POST['qty_B']) ? intval($_POST['qty_B']) : 0;
$qty_C = isset($_POST['qty_C']) ? intval($_POST['qty_C']) : 0;
$qty_D = isset($_POST['qty_D']) ? intval($_POST['qty_D']) : 0;
$table_num = isset($_POST['table_num']) ? intval($_POST['table_num']) : null;

// Validate required fields
if (empty($name) || empty($contact) || empty($orderType)) {
  die("Please fill in all required fields.");
}

// Insert ke table customers
$stmt = $conn->prepare("INSERT INTO customers (name, contact_number) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $contact);
$stmt->execute();
$customer_id = $conn->insert_id;
$stmt->close();

// Insert ke table orders
$stmt = $conn->prepare("INSERT INTO orders 
  (customer_id, order_type, instructions, total_price, qty_A, qty_B, qty_C, qty_D, table_num) 
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("issdiiiii", 
  $customer_id, $orderType, $instructions, $totalPrice, 
  $qty_A, $qty_B, $qty_C, $qty_D, $table_num);

$stmt->execute();
$stmt->close();

$conn->close();

// Redirect ke halaman thank you
header("Location: thankyou.html");
exit();
?>
