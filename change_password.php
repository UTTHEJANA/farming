<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = one('SELECT password FROM admins WHERE id=?', 'i', [$_SESSION['admin_id']]);
    $new = $_POST['new_password'] ?? '';
    if (!$a || !password_verify($_POST['current_password'] ?? '', $a['password'])) $errors[] = 'Current password is incorrect.';
    if (strlen($new) < 8 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) $errors[] = 'New password needs 8+ characters with letters and numbers.';
    if ($new !== ($_POST['confirm_password'] ?? '')) $errors[] = 'New passwords do not match.';
    if (!$errors) { q('UPDATE admins SET password=? WHERE id=?', 'si', [password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]); flash('success', 'Password changed.'); redirect('dashboard.php'); }
}
$pageTitle = 'Change Password';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-4"><div class="card p-4"><h4 class="text-success">Change admin password</h4>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
 <div class="mb-3"><label class="form-label">Current password</label><input type="password" name="current_password" class="form-control" required></div>
 <div class="mb-3"><label class="form-label">New password</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
 <div class="mb-3"><label class="form-label">Confirm new password</label><input type="password" name="confirm_password" class="form-control" required></div>
 <button class="btn btn-success">Change password</button></form></div></div></div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
