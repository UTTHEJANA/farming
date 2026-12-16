<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$pageTitle = 'Admin Dashboard';
$stats = [['👨‍🌾', 'Registered Farmers', count_of('farmers'), 'manage_farmers.php'], ['🌱', 'Total Crops', count_of('crops'), 'manage_crops.php'],
          ['💰', 'Market Price Records', count_of('market_prices'), 'manage_market.php'], ['🏛️', 'Government Schemes', count_of('schemes'), 'manage_schemes.php'],
          ['✉️', 'Feedback Messages', count_of('feedback'), 'manage_feedback.php']];
$new = one("SELECT COUNT(*) c FROM feedback WHERE status='new'")['c'];
$recent = rows('SELECT id,name,subject,created_at,status FROM feedback ORDER BY id DESC LIMIT 5');
require __DIR__ . '/../includes/admin_header.php';
?>
<h2 class="text-success mb-4">Welcome, <?= e($_SESSION['admin_name']) ?></h2>
<div class="row g-3 mb-4">
<?php foreach ($stats as $s): ?><div class="col-sm-6 col-xl"><a href="<?= $s[3] ?>" class="text-decoration-none"><div class="card admin-stat p-3 text-center h-100"><div class="fs-1"><?= $s[0] ?></div><div class="display-6 fw-bold text-success"><?= $s[2] ?></div><div class="text-muted"><?= $s[1] ?></div></div></a></div><?php endforeach; ?>
</div>
<div class="row g-4">
  <div class="col-lg-6"><div class="card p-3 h-100"><h5 class="text-success">Quick actions</h5><div class="d-flex flex-wrap gap-2">
    <a class="btn btn-success" href="manage_crops.php">Add / edit crops</a><a class="btn btn-success" href="manage_market.php">Update market prices</a>
    <a class="btn btn-success" href="manage_schemes.php">Add schemes</a><a class="btn btn-success" href="manage_fertilizers.php">Manage fertilizers</a>
    <a class="btn btn-success" href="manage_site.php">Website information</a></div></div></div>
  <div class="col-lg-6"><div class="card p-3 h-100"><h5 class="text-success">Recent feedback <?= $new ? '<span class="badge bg-danger">' . (int)$new . ' new</span>' : '' ?></h5>
    <ul class="list-group list-group-flush"><?php foreach ($recent as $f): ?><li class="list-group-item"><strong><?= e($f['subject']) ?></strong> - <?= e($f['name']) ?>
      <small class="text-muted d-block"><?= e($f['created_at']) ?> (<?= e($f['status']) ?>)</small></li><?php endforeach; if (!$recent) echo '<li class="list-group-item text-muted">No feedback yet.</li>'; ?></ul>
    <a href="manage_feedback.php" class="btn btn-outline-success btn-sm mt-2 align-self-start">View all</a></div></div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
