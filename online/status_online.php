<?php
$conn = new mysqli("localhost", "root", "", "foodsmart");
if ($conn->connect_error) die("Connection failed");

$order_id = $_GET['order_id'] ?? null;
$result = null;

if ($order_id) {
  $stmt = $conn->prepare("SELECT * FROM online_orders WHERE order_id = ?");
  $stmt->bind_param("i", $order_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FoodSmart Online - Order Status</title>
  <link rel="stylesheet" href="../css/style.css"/>
  <style>
    .status-container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }

    .status-container h2 {
      margin-bottom: 1rem;
      color: #444;
    }

    .status-box {
      margin-top: 20px;
      text-align: left;
      background-color: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .status-box p {
      margin: 8px 0;
      font-size: 16px;
    }

    .btn-back, .btn-feedback {
      display: inline-block;
      margin-top: 20px;
      background-color: #e63946;
      color: #fff;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
    }

    .btn-feedback {
      background-color: #2a9d8f;
      margin-left: 10px;
    }

    .btn-back:hover {
      background-color: #d62828;
    }

    .btn-feedback:hover {
      background-color: #21867a;
    }
  </style>
</head>
<body>

  <header>
    <img src="../images/logo_gepuk.png" alt="FoodSmart Logo" class="logo"/>
    <nav>
      <ul>
        <li><a href="index_online.html">Home</a></li>
        <li><a href="menu_online.html">Menu</a></li>
        <li><a href="order_online.html">Order</a></li>
      </ul>
    </nav>
  </header>

  <div class="status-container">
  <h2>Your Order Status</h2>

  <?php if ($row): ?>
    <div class="status-box">
      <p><strong>Order ID:</strong> <?= str_pad($row['order_id'], 4, "0", STR_PAD_LEFT) ?></p>
      <p><strong>Status:</strong> <?= strtoupper($row['status']) ?></p>
      <p><strong>Total:</strong> RM <?= number_format($row['total_price'], 2) ?></p>
      <p><strong>Order Date:</strong> <?= $row['order_date'] ?></p>
    </div>

    <div style="margin-top: 20px;">
      <a href="print_receipt.php?order_id=<?= $row['order_id'] ?>" target="_blank" class="btn-feedback" style="background-color:#6c5ce7;">🧾 View Receipt</a>

      <?php if ($row['status'] === 'completed'): ?>
        <a href="feedback_online.html?name=<?= urlencode($row['name']) ?>&email=<?= urlencode($row['contact_number']) ?>" class="btn-feedback">Give Feedback</a>
      <?php endif; ?>
    </div>

  <?php else: ?>
    <p>❌ Order not found.</p>
  <?php endif; ?>

  <a href="index_online.html" class="btn-back">Back to Home</a>
</div>


  <footer>
    <p>&copy; 2025 FoodSmart. Online Ordering System</p>
  </footer>

</body>
</html>
