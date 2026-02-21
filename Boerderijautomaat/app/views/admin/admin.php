<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Product Stock</title>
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

    <main>
        <h2>Manage Product Stock</h2>

        <!-- Flash Notification Section -->
        <?php if (!empty($flashMessage = getFlashMessage())): ?>
            <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
                <?php echo htmlspecialchars($flashMessage['message']); ?>
            </div>
        <?php endif; ?>

        <section>
            <h3>Update Product Stock</h3>
            <form method="POST" action="index.php?url=update-product-stock">
                <label for="product_id_stock">Product:</label>
                <select name="product_id" id="product_id_stock">
                    <?php foreach ($products as $product): ?>
                        <option value="<?php echo htmlspecialchars($product['id']); ?>">
                            <?php echo htmlspecialchars($product['name']); ?> 
                            (Current Stock: <?php echo htmlspecialchars($product['stock']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="new_stock">New Stock:</label>
                <input type="number" name="new_stock" id="new_stock" min="0" required>

                <button type="submit" class="btn">Update Stock</button>
            </form>
        </section>

        <hr>

        <section>
            <h3>Admin Panel - Extra</h3>
            <p>
                To access the product list you can go to:
                <a href="index.php?url=admin/products">Product Management</a>.
            </p>
        </section>
    </main>

    <footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
