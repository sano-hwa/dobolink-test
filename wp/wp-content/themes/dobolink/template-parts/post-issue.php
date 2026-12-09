<?php
/**
 * 記事詳細の「本記事の掲載誌」。選んだ書籍があるときだけ出す。
 */
$publication = dobolink_article_publication();
if ( ! $publication ) {
	return;
}

$names   = dobolink_publication_name_lines( $publication->post_title );
$feature = trim( (string) $publication->post_excerpt );
$cover   = get_the_post_thumbnail_url( $publication, 'large' );
if ( ! $cover ) {
	$cover = dobolink_uri( 'images/publication-cover.jpg' );
}
$detail_url = dobolink_publication_detail_url( $publication );
?>
<section class="post-issue reveal">
  <h2 class="post-issue__title">本記事の掲載誌</h2>
  <div class="post-issue__body">
    <div class="post-issue__row">
      <img class="post-issue__cover" src="<?php echo esc_url( $cover ); ?>" alt="<?php echo esc_attr( get_the_title( $publication ) ); ?>" width="1825" height="2560" />
      <div class="post-issue__copy">
        <?php if ( $names ) : ?>
          <p class="post-issue__names">
            <?php foreach ( $names as $name ) : ?>
              <span><?php echo esc_html( $name ); ?></span>
            <?php endforeach; ?>
          </p>
          <p class="post-issue__name-line"><?php echo dobolink_title_pc_breaks( $publication->post_title ); ?></p>
        <?php endif; ?>
        <?php if ( $feature !== '' ) : ?>
          <p class="post-issue__feature"><?php echo wp_kses( nl2br( esc_html( $feature ) ), array( 'br' => array() ) ); ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php if ( $detail_url ) : ?>
      <a class="btn-pill" href="<?php echo esc_url( $detail_url ); ?>" target="_blank" rel="noopener noreferrer">
        注文する<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" />
      </a>
    <?php endif; ?>
  </div>
</section>
