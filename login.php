<?php
require 'config.php';
 
if (!empty($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}
 
$error = '';
 
// Pre-fill username from cookie (Remember Me)
$remembered = $_COOKIE['remember_user'] ?? '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password =      $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
 
    // Validation 1: Required fields
    if (!$username || !$password) {
        $error = 'Please enter your username and password.';
    }
 
    // Validation 2: Min length
    if (!$error && strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    }
 
    if (!$error) {
        $users = getUsers();
        $found = null;
 
        foreach ($users as $u) {
            if ($u['username'] === $username) {
                $found = $u;
                break;
            }
        }
 
        if (!$found || !password_verify($password, $found['password'])) {
            $error = 'Incorrect username or password.';
        } else {
            // SESSION: store logged-in user
            $_SESSION['username'] = $found['username'];
            $_SESSION['email']    = $found['email'];
 
            // COOKIE: remember username for 30 days
            if ($remember) {
                setcookie('remember_user', $username, time() + 60 * 60 * 24 * 30, '/');
            } else {
                setcookie('remember_user', '', time() - 3600, '/');
            }
 
            header('Location: dashboard.php');
            exit;
        }
    }
}
 
// GET: show logout or redirect message
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Log In</h2>
 
    <?php if ($msg === 'logged_out'): ?>
        <p class="success">You have been logged out.</p>
    <?php endif; ?>
 
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
 
    <!-- POST: credentials never appear in the URL -->
    <form method="POST">
        <label>Username</label>
        <!-- Cookie pre-fills this field -->
        <input type="text" name="username" value="<?= htmlspecialchars($remembered) ?>">
 
        <label>Password</label>
        <input type="password" name="password">
 
        <label class="checkbox">
            <input type="checkbox" name="remember" <?= $remembered ? 'checked' : '' ?>>
            Remember me
        </label>
 
        <button type="submit">Log In</button>
    </form>
 
    <p>No account yet? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>