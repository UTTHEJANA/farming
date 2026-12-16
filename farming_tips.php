<?php
$pageTitle = 'Farming Tips';
require_once __DIR__ . '/includes/header.php';
$tips = rows('SELECT * FROM farming_tips ORDER BY category, id');
$grouped = [];
foreach ($tips as $t) $grouped[$t['category']][] = $t;
$icons = ['Organic Farming' => '🍃', 'Water Management' => '💧', 'Soil Management' => '🟤', 'Crop Rotation' => '🔄', 'Pest Control' => '🐛', 'Modern Techniques' => '🚜'];
?>
<div class="page-head"><div class="container"><h1>💡 Farming Tips</h1><p class="mb-0">Practical advice for better yield and healthier soil.</p></div></div>
<div class="container my-4">
  <div class="d-flex flex-wrap gap-2 mb-4">
    <?php $i = 0; foreach ($grouped as $cat => $_): ?><a href="#cat<?= $i++ ?>" class="btn btn-outline-success btn-sm"><?= $icons[$cat] ?? '🌿' ?> <?= e($cat) ?></a><?php endforeach; ?>
  </div>
  <?php $i = 0; foreach ($grouped as $cat => $items): ?>
    <h3 class="section-title" id="cat<?= $i++ ?>"><?= $icons[$cat] ?? '🌿' ?> <?= e($cat) ?></h3>
    <div class="row g-3 mb-4"><?php foreach ($items as $t): ?>
      <div class="col-md-6"><div class="card h-100 p-3 hover-lift"><h5 class="text-success"><?= e($t['title']) ?></h5><p class="mb-0"><?= nl2br(e($t['content'])) ?></p></div></div>
    <?php endforeach; ?></div>
  <?php endforeach; if (!$grouped) echo '<div class="alert alert-warning">No tips added yet.</div>'; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
