<?php
/**
 * 土木ラボ記事のブロック。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_render_speech_block( $attributes, $content ) {
	ob_start();
	require get_template_directory() . '/blocks/speech/render.php';
	return ob_get_clean();
}

function dobolink_register_blocks() {
	register_block_type(
		get_template_directory() . '/blocks/speech',
		array(
			'render_callback' => 'dobolink_render_speech_block',
		)
	);
}
add_action( 'init', 'dobolink_register_blocks' );

function dobolink_speech_editor_assets() {
	$handle = 'dobolink-speech-editor-script';
	if ( ! wp_script_is( $handle, 'registered' ) ) {
		return;
	}

	wp_enqueue_style(
		'dobolink-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=WDXL+Lubrifont+JP+N&display=swap',
		array(),
		null
	);

	wp_add_inline_script(
		$handle,
		'window.dobolinkSpeech = ' . wp_json_encode(
			array(
				'avatar' => dobolink_uri( 'images/dobokurin-speech.png' ),
				'tail'   => dobolink_uri( 'images/speech-tail.svg' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'dobolink_speech_editor_assets' );
