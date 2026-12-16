<?php
/* Simple college-project password reset: the farmer proves identity with the
   email + mobile number used at registration, then sets a new password.
   (A production system would email a one-time reset link instead.) */
$pageTitle = 'Forgot Password';
require_once __DIR__ . '/includes/auth.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? '')); $mobile = trim($_POST['mobile'] ?? '');
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['confirm_password'] ?? '';
    if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) $errors[] = 'New password must be at least 8 characters with letters and numbers.';
    if ($pw !== $pw2) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $f = one('SELECT id FROM farmers WHERE email=? AND mobile=?', 'ss', [$email, $mobile]);
        if (!$f) { $errors[] = 'Email and mobile number do not match any registered farmer.'; }
        else {
            q('UPDATE farmers SET password=? WHERE id=?', 'si', [password_hash($pw, PASSWORD_DEFAULT), $f['id']]);
            flash('success', 'Password changed. Please log in with your new password.');
            redirect('login.php');
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="container my-5"><div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<div class="card form-card p-4 p-md-5">
  <h2 class="text-success text-center mb-3">Reset Password</h2>
  <p class="text-muted small text-center">Enter the email and mobile number you registered with.</p>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
  <form method="post" class="js-validate" novalidate><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Email address</label><input type="email" name="email" class="form-control" required value="<?= old('email') ?>"></div>
    <div class="mb-3"><label class="form-label">Registered mobile number</label><input type="tel" name="mobile" class="form-control" required pattern="[6-9][0-9]{9}" value="<?= old('mobile') ?>"></div>
    <div class="mb-3"><label class="form-label">New password</label><input type="password" name="password" id="password" class="form-control" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,}"></div>
    <div class="mb-3"><label class="form-label">Confirm new password</label><input type="password" name="confirm_password" id="confirm_password" class="form-control" required></div>
    <div class="d-grid mb-3"><button class="btn btn-success" type="submit">Change password</button></div>
    <p class="text-center mb-0"><a href="login.php">Back to login</a></p>
  </form>
</div></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
