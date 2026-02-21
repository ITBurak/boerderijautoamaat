<?php

require_once 'app/models/ProductModel.php';
require_once 'app/models/VakModel.php';

class CartController {
    public function index(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $cart = $_SESSION['cart'] ?? [];
        $productModel = new ProductModel();

        // Bouw een array van producten (id, naam, prijs, quantity, total_price)
        $products = [];
        foreach ($cart as $productId => $quantity) {
            $product = $productModel->getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['total_price'] = $product['price'] * $quantity;
                $products[] = $product;
            }
        }

        require_once 'app/views/cart.php';
    }

    public function add() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $productId = $_POST['product_id'] ?? null;
        if (!$productId) {
            setFlashMessage('error', 'No product selected to add to cart.');
            header('Location: index.php?url=products');
            exit;
        }

        $productModel = new ProductModel();
        $product = $productModel->getProductById($productId);
        if (!$product) {
            setFlashMessage('error', 'Product not found.');
            header('Location: index.php?url=products');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (isset($cart[$productId])) {
            $cart[$productId] += 1;
        } else {
            $cart[$productId] = 1;
        }

        $_SESSION['cart'] = $cart;
        setFlashMessage('success', 'Product added to cart successfully.');
        header('Location: index.php?url=products');
        exit;
    }

    public function remove() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        // Logging voor debugging
        error_log("Remove method called.");
    
        $productId = $_POST['product_id'] ?? null;
        error_log("Product ID received for removal: " . print_r($productId, true));
    
        if (!$productId || !isset($_SESSION['cart'][$productId])) {
            setFlashMessage('error', 'Product not found in cart.');
            error_log("Product ID $productId not found in cart.");
            header('Location: index.php?url=cart');
            exit;
        }
    
        unset($_SESSION['cart'][$productId]);
    
        setFlashMessage('success', 'Product removed from cart.');
        error_log("Product ID $productId removed from cart.");
        header('Location: index.php?url=cart');
        exit;
    }
    

    public function checkout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            setFlashMessage('error', 'Your cart is empty.');
            header('Location: index.php?url=cart');
            exit;
        }
    
        // Haal betaalmethode op (contant / pin) + eventueel cashAmount
        $cartTotal = isset($_POST['cart_total']) ? floatval($_POST['cart_total']) : 0.00;
        $paymentMethod = $_POST['payment_method'] ?? 'pin';
        $cashAmount = isset($_POST['cash_amount']) ? floatval($_POST['cash_amount']) : 0.00;

        if ($paymentMethod === 'cash') {
            if ($cashAmount < $cartTotal) {
                setFlashMessage('error', 'Not enough cash provided.');
                header('Location: index.php?url=cart');
                exit;
            }
        }
    
        $productModel = new ProductModel();
        $vakModel = new VakModel();

        // Legen eerst de lijst van "recent unlocked slots"
        // zodat niet oude sloten opnieuw openen
        $_SESSION['updated_slots'] = [];

        foreach ($cart as $productId => $quantity) {
            $product = $productModel->getProductById($productId);
            if (!$product) {
                setFlashMessage('error', "Product (ID:$productId) not found.");
                header('Location: index.php?url=cart');
                exit;
            }

            // 1) Check of er genoeg stock is
            if ($product['stock'] < $quantity) {
                setFlashMessage('error', "Not enough stock for {$product['name']}.");
                header('Location: index.php?url=cart');
                exit;
            }

            // 2) Verminder de voorraad
            $productModel->reduceStock($productId, $quantity);

            // 3) Zoek het slot dat bij dit product hoort
            
            $slot = $vakModel->getSlotByProduct($productId);
            if (!$slot) {
                // Mogelijk is product niet in "slots" tabel gekoppeld.
                // Dan is het niet zichtbaar in de automaat, of je wilt user feedback geven:
                error_log("No slot is assigned for productId $productId");
           
                continue;
            }

            // 4) Als stock > 0 na aankoop, dan is het slot nog steeds gevuld.
            //    status op 'unlocked' zodat de gebruiker het kan openen.
            $updatedProduct = $productModel->getProductById($productId);
            if ($updatedProduct['stock'] > 0) {
                $vakModel->updateSlotStatus($slot['id'], 'unlocked');
                $_SESSION['updated_slots'][] = $slot['id'];
            } else {
                // 5) Als stock == 0, maak slot "empty"
                $vakModel->clearSlot($slot['id']);
            }
        }

        // Bereken wisselgeld
        $change = 0.00;
        if ($paymentMethod === 'cash' && $cashAmount > $cartTotal) {
            $change = $cashAmount - $cartTotal;
        }

        // Maak het mandje leeg
        unset($_SESSION['cart']);

        // Laatste feedback
        if ($paymentMethod === 'cash') {
            if ($change > 0) {
                setFlashMessage('success', "Checkout successful. Your change is \$" . number_format($change, 2) . ". Slots unlocked.");
            } else {
                setFlashMessage('success', "Checkout successful. Paid exact cash, no change. Slots unlocked.");
            }
        } else {
            setFlashMessage('success', "Checkout successful. Paid by card. Slots unlocked.");
        }
    
        header('Location: index.php?url=products');
        exit;
    }
}
