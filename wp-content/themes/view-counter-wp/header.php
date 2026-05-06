<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav id="site-nav">
  <div class="container">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
        <svg width="32" height="32" viewBox="0 0 48 48" fill="none"><rect x="2" y="2" width="44" height="44" rx="12" fill="url(#navG)"/><path d="M15 30 L20 22 L25 26 L33 16" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/><circle cx="33" cy="16" r="3" fill="#fff" opacity=".9"/><defs><linearGradient id="navG" x1="0" y1="0" x2="48" y2="48"><stop offset="0%" stop-color="#8b2fc6"/><stop offset="100%" stop-color="#5b21b6"/></linearGradient></defs></svg>
        <div class="nav-logo-text">View<span>Counter</span></div>
      </a>
      <?php if ( have_rows( 'nav_links', 'option' ) ) : ?>
      <ul class="nav-links">
        <?php while ( have_rows( 'nav_links', 'option' ) ) : the_row(); ?>
          <li>
            <a href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>"<?php if ( get_sub_field( 'is_cta' ) ) echo ' class="nav-cta"'; ?>>
              <?php echo esc_html( get_sub_field( 'label' ) ); ?>
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>
