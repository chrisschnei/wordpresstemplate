document.querySelectorAll('.menu-toggle[aria-controls]').forEach(function (button) {
  var menu = document.getElementById(button.getAttribute('aria-controls'));
  if (!menu) return;

  button.addEventListener('click', function () {
    var open = menu.classList.toggle('is-open');
    button.setAttribute('aria-expanded', String(open));
  });
});
document.documentElement.classList.add('has-js');
