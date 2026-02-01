<?php
session_start();
include "db.php"; // Hubi inaad leedahay db.php oo connection sax ah

$error = "";
$login_ok = false;

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);

        // Haddii password plain text
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            $login_ok = true; // Button-ka Go Dashboard ayaa muuqanaya
        } else {
            $error = "❌ Password khaldan";
        }

        // Haddii password hash la isticmaalay:
        // if (password_verify($password, $user['password'])) {
        //     $_SESSION['user_id'] = $user['id'];
        //     $_SESSION['name']    = $user['name'];
        //     $_SESSION['role']    = $user['role'];
        //     $login_ok = true;
        // } else {
        //     $error = "❌ Password khaldan";
        // }

    } else {
        $error = "❌ Email lama helin";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>School Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to right, #667eea, #764ba2);
    font-family: 'Arial', sans-serif;
}
.card {
    border-radius: 15px;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
}
input.form-control { border-radius: 10px; }
.btn-primary { border-radius: 10px; background: #5a67d8; border: none; }
.btn-primary:hover { background: #434190; }
.btn-success { border-radius: 10px; background: #48bb78; }
.btn-success:hover { background: #2f855a; }
.alert { border-radius: 10px; }
</style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-4">
        <h4 class="text-center mb-4 text-white">School Login</h4>

        <?php if($error!=""){ ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button name="login" class="btn btn-primary w-100">Login</button>
        </form>

        <?php if($login_ok){ ?>
            <div class="mt-3">
              <a href="dashboard.php" class="btn btn-success w-100">➜ Go Dashboard</a>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
</div>

</body>
</html>
