<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
  // If table number is in the URL, store it for redirect after login
  if (isset($_GET['table'])) {
    $_SESSION['redirect_after_login'] = "waiter_order.php?table=" . intval($_GET['table']);
  }
  header("Location: staff_login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Waiter Order - FoodSmart</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/orderstyle.css" />
</head>
<body>

<header>
  <img src="../images/logo_gepuk.png" alt="FoodSmart Logo" class="logo" />
  <nav>
    <ul>
      <li><a href="staff_dashboard.php">Dashboard</a></li>
      <li><a href="waiter_order.php" class="active">Waiter-Assisted Order</a></li>
      <li><a href="staff_dashboard.php?logout=true">Logout</a></li>
    </ul>
  </nav>
</header>

<main>
  <h1>📋 Walk-In Order Form (By Staff)</h1>

  <form name="waiterForm" id="waiterForm" action="process_waiter_order.php" method="POST" novalidate>

    <!-- Customer Info -->
    <label for="name">Customer Name <span class="required">*</span></label>
    <input type="text" id="name" name="name" placeholder="e.g. John" required />

    <label for="contact">Contact Number <span class="required">*</span></label>
    <input type="tel" id="contact" name="contact" placeholder="e.g. 0123456789" required />

    <!-- Order Sets -->
    <div class="sets">

      <!-- Each Set Item -->
      <?php
      $sets = [
        'A' => ['name' => 'Classic Combo', 'price' => 12, 'desc' => 'Fried chicken, rice, cabbage & cucumber.', 'img' => 'setA.jpg'],
        'B' => ['name' => 'Power Plate', 'price' => 14, 'desc' => 'Classic combo + tofu & tempe.', 'img' => 'setB.jpg'],
        'C' => ['name' => 'Spicy Supreme', 'price' => 16, 'desc' => 'Includes gizzard and spicy sambal.', 'img' => 'setC.jpg'],
        'D' => ['name' => 'TipTop Special', 'price' => 17, 'desc' => 'The full premium platter.', 'img' => 'setD.jpg']
      ];

      foreach ($sets as $key => $set) {
        echo '
        <div class="set-item" data-setid="' . $key . '">
          <img src="../images/' . $set['img'] . '" alt="Set ' . $key . '" />
          <div class="set-info">
            <div class="set-name">Set ' . $key . ' (' . $set['name'] . ')</div>
            <div class="set-price">RM ' . number_format($set['price'], 2) . '</div>
            <div class="set-description">' . $set['desc'] . '</div>
            <div class="quantity-controls">
              <button type="button" class="minus-btn">-</button>
              <span class="quantity">0</span>
              <button type="button" class="plus-btn">+</button>
              <input type="hidden" name="qty_' . $key . '" value="0" />
            </div>
          </div>
        </div>';
      }
      ?>
    </div>

    <!-- Table Number -->
    <?php $tableDefault = isset($_GET['table']) ? intval($_GET['table']) : ''; ?>
    <label for="table_num">Table Number <span class="required">*</span></label>
    <input type="number" name="table_num" id="table_num" min="1" required placeholder="e.g. 4" value="<?= htmlspecialchars($tableDefault) ?>" />

    <!-- Instructions -->
    <label for="instructions">Special Instructions</label>
    <textarea name="instructions" id="instructions" rows="3" placeholder="E.g. No sambal, less rice..."></textarea>

    <!-- Live Total -->
    <div class="total-price" id="totalPriceDisplay">Total: RM 0.00</div>
    <input type="hidden" name="totalPrice" id="totalPriceInput" value="0" />

    <button type="submit">Submit Order</button>
  </form>
</main>

<footer>
  <p>&copy; 2025 FoodSmart. Staff Use Only.</p>
</footer>

<!-- JS: Quantity Controls + Total Update -->
<script>
const prices = { A: 12, B: 14, C: 16, D: 17 };

function updateTotal() {
  let total = 0;
  document.querySelectorAll('.set-item').forEach(setItem => {
    const setId = setItem.dataset.setid;
    const qty = parseInt(setItem.querySelector('.quantity').textContent);
    total += prices[setId] * qty;
  });

  document.getElementById('totalPriceDisplay').textContent = `Total: RM ${total.toFixed(2)}`;
  document.getElementById('totalPriceInput').value = total.toFixed(2);
}

document.querySelectorAll('.set-item').forEach(setItem => {
  const plusBtn = setItem.querySelector('.plus-btn');
  const minusBtn = setItem.querySelector('.minus-btn');
  const qtyDisplay = setItem.querySelector('.quantity');
  const hiddenInput = setItem.querySelector('input[type="hidden"]');

  plusBtn.addEventListener('click', () => {
    let qty = parseInt(qtyDisplay.textContent);
    qty++;
    qtyDisplay.textContent = qty;
    hiddenInput.value = qty;
    updateTotal();
  });

  minusBtn.addEventListener('click', () => {
    let qty = parseInt(qtyDisplay.textContent);
    if (qty > 0) qty--;
    qtyDisplay.textContent = qty;
    hiddenInput.value = qty;
    updateTotal();
  });
});
</script>

</body>
</html>
