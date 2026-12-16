<?php
$pageTitle = 'Weather';
require_once __DIR__ . '/includes/header.php';
$records = rows('SELECT * FROM weather_records ORDER BY record_date DESC, location LIMIT 12');
$places = ['Bengaluru' => [12.97, 77.59], 'Mysuru' => [12.30, 76.64], 'Mandya' => [12.52, 76.90], 'Hassan' => [13.00, 76.10], 'Tumakuru' => [13.34, 77.10],
  'Shivamogga' => [13.93, 75.57], 'Belagavi' => [15.85, 74.50], 'Dharwad' => [15.46, 75.01], 'Kalaburagi' => [17.33, 76.83], 'Raichur' => [16.20, 77.36],
  'Hyderabad' => [17.38, 78.48], 'Chennai' => [13.08, 80.27], 'Pune' => [18.52, 73.86], 'Delhi' => [28.61, 77.21], 'Ludhiana' => [30.90, 75.86]];
?>
<div class="page-head"><div class="container"><h1>⛅ Weather Information</h1><p class="mb-0">Live weather and a 5-day forecast for farming decisions.</p></div></div>
<div class="container my-4">
  <div class="card p-4 mb-4">
    <h4 class="text-success">Live weather <span class="badge bg-success fs-6">Real data</span></h4>
    <p class="small text-muted">Live data comes from the free <a href="https://open-meteo.com/" target="_blank" rel="noopener">Open-Meteo</a> weather API (no key needed, needs internet).
      You can switch to another provider later by editing the script at the bottom of this file.</p>
    <div class="row g-2 mb-3"><div class="col-md-6"><select id="place" class="form-select form-select-lg">
      <?php foreach ($places as $n => $ll): ?><option value="<?= $ll[0] ?>,<?= $ll[1] ?>"><?= e($n) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3 d-grid"><button id="loadWeather" class="btn btn-success btn-lg">Get weather</button></div></div>
    <div id="liveResult"><p class="text-muted mb-0">Choose a place and press "Get weather".</p></div>
  </div>

  <h4 class="text-success">Stored weather records <span class="badge bg-warning text-dark fs-6">Sample data</span></h4>
  <p class="small text-muted">These records are entered by the administrator (the default ones are demonstration data).</p>
  <div class="row g-3">
  <?php foreach ($records as $w): ?>
    <div class="col-md-6 col-lg-4"><div class="card h-100 p-3 hover-lift">
      <div class="d-flex justify-content-between"><h5 class="mb-0"><?= e($w['location']) ?></h5><small class="text-muted"><?= e(date('d M Y', strtotime($w['record_date']))) ?></small></div>
      <div class="display-6 fw-bold text-success"><?= e($w['temperature']) ?>&deg;C</div><div class="mb-2"><?= e($w['conditions']) ?></div>
      <div class="small">💧 Humidity <?= (int)$w['humidity'] ?>% &nbsp; 🌧️ Rain <?= e($w['rainfall']) ?> mm &nbsp; 💨 Wind <?= e($w['wind_speed']) ?> km/h</div>
      <div class="small mt-2"><strong>Forecast:</strong> <?= e($w['forecast']) ?></div>
      <span class="badge <?= $w['data_type'] === 'verified' ? 'bg-success' : 'bg-warning text-dark' ?> align-self-start mt-2"><?= $w['data_type'] === 'verified' ? 'Verified' : 'Sample' ?></span>
    </div></div>
  <?php endforeach; if (!$records) echo '<p class="text-muted">No stored records.</p>'; ?>
  </div>
</div>
<?php ob_start(); ?>
<script>
/* Live weather using Open-Meteo. To use another provider, change the URL and the fields read below. */
const WMO = {0:'Clear sky',1:'Mainly clear',2:'Partly cloudy',3:'Overcast',45:'Fog',48:'Fog',51:'Light drizzle',53:'Drizzle',55:'Heavy drizzle',
  61:'Light rain',63:'Rain',65:'Heavy rain',71:'Light snow',73:'Snow',75:'Heavy snow',80:'Rain showers',81:'Rain showers',82:'Violent showers',95:'Thunderstorm',96:'Thunderstorm with hail',99:'Thunderstorm with hail'};
document.getElementById('loadWeather').addEventListener('click', async () => {
  const out = document.getElementById('liveResult');
  const [lat, lon] = document.getElementById('place').value.split(',');
  out.innerHTML = '<p class="text-muted mb-0">Loading...</p>';
  try {
    const url = 'https://api.open-meteo.com/v1/forecast?latitude=' + lat + '&longitude=' + lon +
      '&current=temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m,weather_code' +
      '&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=auto&forecast_days=5';
    const r = await fetch(url); if (!r.ok) throw new Error('bad response');
    const d = await r.json(), c = d.current;
    let html = '<div class="row g-3 text-center">' +
      '<div class="col-6 col-md-3"><div class="mini">🌡️<div class="fs-3 fw-bold">' + Number(c.temperature_2m) + '&deg;C</div>Temperature</div></div>' +
      '<div class="col-6 col-md-3"><div class="mini">💧<div class="fs-3 fw-bold">' + Number(c.relative_humidity_2m) + '%</div>Humidity</div></div>' +
      '<div class="col-6 col-md-3"><div class="mini">🌧️<div class="fs-3 fw-bold">' + Number(c.precipitation) + ' mm</div>Rainfall</div></div>' +
      '<div class="col-6 col-md-3"><div class="mini">💨<div class="fs-3 fw-bold">' + Number(c.wind_speed_10m) + ' km/h</div>Wind speed</div></div></div>' +
      '<p class="mt-3 mb-2"><strong>Conditions:</strong> ' + (WMO[c.weather_code] || 'Not available') + '</p>' +
      '<h6 class="text-success">5-day forecast</h6><div class="row g-2">';
    d.daily.time.forEach((day, i) => {
      html += '<div class="col"><div class="mini small"><strong>' + new Date(day).toLocaleDateString(undefined, {weekday:'short', day:'numeric', month:'short'}) + '</strong><br>' +
        (WMO[d.daily.weather_code[i]] || '') + '<br>' + Number(d.daily.temperature_2m_min[i]) + ' - ' + Number(d.daily.temperature_2m_max[i]) + '&deg;C<br>🌧️ ' + Number(d.daily.precipitation_sum[i]) + ' mm</div></div>';
    });
    out.innerHTML = html + '</div>';
  } catch (err) {
    out.innerHTML = '<div class="alert alert-danger mb-0">Could not load live weather. Check your internet connection and try again.</div>';
  }
});
</script>
<?php $extraJs = ob_get_clean(); require_once __DIR__ . '/includes/footer.php'; ?>
