<?php
// app/controllers/VirtualMachineController.php

require_once 'app/models/VakModel.php';

class VirtualMachineController
{
    public function index()
    {
        // Toon de machine-UI met slots
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $vakModel = new VakModel();
        // Haal slotinfo op, bijv. slot_number, status, product_name, stock
        $slots = $vakModel->getAllSlotsWithProducts();

        require_once __DIR__ . '/../views/real-machine.php';
    }

    /**
     * AJAX-endpoint om stock te updaten in DB als user product neemt
     */
    public function updateSlotStock()
    {
        // Zorgen voor JSON-output
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Lees POST-gegevens
        $slotId = $_POST['slot_id'] ?? null;
        $newStock = $_POST['stock'] ?? null;
        if (!$slotId || $newStock === null) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing slot_id or stock.'
            ]);
            exit;
        }

        // Updaten via VakModel
        $vakModel = new VakModel();
        // Maak in VakModel een methode updateStockBySlot($slotId, $stock)
        $ok = $vakModel->updateStockBySlot($slotId, (int)$newStock);

        if ($ok) {
            echo json_encode([
                'success' => true,
                'message' => "Slot $slotId stock updated to $newStock"
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'DB update failed or slot not found.'
            ]);
        }
        exit;
    }
}
