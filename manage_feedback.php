<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0); $a = $_POST['action'] ?? '';
    if ($a === 'delete') { q('DELETE FROM feedback WHERE id=?', 'i', [$id]); flash('success', 'Message deleted.'); }
    elseif ($a === 'resolved' || $a === 'new') { q('UPDATE feedback SET status=? WHERE id=?', 'si', [$a, $id]); flash('success', 'Status updated.'); }
    redirect('manage_feedback.php');
}
$list = rows('SELECT * FROM feedback ORDER BY id DESC LIMIT 300');
$pageTitle = 'Feedback Messages';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2 class="text-success mb-3">Feedback Messages (<?= count($list) ?>)</h2>
<?php foreach ($list as $f): ?>
<div class="card mb-3 p-3 <?= $f['status'] === 'new' ? 'border-success border-2' : '' ?>">
  <div class="d-flex justify-content-between flex-wrap"><h5 class="mb-1"><?= e($f['subject']) ?> <span class="badge <?= $f['status'] === 'new' ? 'bg-danger' : 'bg-secondary' ?>"><?= e($f['status']) ?></span></h5><small class="text-muted"><?= e($f['created_at']) ?></small></div>
  <p class="mb-2"><?= nl2br(e($f['message'])) ?></p>
  <small class="text-muted">From: <?= e($f['name']) ?> | <?= e($f['email']) ?><?= $f['mobile'] ? ' | ' . e($f['mobile']) : '' ?><?= $f['farmer_id'] ? ' | registered farmer #' . (int)$f['farmer_id'] : ' | visitor' ?></small>
  <div class="mt-2 d-flex gap-2">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><input type="hidden" name="action" value="<?= $f['status'] === 'new' ? 'resolved' : 'new' ?>">
      <button class="btn btn-sm btn-outline-success"><?= $f['status'] === 'new' ? 'Mark resolved' : 'Mark as new' ?></button></form>
    <form method="post" onsubmit="return confirm('Delete this message?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
  </div></div>
<?php endforeach; if (!$list) echo '<div class="alert alert-info">No feedback received yet.</div>'; ?>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
