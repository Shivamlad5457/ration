<?php require_once __DIR__ . '/../includes/db.php'; require_once __DIR__ . '/../includes/header.php'; ?>
<div class="page-header">
    <h1 style="color:white;">Dashboard</h1>
</div><?php
$ben = $conn->query("SELECT COUNT(*) c FROM beneficiaries")->fetch_assoc()['c'];
$stk = $conn->query("SELECT COALESCE(SUM(quantity),0) c FROM stock")->fetch_assoc()['c'];
$txn = $conn->query("SELECT COUNT(*) c FROM transactions")->fetch_assoc()['c'];
$mtxn = $conn->query("SELECT COUNT(*) c FROM transactions WHERE txn_month = DATE_FORMAT(CURDATE(),'%Y-%m')")->fetch_assoc()['c'];
?>
<div class="cards">
  <div class="card"><h3>Beneficiaries</h3><div class="num"><?= $ben ?></div></div>
  <div class="card"><h3>Total Stock (kg)</h3><div class="num"><?= number_format($stk,2) ?></div></div>
  <div class="card"><h3>All Transactions</h3><div class="num"><?= $txn ?></div></div>
  <div class="card"><h3>This Month</h3><div class="num"><?= $mtxn ?></div></div>
</div>
<div class="table-wrap">
  <table><thead><tr><th>Item</th><th>Available</th><th>Unit</th></tr></thead><tbody>
  <?php $r = $conn->query("SELECT * FROM stock"); while ($row = $r->fetch_assoc()): ?>
    <tr><td><?= htmlspecialchars($row['item_name']) ?></td><td><?= $row['quantity'] ?></td><td><?= $row['unit'] ?></td></tr>
  <?php endwhile; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
