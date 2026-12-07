<?php
/**
 * /dobokulab/articles/
 */
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="lab-articles">
  <div class="lab-articles__hero reveal">
    <h1 class="lab-articles__title">記事一覧</h1>
    <img class="lab-articles__mascot" src="<?php echo esc_url( dobolink_uri( 'images/dobokurin-articles.png' ) ); ?>" alt="参考書を読んで学ぶ土木凛" width="740" height="785" />
  </div>
  <?php if ( have_posts() ) : ?>
    <ul class="lab-articles__list">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/card', 'lab' );
      endwhile;
      ?>
    </ul>
    <?php dobolink_pagination(); ?>
  <?php else : ?>
    <p class="archive-empty">記事はまだありません。</p>
  <?php endif; ?>
</main>
<?php
get_footer();
