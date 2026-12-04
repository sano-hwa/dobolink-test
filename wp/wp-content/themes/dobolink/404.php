<?php
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="articles-page">
  <div class="pub__hero reveal">
    <p class="pub__kicker">
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
      ページが見つかりません
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
    </p>
  </div>
  <p class="archive-empty">お探しのページは移動または削除された可能性があります。</p>
  <p class="post__more">
    <a class="btn-pill" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップへ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
  </p>
</main>
<?php
get_footer();
