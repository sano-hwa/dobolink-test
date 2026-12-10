<?php
/**
 * /articles/ は投稿。/lab/articles/ はカスタム投稿 articles のアーカイブ。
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
		'^lab/movies/?$'              => 'index.php?post_type=movies',
		'^articles/?$'                      => 'index.php?dobolink_posts=1',
		'^lab/movies/page/([0-9]+)/?$' => 'index.php?post_type=movies&paged=$matches[1]',
		'^articles/page/([0-9]+)/?$'        => 'index.php?dobolink_posts=1&paged=$matches[1]',
		'^lab/articles/category/([^/]+)/?$' => 'index.php?lab_category=$matches[1]',
		'^lab/articles/category/([^/]+)/page/([0-9]+)/?$' => 'index.php?lab_category=$matches[1]&paged=$matches[2]',
		'^lab/articles/tag/([^/]+)/?$' => 'index.php?lab_tag=$matches[1]',
		'^lab/articles/tag/([^/]+)/page/([0-9]+)/?$' => 'index.php?lab_tag=$matches[1]&paged=$matches[2]',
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

	if ( $query->is_category() || $query->is_tag() ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
		return;
	}

	if ( $query->is_tax( 'lab_category' ) || $query->is_tax( 'lab_tag' ) ) {
		$query->set( 'post_type', 'articles' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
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

	$is_article_list = $query->is_post_type_archive( 'articles' ) || $query->is_search();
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
	if ( ( is_tax( 'lab_category' ) || is_tax( 'lab_tag' ) ) && ! is_404() ) {
		$custom = locate_template( 'archive-articles.php' );
		if ( $custom ) {
			return $custom;
		}
	}
	if ( get_query_var( 'dobolink_posts' ) ) {
		$custom = locate_template( 'category-articles.php' );
		if ( $custom ) {
			return $custom;
		}
	}
	return $template;
}

function dobolink_lab_tax_canonical( $redirect ) {
	if ( is_tax( 'lab_category' ) || is_tax( 'lab_tag' ) ) {
		return false;
	}
	return $redirect;
}
add_filter( 'redirect_canonical', 'dobolink_lab_tax_canonical' );
add_filter( 'template_include', 'dobolink_posts_template' );

/**
 * 土木ラボへ移したカテゴリー・タグの旧URLを、ラボ側の一覧へ送る。
 * ドボリンク側に同じスラッグが作られたあとは、その一覧を優先する。
 */
function dobolink_redirect_moved_terms() {
	if ( ! is_404() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path    = wp_parse_url( $request, PHP_URL_PATH );
	$path    = trim( (string) $path, '/' );
	$home    = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $home !== '' && ( $path === $home || strpos( $path, $home . '/' ) === 0 ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}

	$category_base = trim( (string) get_option( 'category_base' ), '/' );
	if ( $category_base === '' ) {
		$category_base = 'category';
	}
	$tag_base = trim( (string) get_option( 'tag_base' ), '/' );
	if ( $tag_base === '' ) {
		$tag_base = 'tag';
	}

	$bases = array(
		$category_base => 'lab_category',
		$tag_base      => 'lab_tag',
	);
	foreach ( $bases as $base => $taxonomy ) {
		$pattern = '#^' . preg_quote( $base, '#' ) . '/(.+?)(?:/page/[0-9]+)?/?$#';
		if ( ! preg_match( $pattern, $path, $matches ) ) {
			continue;
		}
		$slug = rawurldecode( basename( $matches[1] ) );
		$lab  = get_term_by( 'slug', $slug, $taxonomy );
		if ( ! $lab || is_wp_error( $lab ) ) {
			return;
		}
		$builtin = $taxonomy === 'lab_tag' ? 'post_tag' : 'category';
		if ( term_exists( $slug, $builtin ) ) {
			return;
		}
		$url = $taxonomy === 'lab_tag' ? dobolink_lab_tag_url( $lab ) : dobolink_lab_category_url( $lab );
		wp_safe_redirect( $url, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'dobolink_redirect_moved_terms' );

function dobolink_document_title( $parts ) {
	if ( is_tax( 'lab_category' ) || is_tax( 'lab_tag' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$parts['title'] = $term->name;
		}
		return $parts;
	}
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
