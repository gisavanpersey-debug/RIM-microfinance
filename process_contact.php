<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $first_name = htmlspecialchars(strip_tags($_POST['fname']));
    $last_name = htmlspecialchars(strip_tags($_POST['lname']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(strip_tags($_POST['subject']));
    $message = htmlspecialchars(strip_tags($_POST['message']));
    
    // Validate
    if (empty($first_name) || empty($last_name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'All fields are required.'];
        header('Location: index.html#contact-section');
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Invalid email format.'];
        header('Location: index.html#contact-section');
        exit;
    }
    
    // Save to database
    $query = "INSERT INTO contacts (first_name, last_name, email, subject, message) 
              VALUES (:first_name, :last_name, :email, :subject, :message)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':message', $message);
    
    if ($stmt->execute()) {
        // Send email notification (optional)
        $to = "gisavanprsey@gmail.com";
        $email_subject = "New Contact Form Submission: $subject";
        $email_body = "Name: $first_name $last_name\n";
        $email_body .= "Email: $email\n\n";
        $email_body .= "Message:\n$message";
        $headers = "From: $email";
        
        mail($to, $email_subject, $email_body, $headers);
        
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Thank you! Your message has been sent successfully.'];
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Sorry, there was an error sending your message.'];
    }
    
    header('Location: index.php#contact-section');
    exit;
}
?>