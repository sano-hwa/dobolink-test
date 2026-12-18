<?php
/**
 * /lab/articles/
 */
get_header();
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'logo'   => 'images/logo_dobokulab_nonsub.svg',
		'alt'    => '教えて！みんなの土木ラボ',
		'href'   => dobolink_page_url( 'lab' ),
		'width'  => 447,
		'height' => 195,
	)
);

$lab_filter_name  = '';
$lab_filter_empty = '記事はまだありません。';
$lab_term         = get_queried_object();
if ( $lab_term instanceof WP_Term && in_array( $lab_term->taxonomy, array( 'lab_category', 'lab_tag' ), true ) ) {
	$lab_filter_name  = $lab_term->name;
	$lab_filter_empty = $lab_term->taxonomy === 'lab_tag' ? 'このタグの記事はまだありません。' : 'このカテゴリーの記事はまだありません。';
}
?>
<main class="lab-articles">
  <div class="lab-articles__hero reveal">
    <?php if ( $lab_filter_name ) : ?>
      <p class="lab-articles__category"><?php echo esc_html( $lab_filter_name ); ?></p>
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
    <p class="archive-empty"><?php echo esc_html( $lab_filter_empty ); ?></p>
  <?php endif; ?>

  <p class="post__more reveal">
    <?php if ( $lab_term instanceof WP_Term && $lab_term->taxonomy === 'lab_tag' ) : ?>
      <a class="btn-pill" href="<?php echo esc_url( dobolink_lab_articles_url() ); ?>">
        最新記事一覧へ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
      </a>
    <?php endif; ?>
    <a class="btn-pill" href="<?php echo esc_url( dobolink_page_url( 'lab' ) ); ?>">
      土木ラボトップに戻る<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
<?php
get_footer();
