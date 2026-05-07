<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); 
    $card = trim($_POST['ration_card_no']);
    $ctype = $_POST['card_type']; 
    $members = intval($_POST['family_members']); // New Field
    $aad = trim($_POST['aadhaar_no']); 
    $addr = trim($_POST['address']); 
    $phone = trim($_POST['phone']);
    $eid = intval($_POST['id'] ?? 0);
    
    $errs = [];
    
    if (!preg_match('/^\d{12}$/', $aad)) $errs[] = 'Aadhaar must be exactly 12 digits.';
    if ($members < 1) $errs[] = 'Family members must be at least 1.';
    if ($card === '' || $name === '') $errs[] = 'Name and Ration Card are required.';

    if (!$errs) {
        $q = $conn->prepare('SELECT id FROM beneficiaries WHERE (aadhaar_no=? OR ration_card_no=?) AND id <> ?');
        $q->bind_param('ssi', $aad, $card, $eid);
        $q->execute();
        if ($q->get_result()->num_rows > 0) $errs[] = 'Duplicate Aadhaar or Ration Card exists.';
    }

    if ($errs) {
        flash('error', implode('<br>', $errs));
    } else {
        if ($eid > 0) {
            $s = $conn->prepare('UPDATE beneficiaries SET name=?, ration_card_no=?, card_type=?, family_members=?, aadhaar_no=?, address=?, phone=? WHERE id=?');
            $s->bind_param('sssisssi', $name, $card, $ctype, $members, $aad, $addr, $phone, $eid);
            $s->execute();
            flash('success', 'Updated successfully.');
        } else {
            $s = $conn->prepare('INSERT INTO beneficiaries(name, ration_card_no, card_type, family_members, aadhaar_no, address, phone) VALUES (?,?,?,?,?,?,?)');
            $s->bind_param('sssisss', $name, $card, $ctype, $members, $aad, $addr, $phone);
            $s->execute();
            flash('success', 'Beneficiary added successfully.');
        }
        header('Location: beneficiaries.php'); exit;
    }
}

if ($action === 'delete' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM beneficiaries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flash('success', 'Beneficiary removed.');
    header('Location: beneficiaries.php'); exit;
}

$edit = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $conn->prepare("SELECT * FROM beneficiaries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
?>

<div class="page-header"><h1 style="color:white;">Beneficiary Management</h1></div>

<?php if ($m = flash('success')): ?><div class="alert alert-success"><?= $m ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert alert-error"><?= $m ?></div><?php endif; ?>

<form class="form" method="post" style="margin-bottom:2rem; max-width: 800px;">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  
  <div class="row"><label>Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($edit['name'] ?? '') ?>" required></div>

  <div style="display: flex; gap: 1rem;">
      <div class="row" style="flex: 1;"><label>Ration Card No</label><input type="text" name="ration_card_no" value="<?= htmlspecialchars($edit['ration_card_no'] ?? '') ?>" required></div>
      <div class="row" style="flex: 1;"><label>Card Type</label>
          <select name="card_type" required>
              <option value="APL" <?= ($edit['card_type'] ?? '') == 'APL' ? 'selected' : '' ?>>APL</option>
              <option value="BPL" <?= ($edit['card_type'] ?? '') == 'BPL' ? 'selected' : '' ?>>BPL</option>
          </select>
      </div>
      <div class="row" style="flex: 1;"><label>Family Members</label><input type="number" name="family_members" min="1" value="<?= htmlspecialchars($edit['family_members'] ?? '1') ?>" required></div>
  </div>

  <div style="display: flex; gap: 1rem;">
      <div class="row" style="flex: 1;"><label>Aadhaar (12 digits)</label><input type="text" name="aadhaar_no" maxlength="12" value="<?= htmlspecialchars($edit['aadhaar_no'] ?? '') ?>" required></div>
      <div class="row" style="flex: 1;"><label>Phone Number</label><input type="text" name="phone" value="<?= htmlspecialchars($edit['phone'] ?? '') ?>" required></div>
  </div>

  <div class="row"><label>Address</label><input type="text" name="address" value="<?= htmlspecialchars($edit['address'] ?? '') ?>"></div>

  <button class="btn"><?= $edit ? 'Update Details' : 'Register Beneficiary' ?></button>
  <?php if ($edit): ?><a href="beneficiaries.php" class="btn btn-danger">Cancel</a><?php endif; ?>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Name</th><th>Card</th><th>Members</th><th>Aadhaar</th><th>Actions</th></tr></thead>
    <tbody>
    <?php $r = $conn->query('SELECT * FROM beneficiaries ORDER BY id DESC'); while ($b = $r->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($b['name']) ?></td>
        <td><b><?= $b['card_type'] ?></b></td>
        <td><?= $b['family_members'] ?></td>
        <td><?= htmlspecialchars($b['aadhaar_no']) ?></td>
        <td>
          <a class="btn btn-sm" href="?action=edit&id=<?= $b['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="?action=delete&id=<?= $b['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>