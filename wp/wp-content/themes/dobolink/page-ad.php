<?php
/**
 * Template Name: メディア掲載について
 */
get_header();
get_template_part( 'template-parts/page-head', null, array( 'width' => 300, 'height' => 48 ) );
?>
<section class="ad-hero" aria-labelledby="ad-hero-title">
      <h1 class="ad-hero__title" id="ad-hero-title">メディア掲載について</h1>
      <div class="ad-hero__visual">
        <div class="ad-hero__panel" aria-hidden="true"></div>
        <div class="ad-hero__quote">
          <img
            class="ad-hero__corner ad-hero__corner--a"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-corner-a.svg' ) ); ?>"
            alt=""
            width="536"
            height="310"
          />
          <img
            class="ad-hero__corner ad-hero__corner--b"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-corner-b.svg' ) ); ?>"
            alt=""
            width="525"
            height="311"
          />
          <img
            class="ad-hero__mark ad-hero__mark--close"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-quote-close.svg' ) ); ?>"
            alt=""
            width="69"
            height="55"
          />
          <p>技術発信・掲載、<br />広告に関するご相談</p>
          <img
            class="ad-hero__mark ad-hero__mark--open"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-quote-open.svg' ) ); ?>"
            alt=""
            width="70"
            height="55"
          />
        </div>
        <img
          class="ad-hero__book"
          src="<?php echo esc_url( dobolink_uri( 'images/publish-book.svg' ) ); ?>"
          alt=""
          width="295"
          height="280"
        />
        <a class="ad-bubble" href="https://officespace.co.jp/contact/" target="_blank" rel="noopener noreferrer">
          <img
            class="ad-bubble__shape"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-bubble.svg' ) ); ?>"
            alt=""
            width="264"
            height="122"
          />
          <span class="ad-bubble__text">お問い合わせは<br />こちらから</span>
          <img
            class="ad-bubble__book"
            src="<?php echo esc_url( dobolink_uri( 'images/publish-book-small.svg' ) ); ?>"
            alt=""
            width="68"
            height="65"
          />
        </a>
      </div>
      <div class="ad-hero__lead">
        <p>総合土木技術誌『土木施工』をはじめとした</p>
        <p>当社発行の雑誌に広告・技術記事を掲載しませんか？</p>
        <p>土木・インフラ業界の関係者に、</p>
        <p>ダイレクトに情報を届けられます。</p>
      </div>
    </section>

    <div class="ad-layout">
      <nav class="ad-nav" aria-label="ページ内ナビゲーション">
        <a class="ad-nav__link is-current" href="#can">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          当社メディアでできること
        </a>
        <a class="ad-nav__link" href="#media">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          主なメディア・媒体
        </a>
        <a class="ad-nav__link" href="#strength">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          当社メディアの強み
        </a>
        <a class="ad-nav__link" href="#numbers">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          数字で見る『土木施工』
        </a>
        <a class="ad-nav__link" href="#guide">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          広告掲載をご検討の方
        </a>
        <a class="ad-nav__link" href="#contribute">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          技術寄稿・記事広告のご案内
        </a>
        <a class="ad-nav__link" href="#faq">
          <span class="ad-nav__arrow" aria-hidden="true">
            <img
              class="is-dark"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
            <img
              class="is-light"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-nav-arrow-light.svg' ) ); ?>"
              alt=""
              width="13"
              height="6"
            />
          </span>
          よくあるご質問
        </a>
      </nav>

      <div class="ad-main">
        <section class="ad-section" id="can" aria-labelledby="can-title">
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="can-title">
              当社メディアでできること
            </h2>
          </div>
          <div class="can-list">
            <article class="can-card">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-photo-work.jpg' ) ); ?>"
                alt="ヘルメットを着け、現場で図面を確認する技術者"
                width="1200"
                height="800"
              />
              <h3>土木・建設業界の多様な仕事・働き方・やりがいの発信</h3>
              <p>
                「土木のやりがい」特集などを通じて、技術者の仕事や多様なライフスタイル、現場での経験を紹介。業界の魅力や新たな価値観を伝え、若年層を含む幅広い読者の興味・関心を育む。
              </p>
            </article>
            <article class="can-card">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-photo-connect.jpg' ) ); ?>"
                alt="テーブルを囲んで話し合うオフィスのメンバー"
                width="1200"
                height="800"
              />
              <h3>企業・教育機関・次世代をつなぐ情報発信の場づくり</h3>
              <p>
                建設会社や専門工事会社、メーカー、高専等による寄稿・情報発信に加え、求人情報や技術紹介など、多様な主体が参加できる媒体を展開。業界内外の交流と新たな接点を生み出す。
              </p>
            </article>
          </div>
        </section>

        <section class="ad-section" id="media" aria-labelledby="media-title">
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="media-title">
              主なメディア・媒体
            </h2>
          </div>
          <article class="media-card">
            <img
              class="media-card__cover"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-cover-seko.jpg' ) ); ?>"
              alt="総合土木技術誌 土木施工の表紙"
              width="900"
              height="1262"
            />
            <div class="media-card__body">
              <h3 class="bracket">総合土木技術誌<br />土木施工</h3>
              <div class="media-card__box">
                <p>
                  総合土木技術誌「土木施工」は1960年12月に創刊（毎月22日発売）。国内で最初に発刊した歴史と実績のある土木技術誌です。
                </p>
                <p>
                  施工だけではなく構想・計画調査・設計・メンテナンス技術までを網羅し、道路や鉄道、港湾、河川など土木関係者や土木技術者に具体的で意義のある情報を今後も発信し続けていきます。
                </p>
              </div>
              <a class="ad-more" href="<?php echo esc_url( home_url( '/publications/' ) ); ?>">
                詳しくみる
                <img
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
                />
              </a>
            </div>
          </article>
          <article class="media-card">
            <img
              class="media-card__cover"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-cover-bridge.jpg' ) ); ?>"
              alt="土木学会編集 橋梁年報 橋 BRIDGES IN JAPAN の表紙"
              width="900"
              height="1250"
            />
            <div class="media-card__body">
              <h3 class="bracket">
                土木学会編集 橋梁年報<br />橋 BRIDGES IN JAPAN
              </h3>
              <div class="media-card__box">
                <p>
                  わが国橋梁界のすう勢を後世に長く残すため、代表的な橋梁である「土木学会
                  田中賞
                  作品賞」受賞および候補橋梁とこれに準じる一般橋梁を紹介するために発刊されている年鑑です。
                </p>
              </div>
              <a class="ad-more" href="<?php echo esc_url( home_url( '/publications/' ) ); ?>">
                詳しくみる
                <img
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
                />
              </a>
            </div>
          </article>
        </section>

        <section
          class="ad-section"
          id="strength"
          aria-labelledby="strength-title"
        >
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="strength-title">
              当社メディアの強み
            </h2>
          </div>
          <div class="strengths">
            <article class="strengths__item">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-strength-history.jpg' ) ); ?>"
                alt="1960年創刊から積み重ねた歴史と実績、専門誌としての信頼性を表す図"
                width="1400"
                height="998"
              />
              <h3>1960年創刊の歴史と専門誌としての信頼性</h3>
              <p>
                長年にわたり土木技術、施工事例、政策動向等を発信。専門誌として蓄積してきた編集実績と技術情報を有する。
              </p>
            </article>
            <article class="strengths__item">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-strength-readers.jpg' ) ); ?>"
                alt="学術、産業、官公庁へ情報が循環する読者層の図"
                width="1400"
                height="729"
              />
              <h3>産官学に広がる専門読者層</h3>
              <p>
                国土交通省等の行政機関、建設会社、建設コンサルタント、専門工事会社、メーカーに加え、高専・大学の学生、教員、研究者など、産官学の幅広い読者に情報を届ける。
              </p>
            </article>
            <article class="strengths__item">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-strength-network.jpg' ) ); ?>"
                alt="行政機関、企業・技術者、教育・研究機関、学生の活動をつなぐ編集・寄稿ネットワークの図"
                width="1400"
                height="781"
              />
              <h3>産官学をつなぐ幅広い編集・寄稿ネットワーク</h3>
              <p>
                行政機関、企業、技術者、教育・研究機関等との継続的な関係を生かし、政策・研究・施工現場から学生の活動まで、多様な視点による情報を発信。
              </p>
            </article>
            <article class="strengths__item">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-strength-education.jpg' ) ); ?>"
                alt="現場と人材、教育をつなぐ情報発信を表す図"
                width="1400"
                height="1091"
              />
              <h3>土木の仕事・やりがいを伝える人材・教育分野の情報発信</h3>
              <p>
              『土木施工』やWebメディアを通じて、土木が社会に果たす役割、技術者の仕事の魅力・やりがいを発信。<br>
              現役層から将来を担う小中高生まで理解を深める機会を提供し、企業・教育機関・業界をつなぐ新たな価値を創出。
              </p>
            </article>
          </div>
        </section>

        <section
          class="ad-section"
          id="numbers"
          aria-labelledby="numbers-title"
        >
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="numbers-title">
              数字で見る『土木施工』
            </h2>
          </div>
          <div class="stat-pair">
            <article class="stat-pair__item">
              <p class="stat__label">創刊</p>
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-stat-founding.jpg' ) ); ?>"
                alt="1960年12月の創刊から現在まで、65年以上読み継がれてきた歴史の図"
                width="1400"
                height="752"
              />
              <p class="stat__value"><span>1960</span>年</p>
              <p class="stat__text">
              『土木施工』は1960年12月創刊。65年以上にわたり、国内外の土木技術や施工事例、技術者の知見を記録し、発信してきた総合土木技術誌です。<br>
              時代とともに進化する土木技術を伝え、技術の発展と継承を支える専門メディアとして、その役割を担い続けています。
              </p>
            </article>
            <article class="stat-pair__item">
              <p class="stat__label">発行部数</p>
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-stat-circulation.jpg' ) ); ?>"
                alt="積み重なった雑誌の図"
                width="1400"
                height="753"
              />
              <p class="stat__value"><span>10,000</span>部/月</p>
              <p class="stat__text">
              施工技術や最新の工法、現場における実践事例を紹介する月刊の総合土木技術誌として、建設会社、建設コンサルタント、官公庁、研究・教育機関など、土木に携わる幅広い層に向けて情報を発信しています。<br>
専門性の高い情報を通じて、企業の技術や製品、取り組みを土木業界に届ける広告媒体としてもご活用いただけます。
              </p>
            </article>
          </div>
          <article class="stat-block">
            <div class="stat__split">
              <figure>
                <p class="stat__label">読者区分</p>
                <img
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-stat-readers.jpg' ) ); ?>"
                  alt="読者区分の円グラフ。建設関係37%、国土交通省等・公的機関35%、建設コンサルタント関係23%、教育機関5%"
                  width="1400"
                  height="871"
                />
                <figcaption class="stat__note stat__note--desk">
                  （2026年現在）
                </figcaption>
              </figure>
              <div>
                <p class="stat__text">
                  『土木施工』は読者の95%が土木・社会インフラの最前線を支える当事者。行政機関および建設・コンサルタントセクターの専門家が、日常的に目にする媒体として、決裁権を持つ層へのダイレクトな訴求が可能です。
                </p>
                <ul class="stat__box">
                  <li>国土交通省等公的機関 35％</li>
                  <li>建設関係 37％</li>
                  <li>建設コンサルタント関係 23％</li>
                  <li>教育機関 5％</li>
                </ul>
              </div>
            </div>
          </article>
          <article class="stat-block">
            <div class="stat__split">
              <figure>
                <p class="stat__label">技術記事・寄稿数</p>
                <img
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-stat-articles.jpg' ) ); ?>"
                  alt="国土交通省、大学、建設会社、建設コンサルタント、メーカーからの寄稿が年間100件以上であることを表す図"
                  width="1400"
                  height="925"
                />
                <figcaption class="stat__note">（2026年現在）</figcaption>
              </figure>
              <p class="stat__text">
                政策・計画から最新技術・現場事例まで多角的に構成される『土木施工』の特集では、国土交通省をはじめとする公認機関や大学、建設会社、建設コンサルタント、メーカー等の実務者・技術者が毎号寄稿。信頼できる媒体として、高い注目を集めています。
              </p>
            </div>
          </article>
        </section>

        <section class="ad-section" id="guide" aria-labelledby="guide-title">
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="guide-title">
              広告掲載をご検討の方
            </h2>
          </div>

          <div class="ad-block" data-tabs>
            <h3 class="ad-block__title">広告の種類（仕様）</h3>
            <div class="ad-tabs" role="tablist" aria-label="広告の種類">
              <button
                class="ad-tab"
                type="button"
                role="tab"
                id="spec-tab-seko"
                aria-controls="spec-panel-seko"
                aria-selected="true"
              >
                土木施工
                <img
                  class="ad-tab__icon ad-tab__icon--on"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__icon ad-tab__icon--off"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow-light.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__pointer"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-pointer.svg' ) ); ?>"
                  alt=""
                  width="13"
                  height="21"
                />
              </button>
              <button
                class="ad-tab"
                type="button"
                role="tab"
                id="spec-tab-bridge"
                aria-controls="spec-panel-bridge"
                aria-selected="false"
                tabindex="-1"
              >
                橋 BRIDGES IN JAPAN
                <img
                  class="ad-tab__icon ad-tab__icon--on"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__icon ad-tab__icon--off"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow-light.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__pointer"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-pointer.svg' ) ); ?>"
                  alt=""
                  width="13"
                  height="21"
                />
              </button>
            </div>
            <div
              class="ad-panel"
              role="tabpanel"
              id="spec-panel-seko"
              aria-labelledby="spec-tab-seko"
            >
              <p>
              ※予告無しに、内容等が変更になる場合があります。
              </p>
              <img
                class="ad-panel__figure"
                src="<?php echo esc_url( dobolink_uri( 'images/publish-ad-size.jpg' ) ); ?>"
                alt="土木施工の表紙、表紙2、口絵、表紙3、表紙4の広告位置と、仕上がり寸法・製版寸法"
                width="1640"
                height="1012"
              />
            </div>
            <div
              class="ad-panel"
              role="tabpanel"
              id="spec-panel-bridge"
              aria-labelledby="spec-tab-bridge"
              hidden
            >
              <p>
              ※予告無しに、内容等が変更になる場合があります。
              </p>
              <img
                class="ad-panel__figure"
                src="<?php echo esc_url( dobolink_uri( 'images/publish-ad-size2.jpg' ) ); ?>"
                alt="仕上がり寸法・製版寸法"
                width="1640"
                height="829"
              />
            </div>
          </div>

          <div class="ad-block" data-tabs>
            <h3 class="ad-block__title">料金表</h3>
            <div class="ad-tabs" role="tablist" aria-label="料金表">
              <button
                class="ad-tab"
                type="button"
                role="tab"
                id="price-tab-seko"
                aria-controls="price-panel-seko"
                aria-selected="true"
              >
                土木施工
                <img
                  class="ad-tab__icon ad-tab__icon--on"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__icon ad-tab__icon--off"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow-light.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__pointer"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-pointer.svg' ) ); ?>"
                  alt=""
                  width="13"
                  height="21"
                />
              </button>
              <button
                class="ad-tab"
                type="button"
                role="tab"
                id="price-tab-bridge"
                aria-controls="price-panel-bridge"
                aria-selected="false"
                tabindex="-1"
              >
                橋 BRIDGES IN JAPAN
                <img
                  class="ad-tab__icon ad-tab__icon--on"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__icon ad-tab__icon--off"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-arrow-light.svg' ) ); ?>"
                  alt=""
                  width="30"
                  height="30"
                />
                <img
                  class="ad-tab__pointer"
                  src="<?php echo esc_url( dobolink_uri( 'images/publish-tab-pointer.svg' ) ); ?>"
                  alt=""
                  width="13"
                  height="21"
                />
              </button>
            </div>
            <div
              class="ad-panel"
              role="tabpanel"
              id="price-panel-seko"
              aria-labelledby="price-tab-seko"
            >
              <div class="price-sheet">
                <section class="price-sheet__block">
                  <h4 class="price-sheet__title">カラーページ</h4>
                  <div class="price-table-wrap">
                    <table class="price-table" aria-label="土木施工 カラーページの掲載料金">
                      <colgroup>
                        <col class="price-table__place" />
                        <col class="price-table__size" />
                        <col class="price-table__fee" />
                      </colgroup>
                      <thead>
                        <tr>
                          <th scope="col">掲載面</th>
                          <th scope="col">サイズ（天地×左右）mm</th>
                          <th scope="col">掲載料金</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row">表紙1+口絵(グラビア3ページ)</th>
                          <td>編集部作成</td>
                          <td>お問い合わせください。</td>
                        </tr>
                        <tr>
                          <th scope="row">表紙2</th>
                          <td>210×297mm</td>
                          <td>お問い合わせください。</td>
                        </tr>
                        <tr>
                          <th scope="row">表紙3</th>
                          <td>210×297mm</td>
                          <td>￥308,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">表紙4</th>
                          <td>213×280mm</td>
                          <td>￥385,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">前付ページ</th>
                          <td>210×297mm</td>
                          <td>￥275,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">記事中</th>
                          <td>210×297mm</td>
                          <td>￥275,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">記事広告（2P）</th>
                          <td>210×297mm×2ページ</td>
                          <td>￥462,000（税込）</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </section>
                <section class="price-sheet__block">
                  <h4 class="price-sheet__title">モノクロページ</h4>
                  <div class="price-table-wrap">
                    <table class="price-table" aria-label="土木施工 モノクロページの掲載料金">
                      <colgroup>
                        <col class="price-table__place" />
                        <col class="price-table__size" />
                        <col class="price-table__fee" />
                      </colgroup>
                      <thead>
                        <tr>
                          <th scope="col">掲載面</th>
                          <th scope="col">サイズ（天地×左右）mm</th>
                          <th scope="col">掲載料金</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row">後付ページ</th>
                          <td>210×297mm</td>
                          <td>￥198,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">記事広告（2P）</th>
                          <td>210×297mm</td>
                          <td>￥300,000（税込）</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <p class="price-note">※モノクロ広告の記事中は、原則としてモノクロ掲載の特集・一般の場合に限る。</p>
                </section>
              </div>
            </div>
            <div
              class="ad-panel"
              role="tabpanel"
              id="price-panel-bridge"
              aria-labelledby="price-tab-bridge"
              hidden
            >
              <div class="price-sheet">
                <section class="price-sheet__block">
                  <h4 class="price-sheet__title">カラーページ</h4>
                  <div class="price-table-wrap">
                    <table class="price-table" aria-label="橋 BRIDGES IN JAPAN カラーページの掲載料金">
                      <colgroup>
                        <col class="price-table__place" />
                        <col class="price-table__size" />
                        <col class="price-table__fee" />
                      </colgroup>
                      <thead>
                        <tr>
                          <th scope="col">掲載面</th>
                          <th scope="col">サイズ（天地×左右）mm</th>
                          <th scope="col">掲載料金</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row">2ページ枠</th>
                          <td>210×297mm×2ページ</td>
                          <td>￥440,000（税込）</td>
                        </tr>
                        <tr>
                          <th scope="row">1ページ枠</th>
                          <td>210×297mm<sup class="price-mark">※</sup></td>
                          <td>￥275,000（税込）</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <p class="price-note">※文字やロゴマークは天地左右それぞれ10cm程度内側に収めてください。</p>
                </section>
                <section class="price-sheet__block">
                  <h4 class="price-sheet__title">モノクロページ</h4>
                  <div class="price-table-wrap">
                    <table class="price-table" aria-label="橋 BRIDGES IN JAPAN モノクロページの掲載料金">
                      <colgroup>
                        <col class="price-table__place" />
                        <col class="price-table__size" />
                        <col class="price-table__fee" />
                      </colgroup>
                      <thead>
                        <tr>
                          <th scope="col">掲載面</th>
                          <th scope="col">サイズ（天地×左右）mm</th>
                          <th scope="col">掲載料金</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row">1ページ</th>
                          <td>210×297mm</td>
                          <td>￥110,000（税込）</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <p class="price-note">※モノクロ広告の記事中は、原則としてモノクロ掲載の特集・一般の場合に限る。</p>
                </section>
              </div>
            </div>
          </div>
        </section>

        <section class="ad-section" id="flow" aria-labelledby="flow-title">
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="flow-title">お手続きの流れ</h2>
          </div>
          <ol class="steps">
            <li class="step">
              <div class="step__head">
                <p class="step__label">STEP 1</p>
                <h3 class="step__title">お問い合わせ</h3>
              </div>
              <div class="step__body">
                <p>
                  広告掲載のご依頼・ご相談は、下記フォームよりご連絡ください。
                </p>
                <a class="ad-more" href="https://officespace.co.jp/contact/" target="_blank" rel="noopener noreferrer">
                  お問い合わせ
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-arrow-circle.svg' ) ); ?>"
                    alt=""
                    width="40"
                    height="40"
                  />
                </a>
              </div>
            </li>
            <li class="step">
              <div class="step__head">
                <p class="step__label">STEP 2</p>
                <h3 class="step__title">掲載内容のご相談</h3>
              </div>
              <p class="step__body">
                ご希望の媒体・空き枠状況などを確認の上、担当者より折り返しご連絡を差し上げます。
              </p>
            </li>
            <li class="step">
              <div class="step__head">
                <p class="step__label">STEP 3</p>
                <h3 class="step__title">お見積もり・ご発注</h3>
              </div>
              <p class="step__body">
                合意した内容に基づいたお見積もりをご送付しますので、ご確認の上、正式なご発注の手続きをお願いいたします。
              </p>
            </li>
            <li class="step">
              <div class="step__head">
                <p class="step__label">STEP 4</p>
                <h3 class="step__title">データのご入稿</h3>
              </div>
              <div class="step__body">
                <p>原則「完全データ」でのご入稿をお願いしております。</p>
                <p>
                  ※素材データからの作成をご希望の場合は、事前にご相談ください。
                </p>
              </div>
            </li>
            <li class="step">
              <div class="step__head">
                <p class="step__label">STEP 5</p>
                <h3 class="step__title">掲載</h3>
              </div>
              <p class="step__body">ご入稿いただいた広告が掲載されます。</p>
            </li>
          </ol>
        </section>

        <section
          class="ad-section"
          id="contribute"
          aria-labelledby="contribute-title"
        >
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="contribute-title">
              技術寄稿・記事広告のご案内
            </h2>
          </div>
          <div class="contribute">
            <h3 class="contribute__title">
              貴社の技術や施工実績を、<br />全国の土木技術者へ発信しませんか？
            </h3>
            <img
              class="contribute__cover"
              src="<?php echo esc_url( dobolink_uri( 'images/publish-cover-seko.jpg' ) ); ?>"
              alt="総合土木技術誌 土木施工の表紙"
              width="900"
              height="1262"
            />
            <p>
              『土木施工』では、企業・団体様からの技術記事のご寄稿、施工事例の紹介、各種記事広告を承っております。掲載の流れや、原稿の仕様などの詳細につきましては、下記お問い合わせフォームよりお気軽にご連絡ください。
            </p>
            <a class="ad-more" id="contact" href="https://officespace.co.jp/contact/" target="_blank" rel="noopener noreferrer">
              お問い合わせ
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/publish-arrow-circle.svg' ) ); ?>"
                alt=""
                width="40"
                height="40"
              />
            </a>
          </div>
        </section>

        <section class="ad-section" id="faq" aria-labelledby="faq-title">
          <div class="ad-section__head">
            <h2 class="ad-section__title" id="faq-title">よくあるご質問</h2>
          </div>
          <div class="faq">
            <details class="faq__item">
              <summary>
                <span class="faq__q">Q</span>
                <span class="faq__question">
                  AIやインターネットで情報を発信できる時代に、専門誌「土木施工」へ投稿する意義は何ですか？
                </span>
                <span class="faq__icon faq__icon--minus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-minus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="4"
                  />
                </span>
                <span class="faq__icon faq__icon--plus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-plus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="29"
                  />
                </span>
              </summary>
              <div class="faq__answer">
                <span class="faq__a">A</span>
                <div>
                  <p>
                    AIやインターネットの普及により、技術情報を収集・発信する手段は大きく広がりました。<br />
                    一方で、土木技術の発展には、実際の施工現場で得られた経験や技術的な知見を、正確な情報として記録し、共有することが欠かせません。<br />
                    月刊「土木施工」は、施工技術や技術開発、現場での取り組みなどを専門的な視点から紹介する媒体です。<br />
                    専門誌への投稿は、自社の技術や施工実績を専門分野の読者に伝えるとともに、記録として技術情報を残す機会になります。
                  </p>
                </div>
              </div>
            </details>
            <details class="faq__item">
              <summary>
                <span class="faq__q">Q</span>
                <span class="faq__question"
                  >「土木施工」には、どのような内容を投稿できますか？</span
                >
                <span class="faq__icon faq__icon--minus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-minus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="4"
                  />
                </span>
                <span class="faq__icon faq__icon--plus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-plus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="29"
                  />
                </span>
              </summary>
              <div class="faq__answer">
                <span class="faq__a">A</span>
                <div>
                  <p>
                    土木施工に関する技術や現場での取り組みなど、専門分野の読者にとって参考となる内容が対象となります。<br />
                    例えば、以下のようなテーマが挙げられます。<br />
                    <br />
                    ・新しい施工技術や工法の紹介<br />
                    ・施工現場における課題と改善事例<br />
                    ・安全性や生産性の向上に向けた取り組み<br />
                    ・インフラの維持管理・補修技術<br />
                    ・環境負荷の低減や省力化に関する技術<br />
                    <br />
                    大切なのは、技術の特徴だけでなく、実際の現場でどのように活用され、どのような成果や課題があったのかを具体的に伝えることです。<br />
                    なお、実際の掲載可否や原稿内容は、編集方針や企画内容に応じて判断されます。
                  </p>
                </div>
              </div>
            </details>
            <details class="faq__item">
              <summary>
                <span class="faq__q">Q</span>
                <span class="faq__question"
                  >自社の技術や施工実績を「土木施工」に掲載することで、どのようなメリットがありますか？</span
                >
                <span class="faq__icon faq__icon--minus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-minus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="4"
                  />
                </span>
                <span class="faq__icon faq__icon--plus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-plus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="29"
                  />
                </span>
              </summary>
              <div class="faq__answer">
                <span class="faq__a">A</span>
                <div>
                  <p>
                    専門誌への掲載には、自社の技術情報を専門分野の読者へ確実に届けられるというメリットがあります。<br />
                    施工技術や研究開発の成果を紹介することは、自社の取り組みを広く知ってもらう機会となり、技術者同士の情報共有にもつながります。<br />
                    また、現場で得られた知見を文章や図表として整理するプロセスは、社内の技術継承にも役立つ可能性があります。<br />
                    単なる企業PRにとどまらず、土木業界全体の技術情報の蓄積に貢献できることも、専門誌へ投稿する意義の一つです。
                  </p>
                </div>
              </div>
            </details>
            <details class="faq__item">
              <summary>
                <span class="faq__q">Q</span>
                <span class="faq__question"
                  >「土木施工」への投稿と「DOBOLINK（ドボリンク）」での情報発信は、どのようにつながりますか？</span
                >
                <span class="faq__icon faq__icon--minus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-minus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="4"
                  />
                </span>
                <span class="faq__icon faq__icon--plus" aria-hidden="true">
                  <img
                    src="<?php echo esc_url( dobolink_uri( 'images/publish-faq-plus.svg' ) ); ?>"
                    alt=""
                    width="29"
                    height="29"
                  />
                </span>
              </summary>
              <div class="faq__answer">
                <span class="faq__a">A</span>
                <div>
                  <p>
                    「土木施工」と「DOBOLINK（ドボリンク）」は、それぞれ異なる役割を持つ媒体です。<br />
                    「土木施工」では、施工技術や技術開発、現場での取り組みなどを専門的に紹介します。<br />
                    <br />
                    一方、「DOBOLINK」では、土木業界に関する独自記事を通じて、企業や技術者が専門情報に関心を持つきっかけをつくります。<br />
                    例えば、「DOBOLINK」で「土木技術の継承」をテーマにした記事を掲載し、その末尾で関連する「土木施工」の特集号を紹介するというような連携が考えられます。<br />
                    「DOBOLINK」を情報への入口とし、より専門的な内容を「土木施工」で知っていただく。<br />
                    このように紙媒体とWebを連携させることで、土木技術に関する情報発信の幅を広げていきます。
                  </p>
                </div>
              </div>
            </details>
          </div>
        </section>
      </div>
    </div>
<?php
get_footer();
