<?php
session_start();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $conn = new mysqli("localhost", "root", "", "foodsmart");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Get form input
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  // Lookup username
  $sql = "SELECT * FROM staff WHERE username = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  // Check password
  if ($row = $result->fetch_assoc()) {
    $hashedInput = hash('sha256', $password);
    if ($hashedInput === $row['password']) {
      $_SESSION['staff_logged_in'] = true;
      $_SESSION['staff_username'] = $username;
      header("Location: staff_dashboard.php");
      exit();
    } else {
      $error = "❌ Incorrect password.";
    }
  } else {
    $error = "❌ Username not found.";
  }

 $stmt->close();
  $conn->close();
} else if (isset($_GET['redirect'])) {
  // Save redirect in session so it's remembered after failed login
  $_SESSION['redirect_after_login'] = $_GET['redirect'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Login - FoodSmart</title>
  <!-- External CSS (must exist in /css/style.css) -->
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body {
      background: #fff8f0;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #d35400;
      margin-bottom: 20px;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1em;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #d35400;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1em;
    }

    button:hover {
      background-color: #c14400;
    }

    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
      font-size: 0.95em;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>🛠️ Staff Login</h2>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
<?php