<!-- app/views/products.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farm Vending Machine - Products</title>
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

<!-- Flash Notification -->
<?php if (!empty($flashMessage = getFlashMessage())): ?>
    <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
        <?php echo htmlspecialchars($flashMessage['message']); ?>
    </div>
<?php endif; ?>

<main>
    <h2>All Products</h2>
    <p>
        Below is a simple list of products with their prices and current stock. 
        <br>No direct purchase here—please visit our new 
        <a href="index.php?url=real-machine">Virtual Machine</a> page to buy!
    </p>

    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <img src="<?php echo 'http://localhost/demo/INFORMATICA/Boerderijautomaat/' 
                           . htmlspecialchars($product['image_path']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     style="width:50px;height:50px;object-fit:cover;">
                <?php echo htmlspecialchars($product['name']); ?>
                - $<?php echo htmlspecialchars(number_format($product['price'], 2)); ?>
                - In Stock: <?php echo htmlspecialchars($product['stock']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
