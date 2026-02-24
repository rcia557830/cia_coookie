<?php
require 'config.php';
 
// Block access if not logged in (SESSION check)
if (empty($_SESSION['username'])) {
    header('Location: login.php?msg=not_logged_in');
    exit;
}
 
$username = $_SESSION['username'];
$email    = $_SESSION['email'];
 
// COOKIE: read remember_user cookie
$cookieValue = $_COOKIE['remember_user'] ?? 'Not set';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
    <div class="dashboard-header">
        <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
 
    <div class="info-card">
        <h3>Your Account</h3>
        <p><strong>Username:</strong> <?= htmlspecialchars($username) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    </div>
 
    <div class="info-card">
        <h3>Session Data</h3>
        <p><strong>Session ID:</strong> <?= session_id() ?></p>
        <p><strong>session['username']:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
        <p><strong>session['email']:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
    </div>
 
    <div class="info-card">
        <h3>Cookie Data</h3>
        <p><strong>remember_user cookie:</strong> <?= htmlspecialchars($cookieValue) ?></p>
        <p><small>This cookie is set when you check "Remember me" on login.</small></p>
    </div>
</div>
</body>
</html>