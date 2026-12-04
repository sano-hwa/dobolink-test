<?php
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="articles-page">
  <?php
  while ( have_posts() ) :
    the_post();
    ?>
    <div class="pub__hero reveal">
      <h1 class="pub__title"><?php the_title(); ?></h1>
    </div>
    <div class="post__content">
      <?php the_content(); ?>
    </div>
  <?php endwhile; ?>
</main>
<?php
get_footer();
