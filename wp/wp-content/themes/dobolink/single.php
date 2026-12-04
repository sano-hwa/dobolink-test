<?php
/**
 * 投稿の振り分け。
 * 土木ラボの記事は single-lab.php、それ以外は single-articles.php。
 */
$template = dobolink_is_lab_post() ? 'single-lab.php' : 'single-articles.php';
$path     = locate_template( $template );
if ( $path ) {
	include $path;
	return;
}
get_header();
get_footer();
