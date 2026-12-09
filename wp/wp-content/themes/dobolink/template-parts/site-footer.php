<section class="promos" aria-label="関連コンテンツ">
  <a class="promo reveal" id="lab" href="<?php echo esc_url( dobolink_page_url( 'dobokulab' ) ); ?>">
    <span class="promo__body">
      <img class="promo__logo" src="<?php echo esc_url( dobolink_uri( 'images/logo_dobokulab.svg' ) ); ?>" alt="教えて！みんなの土木ラボ　くらしの中で発見する！土木の世界" width="447" height="222" />
      <span class="promo__text">小中学生向けに、土木のしくみや仕事を動画で楽しく学べるコンテンツです。</span>
    </span>
    <img class="promo__arrow" src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>" alt="" width="40" height="40" />
  </a>
  <a class="promo promo--ad reveal" href="<?php echo esc_url( dobolink_page_url( 'publish' ) ); ?>">
    <span class="promo__body">
      <span class="promo__title">広告掲載のご案内</span>
      <span class="promo__text">DOBOLINKでは、土木に関心の高い読者に向けて、広告掲載の機会をご提供しています。</span>
    </span>
    <img class="promo__arrow" src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>" alt="" width="40" height="40" />
  </a>
</section>

<footer class="site-footer">
  <div class="site-footer__top">
    <div class="site-footer__brand reveal">
      <p class="tagline tagline--light">
        <span class="tagline__text">土木を、もっとおもしろく。</span>
        <img class="tagline__line" src="<?php echo esc_url( dobolink_uri( 'images/catch-line-white.svg' ) ); ?>" alt="" width="268" height="28" />
      </p>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <img class="brand-logo brand-logo--footer" src="<?php echo esc_url( dobolink_uri( 'images/logo-dobolink-white.svg' ) ); ?>" alt="DOBOLINK" width="263" height="42" />
      </a>
      <p class="brand-lead">技術、現場、歴史。土木の価値を、選び、編み、届けます。</p>
    </div>
    <nav class="site-footer__nav reveal" aria-label="フッター">
      <ul class="site-footer__list">
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_articles_url() ); ?>">記事一覧</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/#articles' ) ); ?>">編集後記一覧</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_publications_url() ); ?>">最新号のお知らせ</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_page_url( 'dobokulab' ) ); ?>">あらためて知ろう！〜土木の世界〜</a></li>
      </ul>
      <ul class="site-footer__list">
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_publications_url() ); ?>">書籍情報</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_page_url( 'publish' ) ); ?>">広告掲載のご案内</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_page_url( 'about' ) ); ?>">DOBOLINKとは</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_page_url( 'terms' ) ); ?>">利用規約</a></li>
        <li><a class="site-footer__link" href="<?php echo esc_url( dobolink_page_url( 'publish' ) . '#contact' ); ?>">お問い合わせ</a></li>
        <li><a class="site-footer__link" href="#company">運営会社</a></li>
      </ul>
    </nav>
  </div>
  <div class="site-footer__bottom reveal">
    <div class="company" id="company">
      <img class="company__logo" src="<?php echo esc_url( dobolink_uri( 'images/logo-office.svg' ) ); ?>" alt="株式会社オフィス・スペース" width="90" height="90" />
      <div>
        <p class="company__name">株式会社オフィス・スペース</p>
        <p class="company__address">〒103-0025　<br />東京都中央区日本橋茅場町2-12-3 寿ビル2F<br />TEL：03-5645-1448</p>
      </div>
    </div>
    <p class="site-footer__copyright">Copyright © Office Space, All right reserved.</p>
  </div>
</footer>
