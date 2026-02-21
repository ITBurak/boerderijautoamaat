<?php

require_once 'config/database.php';
require_once 'app/functions.php';

class ContactController {
    public function index() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = htmlspecialchars($_POST['name']);
            $email = htmlspecialchars($_POST['email']);
            $message = htmlspecialchars($_POST['message']);
            
            // Validatie
            if (empty($name) || empty($email) || empty($message)) {
                setFlashMessage('error', 'All fields are required.');
                header("Location: index.php?url=contact");
                exit;
            }

            // Verbinden met de database
            $database = new Database();
            $conn = $database->getConnection();

            if ($conn) {
                $query = "INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)";
                $stmt = $conn->prepare($query);

                if ($stmt) {
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':message', $message);

                    if ($stmt->execute()) {
                        setFlashMessage('success', 'Your message has been sent successfully!');
                    } else {
                        setFlashMessage('error', 'Failed to send your message. Please try again.');
                    }
                } else {
                    setFlashMessage('error', 'Failed to prepare the database query.');
                }
            } else {
                setFlashMessage('error', 'Database connection failed.');
            }

            header("Location: index.php?url=contact");
            exit;
        }

        require_once 'app/views/contact.php';
    }
}
