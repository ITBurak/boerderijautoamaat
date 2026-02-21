<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
    <header>
        <h1>Contact Us - Boerderij de Zon</h1>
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

    <!-- Flash Notification Section -->
    <?php if (!empty($flashMessage = getFlashMessage())): ?>
        <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <main>
        <section>
            <h2>Contact Information</h2>
            <p>Do you have any questions? Feel free to reach out to us:</p>
            <ul>
                <li><strong>Address:</strong> Sunshine Farm, 123 Country Road, Farmland</li>
                <li><strong>Phone:</strong> +31 123 456 789</li>
                <li><strong>Email:</strong> info@boerderijdezon.nl</li>
            </ul>
        </section>

        <section>
            <h2>Send Us a Message</h2>
            <form action="index.php?url=contact" method="POST">
                <?php echo generateCsrfTokenField(); ?>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Your Email" required>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" placeholder="Your Message" rows="5" required></textarea>
                
                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>
    <footer>
  <p>&copy; <?php echo date("Y"); ?> Boerderij de Zon. All rights reserved.</p>
</footer>
</body>
</html>
