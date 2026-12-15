<?php
$topic = dobolink_topic_name();
?>
<li class="article-card reveal">
  <a class="article-card__link" href="<?php the_permalink(); ?>">
    <div class="article-card__media">
      <?php if ( has_post_thumbnail() ) : ?>
        <?php dobolink_the_featured_image( get_the_ID(), array( 'alt' => '' ) ); ?>
      <?php else : ?>
        <img src="<?php echo esc_url( dobolink_uri( 'images/article-thumb.jpg' ) ); ?>" alt="" width="1140" height="733" />
      <?php endif; ?>
    </div>
    <div class="article-card__body">
      <div class="article-card__meta">
        <?php if ( $topic !== '' ) : ?>
          <span class="article-card__category"><?php echo esc_html( $topic ); ?></span>
        <?php endif; ?>
        <time class="article-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
      </div>
      <h2 class="article-card__title">
        <span class="article-card__line"><?php the_title(); ?></span>
      </h2>
    </div>
  </a>
</li>
