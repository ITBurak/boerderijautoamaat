<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
    <h1>Edit Product #<?php echo htmlspecialchars($product['id']); ?></h1>

    <form method="POST" action="index.php?url=admin/products/update">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">

        <p>
            <label for="name">Name:</label><br>
            <input type="text" name="name" id="name"
                   value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </p>
        <p>
            <label for="price">Price:</label><br>
            <input type="number" step="0.01" name="price" id="price"
                   value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </p>
        <p>
            <label for="stock">Stock:</label><br>
            <input type="number" name="stock" id="stock" min="0"
                   value="<?php echo htmlspecialchars($product['stock']); ?>">
        </p>
        <p>
            <label for="image_path">Image Path:</label><br>
            <input type="text" name="image_path" id="image_path"
                   value="<?php echo htmlspecialchars($product['image_path'] ?? ''); ?>">
        </p>
        <button type="submit">Update Product</button>
    </form>

    <p>
        <a href="index.php?url=admin/products">Back to Products</a>
    </p>
</body>
</html>
