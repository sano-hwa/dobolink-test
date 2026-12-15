<?php
get_header();
get_template_part( 'template-parts/page-head' );
?>
<main class="pub">
  <?php
  while ( have_posts() ) :
    the_post();
    ?>
    <div class="pub__hero reveal">
      <p class="pub__kicker">
        <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
        書籍情報
        <img src="<?php echo esc_url( dobolink_uri( 'images/label-line.svg' ) ); ?>" alt="" width="30" height="1" />
      </p>
      <p class="pub__en" lang="en">Publications</p>
    </div>
    <article class="pub-feature reveal">
      <?php if ( has_post_thumbnail() ) : ?>
        <?php dobolink_the_featured_image( get_the_ID(), array( 'class' => 'pub-feature__cover', 'alt' => get_the_title() ) ); ?>
      <?php else : ?>
        <img class="pub-feature__cover" src="<?php echo esc_url( dobolink_uri( 'images/publication-cover.jpg' ) ); ?>" alt="<?php the_title_attribute(); ?>" width="1825" height="2560" />
      <?php endif; ?>
      <div class="pub-feature__body">
        <h1 class="pub-feature__title"><?php the_title(); ?></h1>
        <div class="pub-feature__detail">
          <div class="pub-feature__box">
            <div class="pub-feature__text"><?php the_content(); ?></div>
          </div>
        </div>
      </div>
    </article>
    <p class="pub__more reveal">
      <a class="btn-pill" href="<?php echo esc_url( dobolink_publications_url() ); ?>">書籍情報へ<img class="btn-pill__icon" src="<?php echo esc_url( dobolink_uri( 'images/arrow-white.svg' ) ); ?>" alt="" width="16" height="18" /></a>
    </p>
  <?php endwhile; ?>
</main>
<?php
get_footer();
