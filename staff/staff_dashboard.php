<?php
session_start();

if (isset($_GET['logout'])) {
  session_unset();
  session_destroy();
  header("Location: staff_login.php");
  exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foodsmart";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ✅ Update status + send email when marked as completed
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id']) && isset($_POST['new_status'])) {
  $orderID = intval($_POST['order_id']);
  $newStatus = $_POST['new_status'];

  if ($newStatus === 'complete') {
    $newStatus = 'completed';
  }

  $stmt = $conn->prepare("UPDATE online_orders SET status = ? WHERE order_id = ?");
  $stmt->bind_param("si", $newStatus, $orderID);
  $stmt->execute();
  $stmt->close();

  // ✅ Include email script only when order is completed
  if ($newStatus === 'completed') {
    include '../includes/send_email.php';
    sendConfirmationEmailFromDB($orderID);
  }

  header("Location: staff_dashboard.php");
  exit();
}

// ✅ Fetch orders, totals, feedbacks
$onlineResult = $conn->query("SELECT * FROM online_orders ORDER BY order_date DESC");
$orderSql = "SELECT orders.*, customers.name, customers.contact_number 
             FROM orders 
             JOIN customers ON orders.customer_id = customers.customer_id 
             ORDER BY orders.order_date DESC";
$orderResult = $conn->query($orderSql);
$walkinTotal = floatval(($conn->query("SELECT SUM(total_price) AS walkin_sales FROM orders"))->fetch_assoc()['walkin_sales'] ?? 0);
$onlineTotal = floatval(($conn->query("SELECT SUM(total_price) AS online_sales FROM online_orders"))->fetch_assoc()['online_sales'] ?? 0);
$totalSales = $walkinTotal + $onlineTotal;
$feedbackResult = $conn->query("SELECT * FROM feedback ORDER BY feedback_id DESC");
$feedbackOnline = $conn->query("SELECT * FROM feedback_online ORDER BY feedback_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard - FoodSmart</title>
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #fff8f0;
    }
    main.staff-dashboard {
      padding: 40px;
      min-height: 100vh;
    }
    .staff-warning {
      background-color: #ffdddd;
      color: #900;
      padding: 15px;
      border-left: 6px solid #c00;
      margin-bottom: 30px;
      font-weight: bold;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      margin-top: 20px;
      font-size: 0.95em;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #f3f3f3;
    }
    .total-box {
      background-color: #d4edda;
      padding: 15px;
      border-left: 6px solid green;
      font-weight: bold;
      margin-bottom: 30px;
      font-size: 1.1em;
    }
    h2.section-title {
      margin-top: 50px;
      color: #d35400;
      font-size: 1.6em;
      border-bottom: 2px solid #d35400;
      padding-bottom: 5px;
    }
    .status-buttons form {
      display: inline;
    }
    .status-buttons button {
      padding: 5px 10px;
      margin: 2px;
      font-size: 0.85em;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .in-progress {
      background-color: #f0ad4e;
      color: white;
    }
    .complete {
      background-color: #5cb85c;
      color: white;
    }
   footer {
    text-align: center;
    padding: 10px;
    background-color: #d35400;
    color: white;
    font-size: 0.9em;
    margin-top: 60px;
    position: static; /* FIXED: no longer blocks content */
  }

  </style>
</head>
<body>

  <header>
    <img src="../images/logo_gepuk.png" alt="FoodSmart Logo" class="logo" />
    <nav>
      <ul>
        <li><a href="staff_dashboard.php">Dashboard</a></li>
        <li><a href="waiter_order.php">Waiter-Assisted Ordering</a></li> 
        <li><a href="staff_dashboard.php?logout=true">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main class="staff-dashboard">
    <div class="staff-warning">🚫 STAFF ONLY — This page is for internal use only.</div>
    <h1>🧑‍🍳 Staff Dashboard</h1>

    <div class="total-box">
      ✅ Walk-In Sales: <strong>RM <?= number_format($walkinTotal, 2) ?></strong><br>
      ✅ Online Sales: <strong>RM <?= number_format($onlineTotal, 2) ?></strong><br>
      ✅ Total Sales: <strong>RM <?= number_format($totalSales, 2) ?></strong>
    </div>

    <h2 class="section-title">🧾 Walk-In Orders</h2>
    <table>
      <thead>
        <tr>
          <th>Order ID</th><th>Name</th><th>Contact</th><th>Order Type</th><th>Table No</th>
          <th>Qty A</th><th>Qty B</th><th>Qty C</th><th>Qty D</th><th>Instructions</th>
          <th>Total Price (RM)</th><th>Order Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($orderResult->num_rows > 0) {
          while ($row = $orderResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . str_pad($row['order_id'], 4, "0", STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['contact_number']) . "</td>";
            echo "<td>" . $row['order_type'] . "</td>";
            echo "<td>" . ($row['table_num'] ?? '-') . "</td>";
            echo "<td>{$row['qty_A']}</td><td>{$row['qty_B']}</td><td>{$row['qty_C']}</td><td>{$row['qty_D']}</td>";
            echo "<td>" . htmlspecialchars($row['instructions'] ?? '-') . "</td>";
            echo "<td>RM " . number_format($row['total_price'], 2) . "</td>";
            echo "<td>{$row['order_date']}</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='12'>No orders found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <h2 class="section-title">🌐 Online Orders</h2>
    <table>
      <thead>
        <tr>
          <th>Order ID</th><th>Name</th><th>Contact</th><th>Qty A</th><th>Qty B</th>
          <th>Qty C</th><th>Qty D</th><th>Total (RM)</th><th>Status</th><th>Update</th><th>Order Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($onlineResult->num_rows > 0) {
          while ($row = $onlineResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . str_pad($row['order_id'], 4, "0", STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['contact_number']) . "</td>";
            echo "<td>{$row['qty_A']}</td><td>{$row['qty_B']}</td><td>{$row['qty_C']}</td><td>{$row['qty_D']}</td>";
            echo "<td>RM " . number_format($row['total_price'], 2) . "</td>";
            echo "<td>" . ucwords(str_replace("_", " ", $row['status'])) . "</td>";
            echo "<td class='status-buttons'><form method='POST'>";
            echo "<input type='hidden' name='order_id' value='{$row['order_id']}'>";
            if ($row['status'] === 'pending') {
              echo "<button class='in-progress' name='new_status' value='in_progress'>In Progress</button>";
            } elseif ($row['status'] === 'in_progress') {
              echo "<button class='complete' name='new_status' value='completed'>Complete</button>";
            } else {
              echo "<span style='color: green; font-weight: bold;'>Done</span>";
            }
            echo "</form></td>";
            echo "<td>{$row['order_date']}</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='11'>No online orders found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <h2 class="section-title">💬 Feedbacks</h2>
    <table>
      <thead>
        <tr><th>Feedback ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Message</th></tr>
      </thead>
      <tbody>
        <?php
        if ($feedbackResult->num_rows > 0) {
          while ($fb = $feedbackResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . str_pad($fb['feedback_id'], 4, "0", STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($fb['name']) . "</td>";
            echo "<td>" . htmlspecialchars($fb['email']) . "</td>";
            echo "<td>" . htmlspecialchars($fb['contact_number'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($fb['message']) . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No feedback found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <h2 class="section-title">💬 Feedbacks (Online)</h2>
    <table>
      <thead>
        <tr><th>Feedback ID</th><th>Name</th><th>Contact</th><th>Email</th><th>Message</th></tr>
      </thead>
      <tbody>
        <?php
        if ($feedbackOnline->num_rows > 0) {
          while ($fb = $feedbackOnline->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . str_pad($fb['feedback_id'], 4, "0", STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($fb['name']) . "</td>";
            echo "<td>" . htmlspecialchars($fb['contact_number'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($fb['email']) . "</td>";
            echo "<td>" . htmlspecialchars($fb['message']) . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No online feedback found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </main>

  <footer>
    <p>&copy; 2025 FoodSmart. Staff Access Only</p>
  </footer>

</body>
</html>

<?php $conn->close(); ?>
