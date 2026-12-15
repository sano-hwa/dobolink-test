<li class="reveal">
  <a class="lab-card" href="<?php the_permalink(); ?>">
    <span class="lab-card__media">
      <?php
      if ( has_post_thumbnail() ) {
        dobolink_the_featured_image( get_the_ID(), array( 'alt' => '' ) );
      }
      ?>
    </span>
    <p class="lab-card__text"><?php the_title(); ?></p>
  </a>
</li>
