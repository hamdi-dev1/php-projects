<?php
// login.php
session_start();
require 'db_connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) $error = 'Email and password required';
    else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $hash);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Wrong credentials';
            }
        } else {
            $error = 'No account found with that email';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - TradingApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-center">
    <div class="card auth-box">
      <div class="logo"><div class="square">T</div><div><strong>Trading App</strong><div class="small">Login</div></div></div>

      <?php if (!empty($_GET['signup'])): ?>
        <div class="msg success">Account created. Please log in.</div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="msg error"><?=htmlspecialchars($error)?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <input type="email" name="email" placeholder="Email" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>

      <div class="footer">New here? <a href="signup.php">Create an account</a></div>
    </div>
  </div>
</body>
</html>
