<?php
/**
 * 404.php — Not Found Page
 * Nourished Landscapes
 */
get_header(); ?>

<main style="padding-top:110px;min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:110px clamp(20px,4.5vw,72px) var(--section-pad);">
  <div>
    <p class="t-eyebrow" style="color:var(--terracotta);margin-bottom:1rem;">404</p>
    <h1 style="font-family:var(--font-display);font-weight:400;font-size:clamp(2.2rem,5vw,4rem);color:var(--earth);margin-bottom:1.2rem;">
      <?php esc_html_e( 'This page got lost in the food forest', 'nourished-landscapes' ); ?>
    </h1>
    <p style="font-family:var(--font-body);font-size:1.1rem;color:var(--text-mid);max-width:480px;margin:0 auto 2.4rem;line-height:1.78;">
      <?php esc_html_e( "The page you're looking for doesn't exist or has been moved. Let's get you back to the garden.", 'nourished-landscapes' ); ?>
    </p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
      <?php esc_html_e( '← Back to Home', 'nourished-landscapes' ); ?>
    </a>
  </div>
</main>

<?php get_footer(); ?>
