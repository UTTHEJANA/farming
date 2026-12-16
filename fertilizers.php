<?php
$pageTitle = 'Fertilizers and Pesticides';
require_once __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? ''); $cat = $_GET['category'] ?? '';
$where = []; $types = ''; $params = [];
if ($q !== '') { $where[] = '(name LIKE ? OR type LIKE ? OR uses LIKE ?)'; $types .= 'sss'; array_push($params, "%$q%", "%$q%", "%$q%"); }
if (in_array($cat, ['Fertilizer', 'Pesticide'], true)) { $where[] = 'category = ?'; $types .= 's'; $params[] = $cat; }
$list = rows('SELECT * FROM fertilizers' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY category, name', $types, $params);
?>
<div class="page-head"><div class="container"><h1>🧪 Fertilizers &amp; Pesticides</h1><p class="mb-0">Uses, application methods and safety precautions.</p></div></div>
<div class="container my-4">
  <div class="alert alert-danger"><strong>Safety first:</strong> Read the product label, wear gloves, mask and full clothing, never mix chemicals unless advised, and keep them away from children, food and water.</div>
  <form method="get" class="row g-2 mb-4">
    <div class="col-md-6"><input type="search" name="q" class="form-control" placeholder="Search name, type or use..." value="<?= e($q) ?>"></div>
    <div class="col-md-3"><select name="category" class="form-select"><option value="">Fertilizers &amp; pesticides</option>
      <option <?= $cat === 'Fertilizer' ? 'selected' : '' ?>>Fertilizer</option><option <?= $cat === 'Pesticide' ? 'selected' : '' ?>>Pesticide</option></select></div>
    <div class="col-md-3 d-grid"><button class="btn btn-success">Search</button></div>
  </form>
  <div class="row g-4">
  <?php foreach ($list as $f): ?>
    <div class="col-md-6 col-lg-4"><div class="card h-100 p-3 hover-lift">
      <div class="d-flex justify-content-between align-items-start"><h5 class="text-success"><?= e($f['name']) ?></h5>
        <span class="badge <?= $f['category'] === 'Pesticide' ? 'bg-danger' : 'bg-success' ?>"><?= e($f['category']) ?></span></div>
      <p class="small text-muted mb-2">Type: <?= e($f['type']) ?></p>
      <p class="small mb-2"><strong>Uses:</strong> <?= e($f['uses']) ?></p>
      <p class="small mb-2"><strong>Application:</strong> <?= e($f['application_method']) ?></p>
      <p class="small mb-0 safety"><strong>⚠ Safety:</strong> <?= e($f['safety']) ?></p>
    </div></div>
  <?php endforeach; if (!$list) echo '<div class="col-12"><div class="alert alert-warning">Nothing found.</div></div>'; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
