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
  <p class="post__more reveal">
    <a class="btn-pill" href="<?php echo esc_url( dobolink_articles_url() ); ?>">
      最新記事一覧へ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
<?php
get_footer();
