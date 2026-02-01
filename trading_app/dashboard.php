<?php
// dashboard.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// handle buy/sell POST on same page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);

    if ($product_id <= 0 || $quantity <= 0) {
        $_SESSION['error'] = 'Invalid input';
        header('Location: dashboard.php');
        exit;
    }

    try {
        $conn->begin_transaction();

        // lock and read product
        $stmt = $conn->prepare("SELECT price, stock FROM products WHERE id = ? FOR UPDATE");
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $stmt->bind_result($price, $stock);
        if (!$stmt->fetch()) throw new Exception('Product not found');
        $stmt->close();

        $total = $price * $quantity;

        if ($action === 'buy') {
            // lock user balance
            $stmt = $conn->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $stmt->bind_result($balance);
            $stmt->fetch();
            $stmt->close();

            if ($stock < $quantity) throw new Exception('Not enough stock available');
            if ($balance < $total) throw new Exception('Insufficient balance');

            // reduce stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param('ii', $quantity, $product_id);
            $stmt->execute(); $stmt->close();

            // reduce user balance
            $stmt = $conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
            $stmt->bind_param('di', $total, $user_id);
            $stmt->execute(); $stmt->close();

            // update holdings
            $stmt = $conn->prepare("SELECT quantity FROM holdings WHERE user_id = ? AND product_id = ? FOR UPDATE");
            $stmt->bind_param('ii', $user_id, $product_id);
            $stmt->execute();
            $stmt->bind_result($hold_q);
            $exists = $stmt->fetch();
            $stmt->close();

            if ($exists) {
                $stmt = $conn->prepare("UPDATE holdings SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
                $stmt->bind_param('iii', $quantity, $user_id, $product_id);
                $stmt->execute(); $stmt->close();
            } else {
                $stmt = $conn->prepare("INSERT INTO holdings (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param('iii', $user_id, $product_id, $quantity);
                $stmt->execute(); $stmt->close();
            }

            $type = 'buy';

        } elseif ($action === 'sell') {
            // check holdings
            $stmt = $conn->prepare("SELECT quantity FROM holdings WHERE user_id = ? AND product_id = ? FOR UPDATE");
            $stmt->bind_param('ii', $user_id, $product_id);
            $stmt->execute();
            $stmt->bind_result($hold_q);
            if (!$stmt->fetch()) throw new Exception("You don't own this product");
            $stmt->close();

            if ($hold_q < $quantity) throw new Exception('Not enough holdings to sell');

            // increase stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $stmt->bind_param('ii', $quantity, $product_id);
            $stmt->execute(); $stmt->close();

            // increase user balance
            $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->bind_param('di', $total, $user_id);
            $stmt->execute(); $stmt->close();

            // reduce holdings
            $stmt = $conn->prepare("UPDATE holdings SET quantity = quantity - ? WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param('iii', $quantity, $user_id, $product_id);
            $stmt->execute(); $stmt->close();

            // remove zero or negative rows
            $stmt = $conn->prepare("DELETE FROM holdings WHERE user_id = ? AND product_id = ? AND quantity <= 0");
            $stmt->bind_param('ii', $user_id, $product_id);
            $stmt->execute(); $stmt->close();

            $type = 'sell';
        } else {
            throw new Exception('Invalid action');
        }

        // insert transaction
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, product_id, type, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('iisidd', $user_id, $product_id, $type, $quantity, $price, $total);
        $stmt->execute(); $stmt->close();

        $conn->commit();
        $_SESSION['success'] = ucfirst($type) . " completed.";
        header('Location: dashboard.php');
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
        header('Location: dashboard.php');
        exit;
    }
}

// fetch user info
$stmt = $conn->prepare("SELECT name, balance FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($user_name, $balance);
$stmt->fetch();
$stmt->close();

// fetch products
$products = [];
$res = $conn->query("SELECT id, name, price, stock FROM products ORDER BY id");
while ($row = $res->fetch_assoc()) $products[] = $row;

// fetch holdings
$holdings = [];
$stmt = $conn->prepare("SELECT product_id, quantity FROM holdings WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($pid, $pq);
while ($stmt->fetch()) $holdings[$pid] = $pq;
$stmt->close();

// recent transactions (last 10)
$transactions = [];
$stmt = $conn->prepare("SELECT t.id, p.name, t.type, t.quantity, t.price, t.total, t.created_at
                       FROM transactions t
                       JOIN products p ON p.id = t.product_id
                       WHERE t.user_id = ?
                       ORDER BY t.created_at DESC
                       LIMIT 10");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$transactions = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - TradingApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="logo">
        <div class="square">T</div>
        <div>
          <strong>Trading App</strong>
          <div class="small">Welcome, <?=htmlspecialchars($user_name)?></div>
        </div>
      </div>
      <div class="small">
        Balance: <span class="balance">$<?=number_format($balance,2)?></span>
        &nbsp; • &nbsp; <a href="logout.php">Logout</a>
      </div>
    </div>

    <?php if(!empty($_SESSION['error'])): ?>
      <div class="msg error"><?=htmlspecialchars($_SESSION['error'])?></div>
      <?php unset($_SESSION['error']); endif; ?>

    <?php if(!empty($_SESSION['success'])): ?>
      <div class="msg success"><?=htmlspecialchars($_SESSION['success'])?></div>
      <?php unset($_SESSION['success']); endif; ?>

    <div class="grid grid-3">
      <?php foreach($products as $p): ?>
        <div class="card product">
          <div class="h-row">
            <strong><?=htmlspecialchars($p['name'])?></strong>
            <div class="small">Price: $<?=number_format($p['price'],2)?></div>
          </div>

          <div class="small">Stock: <?= (int)$p['stock'] ?></div>
          <div class="small">You own: <?= (int)($holdings[$p['id']] ?? 0) ?></div>

          <form method="post" class="form-row" style="margin-top:10px">
            <input type="number" name="quantity" min="1" placeholder="Qty" required>
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <button type="submit" name="action" value="buy">Buy</button>
            <button type="submit" name="action" value="sell" class="alt">Sell</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="margin-top:16px" class="card">
      <h3>Recent transactions</h3>
      <?php if(empty($transactions)): ?>
        <div class="small">No transactions yet.</div>
      <?php else: ?>
        <table style="width:100%;border-collapse:collapse">
          <thead><tr style="text-align:left"><th>#</th><th>Product</th><th>Type</th><th>Qty</th><th>Price</th><th>Total</th><th>Date</th></tr></thead>
          <tbody>
            <?php foreach($transactions as $t): ?>
              <tr>
                <td>#<?= $t['id'] ?></td>
                <td><?=htmlspecialchars($t['name'])?></td>
                <td><?=htmlspecialchars($t['type'])?></td>
                <td><?= (int)$t['quantity'] ?></td>
                <td>$<?= number_format($t['price'],2) ?></td>
                <td>$<?= number_format($t['total'],2) ?></td>
                <td class="small"><?= $t['created_at'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div class="footer">Tip: new accounts start with $1,000.00 balance. Buy small amounts first.</div>
  </div>
</body>
</html>
