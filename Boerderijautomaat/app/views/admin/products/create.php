<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Product</title>
    <link rel="stylesheet" href="public/css/real-machine.css">
</head>
<body>
    <h1>Create New Product</h1>

    <form method="POST" action="index.php?url=admin/products/store">
        <p>
            <label for="name">Name:</label><br>
            <input type="text" name="name" id="name" required>
        </p>
        <p>
            <label for="price">Price:</label><br>
            <input type="number" step="0.01" name="price" id="price" required>
        </p>
        <p>
            <label for="stock">Stock:</label><br>
            <input type="number" name="stock" id="stock" min="0" value="0">
        </p>
        <p>
            <label for="image_path">Image Path:</label><br>
            <input type="text" name="image_path" id="image_path" placeholder="e.g. public/images/milk.jpg">
        </p>
        <button type="submit">Save Product</button>
    </form>

    <p>
        <a href="index.php?url=admin/products">Back to Products</a>
    </p>
</body>
</html>
