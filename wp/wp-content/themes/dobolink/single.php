<?php
/**
 * DOBOLINK の投稿詳細。/articles/ の記事一覧へ戻る。
 */
get_header();
get_template_part( 'template-parts/page-head' );

while ( have_posts() ) :
	the_post();
	$topic = dobolink_topic_name();
	if ( $topic === '' ) {
		$topic = '記事';
	}
	$related = dobolink_related_posts( 'post' );
	$tags = dobolink_article_tags();
	?>
<main class="post">
  <div class="post__intro reveal">
    <p class="pub__kicker">
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
      <?php echo esc_html( $topic ); ?>
      <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
    </p>
    <h1 class="post__title"><?php the_title(); ?></h1>
  </div>

  <p class="post__date reveal">
    <time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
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



  <?php if ( trim( get_the_content() ) !== '' ) : ?>
    <div class="post__content">
      <?php the_content(); ?>
    </div>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/post-issue' ); ?>

  <?php
  $detail_categories = dobolink_post_categories();
  if ( $detail_categories ) :
    ?>
    <section class="post-cats reveal" aria-labelledby="post-cats-title">
      <h2 class="post-tags__title" id="post-cats-title">カテゴリー</h2>
      <ul class="post-tags__list">
        <?php foreach ( $detail_categories as $detail_category ) : ?>
          <li><a href="<?php echo esc_url( get_category_link( $detail_category ) ); ?>"><?php echo esc_html( $detail_category->name ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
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
    <a class="btn-pill" href="<?php echo esc_url( dobolink_articles_url() ); ?>">
      最新記事一覧へ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
	<?php
endwhile;

get_footer();
