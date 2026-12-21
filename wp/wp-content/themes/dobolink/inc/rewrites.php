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
		'^articles/([0-9]{8})-([0-9]+)/?$'   => 'index.php?post_type=post&p=$matches[2]',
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

/**
 * 公開日の年月日（YYYYMMDD）と投稿ID。例: 20261209-23
 */
function dobolink_article_slug( $post ) {
	$date = mysql2date( 'Ymd', $post->post_date, false );
	if ( ! is_string( $date ) || ! preg_match( '/^[0-9]{8}$/', $date ) ) {
		$date = '00000000';
	}
	return $date . '-' . (int) $post->ID;
}

function dobolink_request_path() {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path    = wp_parse_url( $request, PHP_URL_PATH );
	$path    = trim( (string) $path, '/' );
	$home    = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $home !== '' && ( $path === $home || strpos( $path, $home . '/' ) === 0 ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return $path;
}

function dobolink_post_permalink( $permalink, $post, $leavename ) {
	if ( $post->post_type !== 'post' || ! $post->ID ) {
		return $permalink;
	}
	return home_url( user_trailingslashit( 'articles/' . dobolink_article_slug( $post ) ) );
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
		dobolink_flag_pinned_query( $query, 'post' );
		return;
	}

	if ( $query->is_tax( 'lab_category' ) || $query->is_tax( 'lab_tag' ) ) {
		$query->set( 'post_type', 'articles' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
		dobolink_flag_pinned_query( $query, 'articles' );
		return;
	}

	if ( $query->get( 'dobolink_posts' ) ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
		dobolink_flag_pinned_query( $query, 'post' );
		$query->is_home     = false;
		$query->is_archive  = true;
		$query->is_singular = false;
		return;
	}

	if ( $query->is_post_type_archive( 'articles' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
		dobolink_flag_pinned_query( $query, 'articles' );
	} elseif ( $query->is_search() || $query->is_post_type_archive( 'movies' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
	}

	if ( $query->is_post_type_archive( 'publications' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
		$listed = dobolink_listed_publication_ids();
		$query->set( 'post__in', $listed ? $listed : array( 0 ) );
		$paged = max( 1, (int) $query->get( 'paged' ) );
		if ( 1 === $paged && $listed ) {
			$query->set( 'post__not_in', array( $listed[0] ) );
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

	$path = dobolink_request_path();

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

/**
 * 旧URL /articles/スラッグ/ と /articles/投稿ID/ を /articles/年月日-投稿ID/ へ送る。
 * 年月日が公開日と違うURLも、同じ投稿の正規URLへ送る。
 */
function dobolink_redirect_article_slug() {
	if ( is_admin() || is_preview() || is_feed() ) {
		return;
	}

	$path = dobolink_request_path();
	if ( ! preg_match( '#^articles/([^/]+)/?$#', $path, $matches ) ) {
		return;
	}

	$slug = rawurldecode( $matches[1] );
	if ( $slug === '' || $slug === 'page' ) {
		return;
	}

	$post = null;
	if ( preg_match( '/^(?:(?:[0-9]{8}|[0-9]{6})-)?([0-9]+)$/', $slug, $parts ) ) {
		$found = get_post( (int) $parts[1] );
		if ( $found instanceof WP_Post && $found->post_type === 'post' ) {
			$post = $found;
		}
		if ( $post instanceof WP_Post && $slug === dobolink_article_slug( $post ) ) {
			return;
		}
	} elseif ( is_404() ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
	}

	if ( ! $post instanceof WP_Post || $post->post_status !== 'publish' ) {
		return;
	}

	$target = get_permalink( $post );
	if ( ! $target || trailingslashit( home_url( $path ) ) === trailingslashit( $target ) ) {
		return;
	}

	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'dobolink_redirect_article_slug', 0 );

function dobolink_is_lab_view() {
	if ( is_page( 'lab' ) || is_page_template( 'page-dobokulab.php' ) ) {
		return true;
	}
	if ( is_singular( array( 'articles', 'movies' ) ) ) {
		return true;
	}
	if ( is_post_type_archive( array( 'articles', 'movies' ) ) ) {
		return true;
	}
	if ( is_tax( array( 'lab_category', 'lab_tag' ) ) ) {
		return true;
	}

	$path = dobolink_request_path();
	return $path === 'lab' || strpos( $path, 'lab/' ) === 0;
}

function dobolink_archive_title_label() {
	if ( is_tax( 'lab_category' ) || is_tax( 'lab_tag' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			return $term->name;
		}
	}
	if ( get_query_var( 'dobolink_posts' ) || is_post_type_archive( 'articles' ) ) {
		return '記事一覧';
	}
	if ( is_post_type_archive( 'publications' ) ) {
		return '書籍情報';
	}
	if ( is_post_type_archive( 'movies' ) ) {
		return '動画一覧';
	}
	return '';
}

function dobolink_lab_title_suffix() {
	return '教えて！みんなの土木ラボ - DOBOLINK - 土木を、もっとおもしろく。';
}

function dobolink_lab_base_title() {
	$label = dobolink_archive_title_label();
	if ( $label !== '' ) {
		return $label;
	}
	if ( is_singular() ) {
		return wp_strip_all_tags( single_post_title( '', false ) );
	}
	if ( is_404() ) {
		return 'ページが見つかりません';
	}
	if ( is_page( 'lab' ) || is_page_template( 'page-dobokulab.php' ) ) {
		return '教えて！みんなの土木ラボ';
	}

	$queried = get_queried_object();
	if ( $queried instanceof WP_Post ) {
		return wp_strip_all_tags( get_the_title( $queried ) );
	}
	if ( $queried instanceof WP_Term ) {
		return $queried->name;
	}

	return '';
}

function dobolink_lab_full_title() {
	$brand  = '教えて！みんなの土木ラボ';
	$suffix = dobolink_lab_title_suffix();
	$title  = trim( (string) dobolink_lab_base_title() );
	$paged  = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	if ( $paged >= 2 ) {
		$title = trim( $title . ' - ' . $paged . 'ページ目' );
	}
	if ( $title === '' || $title === $brand || $title === $suffix ) {
		return $suffix;
	}
	if ( substr( $title, -strlen( $suffix ) ) === $suffix ) {
		return $title;
	}

	return $title . ' - ' . $suffix;
}

function dobolink_document_title( $parts ) {
	$label = dobolink_archive_title_label();
	if ( $label !== '' ) {
		$parts['title'] = $label;
	}

	if ( ! dobolink_is_lab_view() ) {
		return $parts;
	}

	$brand   = '教えて！みんなの土木ラボ';
	$tagline = '土木を、もっとおもしろく。';
	$title   = isset( $parts['title'] ) ? trim( (string) $parts['title'] ) : '';
	if ( $title === '' ) {
		$title = $brand;
	}
	$parts['title'] = $title;
	unset( $parts['tagline'] );

	$suffix = dobolink_lab_title_suffix();
	if ( $title === $brand || $title === $suffix ) {
		$parts['site'] = 'DOBOLINK - ' . $tagline;
	} else {
		$parts['site'] = $suffix;
	}

	return $parts;
}
add_filter( 'document_title_parts', 'dobolink_document_title' );

/**
 * AIOSEO は pre_get_document_title でタイトルを確定するため、
 * document_title_parts だけでは土木ラボの接尾辞が付かない。
 */
function dobolink_lab_seo_title( $title ) {
	if ( is_admin() || ! dobolink_is_lab_view() ) {
		return $title;
	}
	return dobolink_lab_full_title();
}
add_filter( 'pre_get_document_title', 'dobolink_lab_seo_title', 100000 );
add_filter( 'aioseo_title', 'dobolink_lab_seo_title', 20 );
add_filter( 'aioseop_title', 'dobolink_lab_seo_title', 20 );
