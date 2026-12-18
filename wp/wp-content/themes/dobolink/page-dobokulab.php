<?php
/**
 * Template Name: 教えて！みんなの土木ラボ
 */
get_header();

$lab_movies = new WP_Query(
	array(
		'post_type'      => 'movies',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	)
);
$lab_posts = new WP_Query(
	dobolink_pinned_list_args(
		array(
			'post_type'           => 'articles',
			'posts_per_page'      => 3,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	)
);
$img = static function ( $file ) {
	return esc_url( dobolink_uri( 'images/' . $file ) );
};
?>
<section class="dobokulab-main">
  <div class="dobokulab-main__visual reveal">
    <img src="<?php echo $img( 'dobokurin_main.png' ); ?>" alt="" width="530" height="783" class="dobokulab-main__image" />
    <button type="button" class="dobokulab-intro" data-intro-open aria-haspopup="dialog" aria-controls="lab-intro" aria-expanded="false">自己紹介はこちら</button>
  </div>
  <h1 class="dobokulab-main__title reveal">
    <img src="<?php echo $img( 'logo_dobokulab.svg' ); ?>" alt="教えて！みんなの土木ラボ～くらしの中で発見する！土木の世界～" width="785" height="auto" class="dobokulab-main__title-image" />
  </h1>
  <ul class="dobokulab-main__list">
    <li class="dobokulab-main__list-item reveal">
      <a href="#movie" class="dobokulab-main__list-link">動画で学ぼう</a>
    </li>
    <li class="dobokulab-main__list-item reveal">
      <a href="#article" class="dobokulab-main__list-link">読んで学ぼう</a>
    </li>
  </ul>
</section>

<section class="dobokulab-top-about">
  <div class="dobokulab-top-about__sky" aria-hidden="true">
    <div class="dobokulab-top-about__cloud dobokulab-top-about__cloud--1"><img src="<?php echo $img( 'cloud_01.svg' ); ?>" alt="" width="209" height="107" /></div>
    <div class="dobokulab-top-about__cloud dobokulab-top-about__cloud--2"><img src="<?php echo $img( 'cloud_02.svg' ); ?>" alt="" width="194" height="151" /></div>
    <div class="dobokulab-top-about__cloud dobokulab-top-about__cloud--3"><img src="<?php echo $img( 'cloud_03.svg' ); ?>" alt="" width="179" height="109" /></div>
    <div class="dobokulab-top-about__cloud dobokulab-top-about__cloud--4"><img src="<?php echo $img( 'cloud_04.svg' ); ?>" alt="" width="187" height="91" /></div>
    <div class="dobokulab-top-about__cloud dobokulab-top-about__cloud--5"><img src="<?php echo $img( 'cloud_05.svg' ); ?>" alt="" width="187" height="91" /></div>
  </div>
  <h2 class="dobokulab-top-about__title reveal">
    <img src="<?php echo $img( 'about_dobokulab.svg' ); ?>" alt="みんなの土木ラボとは？" width="745" height="auto" />
  </h2>
  <p class="dobokulab-top-about__disc reveal">土木をもっと<br />身近に感じよう</p>
  <div class="dobokulab-top-about__content">
    <p class="dobokulab-top-about__txt reveal reveal--left">
      「みんなの土木ラボ」は、道路や橋、トンネル、ダム、水道など、私たちの暮らしを支える「土木」について、動画や記事で楽しく学べる情報サイトです。<br />
      <br />
      身近なまちのなかにある土木のはたらきを知り、社会を支える技術の大切さや、未来のまちづくりのヒントを見つけましょう。
    </p>
    <img src="<?php echo $img( 'dobokurin_topabout.png' ); ?>" alt="" width="400" height="auto" class="dobokulab-top-about__img reveal reveal--right" />
  </div>
</section>

<section class="dobokulab-top-movie" id="movie">
  <div class="dobokulab-top-movie__header">
    <h2 class="dobokulab-top-movie__title reveal reveal--left">
      <picture class="dobokulab-top-movie__picture">
        <source srcset="<?php echo $img( 'dobokulab_top_movie_title_sp.svg' ); ?>" media="(max-width: 767px)" />
        <img src="<?php echo $img( 'dobokulab_top_movie_title_pc.svg' ); ?>" alt="動画で学ぼう" width="745" height="auto" />
      </picture>
    </h2>
    <a href="<?php echo esc_url( dobolink_movies_url() ); ?>" class="dobokulab-btn reveal">
      <span class="dobokulab-btn__label">すべて見る</span>
      <span class="dobokulab-btn__label dobokulab-btn__label--sp">もっと見る</span>
    </a>
  </div>
  <?php if ( $lab_movies->have_posts() ) : ?>
    <ul class="dobokulab-top-movie__list">
      <?php
      while ( $lab_movies->have_posts() ) :
        $lab_movies->the_post();
        $youtube_id = dobolink_youtube_id( get_post_meta( get_the_ID(), 'youtube_url', true ) );
        $watch      = dobolink_youtube_watch_url( $youtube_id );
        $thumb      = dobolink_youtube_thumb_url( $youtube_id );
        ?>
        <li class="dobokulab-top-movie__list-item reveal">
          <p class="dobokulab-top-movie__list-text"><?php the_title(); ?></p>
          <?php if ( $watch ) : ?>
            <a class="dobokulab-top-movie__list-youtube" href="<?php echo esc_url( $watch ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . 'をYouTubeで見る' ); ?>">
              <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="1280" height="720" onerror="this.onerror=null;this.src=this.src.replace('maxresdefault','hqdefault');" />
              <img class="dobokulab-top-movie__play" src="<?php echo $img( 'movie-play.svg' ); ?>" alt="" width="81" height="57" />
            </a>
          <?php endif; ?>
        </li>
      <?php endwhile; ?>
    </ul>
    <?php wp_reset_postdata(); ?>
    <?php else: ?>
      <p class="dobokulab-top__comingsoon">現在準備中です...</p>
  <?php endif; ?>
</section>

<section class="dobokulab-top-article" id="article">
  <div class="dobokulab-top-article__container">
    <div class="dobokulab-top-article__header">
      <h2 class="dobokulab-top-article__title reveal reveal--right">
        <picture class="dobokulab-top-article__picture">
          <source srcset="<?php echo $img( 'dobokulab_top_article_title_sp.svg' ); ?>" media="(max-width: 767px)" />
          <img src="<?php echo $img( 'dobokulab_top_article_title_pc.svg' ); ?>" alt="読んで学ぼう" width="745" height="auto" />
        </picture>
      </h2>
      <a href="<?php echo esc_url( dobolink_lab_articles_url() ); ?>" class="dobokulab-btn reveal">
        <span class="dobokulab-btn__label">すべて見る</span>
        <span class="dobokulab-btn__label dobokulab-btn__label--sp">もっと見る</span>
      </a>
    </div>
    <?php if ( $lab_posts->have_posts() ) : ?>
      <ul class="dobokulab-top-article__list">
        <?php
        while ( $lab_posts->have_posts() ) :
          $lab_posts->the_post();
          $thumb = dobolink_featured_image_url();
          if ( ! $thumb ) {
            $thumb = dobolink_uri( 'images/article-hero.jpg' );
          }
          ?>
          <li class="dobokulab-top-article__list-item reveal">
            <a href="<?php the_permalink(); ?>" class="dobokulab-top-article__list-link">
              <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="45%" height="auto" class="dobokulab-top-article__list-img" />
              <dl class="dobokulab-top-article__list-content">
                <dt class="dobokulab-top-article__list-title"><?php the_title(); ?></dt>
                <dd class="dobokulab-top-article__list-dd">
                  <p class="dobokulab-top-article__list-text"><?php echo esc_html( dobolink_summary( 40 ) ); ?></p>
                  <span class="dobokulab-top-article__list-morebtn">もっと見る</span>
                </dd>
              </dl>
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
      <?php wp_reset_postdata(); ?>
      <?php else: ?>
        <p class="dobokulab-top__comingsoon">現在準備中です...</p>
    <?php endif; ?>
  </div>
  <?php
  $lab_categories = dobolink_lab_categories();
  if ( $lab_categories ) :
    ?>
    <div class="dobokulab-top-article__search reveal">
      <p class="dobokulab-top-article__search-title">知りたいテーマからさがそう</p>
      <ul class="dobokulab-top-article__search-list">
        <?php foreach ( $lab_categories as $lab_category ) : ?>
          <li class="dobokulab-top-article__search-item">
            <a href="<?php echo esc_url( dobolink_lab_category_url( $lab_category ) ); ?>" class="dobokulab-top-article__search-link"><?php echo esc_html( $lab_category->name ); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</section>

<div class="lab-modal" id="lab-intro" data-intro-modal hidden>
  <div class="lab-modal__backdrop" data-intro-close></div>
  <div class="lab-modal__panel">
    <button type="button" class="lab-modal__close" data-intro-close aria-label="閉じる">
      <img src="<?php echo $img( 'dobokulab_modal_close_x.svg' ); ?>" alt="" width="22" height="22" />
    </button>
    <div class="lab-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="lab-intro-title">
      <div class="lab-modal__copy">
        <p class="lab-modal__kana">どぼく　りん</p>
        <h2 class="lab-modal__name" id="lab-intro-title">土木 凛</h2>
        <div class="lab-modal__text">
          <dl class="lab-modal__text-list">
            <dt class="lab-modal__text-list-title">性格</dt>
            <dd class="lab-modal__text-list-txt">好奇心旺盛で明るく元気。気になったことは、とことん調べたくなるタイプ。</dd>
            <dt class="lab-modal__text-list-title">好きなこと</dt>
            <dd class="lab-modal__text-list-txt">橋やトンネル、ダムなど、土木に関することを調べたり、街の中で土木の面白さを発見したりすること。</dd>
            <dt class="lab-modal__text-list-title">将来の夢</dt>
            <dd class="lab-modal__text-list-txt">みんなの暮らしを支え、社会を守る土木技術者になること。</dd>
          </dl>
          <h3 class="lab-modal__text-title">自己紹介</h3>
          <p class="lab-modal__text-txt">
            はじめまして！土木凛（どぼく りん）です！<br />
            <br />
            わたしは土木が大好きな16歳。<br />
            橋やトンネル、ダムなど、街やみんなの暮らしを支える土木のことに興味津々！<br />
            <br />
            「これってどうやって作るんだろう？」「どうしてこんな形をしているの？」そんな疑問を見つけると、調べずにはいられません！<br />
            <br />
            将来の夢は、みんなの暮らしを支える土木技術者になること。<br />
            この「土木ラボ」で、土木の面白さやヒミツをみんなと一緒に探していきたいな！<br />
            <br />
            よろしくね！
          </p>
        </div>
      </div>
      <img class="lab-modal__character" src="<?php echo $img( 'dobokurin.png' ); ?>" alt="" width="386" height="555" />
    </div>
  </div>
</div>
<?php
get_footer();
