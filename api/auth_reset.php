<?php
// api/auth_reset.php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    require '../includes/db.php';

    if (!isset($_POST['email'], $_POST['token'], $_POST['password'])) {
        throw new Exception("Missing data.");
    }

    $email = $_POST['email'];
    $token = $_POST['token'];
    $pass  = $_POST['password'];

    // 1. Validate Password Strength (Backend)
    if (strlen($pass) < 8) {
        echo json_encode(['status' => 'error', 'message' => 'Password too short.']);
        exit;
    }

    // 2. Validate Token and Expiry in DB
    $stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE email = ? AND reset_token = ?");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid or used link.']);
        exit;
    }

    // 3. Check Expiry
    if (strtotime($user['reset_expires']) < time()) {
        echo json_encode(['status' => 'error', 'message' => 'Link has expired. Please request a new one.']);
        exit;
    }

    // 4. Update Password & Clear Token
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
    $update->bind_param("si", $hashed_pass, $user['id']);

    if ($update->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        throw new Exception("Update failed.");
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>