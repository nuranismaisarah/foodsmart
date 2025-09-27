<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Connect to database
  $conn = new mysqli("localhost", "root", "", "foodsmart");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Capture POST data
  $name         = $_POST['name'] ?? '';
  $email        = $_POST['email'] ?? '';
  $contact      = $_POST['contact'] ?? '';
  $address      = $_POST['address'] ?? '';
  $instructions = $_POST['instructions'] ?? '-';
  $qtyA         = intval($_POST['qty_A'] ?? 0);
  $qtyB         = intval($_POST['qty_B'] ?? 0);
  $qtyC         = intval($_POST['qty_C'] ?? 0);
  $qtyD         = intval($_POST['qty_D'] ?? 0);
  $total        = floatval($_POST['totalPrice'] ?? 0);
  $payment      = $_POST['payment_method'] ?? '';

  // Validate required fields
  if (empty($name) || empty($email) || empty($contact) || empty($payment) || $total <= 0) {
    echo "❌ Invalid data submitted.";
    exit();
  }

  // Prepare insert query
  $stmt = $conn->prepare("
    INSERT INTO online_orders 
    (name, email, contact_number, address, payment_method, instructions, qty_A, qty_B, qty_C, qty_D, total_price, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
  ");

  $stmt->bind_param(
    "sssssssiiii",
    $name, $email, $contact, $address, $payment, $instructions,
    $qtyA, $qtyB, $qtyC, $qtyD, $total
  );

  // Execute query
  if ($stmt->execute()) {
    $orderID = $stmt->insert_id;
    $stmt->close();
    $conn->close();

    // ✅ Include and call email function (fetches order from DB by orderID)
    include '../includes/send_email.php';
    sendConfirmationEmailFromDB($orderID); // from your updated send_email.php

    // Redirect to status page
    header("Location: status_online.php?order_id=" . $orderID);
    exit();
  } else {
    echo "❌ Failed to save order.";
    $stmt->close();
    $conn->close();
  }
}
?>
