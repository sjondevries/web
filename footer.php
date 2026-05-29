<?php
/**
 * footer.php — Nourished Landscapes
 */
?>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="footer" role="contentinfo">
  <div class="container">

    <div class="footer__top">

      <!-- Brand column -->
      <div>
        <?php if ( has_custom_logo() ) :
            $logo_id  = get_theme_mod( 'custom_logo' );
            $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
        ?>
          <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="footer__brand-logo" loading="lazy">
        <?php endif; ?>
        <p class="footer__brand-text">
          <?php esc_html_e( 'Permaculture design, education &amp; installation helping people across South-East Queensland grow beautiful, productive landscapes.', 'nourished-landscapes' ); ?>
        </p>
        <p class="footer__brand-text" style="margin-top:0.65rem;">
          <?php esc_html_e( 'Jimboomba, QLD Australia', 'nourished-landscapes' ); ?>
        </p>
      </div>

      <!-- Services column -->
      <div>
        <p class="footer__col-title"><?php esc_html_e( 'Services', 'nourished-landscapes' ); ?></p>
        <?php wp_nav_menu( [
            'theme_location' => 'footer-1',
            'container'      => false,
            'menu_class'     => 'footer__links',
            'depth'          => 1,
            'fallback_cb'    => function() {
                echo '<ul class="footer__links">';
                echo '<li><a href="' . esc_url( home_url( '/#consult' ) ) . '">' . esc_html__( 'Consultation', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/#services' ) ) . '">' . esc_html__( 'Installation', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/#workshops' ) ) . '">' . esc_html__( 'Workshops', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/#plants' ) ) . '">' . esc_html__( 'Plant Nursery', 'nourished-landscapes' ) . '</a></li>';
                echo '</ul>';
            },
        ] ); ?>
      </div>

      <!-- Learn column -->
      <div>
        <p class="footer__col-title"><?php esc_html_e( 'Learn', 'nourished-landscapes' ); ?></p>
        <?php wp_nav_menu( [
            'theme_location' => 'footer-2',
            'container'      => false,
            'menu_class'     => 'footer__links',
            'depth'          => 1,
            'fallback_cb'    => function() {
                echo '<ul class="footer__links">';
                echo '<li><a href="' . esc_url( home_url( '/#workshops' ) ) . '">' . esc_html__( 'Upcoming Workshops', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/blog' ) ) . '">' . esc_html__( 'Blog', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Free Pruning Guide', 'nourished-landscapes' ) . '</a></li>';
                echo '</ul>';
            },
        ] ); ?>
      </div>

      <!-- Contact column -->
      <div>
        <p class="footer__col-title"><?php esc_html_e( 'Contact', 'nourished-landscapes' ); ?></p>
        <?php wp_nav_menu( [
            'theme_location' => 'footer-3',
            'container'      => false,
            'menu_class'     => 'footer__links',
            'depth'          => 1,
            'fallback_cb'    => function() {
                echo '<ul class="footer__links">';
                echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Get In Touch', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Book a Consult', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="https://www.facebook.com/nourishedlandscapes" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Facebook', 'nourished-landscapes' ) . '</a></li>';
                echo '<li><a href="https://www.instagram.com/nourishedlandscapes" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Instagram', 'nourished-landscapes' ) . '</a></li>';
                echo '</ul>';
            },
        ] ); ?>
      </div>

    </div><!-- .footer__top -->

    <div class="footer__bottom">
      <p class="footer__copy">
        <?php
        printf(
            esc_html__( '© %1$s %2$s · Doreen Jachmann · Jimboomba, QLD Australia', 'nourished-landscapes' ),
            date( 'Y' ),
            esc_html( get_bloginfo( 'name' ) )
        );
        ?>
        <?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
          &nbsp;·&nbsp;
          <?php wp_nav_menu( [ 'theme_location' => 'footer-legal', 'container' => false, 'depth' => 1 ] ); ?>
        <?php endif; ?>
      </p>
      <div class="footer__social">
        <a href="https://www.facebook.com/nourishedlandscapes" target="_blank" rel="noopener noreferrer">Facebook</a>
        <a href="https://www.instagram.com/nourishedlandscapes" target="_blank" rel="noopener noreferrer">Instagram</a>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
      </div>
    </div>

  </div>
</footer>

<!-- Floating CTA -->
<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="floating-cta" id="floatingCta" aria-label="<?php esc_attr_e( 'Book a consultation', 'nourished-landscapes' ); ?>">
  <?php esc_html_e( 'Book a Consult', 'nourished-landscapes' ); ?>
</a>

<?php wp_footer(); ?>
</body>
</html>
