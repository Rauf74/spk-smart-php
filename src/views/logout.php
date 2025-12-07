<?php
require_once '../components/auth-session.php';
require_once '../server/config/db.php';

// If not logged in, redirect to login page
if (!isLoggedIn()) {
    header('Location: ../views/login.php');
    exit();
}

// Update is_logged_in status to 0 before destroying session
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE users SET is_logged_in = 0 WHERE id_user = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->close();

// Destroy session and redirect
session_destroy();
header('Location: ../views/login.php');
exit();
?>