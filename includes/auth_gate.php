<?php
// includes/auth_gate.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Fix the DB Path: Use __DIR__ to force the correct path relative to this file
require_once __DIR__ . '/db.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT email, is_email_verified, is_admin_approved FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    // --- GATE 1: EMAIL VERIFICATION ---
    // If this is 0, you get kicked out, even if Admin Approved is 1.
    if ($user['is_email_verified'] == 0) {
        header("Location: verify_otp.php?email=" . urlencode($user['email']));
        exit();
    }

    // --- GATE 2: ADMIN APPROVAL ---
    if ($user['is_admin_approved'] == 0) {
        // Pending
        header("Location: approval_pending.php");
        exit();
    } 
    elseif ($user['is_admin_approved'] == 2) {
        // Rejected
        echo "<div style='padding:50px; text-align:center; color:red;'>
                <h3>Access Denied</h3>
                <p>Your account has been rejected by the administrator.</p>
                <a href='login.php'>Go Back</a>
              </div>";
        exit();
    }
    
    // If we reach here, User is Logged In + Verified + Approved.
    // The script ends, allowing the rest of the dashboard to load.

} else {
    // User ID in session but not in DB (Deleted user?)
    session_destroy();
    header("Location: login.php");
    exit();
}
?>