<footer class="site-footer">
  <div class="footer-inner">
    <div>
      <strong>Treffpunkt60+-</strong>
      <p>Gemeinsam aktiv in Weilstetten und Roßwangen.</p>
    </div>
    <?php wp_nav_menu( array(
      'container' => false,
      'menu_class' => 'footer-nav',
      'depth' => 1
    ) ); ?>
  </div>
</footer>
</body>
<?php wp_footer() ?>
<script>
	function showHideMenu() {
		var navbar = document.getElementById('navbar');
		var button = document.querySelector('.menu-toggle');
		var open = navbar.classList.toggle('is-open');
		button.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
</script>
</html>