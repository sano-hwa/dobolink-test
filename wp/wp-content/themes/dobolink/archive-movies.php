<?php
/**
 * /dobokulab/movies/
 * カードは YouTube のサムネイルを表示し、クリックで YouTube を新しいタブで開く。詳細ページはない。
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
?>
<main class="lab-articles lab-articles--movie">
  <div class="lab-articles__hero reveal">
    <h1 class="lab-articles__title">動画一覧</h1>
    <img class="lab-articles__mascot" src="<?php echo esc_url( dobolink_uri( 'images/dobokurin-movies.png' ) ); ?>" alt="タブレットで学ぶ土木凛" width="836" height="836" />
  </div>

  <?php if ( have_posts() ) : ?>
    <ul class="lab-articles__list">
      <?php
      while ( have_posts() ) :
        the_post();
        $youtube_id = dobolink_youtube_id( get_post_meta( get_the_ID(), 'youtube_url', true ) );
        $watch      = dobolink_youtube_watch_url( $youtube_id );
        $thumb      = dobolink_youtube_thumb_url( $youtube_id );
        $tag        = $watch ? 'a' : 'div';
        ?>
        <li class="reveal">
          <<?php echo $tag; ?>
            class="lab-card"
            <?php if ( $watch ) : ?>
              href="<?php echo esc_url( $watch ); ?>"
              target="_blank"
              rel="noopener noreferrer"
            <?php endif; ?>
          >
            <span class="lab-card__media">
              <?php if ( $thumb ) : ?>
                <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="1280" height="720" onerror="this.onerror=null;this.src=this.src.replace('maxresdefault','hqdefault');" />
              <?php endif; ?>
              <img class="lab-card__play" src="<?php echo esc_url( dobolink_uri( 'images/movie-play.svg' ) ); ?>" alt="" width="81" height="57" />
            </span>
            <span class="lab-card__text"><?php the_title(); ?></span>
          </<?php echo $tag; ?>>
        </li>
      <?php endwhile; ?>
    </ul>
    <?php dobolink_pagination(); ?>
  <?php else : ?>
    <p class="archive-empty">動画はまだありません。</p>
  <?php endif; ?>
  <p class="post__more reveal">
    <a class="btn-pill" href="<?php echo esc_url( dobolink_page_url( 'dobokulab' ) ); ?>">
    土木ラボトップに戻る<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
    </a>
  </p>
</main>
<?php
get_footer();
