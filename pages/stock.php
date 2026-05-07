<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item_name']); 
    $qty = floatval($_POST['quantity']); 
    $unit = trim($_POST['unit']) ?: 'kg';
    $eid = intval($_POST['id'] ?? 0);
    
    if ($item === '' || $qty < 0) {
        flash('error', 'Invalid item or quantity.');
    } else {
        if ($eid > 0) {
            $s = $conn->prepare('UPDATE stock SET item_name=?, quantity=?, unit=? WHERE id=?');
            $s->bind_param('sdsi', $item, $qty, $unit, $eid); 
            $s->execute();
            flash('success', 'Stock updated.');
        } else {
            $chk = $conn->prepare('SELECT id FROM stock WHERE item_name=?');
            $chk->bind_param('s', $item); 
            $chk->execute();
            if ($chk->get_result()->num_rows > 0) {
                flash('error', 'Item already exists. Edit it instead.');
            } else {
                $s = $conn->prepare('INSERT INTO stock(item_name,quantity,unit) VALUES (?,?,?)');
                $s->bind_param('sds', $item, $qty, $unit); 
                $s->execute();
                flash('success', 'Stock item added.');
            }
        }
    }
    header('Location: stock.php'); exit;
}

if (($_GET['action'] ?? '') === 'delete' && ($id = intval($_GET['id'] ?? 0))) {
    $s = $conn->prepare('DELETE FROM stock WHERE id=?'); 
    $s->bind_param('i', $id); 
    $s->execute();
    flash('success', 'Stock deleted.'); 
    header('Location: stock.php'); exit;
}

$edit = null;
if (($_GET['action'] ?? '') === 'edit' && ($id = intval($_GET['id'] ?? 0))) {
    $r = $conn->prepare('SELECT * FROM stock WHERE id=?'); 
    $r->bind_param('i', $id); 
    $r->execute();
    $edit = $r->get_result()->fetch_assoc();
}
?>

<div class="page-header"><h1 style="color:white;">Stock Management</h1></div>
<?php if ($m = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($m) ?></div><?php endif; ?>

<form class="form" method="post" data-validate style="margin-bottom:1.5rem">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <div class="row"><label>Item Name</label><input name="item_name" value="<?= htmlspecialchars($edit['item_name'] ?? '') ?>" required></div>
  <div class="row"><label>Quantity</label><input name="quantity" type="number" step="0.01" min="0" value="<?= $edit['quantity'] ?? '' ?>" required></div>
  <div class="row"><label>Unit</label><input name="unit" value="<?= htmlspecialchars($edit['unit'] ?? 'kg') ?>"></div>
  <button class="btn"><?= $edit ? 'Update' : 'Add' ?> Item</button>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <!-- Removed ID Header -->
        <th>Item</th>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Updated</th>
        <th>Actions</th>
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
        <td>
          <a class="btn btn-sm" href="?action=edit&id=<?= $s['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="?action=delete&id=<?= $s['id'] ?>" onclick="return confirmDelete()">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>