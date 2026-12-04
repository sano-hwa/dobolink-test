<?php
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="articles-page">
  <div class="pub__hero reveal">
    <p class="pub__en" lang="en">DOBOLINK</p>
  </div>
  <?php dobolink_article_loop(); ?>
</main>
<?php
get_footer();
