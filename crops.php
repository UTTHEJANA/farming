<?php
$pageTitle = 'Crop Information';
require_once __DIR__ . '/includes/header.php';
$search = trim($_GET['q'] ?? '');
$like = '%' . $search . '%';
$list = $search === ''
  ? rows('SELECT id,crop_name,icon,image_url,season,soil,description FROM crops ORDER BY crop_name')
  : rows('SELECT id,crop_name,icon,image_url,season,soil,description FROM crops WHERE crop_name LIKE ? OR season LIKE ? OR soil LIKE ? ORDER BY crop_name', 'sss', [$like, $like, $like]);
?>
<div class="page-head"><div class="container"><h1>🌱 Crop Information</h1><p class="mb-0">Season, soil, seeds, irrigation, fertilizer and harvesting details.</p></div></div>
<div class="container my-4">
  <form method="get" class="row g-2 mb-4">
    <div class="col-md-8"><input type="search" name="q" class="form-control form-control-lg" placeholder="Search crop, season or soil (e.g. Tomato, Kharif, Loam)" value="<?= e($search) ?>"></div>
    <div class="col-6 col-md-2 d-grid"><button class="btn btn-success btn-lg">Search</button></div>
    <div class="col-6 col-md-2 d-grid"><a href="crops.php" class="btn btn-outline-secondary btn-lg">Reset</a></div>
  </form>
  <p class="text-muted"><?= count($list) ?> crop(s) found<?= $search !== '' ? ' for "' . e($search) . '"' : '' ?>.</p>
  <div class="row g-4">
  <?php foreach ($list as $c): ?>
    <div class="col-sm-6 col-lg-4"><div class="card crop-card h-100">
      <?php if ($c['image_url']): ?><img src="<?= e($c['image_url']) ?>" class="card-img-top" alt="<?= e($c['crop_name']) ?>" style="height:160px;object-fit:cover">
      <?php else: ?><div class="crop-icon"><?= e($c['icon'] ?: '🌿') ?></div><?php endif; ?>
      <div class="card-body d-flex flex-column">
        <h5 class="text-success"><?= e($c['crop_name']) ?></h5>
        <p class="small mb-1"><strong>Season:</strong> <?= e($c['season']) ?></p>
        <p class="small mb-2"><strong>Soil:</strong> <?= e($c['soil']) ?></p>
        <p class="small text-muted"><?= e(mb_strimwidth((string)$c['description'], 0, 100, '...')) ?></p>
        <a href="crop_details.php?id=<?= (int)$c['id'] ?>" class="btn btn-success mt-auto">Full cultivation guide</a>
      </div></div></div>
  <?php endforeach; if (!$list) echo '<div class="col-12"><div class="alert alert-warning">No crops matched your search.</div></div>'; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
