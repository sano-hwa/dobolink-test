<?php
/**
 * /articles/ は投稿。/dobokulab/articles/ はカスタム投稿 articles のアーカイブ。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_query_vars( $vars ) {
	$vars[] = 'dobolink_posts';
	return $vars;
}
add_filter( 'query_vars', 'dobolink_query_vars' );

function dobolink_register_rewrites() {
	$rules = array(
		'^articles/([^/]+)/?$'              => 'index.php?post_type=post&name=$matches[1]',
		'^dobokulab/movies/?$'              => 'index.php?post_type=movies',
		'^articles/?$'                      => 'index.php?dobolink_posts=1',
		'^dobokulab/movies/page/([0-9]+)/?$' => 'index.php?post_type=movies&paged=$matches[1]',
		'^articles/page/([0-9]+)/?$'        => 'index.php?dobolink_posts=1&paged=$matches[1]',
	);

	foreach ( $rules as $regex => $query ) {
		add_rewrite_rule( $regex, $query, 'top' );
	}
}
add_action( 'init', 'dobolink_register_rewrites' );

function dobolink_post_permalink( $permalink, $post, $leavename ) {
	if ( $post->post_type !== 'post' ) {
		return $permalink;
	}
	$slug = $leavename ? '%postname%' : $post->post_name;
	if ( $slug === '' ) {
		return $permalink;
	}
	return home_url( user_trailingslashit( 'articles/' . $slug ) );
}
add_filter( 'post_link', 'dobolink_post_permalink', 10, 3 );

function dobolink_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->get( 'dobolink_posts' ) ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
		$query->is_home     = false;
		$query->is_archive  = true;
		$query->is_singular = false;
		return;
	}

	$is_article_list = $query->is_post_type_archive( 'articles' ) || $query->is_tag() || $query->is_search();
	if ( $is_article_list || $query->is_post_type_archive( 'movies' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
	}

	if ( $query->is_post_type_archive( 'publications' ) ) {
		$query->set( 'posts_per_page', 12 );
		$latest = get_posts(
			array(
				'post_type'      => 'publications',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'post_status'    => 'publish',
			)
		);
		if ( $latest ) {
			$query->set( 'post__not_in', $latest );
		}
	}
}
add_action( 'pre_get_posts', 'dobolink_posts_per_page' );

function dobolink_posts_template( $template ) {
	if ( get_query_var( 'dobolink_posts' ) ) {
		$custom = locate_template( 'category-articles.php' );
		if ( $custom ) {
			return $custom;
		}
	}
	return $template;
}
add_filter( 'template_include', 'dobolink_posts_template' );

function dobolink_document_title( $parts ) {
	if ( get_query_var( 'dobolink_posts' ) || is_post_type_archive( 'articles' ) ) {
		$parts['title'] = '記事一覧';
	} elseif ( is_post_type_archive( 'publications' ) ) {
		$parts['title'] = '書籍情報';
	} elseif ( is_post_type_archive( 'movies' ) ) {
		$parts['title'] = '動画一覧';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'dobolink_document_title' );
