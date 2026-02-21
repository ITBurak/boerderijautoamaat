<?php

require_once 'config/database.php';

class ProductModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // ---------------------------------------------
    // REEDS BESTAANDE METHODES
    // ---------------------------------------------
    
    public function getAllProducts() {
        try {
            $query = "SELECT * FROM products";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getAllProducts: " . $e->getMessage());
            return [];
        }
    }

    public function getProductById($productId) {
        try {
            $query = "SELECT * FROM products WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $productId, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getProductById: " . $e->getMessage());
            return null;
        }
    }

    public function getProductWithSlot($slotId) {
        try {
            $query = "SELECT * FROM products WHERE slot_id = :slot_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':slot_id', $slotId, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getProductWithSlot: " . $e->getMessage());
            return null;
        }
    }

    public function assignSlotsToProducts() {
        try {
            $query = "SELECT id FROM products WHERE slot_id IS NULL ORDER BY id ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $slotId = 1;
            foreach ($products as $product) {
                $updateQuery = "UPDATE products SET slot_id = :slot_id WHERE id = :id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bindParam(':slot_id', $slotId, \PDO::PARAM_INT);
                $updateStmt->bindParam(':id', $product['id'], \PDO::PARAM_INT);
                $updateStmt->execute();

                $slotId++;
            }
        } catch (\PDOException $e) {
            error_log("Error in assignSlotsToProducts: " . $e->getMessage());
        }
    }

    public function reduceStock($productId, $quantity = 1) {
        try {
            $query = "UPDATE products SET stock = stock - :quantity WHERE id = :id AND stock >= :quantity";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':quantity', $quantity, \PDO::PARAM_INT);
            $stmt->bindParam(':id', $productId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in reduceStock: " . $e->getMessage());
            return false;
        }
    }

    public function updateStock($productId, $newStock) {
        try {
            $query = "UPDATE products SET stock = :stock WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':stock', $newStock, \PDO::PARAM_INT);
            $stmt->bindParam(':id', $productId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in updateStock: " . $e->getMessage());
            return false;
        }
    }

    public function getProductsByIds(array $productIds) {
        try {
            $ids = implode(',', array_map('intval', $productIds));
            $query = "SELECT * FROM products WHERE id IN ($ids)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getProductsByIds: " . $e->getMessage());
            return [];
        }
    }

    // ---------------------------------------------
    // NIEUWE CRUD-METHODES
    // ---------------------------------------------

    /**
     * Create a new product in 'products' table
     */
    public function createProduct(array $data) {
        try {
            $query = "INSERT INTO products (name, price, stock, image_path)
                      VALUES (:name, :price, :stock, :image_path)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':stock', $data['stock'], \PDO::PARAM_INT);
            $stmt->bindParam(':image_path', $data['image_path']);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in createProduct: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update product fields
     */
    public function updateProductData($id, array $data) {
        try {
            $query = "UPDATE products
                      SET name = :name,
                          price = :price,
                          stock = :stock,
                          image_path = :image_path
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':stock', $data['stock'], \PDO::PARAM_INT);
            $stmt->bindParam(':image_path', $data['image_path']);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in updateProductData: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a product
     */
    public function deleteProduct($id) {
        try {
            $query = "DELETE FROM products WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in deleteProduct: " . $e->getMessage());
            return false;
        }
    }
}
