<?php

require_once 'app/models/ProductModel.php';
require_once 'app/models/VakModel.php';
require_once 'app/functions.php';

class ProductController {
    public function index() {
        $productModel = new ProductModel();
        $vakModel = new VakModel();

        // Haal producten en sloten op
        $products = $productModel->getAllProducts();
        $vakken = $vakModel->getAllSlotsWithProducts();

        // Geef data door aan de view
        require_once 'app/views/products.php';
    }

    /**
     * Sluit een slot via POST (slot_id).
     * Dit zet de status in de database terug naar 'occupied'.
     * Zo blijft het slot ook na een pagina-refresh gesloten/locked.
     */
    public function closeSlot() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $slotId = $_POST['slot_id'] ?? null;
        if (!$slotId) {
            // Geen slot_id => stuur een JSON-fout terug
            echo json_encode([
                'success' => false,
                'message' => 'No slot ID provided in POST.'
            ]);
            exit;
        }

        $vakModel = new VakModel();
        // Zet slotstatus terug naar 'occupied'
        $success = $vakModel->updateSlotStatus($slotId, 'occupied');
        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => "Slot #$slotId is now locked (occupied)."
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update slot in DB.'
            ]);
        }
        exit;
    }

    /**
     * (Eventuele andere methodes)
     * openSlot(), takeProduct(), etc. als die nog wordt gebruikt 
     */
    public function openSlot() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $slotId = $_GET['slot_id'] ?? null;
        if (!$slotId) {
            setFlashMessage('error', 'No slot ID provided.');
            header('Location: index.php?url=products');
            exit;
        }

        $vakModel = new VakModel();
        $slot = $vakModel->getSlotById($slotId);

        if (!$slot) {
            setFlashMessage('error', 'Slot not found.');
            header('Location: index.php?url=products');
            exit;
        }

        if ($slot['status'] === 'unlocked') {
            $vakModel->openSlot($slotId);
            setFlashMessage('success', 'Slot is now open.');
        } else {
            setFlashMessage('error', 'Slot is locked, empty, or already open.');
        }

        header('Location: index.php?url=products');
        exit;
    }

    public function takeProduct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $slotId = $_POST['slot_id'] ?? null;
        if (!$slotId) {
            echo json_encode(['success' => false, 'message' => 'No slot ID provided.']);
            exit;
        }

        $vakModel = new VakModel();
        $slot = $vakModel->getSlotById($slotId);

        if (!$slot || $slot['status'] !== 'open') {
            echo json_encode(['success' => false, 'message' => 'Slot is either empty/unavailable/not open.']);
            exit;
        }

        // Product is "genomen", maak het slot empty
        $vakModel->clearSlot($slotId);

        echo json_encode(['success' => true, 'message' => 'Product successfully taken from the slot.']);
        exit;
    }
}
