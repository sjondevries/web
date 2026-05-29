<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============================================================
     SITE NAVIGATION
     ============================================================ -->
<nav class="nav" id="nav" role="navigation" aria-label="<?php esc_attr_e( 'Main navigation', 'nourished-landscapes' ); ?>">

  <!-- Logo -->
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
     class="nav__logo-link"
     aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Home', 'nourished-landscapes' ) ); ?>">
    <?php echo nl_get_logo( 'nav__logo' ); ?>
  </a>

  <!-- Desktop nav links (always rendered — hardcoded fallback in nl_get_nav_links) -->
  <?php echo nl_get_nav_links( 'nav__links' ); ?>

  <!-- Desktop CTA button -->
  <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav__cta">
    <?php esc_html_e( 'Book a Consult', 'nourished-landscapes' ); ?>
  </a>

  <!-- Mobile hamburger -->
  <button class="nav__hamburger"
          id="navToggle"
          aria-label="<?php esc_attr_e( 'Open menu', 'nourished-landscapes' ); ?>"
          aria-expanded="false"
          aria-controls="mobileDrawer">
    <span></span>
    <span></span>
    <span></span>
  </button>

</nav>

<!-- Mobile overlay (click to close) -->
<div class="nav__mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>

<!-- Mobile slide-out drawer -->
<div class="nav__mobile-drawer"
     id="mobileDrawer"
     role="dialog"
     aria-modal="true"
     aria-label="<?php esc_attr_e( 'Mobile navigation', 'nourished-landscapes' ); ?>">

  <button class="nav__mobile-close"
          id="mobileClose"
          aria-label="<?php esc_attr_e( 'Close menu', 'nourished-landscapes' ); ?>">&#215;</button>

  <?php echo nl_get_nav_links( 'nav__mobile-links' ); ?>

  <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav__mobile-cta">
    <?php esc_html_e( 'Book a Consult', 'nourished-landscapes' ); ?>
  </a>

</div>
