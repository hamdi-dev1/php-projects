<?php
// signup.php
session_start();
require 'db_connect.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password) $errors[] = 'All fields are required';
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address';
    if ($password !== $confirm) $errors[] = 'Passwords do not match';

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $initial_balance = 1000.00;
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, balance) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('sssd', $name, $email, $hash, $initial_balance);
            if ($stmt->execute()) {
                header('Location: login.php?signup=1');
                exit;
            } else {
                $errors[] = 'Database error: ' . $conn->error;
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign up - TradingApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-center">
    <div class="card auth-box">
      <div class="logo"><div class="square">T</div><div><strong>Trading App</strong><div class="small">Create an account</div></div></div>
      <?php if($errors): foreach($errors as $e): ?>
        <div class="msg error"><?=htmlspecialchars($e)?></div>
      <?php endforeach; endif; ?>

      <form method="post" novalidate>
        <input type="text" name="name" placeholder="Full name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>" required>
        <input type="email" name="email" placeholder="Email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm password" required>
        <button type="submit">Create account</button>
      </form>

      <div class="footer">Already have an account? <a href="login.php">Login</a></div>
    </div>
  </div>
</body>
</html>
