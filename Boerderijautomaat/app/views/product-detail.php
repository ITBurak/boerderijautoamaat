<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
<header>
        <h1>Farm Vending Machine</h1>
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

    <!-- Notification Section -->
    <?php if (!empty($flashMessage = getFlashMessage())): ?>
        <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <main>
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p>Price: $<?php echo htmlspecialchars($product['price']); ?></p>
        <p>Stock: <?php echo htmlspecialchars($product['stock']); ?></p>

        <form action="index.php?url=buy-product" method="POST">
            <?php echo generateCsrfTokenField(); ?>
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
            <button type="submit" class="btn">Buy Now</button>
        </form>
    </main>
    <footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
