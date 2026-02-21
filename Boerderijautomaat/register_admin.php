<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

$username = 'admin';
$password = 'admin123'; // Dummy wachtwoord
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$database = new Database();
$conn = $database->getConnection();

$query = "INSERT INTO admins (username, password) VALUES (:username, :password)";
$stmt = $conn->prepare($query);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $hashedPassword);

if ($stmt->execute()) {
    echo "Admin registered successfully.";
} else {
    echo "Error registering admin.";
}
?>
