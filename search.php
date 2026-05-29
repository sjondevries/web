<?php
/**
 * search.php — Search Results
 * Nourished Landscapes
 */
get_header();
?>

<main class="site-content--blog" id="main">

  <header style="margin-bottom:clamp(28px,4vw,48px);">
    <p class="t-eyebrow"><?php esc_html_e( 'Search Results', 'nourished-landscapes' ); ?></p>
    <div class="divider"></div>
    <h1 class="t-heading">
      <?php printf(
          esc_html__( 'Results for: %s', 'nourished-landscapes' ),
          '<em>' . esc_html( get_search_query() ) . '</em>'
      ); ?>
    </h1>
    <?php if ( have_posts() ) : ?>
      <p class="t-body" style="margin-top:0.8rem;color:var(--text-soft);">
        <?php printf(
            esc_html( _n( '%s result found', '%s results found', $wp_query->found_posts, 'nourished-landscapes' ) ),
            number_format_i18n( $wp_query->found_posts )
        ); ?>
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
      <?php echo paginate_links( [
          'prev_text' => '&larr; ' . __( 'Older', 'nourished-landscapes' ),
          'next_text' => __( 'Newer', 'nourished-landscapes' ) . ' &rarr;',
          'type'      => 'list',
      ] ); ?>
    </div>

  <?php else : ?>

    <div style="padding:3rem 0;max-width:540px;">
      <p class="t-body" style="margin-bottom:1.5rem;">
        <?php esc_html_e( 'Nothing matched your search. Try different keywords.', 'nourished-landscapes' ); ?>
      </p>
      <?php get_search_form(); ?>
    </div>

  <?php endif; ?>

</main>

<?php get_footer(); ?>
