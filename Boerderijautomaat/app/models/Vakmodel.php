<?php

require_once 'config/database.php';

class VakModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Haal alle slots op en join met products.
     */
    public function getAllSlotsWithProducts() {
        try {
            $query = "
                SELECT 
                    slots.id AS slot_number,
                    slots.status,
                    slots.image_path,
                    slots.product_id,
                    products.name AS product_name,
                    products.stock
                FROM slots
                LEFT JOIN products ON slots.product_id = products.id
            ";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getAllSlotsWithProducts: " . $e->getMessage());
            return [];
        }
    }

    public function getSlotByProduct($productId) {
        try {
            $query = "SELECT * FROM slots WHERE product_id = :productId LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getSlotByProduct: " . $e->getMessage());
            return null;
        }
    }

    public function updateSlotWithProduct($slotId, $productId) {
        try {
            $query = "UPDATE slots 
                      SET product_id = :productId, status = 'occupied' 
                      WHERE id = :slotId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, \PDO::PARAM_INT);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in updateSlotWithProduct: " . $e->getMessage());
            return false;
        }
    }

    public function clearSlot($slotId) {
        try {
            $query = "UPDATE slots 
                      SET product_id = NULL, status = 'empty', image_path = NULL 
                      WHERE id = :slotId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in clearSlot: " . $e->getMessage());
            return false;
        }
    }

    public function getSlotById($slotId) {
        try {
            $query = "SELECT * FROM slots WHERE id = :slotId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getSlotById: " . $e->getMessage());
            return null;
        }
    }

    public function getFirstAvailableSlot() {
        try {
            $query = "SELECT * FROM slots WHERE status = 'empty' LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error in getFirstAvailableSlot: " . $e->getMessage());
            return null;
        }
    }

    public function openSlot($slotId) {
        try {
            $query = "UPDATE slots SET status = 'open' WHERE id = :slotId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in openSlot: " . $e->getMessage());
            return false;
        }
    }

    public function updateSlotStatus($slotId, $newStatus) {
        try {
            $query = "UPDATE slots SET status = :status WHERE id = :slotId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $newStatus);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in updateSlotStatus: " . $e->getMessage());
            return false;
        }
    }

    public function clearSlotsForProduct($productId) {
        try {
            $query = "UPDATE slots
                      SET product_id = NULL, status = 'empty', image_path = NULL
                      WHERE product_id = :productId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error in clearSlotsForProduct: " . $e->getMessage());
            return false;
        }
    }

    /**
     *  updateStockBySlot: update de products.stock gebaseerd op slot-id
     *  1) Haal product_id uit slots.tabel op basis van slot.id = $slotId
     *  2) Update products.stock = $newStock
     */
    public function updateStockBySlot($slotId, $newStock) {
        try {
            // 1) Haal product_id uit slot
            $sql = "SELECT product_id FROM slots WHERE id = :slotId LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':slotId', $slotId, \PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row || !$row['product_id']) {
                // geen product_id gevonden => niks te updaten
                return false;
            }
            $productId = (int)$row['product_id'];

            // 2) Update products.tabel
            $sql2 = "UPDATE products SET stock = :newStock WHERE id = :pid";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bindParam(':newStock', $newStock, \PDO::PARAM_INT);
            $stmt2->bindParam(':pid', $productId, \PDO::PARAM_INT);
            $stmt2->execute();

            // Check of daadwerkelijk is geüpdate
            if ($stmt2->rowCount() > 0) {
                return true;
            } else {
                // Mogelijk was de stock al hetzelfde, of pid klopt niet
                // rowCount() == 0 => geen wijziging
                return true; 
                // of return false als je echt wilt weten of 't wel wijzigde
            }
        } catch (\PDOException $e) {
            error_log("Error in updateStockBySlot: " . $e->getMessage());
            return false;
        }
    }
}
