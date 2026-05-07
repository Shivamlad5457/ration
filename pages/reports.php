<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
$type = $_GET['type'] ?? 'beneficiaries';
?>
<div class="page-header">
  <h1 style="color:white;">Reports</h1>
  <button class="btn btn-sm" onclick="window.print()">Print / Save PDF</button>
</div>
<div style="margin-bottom:1rem">
  <a class="btn btn-sm" href="?type=beneficiaries">Beneficiaries</a>
  <a class="btn btn-sm" href="?type=stock">Stock</a>
  <a class="btn btn-sm" href="?type=transactions">Transactions</a>
</div>
<div class="table-wrap">
<?php if ($type === 'beneficiaries'): ?>
<table>
    <thead> 
      <tr>
        <!-- Removed ID Header -->
        <th>Name</th>
        <th>Card No</th>
        <th>Type</th>
        <th>Aadhaar</th>
        <th>Phone</th>
      </tr>
    </thead>
    <tbody>
    <?php $r = $conn->query('SELECT * FROM beneficiaries ORDER BY name'); while ($b = $r->fetch_assoc()): ?>
    <tr>
        <!-- Removed ID Data Cell -->
        <td><?= htmlspecialchars($b['name']) ?></td>
        <td><?= htmlspecialchars($b['ration_card_no']) ?></td>
        <td><?= $b['card_type'] ?></td>
        <td><?= htmlspecialchars($b['aadhaar_no']) ?></td>
        <td><?= htmlspecialchars($b['phone']) ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php elseif ($type === 'stock'): ?>
  <table>
    <thead>
      <tr>
        <!-- Removed ID Header -->
        <th>Item</th>
        <th>Qty</th>
        <th>Unit</th>
        <th>Updated</th>
      </tr>
    </thead>
    <tbody>
    <?php $r = $conn->query('SELECT * FROM stock ORDER BY item_name'); while ($s = $r->fetch_assoc()): ?>
      <tr>
        <!-- Removed ID Data Cell -->
        <td><?= htmlspecialchars($s['item_name']) ?></td>
        <td><?= $s['quantity'] ?></td>
        <td><?= htmlspecialchars($s['unit']) ?></td>
        <td><?= $s['updated_at'] ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

<?php else: ?>
  <table>
    <thead>
      <tr>
        <!-- Removed ID Header -->
        <th>Date</th>
        <th>Beneficiary</th>
        <th>Card</th>
        <th>Item</th>
        <th>Qty</th>
        <th>Month</th>
      </tr>
    </thead>
    <tbody>
    <?php $r = $conn->query("SELECT t.*, b.name AS bname, b.ration_card_no, s.item_name FROM transactions t
      JOIN beneficiaries b ON b.id=t.beneficiary_id JOIN stock s ON s.id=t.stock_id ORDER BY t.id DESC");
    while ($t = $r->fetch_assoc()): ?>
      <tr>
        <!-- Removed ID Data Cell -->
        <td><?= $t['txn_date'] ?></td>
        <td><?= htmlspecialchars($t['bname']) ?></td>
        <td><?= htmlspecialchars($t['ration_card_no']) ?></td>
        <td><?= htmlspecialchars($t['item_name']) ?></td>
        <td><?= $t['quantity'] ?></td>
        <td><?= $t['txn_month'] ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>