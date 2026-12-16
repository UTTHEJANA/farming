<?php
$pageTitle = 'Crop Details';
require_once __DIR__ . '/includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$c = one('SELECT * FROM crops WHERE id=?', 'i', [$id]);
if (!$c) { echo '<div class="container my-5"><div class="alert alert-danger">Crop not found. <a href="crops.php">Back to crops</a></div></div>'; require __DIR__ . '/includes/footer.php'; exit; }
$prices = rows('SELECT * FROM market_prices WHERE crop_id=? ORDER BY price_date DESC LIMIT 5', 'i', [$id]);
$sections = ['Suitable season' => 'season', 'Soil requirements' => 'soil', 'Seed information' => 'seed_info', 'Irrigation methods' => 'irrigation',
             'Fertilizer requirements' => 'fertilizer_req', 'Cultivation process' => 'cultivation', 'Harvesting methods' => 'harvesting'];
?>
<div class="page-head"><div class="container"><h1><?= e($c['icon']) ?> <?= e($c['crop_name']) ?></h1><p class="mb-0"><?= e($c['description']) ?></p></div></div>
<div class="container my-4">
  <a href="crops.php" class="btn btn-outline-success btn-sm mb-3">&larr; Back to crops</a>
  <div class="row g-4"><div class="col-lg-8">
    <?php if ($c['image_url']): ?><img src="<?= e($c['image_url']) ?>" class="img-fluid rounded-4 mb-3" alt="<?= e($c['crop_name']) ?>"><?php endif; ?>
    <?php foreach ($sections as $label => $col): if (!$c[$col]) continue; ?>
      <div class="card mb-3 p-3 hover-lift"><h5 class="text-success"><?= e($label) ?></h5><p class="mb-0"><?= nl2br(e($c[$col])) ?></p></div>
    <?php endforeach; ?>
    <p class="small text-muted">Quantities are general guides. Confirm with your local agriculture officer or Krishi Vigyan Kendra and your soil test report.</p>
  </div>
  <div class="col-lg-4"><div class="card p-3"><h5 class="text-success">Recent prices</h5>
    <?php foreach ($prices as $p): ?><div class="border-bottom py-2"><strong>Rs <?= number_format($p['modal_price']) ?></strong> / quintal<br>
      <small class="text-muted"><?= e($p['market_name']) ?> - <?= e(date('d M Y', strtotime($p['price_date']))) ?></small>
      <?= $p['data_type'] === 'verified' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning text-dark">Sample</span>' ?></div><?php endforeach;
    if (!$prices) echo '<p class="text-muted mb-0">No price records yet.</p>'; ?>
    <a href="market.php?q=<?= urlencode($c['crop_name']) ?>" class="btn btn-success btn-sm mt-3">See all prices</a></div></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
