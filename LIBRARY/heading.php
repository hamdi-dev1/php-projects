<?php
session_start();
?>
<h2>Library</h2>
<?php if(!empty($_SESSION['user_id'])): ?>
  <p>Hi, <?=htmlspecialchars($_SESSION['email'])?> (<?= $_SESSION['role'] ?>)</p>
  <?php if($_SESSION['role']=='admin'): ?>
    <a href="admin/dashboard.php">Admin Dashboard</a>
  <?php else: ?>
    <a href="dashboard.php">Dashboard</a>
  <?php endif; ?>
  | <a href="logout.php">Logout</a>
<?php else: ?>
  <a href="login.php">Login</a> | <a href="register.php">Register</a>
<?php endif; ?>
<hr>
