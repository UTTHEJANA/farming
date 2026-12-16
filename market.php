<?php
$pageTitle = 'Market Prices';
require_once __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? ''); $market = trim($_GET['market'] ?? ''); $type = $_GET['type'] ?? ''; $sort = $_GET['sort'] ?? 'date';
$where = []; $types = ''; $params = [];
if ($q !== '')      { $where[] = 'c.crop_name LIKE ?'; $types .= 's'; $params[] = "%$q%"; }
if ($market !== '') { $where[] = 'm.market_name = ?';  $types .= 's'; $params[] = $market; }
if (in_array($type, ['sample', 'verified'], true)) { $where[] = 'm.data_type = ?'; $types .= 's'; $params[] = $type; }
$orders = ['date' => 'm.price_date DESC, c.crop_name', 'crop' => 'c.crop_name, m.price_date DESC', 'price_low' => 'm.modal_price ASC', 'price_high' => 'm.modal_price DESC'];
$sql = 'SELECT m.*, c.crop_name FROM market_prices m JOIN crops c ON c.id=m.crop_id' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY ' . ($orders[$sort] ?? $orders['date']) . ' LIMIT 300';
$list = rows($sql, $types, $params);
$markets = rows('SELECT DISTINCT market_name FROM market_prices ORDER BY market_name');
?>
<div class="page-head"><div class="container"><h1>💰 Market Prices</h1><p class="mb-0">Prices in Rs per quintal (100 kg).</p></div></div>
<div class="container my-4">
  <div class="alert alert-warning"><strong>Please note:</strong> Rows marked <span class="badge bg-warning text-dark">Sample</span> are demonstration data and are <u>not live prices</u>.
    Rows marked <span class="badge bg-success">Verified</span> were entered by the administrator from an official source shown in the "Source" column.
    For live official data visit <a href="https://agmarknet.gov.in/" target="_blank" rel="noopener">AGMARKNET</a>.</div>
  <form method="get" class="row g-2 mb-4">
    <div class="col-md-3"><input type="search" name="q" class="form-control" placeholder="Search crop..." value="<?= e($q) ?>"></div>
    <div class="col-md-3"><select name="market" class="form-select"><option value="">All markets</option>
      <?php foreach ($markets as $m): ?><option <?= $market === $m['market_name'] ? 'selected' : '' ?>><?= e($m['market_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><select name="type" class="form-select"><option value="">All data</option>
      <option value="verified" <?= $type === 'verified' ? 'selected' : '' ?>>Verified only</option><option value="sample" <?= $type === 'sample' ? 'selected' : '' ?>>Sample only</option></select></div>
    <div class="col-md-2"><select name="sort" class="form-select">
      <option value="date" <?= $sort === 'date' ? 'selected' : '' ?>>Newest first</option><option value="crop" <?= $sort === 'crop' ? 'selected' : '' ?>>Crop A-Z</option>
      <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price low-high</option><option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price high-low</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-success">Filter</button></div>
  </form>
  <div class="table-responsive card p-2"><table class="table table-hover align-middle mb-0">
    <thead class="table-success"><tr><th>Crop</th><th>Market</th><th>Min (Rs)</th><th>Max (Rs)</th><th>Modal (Rs)</th><th>Date</th><th>Data</th><th>Source</th></tr></thead><tbody>
    <?php foreach ($list as $p): ?><tr class="<?= $p['data_type'] === 'sample' ? 'row-sample' : '' ?>">
      <td class="fw-semibold"><?= e($p['crop_name']) ?></td><td><?= e($p['market_name']) ?></td>
      <td><?= number_format($p['min_price'], 2) ?></td><td><?= number_format($p['max_price'], 2) ?></td><td class="fw-bold"><?= number_format($p['modal_price'], 2) ?></td>
      <td><?= e(date('d M Y', strtotime($p['price_date']))) ?></td>
      <td><?= $p['data_type'] === 'verified' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning text-dark">Sample</span>' ?></td>
      <td class="small text-muted"><?= e($p['source_note']) ?></td></tr>
    <?php endforeach; if (!$list) echo '<tr><td colspan="8" class="text-center text-muted py-4">No price records match your filter.</td></tr>'; ?>
    </tbody></table></div>
  <p class="small text-muted mt-2"><?= count($list) ?> record(s) shown.</p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
