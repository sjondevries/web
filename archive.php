<?php
/**
 * archive.php — Category, Tag, Date & Author Archives
 * Nourished Landscapes
 */
get_header();
?>

<main class="site-content--blog" id="main">

  <header style="margin-bottom:clamp(28px,4vw,48px);">
    <?php the_archive_title(
        '<p class="t-eyebrow" style="margin-bottom:0.6rem;">Archive</p><div class="divider"></div><h1 class="t-heading">',
        '</h1>'
    ); ?>
    <?php if ( get_the_archive_description() ) : ?>
      <p class="t-body" style="margin-top:1rem;max-width:640px;">
        <?php echo wp_kses_post( get_the_archive_description() ); ?>
      </p>
    <?php endif; ?>
  </header>

  <?php if ( have_posts() ) : ?>

    <div class="post-grid">
      <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

          <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>" class="post-card__img" aria-hidden="true" tabindex="-1">
              <?php the_post_thumbnail( 'nl-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?>
            </a>
          <?php endif; ?>

          <div class="post-card__body">

            <?php
            $cats = get_the_category();
            if ( $cats ) :
                echo '<p class="post-card__cat">' . esc_html( $cats[0]->name ) . '</p>';
            endif;
            ?>

            <h2 class="post-card__title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>

            <p class="post-card__excerpt"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>

            <p class="post-card__meta">
              <?php echo esc_html( get_the_date() ); ?>
              <?php if ( get_the_author() ) : ?>
                &nbsp;·&nbsp;<?php the_author(); ?>
              <?php endif; ?>
            </p>

          </div>
        </article>

      <?php endwhile; ?>
    </div>

    <div class="nl-pagination">
      <?php
      echo paginate_links( [
          'prev_text' => '&larr; ' . __( 'Older', 'nourished-landscapes' ),
          'next_text' => __( 'Newer', 'nourished-landscapes' ) . ' &rarr;',
          'type'      => 'list',
      ] );
      ?>
    </div>

  <?php else : ?>

    <p class="t-body" style="padding:3rem 0;">
      <?php esc_html_e( 'No posts found in this archive.', 'nourished-landscapes' ); ?>
    </p>

  <?php endif; ?>

</main>

<?php get_footer(); ?>
