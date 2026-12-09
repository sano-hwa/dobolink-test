<?php
/**
 * DOBOLINK テーマ
 *
 * /articles/ は投稿。
 * /dobokulab/articles/ はカスタム投稿 articles。
 * /publications/ はカスタム投稿 publications。
 * /dobokulab/movies/ はカスタム投稿 movies（詳細ページなし、ライトボックス再生）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOBOLINK_REWRITE_VERSION', '4' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/rewrites.php';
require get_template_directory() . '/inc/movies.php';
require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/blocks.php';
