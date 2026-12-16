<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    q('DELETE FROM farmers WHERE id=?', 'i', [(int)($_POST['id'] ?? 0)]);
    flash('success', 'Farmer account deleted.'); redirect('manage_farmers.php');
}
$search = trim($_GET['q'] ?? '');
$list = $search === '' ? rows('SELECT id,name,email,mobile,village,district,state,created_at FROM farmers ORDER BY id DESC')
  : rows('SELECT id,name,email,mobile,village,district,state,created_at FROM farmers WHERE name LIKE ? OR email LIKE ? OR village LIKE ? OR district LIKE ? ORDER BY id DESC', 'ssss', array_fill(0, 4, "%$search%"));
$pageTitle = 'Registered Farmers';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2 class="text-success mb-3">Registered Farmers (<?= count($list) ?>)</h2>
<div class="card p-3">
  <form method="get" class="row g-2 mb-3"><div class="col-md-6"><input type="search" name="q" class="form-control" placeholder="Search name, email, village, district..." value="<?= e($search) ?>"></div>
    <div class="col-auto"><button class="btn btn-outline-success">Search</button> <a href="manage_farmers.php" class="btn btn-outline-secondary">Reset</a></div></form>
  <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-success"><tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Village</th><th>District</th><th>State</th><th>Registered</th><th></th></tr></thead><tbody>
  <?php foreach ($list as $f): ?><tr><td><?= (int)$f['id'] ?></td><td><?= e($f['name']) ?></td><td><?= e($f['email']) ?></td><td><?= e($f['mobile']) ?></td><td><?= e($f['village']) ?></td><td><?= e($f['district']) ?></td><td><?= e($f['state']) ?></td><td><?= e(date('d M Y', strtotime($f['created_at']))) ?></td>
    <td><form method="post" onsubmit="return confirm('Delete this farmer account?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  <?php endforeach; if (!$list) echo '<tr><td colspan="9" class="text-center text-muted">No farmers found.</td></tr>'; ?></tbody></table></div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
