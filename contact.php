<?php
$pageTitle = 'Contact and Feedback';
require_once __DIR__ . '/includes/auth.php';
$errors = [];
$me = is_farmer() ? one('SELECT name,email,mobile FROM farmers WHERE id=?', 'i', [$_SESSION['farmer_id']]) : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $mobile = trim($_POST['mobile'] ?? '');
    $subject = trim($_POST['subject'] ?? ''); $message = trim($_POST['message'] ?? '');
    if (mb_strlen($name) < 3 || mb_strlen($name) > 100) $errors[] = 'Enter your name (3 - 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($mobile !== '' && !preg_match('/^[6-9][0-9]{9}$/', $mobile)) $errors[] = 'Mobile number must be 10 digits.';
    if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) $errors[] = 'Enter a subject (3 - 150 characters).';
    if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) $errors[] = 'Message must be 10 - 3000 characters.';
    if (!$errors) {
        $fid = is_farmer() ? $_SESSION['farmer_id'] : null;
        q('INSERT INTO feedback (farmer_id,name,email,mobile,subject,message) VALUES (?,?,?,?,?,?)', 'isssss',
          [$fid, $name, $email, $mobile !== '' ? $mobile : null, $subject, $message]);
        flash('success', 'Thank you! Your message has been submitted.');
        redirect('contact.php');
    }
}
require_once __DIR__ . '/includes/header.php';
$v = fn($k, $d = '') => e($_POST[$k] ?? $d);
?>
<div class="page-head"><div class="container"><h1>✉️ Contact &amp; Feedback</h1><p class="mb-0">Ask a question, request help or share feedback.</p></div></div>
<div class="container my-4"><div class="row g-4">
  <div class="col-lg-7"><div class="card form-card p-4">
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
    <form method="post" class="row g-3 js-validate" novalidate><?= csrf_field() ?>
      <div class="col-md-6"><label class="form-label">Farmer name</label><input name="name" class="form-control" required minlength="3" maxlength="100" value="<?= $v('name', $me['name'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= $v('email', $me['email'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Mobile number (optional)</label><input name="mobile" class="form-control" pattern="[6-9][0-9]{9}" maxlength="10" value="<?= $v('mobile', $me['mobile'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Subject</label><input name="subject" class="form-control" required minlength="3" maxlength="150" value="<?= $v('subject') ?>"></div>
      <div class="col-12"><label class="form-label">Message</label><textarea name="message" rows="5" class="form-control" required minlength="10" maxlength="3000"><?= $v('message') ?></textarea></div>
      <div class="col-12 d-grid"><button class="btn btn-success btn-lg" type="submit">Submit</button></div>
    </form></div></div>
  <div class="col-lg-5"><div class="card p-4 contact-strip"><h4>Contact details</h4>
    <p class="mb-2">📧 <?= e(setting('contact_email')) ?></p><p class="mb-2">📞 <?= e(setting('contact_phone')) ?></p><p class="mb-0">📍 <?= e(setting('address')) ?></p></div></div>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
