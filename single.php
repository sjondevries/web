<?php
/**
 * single.php — Single Blog Post
 * Nourished Landscapes
 */
get_header();

while ( have_posts() ) : the_post();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> aria-label="<?php the_title_attribute(); ?>">

  <?php if ( has_post_thumbnail() ) : ?>
    <div class="single-post__hero">
      <?php the_post_thumbnail( 'nl-hero', [ 'loading' => 'eager', 'alt' => '' ] ); ?>
    </div>
  <?php endif; ?>

  <div class="single-post__content">

    <!-- Category -->
    <?php
    $cats = get_the_category();
    if ( $cats ) :
        echo '<p style="font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--terracotta);margin-bottom:0.8rem;">' . esc_html( $cats[0]->name ) . '</p>';
    endif;
    ?>

    <!-- Title -->
    <h1><?php the_title(); ?></h1>

    <!-- Meta -->
    <p class="single-post__meta">
      <?php
      printf(
          esc_html__( 'Published %1$s by %2$s', 'nourished-landscapes' ),
          '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>',
          esc_html( get_the_author() )
      );
      ?>
      <?php
      $tags = get_the_tags();
      if ( $tags ) :
          echo '&nbsp;·&nbsp;';
          echo implode( ', ', array_map( function( $t ) {
              return '<a href="' . esc_url( get_tag_link( $t->term_id ) ) . '" style="color:var(--text-soft);">' . esc_html( $t->name ) . '</a>';
          }, $tags ) );
      endif;
      ?>
    </p>

    <!-- Content -->
    <div class="entry-content">
      <?php the_content(); ?>
    </div>

    <!-- Author bio -->
    <?php if ( get_the_author_meta( 'description' ) ) : ?>
      <div style="margin-top:3rem;padding:2rem;background:var(--light);border-radius:2px;display:flex;gap:1.4rem;align-items:flex-start;">
        <?php echo get_avatar( get_the_author_meta( 'ID' ), 60, '', '', [ 'style' => 'border-radius:50%;flex-shrink:0;' ] ); ?>
        <div>
          <p style="font-family:var(--font-ui);font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-soft);margin-bottom:0.4rem;">
            <?php esc_html_e( 'About the Author', 'nourished-landscapes' ); ?>
          </p>
          <p style="font-family:var(--font-display);font-size:1.2rem;color:var(--earth);margin-bottom:0.6rem;"><?php the_author(); ?></p>
          <p style="font-size:0.9rem;color:var(--text-mid);line-height:1.72;"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
        </div>
      </div>
    <?php endif; ?>

    <!-- Navigation -->
    <nav style="display:flex;justify-content:space-between;gap:1rem;margin-top:3rem;padding-top:2rem;border-top:1px solid var(--light-mid);" aria-label="<?php esc_attr_e( 'Post navigation', 'nourished-landscapes' ); ?>">
      <div>
        <?php if ( $prev = get_previous_post() ) : ?>
          <p style="font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-soft);margin-bottom:0.3rem;"><?php esc_html_e( '← Previous', 'nourished-landscapes' ); ?></p>
          <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" style="font-family:var(--font-display);font-size:1.05rem;color:var(--earth);"><?php echo esc_html( get_the_title( $prev ) ); ?></a>
        <?php endif; ?>
      </div>
      <div style="text-align:right;">
        <?php if ( $next = get_next_post() ) : ?>
          <p style="font-family:var(--font-ui);font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-soft);margin-bottom:0.3rem;"><?php esc_html_e( 'Next →', 'nourished-landscapes' ); ?></p>
          <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" style="font-family:var(--font-display);font-size:1.05rem;color:var(--earth);"><?php echo esc_html( get_the_title( $next ) ); ?></a>
        <?php endif; ?>
      </div>
    </nav>

    <!-- Comments -->
    <?php
    if ( comments_open() || get_comments_number() ) {
        comments_template();
    }
    ?>

  </div><!-- .single-post__content -->

</article>

<?php endwhile; ?>

<?php get_footer(); ?>
