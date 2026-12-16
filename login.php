<?php
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/auth.php';
if (is_admin()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_SESSION['admin_lock'] ?? 0) > time()) { $error = 'Too many failed attempts. Wait 5 minutes and try again.'; }
    else {
        $a = one('SELECT id, username, password FROM admins WHERE username=?', 's', [trim($_POST['username'] ?? '')]);
        if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['admin_fails'], $_SESSION['admin_lock']);
            $_SESSION['admin_id'] = (int)$a['id']; $_SESSION['admin_name'] = $a['username'];
            redirect('dashboard.php');
        }
        $_SESSION['admin_fails'] = ($_SESSION['admin_fails'] ?? 0) + 1;
        if ($_SESSION['admin_fails'] >= 5) { $_SESSION['admin_lock'] = time() + 300; $_SESSION['admin_fails'] = 0; }
        $error = 'Invalid username or password.';
    }
}
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="row justify-content-center"><div class="col-md-5 col-lg-4"><div class="card form-card p-4 mt-4">
  <h3 class="text-success text-center mb-3">🔐 Administrator Login</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required autofocus></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="d-grid"><button class="btn btn-success">Login</button></div>
  </form>
  <p class="text-center small mt-3 mb-0"><a href="../index.php">&larr; Back to website</a></p>
</div></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
