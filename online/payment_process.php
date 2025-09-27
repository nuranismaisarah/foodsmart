<?php
session_start();
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
  echo "❌ Invalid order.";
  exit();
}

// Redirect terus ke status page
header("Location: status_online.php?order_id=" . $order_id);
exit();
?>
