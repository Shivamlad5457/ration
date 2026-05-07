<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bid = intval($_POST['beneficiary_id']); 
    $sid = intval($_POST['stock_id']); 
    $qty = floatval($_POST['quantity']);
    $errs = [];

    // 1. Fetch Beneficiary Details to calculate limit
    $stmt = $conn->prepare("SELECT card_type, family_members FROM beneficiaries WHERE id = ?");
    $stmt->bind_param("i", $bid);
    $stmt->execute();
    $ben = $stmt->get_result()->fetch_assoc();

    if (!$ben) {
        $errs[] = 'Beneficiary not found.';
    } else {
        // 2. Calculation Logic
        $per_person = ($ben['card_type'] === 'APL') ? 5 : 3;
        $max_allowed = $ben['family_members'] * $per_person;

        if ($qty > $max_allowed) {
            $errs[] = "Error: Limit Exceeded! For {$ben['card_type']} card with {$ben['family_members']} members, the maximum allowed is $max_allowed kg.";
        }
    }

    if (!$errs) {
        // 3. Stock check
        $r = $conn->prepare('SELECT quantity, item_name FROM stock WHERE id=?');
        $r->bind_param('i', $sid); $r->execute();
        $stk = $r->get_result()->fetch_assoc();
        
        if (!$stk || $stk['quantity'] < $qty) {
            $errs[] = 'Insufficient stock available.';
        }

        // 4. Fraud check (This month)
        $month = date('Y-m');
        $c = $conn->prepare('SELECT id FROM transactions WHERE beneficiary_id=? AND stock_id=? AND txn_month=?');
        $c->bind_param('iis', $bid, $sid, $month); $c->execute();
        if ($c->get_result()->num_rows > 0) {
            $errs[] = 'This beneficiary has already received this item for the current month.';
        }
    }

    if ($errs) {
        flash('error', implode('<br>', $errs));
    } else {
        $conn->begin_transaction();
        try {
            $month = date('Y-m'); $today = date('Y-m-d');
            $i = $conn->prepare('INSERT INTO transactions(beneficiary_id, stock_id, quantity, txn_date, txn_month) VALUES (?,?,?,?,?)');
            $i->bind_param('iidss', $bid, $sid, $qty, $today, $month); $i->execute();
            
            $u = $conn->prepare('UPDATE stock SET quantity = quantity - ? WHERE id=?');
            $u->bind_param('di', $qty, $sid); $u->execute();
            
            $conn->commit();
            flash('success', "Success! Distributed $qty kg.");
        } catch (Exception $e) {
            $conn->rollback();
            flash('error', 'Transaction failed.');
        }
    }
    header('Location: distribute.php'); exit;
}
?>

<div class="page-header"><h1 style="color:white;">Distribute Ration</h1></div>

<?php if ($m = flash('success')): ?><div class="alert alert-success"><?= $m ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert alert-error"><?= $m ?></div><?php endif; ?>

<form class="form" method="post" style="margin-bottom:1.5rem">
  <div class="row">
    <label>Select Beneficiary</label>
    <select name="beneficiary_id" required>
      <option value="">-- Choose --</option>
      <?php 
      $r = $conn->query('SELECT id, name, card_type, family_members FROM beneficiaries ORDER BY name'); 
      while ($b = $r->fetch_assoc()): 
        $limit = ($b['card_type'] == 'APL') ? ($b['family_members'] * 5) : ($b['family_members'] * 3);
      ?>
        <option value="<?= $b['id'] ?>">
            <?= htmlspecialchars($b['name']) ?> [<?= $b['card_type'] ?> | <?= $b['family_members'] ?> Members] (Limit: <?= $limit ?>kg)
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="row">
    <label>Item</label>
    <select name="stock_id" required>
      <option value="">-- Choose Item --</option>
      <?php $r = $conn->query('SELECT * FROM stock'); while ($s = $r->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['item_name']) ?> (Avail: <?= $s['quantity'] ?>)</option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="row"><label>Quantity to Give (kg)</label><input name="quantity" type="number" step="0.01" min="0.01" required></div>

  <button class="btn">Process Distribution</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Date</th><th>Beneficiary</th><th>Item</th><th>Qty</th></tr></thead>
    <tbody>
    <?php
    $r = $conn->query("SELECT t.*, b.name as bname, s.item_name FROM transactions t JOIN beneficiaries b ON b.id=t.beneficiary_id JOIN stock s ON s.id=t.stock_id ORDER BY t.id DESC LIMIT 10");
    while ($t = $r->fetch_assoc()): ?>
        <tr><td><?= $t['txn_date'] ?></td><td><?= htmlspecialchars($t['bname']) ?></td><td><?= htmlspecialchars($t['item_name']) ?></td><td><?= $t['quantity'] ?> kg</td></tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>