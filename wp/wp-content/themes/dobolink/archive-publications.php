<?php
/**
 * /publications/
 */
get_header();
get_template_part( 'template-parts/page-head' );

$paged    = max( 1, (int) get_query_var( 'paged' ) );
$featured = null;
$listed   = dobolink_listed_publication_ids();
if ( $paged === 1 && $listed ) {
	$latest = new WP_Query(
		array(
			'post_type'      => 'publications',
			'posts_per_page' => 1,
			'post__in'       => $listed,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);
	if ( $latest->have_posts() ) {
		$latest->the_post();
		$featured = get_post();
	}
	wp_reset_postdata();
}
?>
<main class="pub">
  <div class="pub__hero reveal">
    <p class="pub__kicker">
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
      書籍情報
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
    </p>
    <p class="pub__en" lang="en">Publications</p>
  </div>

  <?php if ( $featured ) : ?>
    <?php setup_postdata( $featured ); ?>
    <h1 class="pub__title reveal">最新号</h1>
    <article class="pub-feature reveal">
      <?php $featured_url = dobolink_publication_detail_url( $featured ); ?>
      <?php if ( $featured_url ) : ?>
        <a class="pub-feature__cover-link" href="<?php echo esc_url( $featured_url ); ?>" target="_blank" rel="noopener noreferrer">
      <?php endif; ?>
      <?php if ( has_post_thumbnail( $featured ) ) : ?>
        <?php dobolink_the_featured_image( $featured, array( 'class' => 'pub-feature__cover', 'alt' => get_the_title( $featured ) ) ); ?>
      <?php else : ?>
        <img class="pub-feature__cover" src="<?php echo esc_url( dobolink_uri( 'images/publication-cover.jpg' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $featured ) ); ?>" width="1825" height="2560" />
      <?php endif; ?>
      <?php if ( $featured_url ) : ?>
        </a>
      <?php endif; ?>
      <div class="pub-feature__body">
        <h2 class="pub-feature__title"><?php echo esc_html( get_the_title( $featured ) ); ?></h2>
        <div class="pub-feature__detail">
          <div class="pub-feature__box">
            <div class="pub-feature__text"><?php echo apply_filters( 'the_content', $featured->post_content ); ?></div>
          </div>
          <?php if ( $featured_url ) : ?>
            <a class="btn-pill" href="<?php echo esc_url( $featured_url ); ?>" target="_blank" rel="noopener noreferrer">詳しく見る<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
          <?php endif; ?>
        </div>
      </div>
    </article>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <?php if ( have_posts() ) : ?>
    <ul class="pub-list">
      <?php
      while ( have_posts() ) :
        the_post();
        if ( $featured && (int) get_the_ID() === (int) $featured->ID ) {
          continue;
        }
        $excerpt    = get_post_field( 'post_excerpt', get_the_ID() );
        $detail_url = dobolink_publication_detail_url();
        ?>
        <li class="reveal pub-list__item">
          <?php if ( $detail_url ) : ?>
            <a class="pub-card" href="<?php echo esc_url( $detail_url ); ?>" target="_blank" rel="noopener noreferrer">
          <?php else : ?>
            <div class="pub-card">
          <?php endif; ?>
            <?php if ( has_post_thumbnail() ) : ?>
              <?php dobolink_the_featured_image( get_the_ID(), array( 'class' => 'pub-card__cover', 'alt' => get_the_title() ) ); ?>
            <?php else : ?>
              <img class="pub-card__cover" src="<?php echo esc_url( dobolink_uri( 'images/publication-cover.jpg' ) ); ?>" alt="<?php the_title_attribute(); ?>" width="1825" height="2560" />
            <?php endif; ?>
            <div class="pub-card__body">
              <p class="pub-card__name"><?php the_title(); ?></p>
              <?php if ( $excerpt ) : ?>
                <p class="pub-card__meta"><?php echo wp_kses( nl2br( esc_html( $excerpt ) ), array( 'br' => array() ) ); ?></p>
              <?php endif; ?>
            </div>
          <?php if ( $detail_url ) : ?>
            </a>
          <?php else : ?>
            </div>
          <?php endif; ?>
        </li>
      <?php endwhile; ?>
    </ul>
    <?php dobolink_pagination(); ?>
  <?php elseif ( ! $featured ) : ?>
    <p class="archive-empty">書籍はまだありません。</p>
  <?php endif; ?>

  <p class="pub__note reveal">
    オフィス・スペースの書籍の詳しい情報は<br />
    公式ウェブサイトをご確認ください。
  </p>
  <p class="pub__more reveal">
    <a class="btn-pill" href="https://officespace.co.jp/intro/" target="_blank" rel="noopener noreferrer">書籍のご案内<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
  </p>
</main>
<?php
get_footer();
