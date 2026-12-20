document.documentElement.classList.add('has-js');

document.querySelectorAll('.menu-toggle[aria-controls]').forEach(function (button) {
  var menu = document.getElementById(button.getAttribute('aria-controls'));
  if (!menu) return;

  function setOpen(open) {
    menu.classList.toggle('is-open', open);
    button.setAttribute('aria-expanded', String(open));
  }

  button.addEventListener('click', function () {
    setOpen(button.getAttribute('aria-expanded') !== 'true');
  });

  menu.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      setOpen(false);
      button.focus();
    }
  });

  window.addEventListener('resize', function () {
    if (window.matchMedia('(min-width: 901px)').matches) {
      setOpen(false);
    }
  });
});
