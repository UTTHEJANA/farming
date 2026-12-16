<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$keys = ['site_name' => 'Website name', 'tagline' => 'Tagline (homepage banner)', 'about' => 'About text', 'announcement' => 'Announcement bar (leave empty to hide)',
         'contact_email' => 'Contact email', 'contact_phone' => 'Contact phone', 'address' => 'Address'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($keys as $k => $l) {
        $v = trim($_POST[$k] ?? '');
        if ($v === '' && $k !== 'announcement') $errors[] = "$l is required.";
        if (mb_strlen($v) > 1000) $errors[] = "$l is too long.";
    }
    if (!filter_var($_POST['contact_email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid contact email.';
    if (!$errors) {
        foreach ($keys as $k => $l) q('INSERT INTO site_settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)', 'ss', [$k, trim($_POST[$k])]);
        flash('success', 'Website information updated.'); redirect('manage_site.php');
    }
}
$pageTitle = 'Website Information';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2 class="text-success mb-3">Website Information</h2>
<div class="card p-4"><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3"><?= csrf_field() ?>
<?php foreach ($keys as $k => $l): $val = $_POST[$k] ?? setting($k); ?>
  <div class="col-12"><label class="form-label"><?= e($l) ?></label>
  <?php if (in_array($k, ['about', 'announcement', 'tagline'])): ?><textarea name="<?= $k ?>" rows="3" class="form-control"><?= e($val) ?></textarea>
  <?php else: ?><input name="<?= $k ?>" class="form-control" value="<?= e($val) ?>"><?php endif; ?></div>
<?php endforeach; ?>
  <div class="col-12"><button class="btn btn-success">Save changes</button></div></form></div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
