<?php
$host = 'localhost';
$db   = 'u282137658_oppsportal';
$user = 'u282137658_oppsportal';
$pass = 'L1$oHu#3U1V';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>