<?php
// Function to set a flash message
function setFlashMessage($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'error', 'warning'
        'message' => $message
    ];
}

// Function to retrieve and clear a flash message
function getFlashMessage() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // Clear message after retrieval
        return $flash;
    }
    return null;
}

// Function to generate a CSRF token field
function generateCsrfTokenField() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $csrfToken; // Save token in session
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrfToken) . '">';
}

// Function to validate CSRF token
function validateCsrfToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
