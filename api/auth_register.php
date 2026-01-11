<?php
// api/auth_register.php

ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    if (!file_exists('../includes/db.php')) {
        throw new Exception("Missing file: includes/db.php");
    }

    require '../includes/db.php';
    
    // 1. UNCOMMENT THIS LINE
    require '../includes/send_mail.php'; 

    if (!isset($_POST['name'], $_POST['email'], $_POST['password'])) {
        throw new Exception("Missing required fields.");
    }

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pass  = $_POST['password'];

    // Check DB Connection
    if ($conn->connect_error) {
        throw new Exception("DB Connection Failed");
    }

    // Check if Email Exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
        exit;
    }
    $stmt->close();

    // Insert User
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    // IMPORTANT: Users are inserted with is_email_verified = 0
    $insert_sql = "INSERT INTO users (name, email, phone, password, is_email_verified, is_admin_approved) VALUES (?, ?, ?, ?, 0, 0)";
    
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ssss", $name, $email, $phone, $hashed_pass);

    if ($stmt->execute()) {
        
        // 2. SEND WELCOME EMAIL (This was missing in your previous code)
        $subject = "Welcome to Course Portal!";
        $body    = "<h3>Hi $name,</h3><p>Thank you for registering. Please go to the Login page and log in. You will receive an OTP there to verify your email.</p>";
        
        $mailSent = sendEmail($email, $subject, $body);

        if ($mailSent) {
            echo json_encode(['status' => 'success']);
        } else {
            // Success in DB, but Email failed (Likely wrong password in send_mail.php)
            echo json_encode(['status' => 'success', 'warning' => 'Account created, but email failed to send.']);
        }

    } else {
        throw new Exception("Execute Failed: " . $stmt->error);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>