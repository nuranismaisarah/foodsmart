<?php
// Connect to XAMPP MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "foodsmart";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get data from form
$name = $_POST['name'];
$email = $_POST['email'];
$contact = empty($_POST['contact']) ? '-' : $_POST['contact'];
$message = $_POST['message'];

// Validation
if (empty($name) || empty($email) || empty($message)) {
  echo "❌ Please fill in all required fields.";
  exit();
}

$sql = "INSERT INTO feedback_online (name, email, contact_number, message)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $email, $contact, $message);

if ($stmt->execute()) {
  header("Location: thankyoufb_online.html");
  exit();
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
