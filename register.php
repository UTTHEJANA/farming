<?php
$pageTitle = 'Farmer Registration';
require_once __DIR__ . '/includes/auth.php';
if (is_farmer()) redirect('dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
    $mobile = trim($_POST['mobile'] ?? ''); $village = trim($_POST['village'] ?? '');
    $district = trim($_POST['district'] ?? ''); $state = trim($_POST['state'] ?? '');
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['confirm_password'] ?? '';

    if (!preg_match("/^[\p{L} .'-]{3,100}$/u", $name)) $errors[] = 'Enter your full name (3 - 100 letters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) $errors[] = 'Enter a valid 10-digit Indian mobile number.';
    if (mb_strlen($village) < 2 || mb_strlen($village) > 100) $errors[] = 'Enter your village name.';
    if (mb_strlen($district) < 2 || mb_strlen($district) > 100) $errors[] = 'Enter your district.';
    if (!in_array($state, indian_states(), true)) $errors[] = 'Select your state.';
    if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) $errors[] = 'Password must be at least 8 characters with letters and numbers.';
    if ($pw !== $pw2) $errors[] = 'Passwords do not match.';
    if (!$errors && one('SELECT id FROM farmers WHERE email=?', 's', [$email])) $errors[] = 'This email is already registered. Please log in.';

    if (!$errors) {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        q('INSERT INTO farmers (name,email,mobile,village,district,state,password) VALUES (?,?,?,?,?,?,?)',
          'sssssss', [$name, $email, $mobile, $village, $district, $state, $hash]);
        flash('success', 'Registration successful! You can now log in.');
        redirect('login.php');
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="container my-5"><div class="row justify-content-center"><div class="col-lg-7">
<div class="card form-card p-4 p-md-5">
  <h2 class="text-success text-center mb-4">🌾 Farmer Registration</h2>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
  <form method="post" class="row g-3 js-validate" novalidate>
    <?= csrf_field() ?>
    <div class="col-12"><label class="form-label">Full name</label>
      <input type="text" name="name" class="form-control" required minlength="3" maxlength="100" value="<?= old('name') ?>">
      <div class="invalid-feedback">Please enter your full name.</div></div>
    <div class="col-md-6"><label class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" required maxlength="150" value="<?= old('email') ?>">
      <div class="invalid-feedback">Enter a valid email.</div></div>
    <div class="col-md-6"><label class="form-label">Mobile number</label>
      <input type="tel" name="mobile" class="form-control" required pattern="[6-9][0-9]{9}" maxlength="10" value="<?= old('mobile') ?>">
      <div class="invalid-feedback">Enter a 10-digit mobile number.</div></div>
    <div class="col-md-4"><label class="form-label">Village</label>
      <input type="text" name="village" class="form-control" required maxlength="100" value="<?= old('village') ?>">
      <div class="invalid-feedback">Required.</div></div>
    <div class="col-md-4"><label class="form-label">District</label>
      <input type="text" name="district" class="form-control" required maxlength="100" value="<?= old('district') ?>">
      <div class="invalid-feedback">Required.</div></div>
    <div class="col-md-4"><label class="form-label">State</label>
      <select name="state" class="form-select" required><option value="">Select...</option>
      <?php foreach (indian_states() as $st): ?><option <?= (($_POST['state'] ?? 'Karnataka') === $st) ? 'selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?></select>
      <div class="invalid-feedback">Select a state.</div></div>
    <div class="col-md-6"><label class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,}">
      <div class="form-text">Minimum 8 characters, letters and numbers.</div>
      <div class="invalid-feedback">Use 8+ characters with letters and numbers.</div></div>
    <div class="col-md-6"><label class="form-label">Confirm password</label>
      <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
      <div class="invalid-feedback">Passwords must match.</div></div>
    <div class="col-12 d-grid"><button class="btn btn-success btn-lg" type="submit">Register</button></div>
    <p class="text-center mb-0">Already registered? <a href="login.php">Login here</a></p>
  </form>
</div></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
