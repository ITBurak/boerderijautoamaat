<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Algemene Voorwaarden - Boerderij de Zon</title>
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
    <h1>General Terms and Conditions</h1>
    <p>Welcome to Farm de Zon! By purchasing our products, you agree to the terms below:</p>
    <ul>
        <li>Art.1: All prices include VAT.</li>
        <li>Art.2: Returns are not possible for fresh products.</li>
        <li>Art.3: We are not liable for damage resulting from incorrect use.</li>
    </ul>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
