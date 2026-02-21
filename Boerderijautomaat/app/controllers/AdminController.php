<?php

require_once 'app/models/ProductModel.php';
require_once 'app/functions.php';

class AdminController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            header('Location: index.php?url=login');
            exit;
        }

        // producten ophalen en tonen admin.php (het "dashboard")
        $productModel = new ProductModel();
        $products = $productModel->getAllProducts();

        // Dit laadt de bestand: app/views/admin/admin.php
        // Dat bevat de "Update Product Stock"-sectie.
        require_once 'app/views/admin/admin.php';
    }

    
     // Update product stock via POST (bestaande code)
     
    public function updateProductStock() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            header('Location: index.php?url=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? null;
            $newStock  = $_POST['new_stock'] ?? null;

            if ($productId === null || $newStock === null) {
                setFlashMessage('error', 'Invalid product or stock value.');
                header('Location: index.php?url=admin');
                exit;
            }

            $productModel = new ProductModel();
            $success = $productModel->updateStock($productId, (int)$newStock);

            if ($success) {
                setFlashMessage('success', 'Stock updated successfully.');
            } else {
                setFlashMessage('error', 'Failed to update stock.');
            }
            header('Location: index.php?url=admin');
            exit;
        }
    }

    // -------------------------------------------
    // Nieuw: Product CRUD in Light Admin Panel
    // -------------------------------------------

    // 1) Lijst van alle producten
    public function listProducts() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        $productModel = new ProductModel();
        $products = $productModel->getAllProducts();

        // Laadt app/views/admin/products/index.php
        require_once 'app/views/admin/products/index.php';
    }

    // 2) Formulier om een nieuw product te maken
    public function createProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        require_once 'app/views/admin/products/create.php';
    }

    // 3) Opslaan van een nieuw product (POST)
    public function storeProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name       = $_POST['name']       ?? '';
            $price      = $_POST['price']      ?? '0.00';
            $stock      = $_POST['stock']      ?? 0;
            $imagePath  = $_POST['image_path'] ?? null;

            $price = floatval($price);
            $stock = (int)$stock;

            $productModel = new ProductModel();
            $created = $productModel->createProduct([
                'name'       => $name,
                'price'      => $price,
                'stock'      => $stock,
                'image_path' => $imagePath,
            ]);

            if ($created) {
                setFlashMessage('success', "Product '$name' created successfully.");
            } else {
                setFlashMessage('error', "Failed to create product '$name'.");
            }
        }

        header('Location: index.php?url=admin/products');
        exit;
    }

    // 4) Formulier voor bewerken van een product
    public function editProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            setFlashMessage('error', 'No product ID specified.');
            header('Location: index.php?url=admin/products');
            exit;
        }

        $productModel = new ProductModel();
        $product = $productModel->getProductById($id);

        if (!$product) {
            setFlashMessage('error', "Product with ID $id not found.");
            header('Location: index.php?url=admin/products');
            exit;
        }

        require_once 'app/views/admin/products/edit.php';
    }

    // 5) Opslaan wijzigingen product (POST)
    public function updateProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = $_POST['id'] ?? null;
            $name  = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? '0.00';
            $stock = $_POST['stock'] ?? 0;
            $imagePath = $_POST['image_path'] ?? null;

            if (!$id) {
                setFlashMessage('error', 'No product ID provided.');
                header('Location: index.php?url=admin/products');
                exit;
            }

            $price = floatval($price);
            $stock = (int)$stock;

            $productModel = new ProductModel();
            $success = $productModel->updateProductData($id, [
                'name'       => $name,
                'price'      => $price,
                'stock'      => $stock,
                'image_path' => $imagePath
            ]);

            if ($success) {
                setFlashMessage('success', "Product '$name' updated successfully.");
            } else {
                setFlashMessage('error', "Failed to update product '$name'.");
            }
        }

        header('Location: index.php?url=admin/products');
        exit;
    }

    // 6) Product verwijderen
    public function deleteProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?url=login');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            setFlashMessage('error', 'No product ID specified.');
            header('Location: index.php?url=admin/products');
            exit;
        }

        $productModel = new ProductModel();
        $success = $productModel->deleteProduct($id);

        if ($success) {
            setFlashMessage('success', "Product with ID $id deleted.");
        } else {
            setFlashMessage('error', "Failed to delete product with ID $id.");
        }

        header('Location: index.php?url=admin/products');
        exit;
    }
}
