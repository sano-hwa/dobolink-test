<?php
/**
 * /articles/ の投稿一覧。
 */
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="articles-page">
  <div class="pub__hero reveal">
    <p class="pub__kicker">
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
      記事一覧
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
    </p>
    <p class="pub__en" lang="en">Articles</p>
  </div>
  <?php dobolink_article_loop(); ?>
</main>
<?php
get_footer();
