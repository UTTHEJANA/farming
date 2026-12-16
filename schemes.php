<?php
$pageTitle = 'Government Schemes';
require_once __DIR__ . '/includes/header.php';
$list = rows('SELECT * FROM schemes ORDER BY id');
?>
<div class="page-head"><div class="container"><h1>🏛️ Government Schemes</h1><p class="mb-0">Support schemes for farmers: eligibility, benefits and how to apply.</p></div></div>
<div class="container my-4">
  <div class="alert alert-info">Scheme rules and amounts can change. Always confirm details on the official website before applying.</div>
  <?php foreach ($list as $s): ?>
  <div class="card mb-4 hover-lift" id="scheme<?= (int)$s['id'] ?>">
    <div class="card-header scheme-head"><h4 class="mb-0"><?= e($s['scheme_name']) ?></h4></div>
    <div class="card-body">
      <p><?= e($s['description']) ?></p>
      <div class="row g-3">
        <div class="col-md-4"><h6 class="text-success">Eligibility</h6><p class="small mb-0"><?= nl2br(e($s['eligibility'])) ?></p></div>
        <div class="col-md-4"><h6 class="text-success">Benefits</h6><p class="small mb-0"><?= nl2br(e($s['benefits'])) ?></p></div>
        <div class="col-md-4"><h6 class="text-success">How to apply</h6><p class="small mb-0"><?= nl2br(e($s['procedure_text'])) ?></p></div>
      </div>
      <?php if ($s['website_url']): ?><a class="btn btn-success mt-3" href="<?= e($s['website_url']) ?>" target="_blank" rel="noopener noreferrer">Official website &rarr;</a><?php endif; ?>
    </div></div>
  <?php endforeach; if (!$list) echo '<div class="alert alert-warning">No schemes added yet.</div>'; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
