<?php
/**
 * 土木凛の吹き出し。本文はブロック内の段落です。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avatar = dobolink_uri( 'images/dobokurin-speech.png' );
$tail   = dobolink_uri( 'images/speech-tail.svg' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'lab-speech' ) ); ?>>
	<div class="lab-speech__avatar" aria-hidden="true">
		<img src="<?php echo esc_url( $avatar ); ?>" alt="" />
	</div>
	<img class="lab-speech__tail" src="<?php echo esc_url( $tail ); ?>" alt="" width="48" height="33" />
	<div class="lab-speech__bubble">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 内側ブロックの描画結果 ?>
	</div>
</div>
