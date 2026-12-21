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
  <?php
  $list_categories = dobolink_post_categories();
  if ( $list_categories ) :
    ?>
    <div class="home-cats reveal">
      <p class="home-cats__title">カテゴリー</p>
      <ul class="home-cats__list">
        <?php foreach ( $list_categories as $list_category ) : ?>
          <li>
            <a class="home-cats__link" href="<?php echo esc_url( get_category_link( $list_category ) ); ?>"><?php echo esc_html( $list_category->name ); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</main>
<?php
get_footer();
