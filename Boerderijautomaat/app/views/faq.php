<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frequently Asked Questions - Boerderij de Zon</title>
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
    <h1>Frequently Asked Questions (FAQ)</h1>
    <h2>1. How does the Virtuel Vending Machine work?</h2>
    <p>You select your desired products via the<a href="index.php?url=products">Products-page</a>, add them to your shopping cart and pay.</p>

    <h2>2. How do I get my products?</h2>
    <p>After payment, the relevant lock opens in the simulation. In the real world, you may receive these products on location.</p>

    <h2>3. Can I also get guided tours?</h2>
    <p>Of course! Check out our <a href="index.php?url=farm-tours">farm-tours page</a> For more info.</p>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
