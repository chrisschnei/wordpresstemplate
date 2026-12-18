<footer class="site-footer">
  <div class="footer-inner">
    <div>
      <strong>Treffpunkt60+-</strong>
      <p><?php esc_html_e( 'Gemeinsam aktiv in Weilstetten und Roßwangen.', 'treffpunkt' ); ?></p>
    </div>
    <?php wp_nav_menu( array(
      'container' => false,
      'theme_location' => 'footer',
      'menu_class' => 'footer-nav',
      'depth' => 1
    ) ); ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>