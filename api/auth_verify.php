<?php
// api/auth_verify.php

// 1. Clean Output
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

session_start(); // Start session to log user in

try {
    if (!file_exists('../includes/db.php')) {
        throw new Exception("Missing DB file.");
    }
    require '../includes/db.php';

    // 2. Validate Input
    if (!isset($_POST['email'], $_POST['otp'])) {
        throw new Exception("Missing email or OTP.");
    }

    $email = trim($_POST['email']);
    $otp   = trim($_POST['otp']);

    // 3. Find User
    $stmt = $conn->prepare("SELECT id, name, otp_code, otp_expiry, is_email_verified FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // 4. Check OTP Code
        if ($user['otp_code'] === $otp) {
            
            // 5. Check Expiry
            $expiry_time = strtotime($user['otp_expiry']);
            $current_time = time();

            if ($expiry_time > $current_time) {
                // SUCCESS!
                
                // A. Set Session Variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // B. Update DB: Mark Verified & Clear OTP
                // We set is_email_verified = 1
                $update = $conn->prepare("UPDATE users SET is_email_verified = 1, otp_code = NULL WHERE id = ?");
                $update->bind_param("i", $user['id']);
                $update->execute();
                
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'OTP has expired. Please login again to get a new code.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid OTP Code.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>