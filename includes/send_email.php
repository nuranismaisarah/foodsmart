<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

function sendConfirmationEmailFromDB($orderID) {
    // ✅ Connect to database
    $conn = new mysqli("localhost", "root", "", "foodsmart");
    if ($conn->connect_error) {
        error_log("DB Connection failed: " . $conn->connect_error);
        return false;
    }

    // ✅ Fetch order info
    $stmt = $conn->prepare("SELECT * FROM online_orders WHERE order_id = ?");
    $stmt->bind_param("i", $orderID);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    if (!$order) {
        error_log("Order not found for ID: $orderID");
        return false;
    }

    // ✅ Validate email
    if (empty($order['email']) || !filter_var($order['email'], FILTER_VALIDATE_EMAIL)) {
        error_log("Invalid email for order ID: $orderID");
        return false;
    }

    // ✅ Prepare order items
    $items = '';
    if ($order['qty_A'] > 0) $items .= "<li>Set A × {$order['qty_A']} @ RM12.00</li>";
    if ($order['qty_B'] > 0) $items .= "<li>Set B × {$order['qty_B']} @ RM14.00</li>";
    if ($order['qty_C'] > 0) $items .= "<li>Set C × {$order['qty_C']} @ RM16.00</li>";
    if ($order['qty_D'] > 0) $items .= "<li>Set D × {$order['qty_D']} @ RM17.00</li>";

    // ✅ Order info
    $toEmail = $order['email'];
    $toName = $order['name'];
    $total = number_format($order['total_price'], 2);
    $status = ucfirst($order['status']);
    $address = htmlspecialchars($order['address']);
    $payment = ucfirst($order['payment_method']);
    $orderDate = $order['order_date'];

    // ✅ Compose and send email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'athiraina572@gmail.com'; // ✅ Your Gmail
        $mail->Password   = 'juik jpfn hrel kcru';    // ✅ App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('athiraina572@gmail.com', 'FoodSmart');
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = 'Your FoodSmart Order Confirmation';

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
              <h3>Hi $toName,</h3>
              <p>Thank you for your order. Below are your order details:</p>
              <ul>$items</ul>
              <p><strong>Total:</strong> RM $total</p>
              <p><strong>Payment Method:</strong> $payment</p>
              <p><strong>Status:</strong> $status</p>
              <p><strong>Address:</strong> $address</p>
              <p><strong>Order Date:</strong> $orderDate</p>
              <br>
              <p>We’ll notify you once your order is out for delivery.</p>
              <p style='margin-top: 30px;'>Regards,<br><strong>FoodSmart Team</strong></p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email send failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>
