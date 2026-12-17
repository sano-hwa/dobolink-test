<?php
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
    <h1 class="pub__name"><?php echo esc_html( single_tag_title( '', false ) ); ?></h1>
  </div>
  <?php dobolink_article_loop(); ?>
</main>
<?php
get_footer();
