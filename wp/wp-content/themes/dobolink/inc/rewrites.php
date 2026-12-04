<?php
/**
 * 記事のURLと、記事 / 土木ラボの振り分け。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_register_rewrites() {
	$rules = array(
		'^articles/([^/]+)/?$'                  => 'index.php?post_type=post&name=$matches[1]',
		'^dobokulab/articles/([^/]+)/?$'         => 'index.php?post_type=post&name=$matches[1]',
		'^dobokulab/movies/?$'                   => 'index.php?post_type=movies',
		'^dobokulab/articles/?$'                 => 'index.php?category_name=lab',
		'^articles/?$'                           => 'index.php?category_name=articles',
		'^dobokulab/movies/page/([0-9]+)/?$'     => 'index.php?post_type=movies&paged=$matches[1]',
		'^dobokulab/articles/page/([0-9]+)/?$'   => 'index.php?category_name=lab&paged=$matches[1]',
		'^articles/page/([0-9]+)/?$'             => 'index.php?category_name=articles&paged=$matches[1]',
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
	$base = dobolink_is_lab_post( $post ) ? 'dobokulab/articles/' : 'articles/';
	return home_url( user_trailingslashit( $base . $slug ) );
}
add_filter( 'post_link', 'dobolink_post_permalink', 10, 3 );

function dobolink_category_permalink( $url, $term, $taxonomy ) {
	if ( $taxonomy !== 'category' ) {
		return $url;
	}
	if ( $term->slug === 'articles' ) {
		return dobolink_articles_url();
	}
	if ( $term->slug === 'lab' ) {
		return dobolink_lab_articles_url();
	}
	return $url;
}
add_filter( 'term_link', 'dobolink_category_permalink', 10, 3 );

function dobolink_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$is_article_list = $query->is_category( array( 'articles', 'lab' ) ) || $query->is_tag() || $query->is_search();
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

/**
 * 土木ラボに入れた投稿は記事一覧から外し、どちらも無ければ記事側に置く。
 */
function dobolink_sync_post_channel( $post_id ) {
	static $running = false;
	if ( $running || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( get_post_type( $post_id ) !== 'post' || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$terms = wp_get_post_terms( $post_id, 'category' );
	if ( is_wp_error( $terms ) ) {
		return;
	}

	$articles = get_category_by_slug( 'articles' );
	$lab      = get_category_by_slug( 'lab' );
	if ( ! $articles || ! $lab ) {
		return;
	}

	$ids     = array();
	$slugs   = array();
	foreach ( $terms as $term ) {
		$ids[]   = (int) $term->term_id;
		$slugs[] = $term->slug;
	}

	$has_lab      = in_array( 'lab', $slugs, true );
	$has_articles = in_array( 'articles', $slugs, true );
	$changed      = false;

	if ( $has_lab && $has_articles ) {
		$ids          = array_values( array_diff( $ids, array( (int) $articles->term_id ) ) );
		$has_articles = false;
		$changed      = true;
	}

	if ( ! $has_lab && ! $has_articles ) {
		$ids[]   = (int) $articles->term_id;
		$changed = true;
	}

	if ( ! $changed ) {
		return;
	}

	$running = true;
	wp_set_post_categories( $post_id, $ids );
	$running = false;
}
add_action( 'save_post_post', 'dobolink_sync_post_channel' );

function dobolink_document_title( $parts ) {
	if ( is_category( 'articles' ) ) {
		$parts['title'] = '記事一覧';
	} elseif ( is_category( 'lab' ) ) {
		$parts['title'] = '記事一覧';
	} elseif ( is_post_type_archive( 'publications' ) ) {
		$parts['title'] = '書籍情報';
	} elseif ( is_post_type_archive( 'movies' ) ) {
		$parts['title'] = '動画一覧';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'dobolink_document_title' );
