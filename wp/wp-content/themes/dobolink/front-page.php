<?php
get_header();

$home_articles = new WP_Query(
	dobolink_pinned_list_args(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	)
);
$home_books = new WP_Query(
	array(
		'post_type'      => 'publications',
		'posts_per_page' => 5,
		'no_found_rows'  => true,
	)
);
?>
<header class="hero">
  <div class="hero__brand">
    <p class="tagline reveal">
      <span class="tagline__text">土木を、もっと<span class="tagline__em">おもしろく。</span></span>
      <img class="tagline__line" src="<?php echo esc_url( dobolink_uri( 'images/catch-line.svg' ) ); ?>" alt="" width="308" height="33" />
    </p>
    <img class="brand-logo reveal" src="<?php echo esc_url( dobolink_uri( 'images/logo-dobolink.svg' ) ); ?>" alt="DOBOLINK" width="416" height="67" />
    <p class="brand-lead reveal">技術、現場、歴史。土木の価値を、選び、編み、届けます。</p>
  </div>

  <figure class="hero__visual reveal reveal--scale"></figure>

  <section class="pickup reveal" aria-label="ピックアップ">
    <p class="pickup__label">PICK UP</p>
    <div class="pickup__card">
      <div class="pickup__window">
        <div class="pickup__track"></div>
      </div>
    </div>
    <div class="pickup__nav">
      <div class="pickup__dots" role="tablist" aria-label="ピックアップのスライド"></div>
      <p class="pickup__count" data-pickup-count></p>
    </div>
  </section>
</header>

<main class="top">
  <section class="about" id="about" aria-labelledby="about-title">
    <div class="about__inner">
      <div class="about__label reveal">
        <img class="about__mark" src="<?php echo esc_url( dobolink_uri( 'images/bracket-left.svg' ) ); ?>" alt="" width="13" height="21" />
        <p class="about__label-text">当サイトについて</p>
        <img class="about__mark" src="<?php echo esc_url( dobolink_uri( 'images/bracket-right.svg' ) ); ?>" alt="" width="13" height="21" />
      </div>
      <p class="about__en reveal">About</p>
      <div class="about__layout">
        <div class="about__copy">
          <h2 class="about__title reveal" id="about-title">
            <span class="about__line">土木を、</span><span class="about__line about__line--accent">もっと<ruby>おもしろく<rt>・・・・・</rt></ruby>。</span>
          </h2>
          <div class="about__box reveal">
          <p>
            DOBOLINK（ドボリンク）は、「土木を、もっとおもしろく。」をテーマにしたオウンドメディアです。<br />
            <br />
            技術、現場、歴史。土木の価値を、選び、編み、届けます。<br />
            <br />
            私たちの暮らしを支える土木には、確かな技術と現場の知恵、そして携わる人々の想いがあります。<br />
            DOBOLINKでは、技術や最新の取り組み、現場で働く人々の声、歴史や背景など、多角的な視点から土木の魅力と可能性を掘り下げます。<br />
            専門的な情報だけでは伝わらない土木の面白さや奥深さを、業界の内外を問わず、多くの人に届けていきます。
          </p>
          </div>
          <a class="btn-pill reveal" href="<?php echo esc_url( dobolink_page_url( 'about' ) ); ?>">詳しくみる<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
        </div>
      </div>
    </div>
  </section>

  <section class="articles" id="articles" aria-labelledby="articles-title">
    <div class="articles__layout">
      <div class="articles__intro">
        <div class="articles__heading reveal">
          <p class="eyebrow">今、読んでほしい土木情報</p>
          <h2 class="display" id="articles-title">Articles</h2>
        </div>
        <a class="btn-pill reveal" href="<?php echo esc_url( dobolink_articles_url() ); ?>">詳しくみる<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
      </div>
      <div class="articles__list">
        <?php
        $article_index = 0;
        if ( $home_articles->have_posts() ) :
          while ( $home_articles->have_posts() ) :
            $home_articles->the_post();
            $flip         = $article_index % 2 === 1;
            $photo_reveal = $flip ? 'reveal reveal--left' : 'reveal reveal--right';
            $copy_reveal  = $flip ? 'reveal reveal--right' : 'reveal reveal--left';
            $topic        = dobolink_topic_name();
            $article_text = wp_trim_words( dobolink_article_description(), 40, '…' );
            $image        = dobolink_home_article_image();
            ?>
            <article class="article<?php echo $flip ? ' article--flip' : ''; ?>">
              <a class="article__link" href="<?php the_permalink(); ?>">
                <div class="article__photo <?php echo esc_attr( $photo_reveal ); ?>">
                  <img src="<?php echo esc_url( $image['url'] ); ?>" alt="" width="<?php echo esc_attr( (string) $image['width'] ); ?>" height="<?php echo esc_attr( (string) $image['height'] ); ?>" />
                </div>
                <div class="article__copy <?php echo esc_attr( $copy_reveal ); ?>">
                  <div class="article__meta">
                    <?php if ( $topic !== '' ) : ?>
                      <span class="article__category"><?php echo esc_html( $topic ); ?></span>
                    <?php endif; ?>
                    <time class="article__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
                  </div>
                  <h3 class="article__title"><?php the_title(); ?></h3>
                  <div class="article__foot">
                    <?php if ( $article_text !== '' ) : ?>
                      <p class="article__text"><?php echo esc_html( $article_text ); ?></p>
                    <?php endif; ?>
                    <span class="text-link">詳しくみる<img class="text-link__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>" alt="" width="40" height="40" /></span>
                  </div>
                </div>
              </a>
            </article>
            <?php
            $article_index++;
          endwhile;
          wp_reset_postdata();
        else :
          ?>
          <p class="articles__comingsoon">現在準備中です...</p>
          <?php
        endif;
        ?>
      </div>
    </div>
    <?php
    $home_categories = dobolink_post_categories();
    if ( $home_categories ) :
      ?>
      <div class="home-cats reveal">
        <p class="home-cats__title">カテゴリー</p>
        <ul class="home-cats__list">
          <?php foreach ( $home_categories as $home_category ) : ?>
            <li>
              <a class="home-cats__link" href="<?php echo esc_url( get_category_link( $home_category ) ); ?>"><?php echo esc_html( $home_category->name ); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </section>

  <section class="publications" id="publications" aria-labelledby="publications-title">
    <div class="publications__head reveal">
      <div>
        <p class="eyebrow">土木を知る一冊を、ここから。</p>
        <h2 class="display" id="publications-title">Publications</h2>
      </div>
      <a class="btn-pill btn-pill--light" href="<?php echo esc_url( dobolink_publications_url() ); ?>">書籍情報<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-dark.svg' ) ); ?>" alt="" width="16" height="18" /></a>
    </div>

    <?php if ( $home_books->have_posts() ) : ?>
      <?php
      $home_books->the_post();
      $cover = dobolink_featured_image_url();
      if ( ! $cover ) {
        $cover = dobolink_uri( 'images/publication-cover.jpg' );
      }
      $lead       = get_post_field( 'post_excerpt', get_the_ID() );
      $detail_url = dobolink_publication_detail_url();
      ?>
      <div class="featured reveal">
        <?php if ( $detail_url ) : ?>
          <a class="featured__link" href="<?php echo esc_url( $detail_url ); ?>" target="_blank" rel="noopener noreferrer">
        <?php endif; ?>
          <img class="featured__cover" src="<?php echo esc_url( $cover ); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="1122" />
          <div class="featured__copy">
            <p class="featured__label"><?php echo dobolink_title_pc_breaks( get_the_title() ); ?></p>
            <?php if ( $lead ) : ?>
              <p class="featured__lead"><?php echo wp_kses( nl2br( esc_html( $lead ) ), array( 'br' => array() ) ); ?></p>
            <?php endif; ?>
            <?php if ( $detail_url ) : ?>
              <span class="text-link text-link--light">詳しくみる<img class="text-link__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle-light.svg' ) ); ?>" alt="" width="40" height="40" /></span>
            <?php endif; ?>
          </div>
        <?php if ( $detail_url ) : ?>
          </a>
        <?php endif; ?>
      </div>

      <?php if ( $home_books->have_posts() ) : ?>
        <ul class="book-list">
          <?php
          while ( $home_books->have_posts() ) :
            $home_books->the_post();
            $item_cover = dobolink_featured_image_url();
            if ( ! $item_cover ) {
              $item_cover = dobolink_uri( 'images/publication-cover.jpg' );
            }
            $item_excerpt = get_post_field( 'post_excerpt', get_the_ID() );
            $item_url     = dobolink_publication_detail_url();
            ?>
            <li class="book-list__item reveal">
              <?php if ( $item_url ) : ?>
                <a class="book-list__link" href="<?php echo esc_url( $item_url ); ?>" target="_blank" rel="noopener noreferrer">
              <?php endif; ?>
                <img class="book-list__cover" src="<?php echo esc_url( $item_cover ); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="1122" />
                <p class="book-list__text">
                  <?php echo esc_html( get_the_title() ); ?>
                </p>
              <?php if ( $item_url ) : ?>
                </a>
              <?php endif; ?>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php endif; ?>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>
  </section>
</main>
<a class="hero__banner reveal" href="<?php echo esc_url( dobolink_page_url( 'lab' ) ); ?>">
  <img class="hero__banner-image" src="<?php echo esc_url( dobolink_uri( 'images/banner.png' ) ); ?>" alt="教えて！みんなの土木ラボ　くらしの中で発見する！土木の世界" width="530" height="211" />
</a>
<?php
get_footer();
