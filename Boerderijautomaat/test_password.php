<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

$username = 'admin'; // Voer hier de gebruikersnaam in
$plainPassword = 'admin123'; // Voer hier het originele wachtwoord in

$query = "SELECT password FROM admins WHERE username = :username";
$stmt = $conn->prepare($query);
$stmt->bindParam(':username', $username);
$stmt->execute();
$hashedPassword = $stmt->fetchColumn();

if ($hashedPassword && password_verify($plainPassword, $hashedPassword)) {
    echo "Password matches!";
} else {
    echo "Password does not match.";
}
?>
