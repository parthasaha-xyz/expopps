<?php
// api/auth_login.php

// 1. Clean Output
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    if (!file_exists('../includes/db.php')) {
        throw new Exception("Missing DB file.");
    }
    require '../includes/db.php';
    require '../includes/send_mail.php'; // Required for OTP Email

    // 2. Validate Input
    if (!isset($_POST['email'], $_POST['password'])) {
        throw new Exception("Missing email or password.");
    }

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // 3. Find User
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // 4. Verify Password
        if (password_verify($pass, $user['password'])) {
            
            // 5. Generate OTP
            $otp = rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes")); // OTP valid for 10 mins
            
            // 6. Update User Record with OTP
            $updateStmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE id = ?");
            $updateStmt->bind_param("ssi", $otp, $expiry, $user['id']);
            
            if ($updateStmt->execute()) {
                // 7. Send Email
                $subject = "Login Verification Code";
                $body = "
                    <h3>Hello {$user['name']},</h3>
                    <p>Your OTP for login is:</p>
                    <h1 style='color: #4e54c8;'>$otp</h1>
                    <p>This code is valid for 10 minutes.</p>
                ";

                if (sendEmail($email, $subject, $body)) {
                    echo json_encode(['status' => 'otp_sent', 'email' => $email]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Password correct, but failed to send OTP email.']);
                }
            } else {
                throw new Exception("Database Error: Could not save OTP.");
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Password.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>