/* Local Farmer Information System - small helper script */
document.addEventListener('DOMContentLoaded', function () {

  // 1) Form validation for every form with class "js-validate" (Bootstrap styles)
  document.querySelectorAll('form.js-validate').forEach(function (form) {
    var pw = form.querySelector('#password'), cpw = form.querySelector('#confirm_password');
    function checkMatch() {
      if (pw && cpw) cpw.setCustomValidity(cpw.value !== pw.value ? 'Passwords do not match' : '');
    }
    if (pw && cpw) { pw.addEventListener('input', checkMatch); cpw.addEventListener('input', checkMatch); }
    form.addEventListener('submit', function (ev) {
      checkMatch();
      if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
      form.classList.add('was-validated');
    });
  });

  // 2) Auto-hide success alerts after 6 seconds
  document.querySelectorAll('.alert-success').forEach(function (a) {
    setTimeout(function () { if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(a).close(); }, 6000);
  });

  // 3) "Back to top" button
  var top = document.createElement('button');
  top.id = 'backTop'; top.className = 'btn btn-success'; top.type = 'button'; top.setAttribute('aria-label', 'Back to top'); top.innerHTML = '&uarr;';
  top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  document.body.appendChild(top);
  window.addEventListener('scroll', function () { top.style.display = window.scrollY > 300 ? 'block' : 'none'; });
});
