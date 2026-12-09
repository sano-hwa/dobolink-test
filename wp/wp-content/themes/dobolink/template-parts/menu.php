<button
  class="menu-btn"
  type="button"
  aria-expanded="false"
  aria-controls="global-nav"
  aria-label="メニューを開く"
>
  <span class="menu-btn__line"></span>
  <span class="menu-btn__line"></span>
  <span class="menu-btn__line"></span>
</button>

<div class="nav" id="global-nav" hidden>
  <div class="nav__panel" role="dialog" aria-modal="true" aria-label="メニュー">
    <div class="nav__inner">
      <nav class="nav__menu" aria-label="メインメニュー">
        <a class="nav__link" href="<?php echo esc_url( dobolink_page_url( 'about' ) ); ?>">DOBOLINKとは？</a>
        <a class="nav__link" href="<?php echo esc_url( dobolink_articles_url() ); ?>">記事一覧</a>
        <a class="nav__link" href="<?php echo esc_url( home_url( '/#articles' ) ); ?>">編集後記一覧</a>
        <a class="nav__link" href="<?php echo esc_url( dobolink_publications_url() ); ?>">最新号のお知らせ</a>
        <a class="nav__link" href="<?php echo esc_url( dobolink_publications_url() ); ?>">書籍情報</a>
        <a class="nav__link" href="<?php echo esc_url( dobolink_page_url( 'dobokulab' ) ); ?>">教えて！みんなの土木ラボ</a>
        <a class="nav__link" href="<?php echo esc_url( dobolink_page_url( 'publish' ) ); ?>">メディア掲載について</a>
      </nav>
      <div class="nav__aside">
        <div class="nav__brand">
          <p class="tagline">
            <span class="tagline__text">土木を、もっと<span class="tagline__em">おもしろく。</span></span>
            <img class="tagline__line" src="<?php echo esc_url( dobolink_uri( 'images/catch-line.svg' ) ); ?>" alt="" width="308" height="33" />
          </p>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img class="brand-logo" src="<?php echo esc_url( dobolink_uri( 'images/logo-dobolink.svg' ) ); ?>" alt="DOBOLINK" width="416" height="67" />
          </a>
          <p class="brand-lead">技術、現場、歴史。土木の価値を、選び、編み、届けます。</p>
        </div>
        <div class="company">
          <img class="company__logo" src="<?php echo esc_url( dobolink_uri( 'images/logo-office.svg' ) ); ?>" alt="" width="90" height="90" />
          <div>
            <p class="company__name">株式会社オフィス・スペース</p>
            <p class="company__address">〒103-0025　<br />東京都中央区日本橋茅場町2-12-3 寿ビル2F<br />TEL：03-5645-1448</p>
          </div>
        </div>
      </div>
      <ul class="nav__sub">
        <li>
          <a class="nav__sub-link" href="<?php echo esc_url( dobolink_page_url( 'terms' ) ); ?>"><img class="nav__icon" src="<?php echo esc_url( dobolink_uri( 'images/dot-green.svg' ) ); ?>" alt="" width="10" height="10" />利用規約</a>
        </li>
        <li>
          <a class="nav__sub-link" href="#company"><img class="nav__icon" src="<?php echo esc_url( dobolink_uri( 'images/dot-green.svg' ) ); ?>" alt="" width="10" height="10" />運営会社</a>
        </li>
        <li>
          <a class="nav__sub-link" href="<?php echo esc_url( dobolink_page_url( 'publish' ) . '#contact' ); ?>"><img class="nav__icon" src="<?php echo esc_url( dobolink_uri( 'images/dot-green.svg' ) ); ?>" alt="" width="10" height="10" />お問い合わせ</a>
        </li>
      </ul>
    </div>
  </div>
</div>
