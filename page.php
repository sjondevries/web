<?php
/**
 * page.php — Generic Page Template
 * Nourished Landscapes
 */
get_header();

while ( have_posts() ) : the_post(); ?>

<main style="padding-top:110px;max-width:var(--max-w);margin:0 auto;padding-left:clamp(20px,4.5vw,72px);padding-right:clamp(20px,4.5vw,72px);padding-bottom:var(--section-pad);">

  <article <?php post_class(); ?>>

    <?php if ( has_post_thumbnail() ) : ?>
      <div style="border-radius:6px;overflow:hidden;margin-bottom:3rem;max-height:480px;">
        <?php the_post_thumbnail( 'nl-hero', [ 'style' => 'width:100%;height:100%;object-fit:cover;', 'loading' => 'eager' ] ); ?>
      </div>
    <?php endif; ?>

    <header style="margin-bottom:2rem;padding-bottom:1.6rem;border-bottom:1px solid var(--light-mid);">
      <h1 style="font-family:var(--font-display);font-weight:400;font-size:clamp(2rem,4vw,3.2rem);color:var(--earth);line-height:1.15;">
        <?php the_title(); ?>
      </h1>
    </header>

    <div class="entry-content" style="font-family:var(--font-body);font-size:1.08rem;line-height:1.88;color:var(--text-mid);max-width:740px;">
      <?php the_content(); ?>
    </div>

  </article>

</main>

<?php endwhile; ?>
<?php get_footer(); ?>
