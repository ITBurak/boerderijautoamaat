<?php
class Route {
    public function handle($url) {
        if ($url === '/' || $url === 'home') {
            require_once 'app/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
        } elseif ($url === 'products') {
            require_once 'app/controllers/ProductController.php';
            $controller = new ProductController();
            $controller->index();
        } elseif ($url === 'cart') {
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->index();
        }
        // -------------- Admin Panel --------------
        elseif ($url === 'admin') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->index();
        } elseif ($url === 'update-product-stock') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->updateProductStock();
        } elseif ($url === 'admin/products') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->listProducts();
        } elseif ($url === 'admin/products/create') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->createProduct();
        } elseif ($url === 'admin/products/store') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->storeProduct();
        } elseif ($url === 'admin/products/edit') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->editProduct();
        } elseif ($url === 'admin/products/update') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->updateProduct();
        } elseif ($url === 'admin/products/delete') {
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deleteProduct();
        }
        // -------------- statische pagina's --------------
        elseif ($url === 'about') {
            require_once 'app/views/about.php';
        } elseif ($url === 'contact') {
            require_once 'app/controllers/ContactController.php'; 
            $controller = new ContactController();
            $controller->index();
        } elseif ($url === 'farm-tours') {
            require_once 'app/views/farm-tours.php';
        } elseif ($url === 'sustainability') {
            require_once 'app/views/sustainability.php';
        } elseif ($url === 'faq') {
            require_once 'app/views/faq.php';
        } elseif ($url === 'terms') {
            require_once 'app/views/terms.php';
        } elseif ($url === 'privacy') {
            require_once 'app/views/privacy.php';
        } elseif ($url === 'thankyou') {
            require_once 'app/views/thankyou.php';
        }
        // -------------- Overig --------------
        elseif ($url === 'close-slot') {
            require_once 'app/controllers/ProductController.php';
            $controller = new ProductController();
            $controller->closeSlot();
        } elseif ($url === 'logout') {
            require_once 'app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
        } elseif ($url === 'login') {
            require_once 'app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
        } elseif ($url === 'add-to-cart') { 
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->add();
        } elseif ($url === 'checkout') { 
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->checkout();
        } elseif ($url === 'remove-from-cart') { 
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->remove();
        } 
        // -------------- Nieuw: Virtual Machine route --------------
        elseif ($url === 'real-machine') {
            require_once 'app/controllers/VirtualMachineController.php';
            $controller = new VirtualMachineController();
            $controller->index();
        }
        elseif ($url === 'update-slot-stock') {
            require_once 'app/controllers/VirtualMachineController.php';
            $controller = new VirtualMachineController();
            $controller->updateSlotStock();
        } else {
            echo "404 - Page not found";
        }
    }
}
