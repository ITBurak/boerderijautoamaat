<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'app/functions.php';
require_once 'config/database.php';

class AuthController {
    public function login() {
        $username = $_POST['username'] ?? null;
        $password = $_POST['password'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'])) {
                setFlashMessage('error', 'Invalid CSRF token.');
                header("Location: index.php?url=login");
                exit;
            }

            $database = new Database();
            $conn = $database->getConnection();

            $query = "SELECT * FROM admins WHERE username = :username";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Generate CSRF token
                setFlashMessage('success', 'Successfully logged in.');
                header("Location: index.php?url=admin");
                exit;
            } else {
                setFlashMessage('error', 'Invalid username or password.');
                header("Location: index.php?url=login");
                exit;
            }
        } else {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Generate CSRF token for the form
            require_once 'app/views/login.php';
        }
    }

    public function logout() {
        session_destroy();
        session_start(); // Restart session to set flash messages
        setFlashMessage('success', 'Successfully logged out.');
        header("Location: index.php?url=login");
        exit;
    }

    private function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function generateCsrfTokenField() {
        $csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $csrfToken; // Ensure the token is stored
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrfToken) . '">';
    }
}
