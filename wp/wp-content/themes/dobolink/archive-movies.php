<?php
/**
 * /dobokulab/movies/
 * カードを押すと YouTube をライトボックスで再生する。詳細ページはない。
 */
get_header();
get_template_part( 'template-parts/page-head' );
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
        $tag        = $youtube_id ? 'button' : 'div';
        ?>
        <li class="reveal">
          <<?php echo $tag; ?>
            class="lab-card"
            <?php if ( $youtube_id ) : ?>
              type="button"
              data-youtube-id="<?php echo esc_attr( $youtube_id ); ?>"
              data-title="<?php echo esc_attr( get_the_title() ); ?>"
            <?php endif; ?>
          >
            <span class="lab-card__media">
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
</main>

<div class="movie-modal" data-movie-modal hidden>
  <div class="movie-modal__backdrop" data-movie-close></div>
  <div class="movie-modal__panel" role="dialog" aria-modal="true" aria-labelledby="movie-modal-title">
    <button type="button" class="movie-modal__close" data-movie-close aria-label="閉じる">
      <img src="<?php echo esc_url( dobolink_uri( 'images/dobokulab_modal_close_x.svg' ) ); ?>" alt="" width="22" height="22" />
    </button>
    <p class="movie-modal__title" id="movie-modal-title" data-movie-title></p>
    <div class="movie-modal__frame" data-movie-frame></div>
  </div>
</div>
<?php
get_footer();
