<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Boerderij de Zon - Realistic Vending Machine</title>
  <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
<header>
  <h1>Boerderij de Zon - Virtual Machine</h1>
  <nav>
        <a href="index.php?url=home">Home</a>
        <a href="index.php?url=products">Products</a>
        <a href="index.php?url=real-machine">Virtual-Machine</a>
        <a href="index.php?url=farm-tours">Farm Tours</a>
        <a href="index.php?url=admin">Admin Panel</a>
        <a href="index.php?url=sustainability">Sustainability</a>
        <a href="index.php?url=terms">Terms</a>
        <a href="index.php?url=about">About Us</a>
        <a href="index.php?url=contact">Contact</a>
        <a href="index.php?url=faq">FAQ</a>
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <a href="index.php?url=logout">Logout</a>
        <?php else: ?>
            <a href="index.php?url=login">Login</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Server-side flash notifications, if any -->
<?php if (!empty($flashMessage = getFlashMessage())): ?>
  <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
    <?php echo htmlspecialchars($flashMessage['message']); ?>
  </div>
<?php endif; ?>

<main style="text-align:center;">
  <h2>Virtual Machine</h2>
  <p>
  Click on a slot to select the product. Pay or cancel ("Remove"). <br>
  Upon successful payment: lock is unlocked, click again to open, click again to take product.
  </p>

  <!-- Client-side flash messages -->
  <div id="rm-flash-message"></div>

  <div class="rm-container">
    <?php
    // We gaan ervan uit dat $slots is ingeladen in VirtualMachineController->index()
    // Voor demo: check of $slots bestaat
    if (!isset($slots) || empty($slots)) {
        echo "<p style='color:red;'>No slot data available!</p>";
    } else {
        // Pas evt. je slotPositions aan
        $slotPositions = [
          1 => ['top'=>'30%', 'left'=>'5%'],
          2 => ['top'=>'30%', 'left'=>'25%'],
          3 => ['top'=>'30%', 'left'=>'45%'],

          4 => ['top'=>'45%', 'left'=>'5%'],
          5 => ['top'=>'45%', 'left'=>'25%'],
          6 => ['top'=>'45%', 'left'=>'45%'],

          7 => ['top'=>'60%', 'left'=>'5%'],
          8 => ['top'=>'60%', 'left'=>'25%'],
          9 => ['top'=>'60%', 'left'=>'45%'],

          10 => ['top'=>'75%', 'left'=>'5%'],
        ];

        foreach ($slots as $s) {
            $n     = $s['slot_number'] ?? 0;
            $stat  = $s['status']      ?? 'occupied';
            $pName = $s['product_name']?? '???';
            $stk   = $s['stock']       ?? 0;
            
            $pos   = $slotPositions[$n] ?? ['top'=>'0','left'=>'0'];
            ?>
            <div class="rm-slot"
                 data-slot-id="<?php echo (int)$n; ?>"
                 data-status="<?php echo htmlspecialchars($stat); ?>"
                 data-product-name="<?php echo htmlspecialchars($pName); ?>"
                 data-stock="<?php echo (int)$stk; ?>"
                 style="top: <?php echo $pos['top'];?>; left: <?php echo $pos['left'];?>;">
              <div class="rm-slot-content">
                <p><?php echo htmlspecialchars($pName); ?></p>
                <p class="slot-status">
                  <?php 
                  if ($stat==='occupied') {
                     echo "Slot locked";
                  } else if ($stat==='unlocked') {
                     echo "Unlocked, click to open";
                  } else if ($stat==='open') {
                     echo "Slot open";
                  } else if ($stat==='empty') {
                     echo "Slot empty";
                  } else {
                     echo "Slot $stat";
                  }
                  ?>
                </p>
                <p>Stock: <span class="slot-stock"><?php echo (int)$stk; ?></span></p>
              </div>
            </div>
            <?php
        }
    }
    ?>

    <!-- Payment panel on the "F200" location, tweaked in CSS -->
    <div id="rm-payment-panel">
      <h3 id="rm-panel-title">Pay for ???</h3>
      <p>Price: $<span id="rm-panel-price">0.00</span></p>

      <div style="margin-bottom:8px;">
        <label style="display:block;">
          <input type="radio" name="paymethod" value="pin" checked> PIN
        </label>
        <label style="display:block;">
          <input type="radio" name="paymethod" value="cash"> Cash
        </label>
      </div>

      <div id="rm-cash-div" style="margin-top:8px; display:none;">
        <label>Cash:</label>
        <input type="number" id="rm-cash-amount" step="0.01" min="0">
      </div>

      <button id="rm-pay-btn" class="btn">Pay Now</button>
      <button id="rm-remove-btn" class="btn btn-remove">Remove</button>

      <div id="rm-changeinfo" style="display:none; margin-top:5px;">
        Change: $<span id="rm-changeval"></span>
      </div>
    </div>
  </div>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>

<script src="public/js/real-machine.js"></script>
</body>
</html>
