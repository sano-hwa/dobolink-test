<?php
/**
 * Template Name: DOBOLINKとは
 */
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="about-page">
      <div class="about-page__hero reveal">
        <p class="about-page__kicker">
          <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
          DOBOLINKとは
          <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
        </p>
        <p class="about-page__en" lang="en">About</p>
      </div>

      <h1 class="about-page__title reveal">土木を、もっとおもしろく。</h1>

      <div class="about-page__lead reveal">
        <p>
          DOBOLINK（ドボリンク）は、道路、橋、トンネル、ダム、水道など、私たちの暮らしを支える「土木」を、わかりやすく、そして面白く伝えるメディアです。
        </p>
        <p>
          現場の技術や最新の取り組み、そこで働く人たちの想いを、記事・動画・学びのコンテンツを通して発信し、
          土木の役割と社会での魅力を広く紹介します。
        </p>
      </div>

      <section class="about-ai reveal" aria-labelledby="about-ai-title">
        <div class="about-ai__body">
          <h2 class="about-ai__title" id="about-ai-title">
            <span class="about-ai__mark" aria-hidden="true"></span>
            <span class="about-ai__title-text">
              <span class="about-ai__title-line">AI時代だからこそ、</span>
              <span class="about-ai__title-line">現場から生まれる確かな知識を。</span>
            </span>
          </h2>
          <div class="about-ai__text">
            <p>
              AIの発展によって、情報を得ることが容易になった今、私たちは情報そのものの価値を改めて考える必要があります。
            </p>
            <p>
              土木の現場で培われる技術、経験、判断、そして試行錯誤。そこから生まれる知見を正確に記録し、社会に共有し、次の世代へ伝えていくことは、時代が変化しても失われることのない価値です。
            </p>
            <p>
              DOBOLINKは、専門誌『土木施工』『橋』とともに、技術を記録すること、社会に伝えること、次世代へ継承することの意義を追求していきます。
            </p>
          </div>
        </div>
        <div class="about-ai__photo">
          <img
            src="<?php echo esc_url( dobolink_uri( 'images/about-ai-bridge.jpg' ) ); ?>"
            alt="デジタルの光が重なる斜張橋"
            width="1024"
            height="558"
          />
        </div>
      </section>

      <section class="about-page__section about-page__section--mission">
        <h2 class="about-page__heading reveal">私たちがめざすこと</h2>
        <div class="about-page__copy reveal">
          <p>
            土木は、暮らしの基盤をつくり、まもり、次の世代へつないでいく、社会に欠かせない仕事です。
          </p>
          <p>
            DOBOLINKは、子どもたちをはじめ、より多くの人に土木の役割や魅力を伝え、「土木があるから、今の安全で豊かな暮らしがある」ことを知ってもらうための情報発信をめざします。
          </p>
        </div>
        <ul class="about-topics">
          <li class="about-topic about-topic--structure reveal">
            <div class="about-topic__photo">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/about-structure.jpg' ) ); ?>"
                alt="都市部の建設現場で進む橋の工事"
                width="1000"
                height="684"
              />
            </div>
            <div class="about-topic__body">
              <p class="about-topic__name">土木のしくみを知る。</p>
              <p class="about-topic__text">
                橋やトンネル、ダムなど、社会を支える構造物のしくみや工夫を、わかりやすく紹介します。
              </p>
            </div>
          </li>
          <li class="about-topic about-topic--frontier reveal">
            <div class="about-topic__photo">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/about-frontier.jpg' ) ); ?>"
                alt="高架橋の下で資料を確認する技術者"
                width="1000"
                height="685"
              />
            </div>
            <div class="about-topic__body">
              <p class="about-topic__name">土木の最前線を知る。</p>
              <p class="about-topic__text">
                最新の技術や、災害に強いまちづくり、持続可能なインフラの取り組みなど、いまの土木の最前線を伝えます。
              </p>
            </div>
          </li>
          <li class="about-topic about-topic--site reveal">
            <div class="about-topic__photo">
              <img
                src="<?php echo esc_url( dobolink_uri( 'images/about-site.jpg' ) ); ?>"
                alt="竹林のそばの造成地で働くショベルカー"
                width="1000"
                height="685"
              />
            </div>
            <div class="about-topic__body">
              <p class="about-topic__name">土木の現場を知る。</p>
              <p class="about-topic__text">
                地域の安全・安心をまもる河川や道路の整備など、暮らしのそばにある土木の仕事の魅力を伝えます。
              </p>
            </div>
          </li>
        </ul>
      </section>

      <section class="about-page__section about-page__section--contents">
        <h2 class="about-page__heading reveal">コンテンツ紹介</h2>
        <div class="about-page__copy reveal">
          <p>DOBOLINKでは、土木の情報を多様なコンテンツでお届けします。</p>
          <p>
            専門的な技術の記事から、学びにつながる動画、専門誌の紹介まで、土木を「知る」「学ぶ」「深める」ためのコンテンツをそろえています。
          </p>
        </div>
        <ul class="about-contents">
          <li class="about-content reveal">
            <p class="about-content__label">最新情報</p>
            <div class="about-content__body">
              <p class="about-content__text">
                土木に関するニュースやトピックス、新しい技術・制度の動向をいち早くお届けします。
              </p>
              <a class="text-link" href="<?php echo esc_url( home_url( '/articles/' ) ); ?>"
                >詳しくみる<img
                  class="text-link__icon"
                  src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
              /></a>
            </div>
          </li>
          <!-- <li class="about-content reveal">
            <p class="about-content__label">「土木施工」最新号のお知らせ</p>
            <div class="about-content__body">
              <p class="about-content__text">
                当社が発行する月刊誌「土木施工」の最新号の特集内容や見どころをご紹介します。
              </p>
              <a class="text-link" href="<?php echo esc_url( home_url( '/publications/' ) ); ?>"
                >詳しくみる<img
                  class="text-link__icon"
                  src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
              /></a>
            </div>
          </li> -->
          <!-- <li class="about-content reveal">
            <p class="about-content__label">編集後記</p>
            <div class="about-content__body">
              <p class="about-content__text">
                編集部からのメッセージや、取材の裏側、記事づくりのこだわりなどをお届けします。
              </p>
              <a class="text-link" href="<?php echo esc_url( home_url( '/#articles' ) ); ?>"
                >詳しくみる<img
                  class="text-link__icon"
                  src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
              /></a>
            </div>
          </li> -->
          <li class="about-content reveal">
            <p class="about-content__label">書籍情報</p>
            <div class="about-content__body">
              <p class="about-content__text">
                「土木施工」「橋」など、当社が発行する専門誌・書籍のラインアップやバックナンバーをご案内します。
              </p>
              <a class="text-link" href="<?php echo esc_url( home_url( '/publications/' ) ); ?>"
              >詳しくみる<img
              class="text-link__icon"
              src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>"
              alt=""
              width="40"
              height="40"
              /></a>
            </div>
          </li>
          <li class="about-content reveal">
            <p class="about-content__label">教えて！みんなの土木ラボ</p>
            <div class="about-content__body">
              <p class="about-content__text">
                小中学生向けに、土木を楽しく学べる動画や解説記事を提供しています。学校の学習にもご活用いただけます。
              </p>
              <a class="text-link" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>"
                >詳しくみる<img
                  class="text-link__icon"
                  src="<?php echo esc_url( dobolink_uri( 'images/arrow-circle.svg' ) ); ?>"
                  alt=""
                  width="40"
                  height="40"
              /></a>
            </div>
          </li>
        </ul>
      </section>

      <section class="about-page__section about-page__section--company">
        <h2 class="about-page__heading reveal">運営会社について</h2>
        <div class="about-page__copy reveal">
          <p>
            DOBOLINKは、土木専門誌「土木施工」「橋」を発行する株式会社オフィス・スペースが運営しています。
          </p>
          <p>
            長年にわたり培ってきた編集力と、土木分野の幅広いネットワークを活かし、専門性の高い情報を、わかりやすく、信頼性のあるかたちで発信していきます。
          </p>
          <p>&nbsp;</p>
          <p>
            これからも、土木のいまと未来をつなぐメディアとして、教育・人材育成・業界の発展に貢献してまいります。
          </p>
        </div>
        <p class="about-page__action reveal">
          <a class="btn-pill" href="https://officespace.co.jp/corporate/" target="_blank" rel="noopener noreferrer"
            >運営会社<img
              class="btn-pill__icon"
              src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>"
              alt=""
              width="16"
              height="18"
          /></a>
        </p>
      </section>
    </main>
<?php
get_footer();
