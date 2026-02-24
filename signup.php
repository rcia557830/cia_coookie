<?php
require 'config.php';

if (!empty($_SESSION['username'])) {
  header('Location: dashboard.php');
  exit;
}


$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email  = trim($_POST['email']  ?? '');
  $password =   $_POST['password'] ?? '';
  $confirm =   $_POST['confirm'] ?? '';

  // Validation 1: Required fields

  if (!$username || !$email || !$password || !$confirm) {
    $errors[] = 'All fields are required.';
  }

  // Validation 2: Min/max length

  if ($username && (strlen($username) < 3 || strlen($username) > 20)) {
    $errors[] = 'Username must be 3–20 characters.';
  }

  // Validation 3: Email format

  if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
  }



  // Validation 4: Password length

  if ($password && strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
  }

  // Validation 5: Password confirmation
  if ($password && $confirm && $password !== $confirm) {
    $errors[] = 'Passwords do not match.';
  }


  if (empty($errors)) {
    $users = getUsers();

    // Check if username already exists
    foreach ($users as $u) {
      if ($u['username'] === $username) {
        $errors[] = 'Username already taken.';
        break;
      }

    }


    if (empty($errors)) {
      $users[] = [
        'username' => $username,
        'email'  => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
      ];

      saveUsers($users);
      $success = 'Account created! <a href="login.php">Log in here</a>.';
    }

  }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">
  <h2>Sign Up</h2>
  <?php if ($success): ?>
    <p class="success"><?= $success ?></p>
  <?php endif; ?>

  <?php foreach ($errors as $e): ?>
    <p class="error"><?= htmlspecialchars($e) ?></p>
  <?php endforeach; ?>


  <!-- POST keeps credentials out of the URL -->

  <form method="POST">

    <label>Username</label>

    <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

    <label>Email</label>

    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label>Password</label>

    <input type="password" name="password">

    <label>Confirm Password</label>

    <input type="password" name="confirm">

    <button type="submit">Create Account</button>

  </form>

  <p>Already have an account? <a href="login.php">Log in</a></p>

</div>
</body>
</html>

