<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
$crops   = rows('SELECT id, crop_name, icon, image_url, season, soil FROM crops ORDER BY id LIMIT 4');
$prices  = rows('SELECT m.*, c.crop_name FROM market_prices m JOIN crops c ON c.id=m.crop_id ORDER BY m.price_date DESC, m.id DESC LIMIT 6');
$weather = one('SELECT * FROM weather_records ORDER BY record_date DESC, id DESC LIMIT 1');
$schemes = rows('SELECT id, scheme_name, description, website_url FROM schemes ORDER BY id LIMIT 3');
?>
<header class="hero">
  <div class="container text-center text-white">
    <h1 class="display-4 fw-bold">Welcome, Farmer!</h1>
    <p class="lead mx-auto" style="max-width:700px"><?= e(setting('tagline')) ?></p>
    <a href="crops.php" class="btn btn-light btn-lg me-2 mb-2">Explore Crops</a>
    <?php if (!is_farmer()): ?><a href="register.php" class="btn btn-outline-light btn-lg mb-2">Register Free</a>
    <?php else: ?><a href="dashboard.php" class="btn btn-outline-light btn-lg mb-2">Go to Dashboard</a><?php endif; ?>
  </div>
</header>
<?php if (setting('announcement')): ?>
<div class="announce text-center py-2">📢 <?= e(setting('announcement')) ?></div>
<?php endif; ?>

<section class="container my-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <h2 class="section-title">About This Portal</h2>
      <p><?= e(setting('about')) ?></p>
      <div class="row text-center g-3">
        <div class="col-4"><div class="stat"><div class="num"><?= count_of('crops') ?></div>Crops</div></div>
        <div class="col-4"><div class="stat"><div class="num"><?= count_of('schemes') ?></div>Schemes</div></div>
        <div class="col-4"><div class="stat"><div class="num"><?= count_of('farmers') ?></div>Farmers</div></div>
      </div>
    </div>
    <div class="col-lg-5"><img src="assets/images/hero.svg" class="img-fluid rounded-4 shadow" alt="Farm fields illustration"></div>
  </div>
</section>

<section class="container my-5">
  <h2 class="section-title text-center">Important Services</h2>
  <div class="row g-4">
    <?php
    $services = [['🌱','Crop Information','crops.php','Seasons, soil, seeds, irrigation and harvesting.'],
                 ['💰','Market Prices','market.php','Search and filter crop prices by market.'],
                 ['⛅','Weather','weather.php','Live weather and forecast for your area.'],
                 ['🏛️','Govt. Schemes','schemes.php','Eligibility, benefits and how to apply.'],
                 ['🧪','Fertilizers & Pesticides','fertilizers.php','Uses, methods and safety precautions.'],
                 ['💡','Farming Tips','farming_tips.php','Organic farming, water and pest management.']];
    foreach ($services as $s): ?>
    <div class="col-sm-6 col-lg-4"><a href="<?= $s[2] ?>" class="text-decoration-none">
      <div class="card service-card h-100 text-center p-3"><div class="icon"><?= $s[0] ?></div>
      <h5 class="text-success"><?= $s[1] ?></h5><p class="text-muted mb-0"><?= $s[3] ?></p></div></a></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container my-5">
  <h2 class="section-title">Featured Crops</h2>
  <div class="row g-4">
    <?php foreach ($crops as $c): ?>
    <div class="col-sm-6 col-lg-3">
      <div class="card crop-card h-100">
        <?php if ($c['image_url']): ?><img src="<?= e($c['image_url']) ?>" class="card-img-top" alt="<?= e($c['crop_name']) ?>" style="height:140px;object-fit:cover">
        <?php else: ?><div class="crop-icon"><?= e($c['icon'] ?: '🌿') ?></div><?php endif; ?>
        <div class="card-body"><h5 class="card-title text-success"><?= e($c['crop_name']) ?></h5>
          <p class="small text-muted mb-2">Season: <?= e($c['season']) ?></p>
          <a href="crop_details.php?id=<?= (int)$c['id'] ?>" class="btn btn-success btn-sm">View details</a></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container my-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <h2 class="section-title">Latest Market Prices <small class="fs-6 text-muted">(Rs per quintal)</small></h2>
      <div class="table-responsive card p-2"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Crop</th><th>Market</th><th>Modal</th><th>Date</th><th>Type</th></tr></thead><tbody>
        <?php foreach ($prices as $p): ?>
          <tr><td><?= e($p['crop_name']) ?></td><td><?= e($p['market_name']) ?></td><td>Rs <?= number_format($p['modal_price']) ?></td>
          <td><?= e(date('d M Y', strtotime($p['price_date']))) ?></td>
          <td><?= $p['data_type'] === 'verified' ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning text-dark">Sample</span>' ?></td></tr>
        <?php endforeach; if (!$prices) echo '<tr><td colspan="5" class="text-center text-muted">No prices yet.</td></tr>'; ?>
        </tbody></table></div>
      <a href="market.php" class="btn btn-outline-success mt-3">All market prices</a>
    </div>
    <div class="col-lg-5">
      <h2 class="section-title">Weather Preview</h2>
      <div class="card weather-card p-4 text-center">
      <?php if ($weather): ?>
        <h5><?= e($weather['location']) ?></h5>
        <div class="display-4 fw-bold"><?= e($weather['temperature']) ?>&deg;C</div>
        <p class="mb-1"><?= e($weather['conditions']) ?></p>
        <p class="small mb-2">💧 <?= (int)$weather['humidity'] ?>% &nbsp; 🌧️ <?= e($weather['rainfall']) ?> mm &nbsp; 💨 <?= e($weather['wind_speed']) ?> km/h</p>
        <span class="badge bg-light text-dark"><?= $weather['data_type'] === 'sample' ? 'Sample data' : 'Verified data' ?></span>
      <?php else: ?><p>No weather data.</p><?php endif; ?>
      </div>
      <a href="weather.php" class="btn btn-outline-success mt-3">Live weather</a>
    </div>
  </div>
</section>

<section class="container my-5">
  <h2 class="section-title">Government Schemes</h2>
  <div class="row g-4">
    <?php foreach ($schemes as $s): ?>
    <div class="col-md-4"><div class="card h-100 p-3 hover-lift">
      <h5 class="text-success"><?= e($s['scheme_name']) ?></h5>
      <p class="text-muted"><?= e($s['description']) ?></p>
      <a href="schemes.php#scheme<?= (int)$s['id'] ?>" class="btn btn-success btn-sm mt-auto align-self-start">Learn more</a>
    </div></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container my-5">
  <div class="card contact-strip p-4"><div class="row align-items-center g-3">
    <div class="col-md-8"><h4 class="mb-2">Need help or have a question?</h4>
      <p class="mb-0">📧 <?= e(setting('contact_email')) ?> &nbsp; 📞 <?= e(setting('contact_phone')) ?></p></div>
    <div class="col-md-4 text-md-end"><a href="contact.php" class="btn btn-light">Send Feedback</a></div>
  </div></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
