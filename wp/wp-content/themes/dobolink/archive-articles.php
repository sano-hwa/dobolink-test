<?php
/**
 * /dobokulab/articles/
 */
get_header();
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'logo'   => 'images/logo_dobokulab_nonsub.svg',
		'alt'    => '教えて！みんなの土木ラボ',
		'href'   => dobolink_page_url( 'dobokulab' ),
		'width'  => 447,
		'height' => 195,
	)
);

$lab_category_name = '';
$lab_category_slug = get_query_var( 'dobolink_lab_category' );
if ( $lab_category_slug ) {
	$lab_category = get_category_by_slug( $lab_category_slug );
	if ( $lab_category && ! is_wp_error( $lab_category ) ) {
		$lab_category_name = $lab_category->name;
	}
}
?>
<main class="lab-articles">
  <div class="lab-articles__hero reveal">
    <?php if ( $lab_category_name ) : ?>
      <p class="lab-articles__category"><?php echo esc_html( $lab_category_name ); ?></p>
    <?php endif; ?>
    <h1 class="lab-articles__title">記事一覧</h1>
    <img class="lab-articles__mascot" src="<?php echo esc_url( dobolink_uri( 'images/dobokurin-articles.png' ) ); ?>" alt="参考書を読んで学ぶ土木凛" width="740" height="785" />
  </div>
  <?php if ( have_posts() ) : ?>
    <ul class="lab-articles__list">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/card', 'lab' );
      endwhile;
      ?>
    </ul>
    <?php dobolink_pagination(); ?>
  <?php else : ?>
    <p class="archive-empty"><?php echo $lab_category_name ? 'このカテゴリーの記事はまだありません。' : '記事はまだありません。'; ?></p>
  <?php endif; ?>

  <p class="post__more reveal">
    <a class="btn-pill" href="<?php echo esc_url( dobolink_page_url( 'dobokulab' ) ); ?>">
    土木ラボトップに戻る<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
<?php
get_footer();
