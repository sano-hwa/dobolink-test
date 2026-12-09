<?php
$logo   = isset( $args['logo'] ) ? $args['logo'] : 'images/logo-dobolink.svg';
$alt    = isset( $args['alt'] ) ? $args['alt'] : 'DOBOLINK';
$href   = isset( $args['href'] ) ? $args['href'] : home_url( '/' );
$width  = isset( $args['width'] ) ? (int) $args['width'] : 260;
$height = isset( $args['height'] ) ? (int) $args['height'] : 42;
?>
<header class="page-head">
  <a class="page-head__logo" href="<?php echo esc_url( $href ); ?>">
    <img src="<?php echo esc_url( dobolink_uri( $logo ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>" />
  </a>
</header>
