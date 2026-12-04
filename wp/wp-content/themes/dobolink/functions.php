<?php
/**
 * DOBOLINK テーマ
 *
 * /articles/ と /dobokulab/articles/ は投稿。
 * カテゴリー「記事」(articles) が DOBOLINK、「土木ラボ」(lab) が土木ラボ。
 * /publications/ はカスタム投稿 publications。
 * /dobokulab/movies/ はカスタム投稿 movies（詳細ページなし、ライトボックス再生）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOBOLINK_REWRITE_VERSION', '1' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/rewrites.php';
require get_template_directory() . '/inc/movies.php';
require get_template_directory() . '/inc/setup.php';
