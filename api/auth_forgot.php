<?php
// api/auth_forgot.php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    require '../includes/db.php';
    require '../includes/send_mail.php'; // Ensure this is configured!

    if (!isset($_POST['email'])) throw new Exception("Email is required.");
    
    $email = trim($_POST['email']);

    // 1. Check if user exists
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'User not found with this email.']);
        exit;
    }

    // 2. Generate Token & Expiry (1 Hour)
    $token = bin2hex(random_bytes(32)); // Secure random string
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // 3. Save to DB
    $update = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
    $update->bind_param("ssi", $token, $expiry, $user['id']);
    
    if ($update->execute()) {
        // 4. Send Email
        // CHANGE 'localhost/course-portal' to your actual domain or folder path
        $resetLink = "https://platform.exploreopps.com/reset_password.php?token=$token&email=" . urlencode($email);
        
        $subject = "Password Reset Request";
        $body = "
            <h3>Hi {$user['name']},</h3>
            <p>You requested to reset your password.</p>
            <p><a href='$resetLink' style='background:#4e54c8; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Click to Reset Password</a></p>
            <p>Or copy this link: <br> $resetLink</p>
            <p>This link expires in 1 hour.</p>
        ";

        if (sendEmail($email, $subject, $body)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send email. Check mail settings.']);
        }
    } else {
        throw new Exception("Database update failed.");
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>