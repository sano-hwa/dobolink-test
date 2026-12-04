<?php
$width  = isset( $args['width'] ) ? (int) $args['width'] : 260;
$height = isset( $args['height'] ) ? (int) $args['height'] : 42;
?>
<header class="page-head">
  <a class="page-head__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
    <img src="<?php echo esc_url( dobolink_uri( 'images/logo-dobolink.svg' ) ); ?>" alt="DOBOLINK" width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>" />
  </a>
</header>
