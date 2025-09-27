<?php
$conn = new mysqli("localhost", "root", "", "foodsmart");
if ($conn->connect_error) die("Connection failed");

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
  die("Order ID not found.");
}

$stmt = $conn->prepare("SELECT * FROM online_orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Order Receipt</title>
  <style>
    body {
      font-family: 'Courier New', monospace;
      max-width: 380px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border: 1px dashed #aaa;
    }
    h2, h4 {
      text-align: center;
    }
    .logo {
      width: 100px;
      display: block;
      margin: 0 auto 10px;
    }
    .info, .totals {
      margin: 10px 0;
    }
    .totals {
      font-weight: bold;
    }
    .line {
      border-bottom: 1px dashed #aaa;
      margin: 8px 0;
    }
    .footer {
      text-align: center;
      font-size: 12px;
      margin-top: 20px;
    }
    .print-btn {
      display: block;
      margin-top: 20px;
      text-align: center;
    }
  </style>
</head>
<body>

  <img src="../images/logo_gepuk.png" class="logo" alt="Logo">

  <h2>FoodSmart Receipt</h2>
  <div class="line"></div>

  <div class="info">
    <p><strong>Order ID:</strong> <?= str_pad($row['order_id'], 4, "0", STR_PAD_LEFT) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($row['contact_number']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($row['address']) ?></p>
    <p><strong>Payment:</strong> <?= htmlspecialchars(ucfirst($row['payment_method'])) ?></p>
    <p><strong>Date:</strong> <?= $row['order_date'] ?></p>
  </div>

  <div class="line"></div>

  <h4>Order Details</h4>
  <ul>
    <?php if ($row['qty_A'] > 0) echo "<li>Set A x{$row['qty_A']} @ RM12.00</li>"; ?>
    <?php if ($row['qty_B'] > 0) echo "<li>Set B x{$row['qty_B']} @ RM14.00</li>"; ?>
    <?php if ($row['qty_C'] > 0) echo "<li>Set C x{$row['qty_C']} @ RM16.00</li>"; ?>
    <?php if ($row['qty_D'] > 0) echo "<li>Set D x{$row['qty_D']} @ RM17.00</li>"; ?>
  </ul>

  <div class="totals">
    <p>Total: RM <?= number_format($row['total_price'], 2) ?></p>
    <?php if (!empty($row['instructions'])): ?>
      <p>Note: <?= htmlspecialchars($row['instructions']) ?></p>
    <?php endif; ?>
  </div>

  <div class="line"></div>

  <div class="footer">
    <p>Thank you for your order!</p>
    <p>📍 FoodSmart Restaurant</p>
  </div>

  <div class="print-btn">
    <button onclick="window.print()">🖨️ Print Receipt</button>
  </div>

</body>
</html>
