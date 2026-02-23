<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['newsletter_message'] = ['type' => 'error', 'text' => 'Please enter a valid email address.'];
        header('Location: index.html');
        exit;
    }
    
    // Check if already subscribed
    $checkQuery = "SELECT id FROM subscribers WHERE email = :email";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        $_SESSION['newsletter_message'] = ['type' => 'info', 'text' => 'You are already subscribed to our newsletter.'];
    } else {
        $query = "INSERT INTO subscribers (email) VALUES (:email)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        
        if ($stmt->execute()) {
            $_SESSION['newsletter_message'] = ['type' => 'success', 'text' => 'Thank you for subscribing to our newsletter!'];
        } else {
            $_SESSION['newsletter_message'] = ['type' => 'error', 'text' => 'Sorry, there was an error subscribing.'];
        }
    }
    
    header('Location: index.html');
    exit;
}
?>