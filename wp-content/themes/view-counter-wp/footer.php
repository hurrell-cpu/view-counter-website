<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo" style="margin-bottom:0">
          <svg width="28" height="28" viewBox="0 0 48 48" fill="none"><rect x="2" y="2" width="44" height="44" rx="12" fill="url(#fG)"/><path d="M15 30 L20 22 L25 26 L33 16" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/><circle cx="33" cy="16" r="3" fill="#fff" opacity=".9"/><defs><linearGradient id="fG" x1="0" y1="0" x2="48" y2="48"><stop offset="0%" stop-color="#8b2fc6"/><stop offset="100%" stop-color="#5b21b6"/></linearGradient></defs></svg>
          <div class="nav-logo-text" style="color:#fff">View<span>Counter</span></div>
        </a>
        <p><?php echo esc_html( vc_opt( 'footer_tagline', 'Privacy-first view tracking for WordPress.' ) ); ?></p>
      </div>
      <?php if ( have_rows( 'footer_columns', 'option' ) ) : ?>
        <?php while ( have_rows( 'footer_columns', 'option' ) ) : the_row(); ?>
          <div class="footer-col">
            <h4><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h4>
            <?php if ( have_rows( 'links' ) ) : ?>
              <ul>
                <?php while ( have_rows( 'links' ) ) : the_row(); ?>
                  <li><a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></a></li>
                <?php endwhile; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?php echo esc_html( date( 'Y' ) . ' ' . vc_opt( 'footer_copyright', 'View Counter. All rights reserved.' ) ); ?></span>
      <?php if ( have_rows( 'footer_legal_links', 'option' ) ) : ?>
        <span>
          <?php $i = 0; while ( have_rows( 'footer_legal_links', 'option' ) ) : the_row(); if ( $i++ > 0 ) echo ' &middot; '; ?>
            <a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></a>
          <?php endwhile; ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
