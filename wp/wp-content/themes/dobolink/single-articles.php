<?php
/**
 * 土木ラボの記事詳細。/lab/articles/ の記事一覧へ戻る。
 * 見た目は DOBOLINK の記事詳細と同じです。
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

while ( have_posts() ) :
	the_post();
	$topic = dobolink_topic_name();
	if ( $topic === '' || $topic === '記事' ) {
		$topic = '土木ラボ';
	}
	$related = dobolink_related_posts( 'articles' );
	$tags = dobolink_article_tags();
	?>
<main class="post post--lab">
  <div class="post__intro reveal">
    <img class="post__mascot" src="<?php echo esc_url( dobolink_uri( 'images/dobokurin-detail.png' ) ); ?>" alt="" width="620" height="658" />
    <p class="pub__kicker">
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line-blue.svg' ) ); ?>" alt="" width="30" height="1" />
      <?php echo esc_html( $topic ); ?>
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line-blue.svg' ) ); ?>" alt="" width="30" height="1" />
    </p>
    <h1 class="post__title"><?php the_title(); ?></h1>
  </div>

  <p class="post__date reveal">
    <time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?></time>
  </p>
  <?php
  $writer = dobolink_article_writer();
  if ( $writer !== '' ) :
    ?>
    <p class="post__author reveal">執筆者：<?php echo esc_html( $writer ); ?></p>
  <?php endif; ?>
  <?php
  $description = dobolink_article_description();
  if ( $description !== '' ) :
    ?>
    <p class="post__lead reveal"><?php echo wp_kses( nl2br( esc_html( $description ) ), array( 'br' => array() ) ); ?></p>
  <?php endif; ?>

  <?php if ( has_post_thumbnail() ) : ?>
    <figure class="post__figure post__figure--hero reveal">
      <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
    </figure>
  <?php endif; ?>

  <?php if ( trim( get_the_content() ) !== '' ) : ?>
    <div class="post__content">
      <?php the_content(); ?>
    </div>
  <?php endif; ?>

  <?php if ( $tags ) : ?>
    <section class="post-tags reveal">
      <h2 class="post-tags__title">関連タグ</h2>
      <ul class="post-tags__list">
        <?php foreach ( $tags as $tag ) : ?>
          <li><a href="<?php echo esc_url( dobolink_article_tag_url( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <?php if ( $related && $related->have_posts() ) : ?>
    <section class="post-related reveal">
      <h2 class="post-related__title">関連記事を読む</h2>
      <ul class="post-related__list">
        <?php
        while ( $related->have_posts() ) :
          $related->the_post();
          ?>
          <li>
            <a href="<?php the_permalink(); ?>">
              <span><?php the_title(); ?></span>
              <img src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>" alt="" width="30" height="30" />
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
    </section>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <p class="post__more reveal">
    <a class="btn-pill" href="<?php echo esc_url( dobolink_lab_articles_url() ); ?>">
      最新記事一覧へ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
	<?php
endwhile;

get_footer();
