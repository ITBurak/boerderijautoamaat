<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Admin - Products</title>
    <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
    <h1>Manage Products</h1>

    <!-- Flash messages -->
    <?php if (!empty($flashMessage = getFlashMessage())): ?>
        <div class="notification <?php echo htmlspecialchars($flashMessage['type']); ?>">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <p>
        <a href="index.php?url=admin/products/create" class="btn">Create New Product</a>
        <a href="index.php?url=admin" class="btn">Back to Admin Panel</a>
    </p>

    <?php if (empty($products)): ?>
        <p>No products found.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image Path</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $prod): ?>
            <tr>
                <td><?php echo htmlspecialchars($prod['id']); ?></td>
                <td><?php echo htmlspecialchars($prod['name']); ?></td>
                <td><?php echo number_format($prod['price'], 2); ?></td>
                <td><?php echo htmlspecialchars($prod['stock']); ?></td>
                <td><?php echo htmlspecialchars($prod['image_path'] ?? ''); ?></td>
                <td>
                    <a href="index.php?url=admin/products/edit&id=<?php echo htmlspecialchars($prod['id']); ?>">
                        Edit
                    </a>
                    |
                    <a href="index.php?url=admin/products/delete&id=<?php echo htmlspecialchars($prod['id']); ?>"
                       onclick="return confirm('Are you sure you want to delete this product?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</body>
</html>
