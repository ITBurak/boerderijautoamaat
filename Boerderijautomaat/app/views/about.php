<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Boerderij de Zon</title>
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
        <h2>About Us</h2>
        <p>Welcome to <strong>Boerderij de Zon</strong>, your trusted source for farm-fresh products.</p>
        <p>Our mission is to provide the freshest and healthiest produce straight from our farm to your vending machines. 
        We pride ourselves on sustainability, quality, and care for the environment.</p>
        <p>Explore our products or contact us for more information!</p>
    </main>
    <footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer></body>
</html>
