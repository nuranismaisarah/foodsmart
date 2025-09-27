<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
  header("Location: staff_login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Processing Order</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $conn = new mysqli("localhost", "root", "", "foodsmart");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Get data from form
  $name = trim($_POST['name'] ?? '');
  $contact = trim($_POST['contact'] ?? '');
  $table_num = intval($_POST['table_num'] ?? 0);
  $instructions = trim($_POST['instructions'] ?? '');
  $totalPrice = floatval($_POST['totalPrice'] ?? 0);

  $qtyA = intval($_POST['qty_A'] ?? 0);
  $qtyB = intval($_POST['qty_B'] ?? 0);
  $qtyC = intval($_POST['qty_C'] ?? 0);
  $qtyD = intval($_POST['qty_D'] ?? 0);

  if (empty($name) || empty($contact) || $table_num <= 0 || $totalPrice <= 0) {
    echo "<script>
      Swal.fire({
        icon: 'warning',
        title: 'Incomplete Info',
        text: 'Please make sure name, contact, table number, and items are provided.',
        confirmButtonColor: '#d35400'
      }).then(() => {
        window.history.back();
      });
    </script>";
    exit();
  }

  // Insert into customers table
  $stmt1 = $conn->prepare("INSERT INTO customers (name, contact_number) VALUES (?, ?)");
  $stmt1->bind_param("ss", $name, $contact);
  if (!$stmt1->execute()) {
    echo "<script>
      Swal.fire({
        icon: 'error',
        title: 'Customer Save Failed',
        text: 'Failed to save customer info.',
        confirmButtonColor: '#d35400'
      }).then(() => {
        window.history.back();
      });
    </script>";
    $stmt1->close();
    $conn->close();
    exit();
  }
  $customer_id = $conn->insert_id;
  $stmt1->close();

  // Insert into orders table
  $stmt2 = $conn->prepare("INSERT INTO orders (
    customer_id, order_type, instructions, total_price, qty_A, qty_B, qty_C, qty_D, table_num, order_date
  ) VALUES (?, 'Walk-In', ?, ?, ?, ?, ?, ?, ?, NOW())");

  $stmt2->bind_param("isdiiiii", $customer_id, $instructions, $totalPrice, $qtyA, $qtyB, $qtyC, $qtyD, $table_num);

  if ($stmt2->execute()) {
    echo "<script>
      Swal.fire({
        icon: 'success',
        title: 'Order Submitted!',
        text: 'The walk-in order has been placed successfully.',
        confirmButtonColor: '#d35400'
      }).then(() => {
        window.location.href = 'staff_dashboard.php';
      });
    </script>";
  } else {
    echo "<script>
      Swal.fire({
        icon: 'error',
        title: 'Order Failed',
        text: 'There was a problem saving the order.',
        confirmButtonColor: '#d35400'
      }).then(() => {
        window.location.href = 'waiter_order.php';
      });
    </script>";
  }

  $stmt2->close();
  $conn->close();

} else {
  echo "<script>
    Swal.fire({
      icon: 'error',
      title: 'Access Denied',
      text: 'You cannot access this page directly.',
      confirmButtonColor: '#d35400'
    }).then(() => {
      window.location.href = 'staff_dashboard.php';
    });
  </script>";
}
?>

</body>
</html>
