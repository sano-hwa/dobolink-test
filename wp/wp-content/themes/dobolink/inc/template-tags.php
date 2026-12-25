<?php
/**
 * テンプレート用のヘルパー。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_uri( $path = '' ) {
	$base = get_template_directory_uri();
	if ( $path === '' ) {
		return $base;
	}
	return $base . '/' . ltrim( $path, '/' );
}

function dobolink_asset_version( $path ) {
	$file = get_template_directory() . '/' . ltrim( $path, '/' );
	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}
	return '1.0.0';
}

function dobolink_articles_url() {
	return home_url( '/articles/' );
}

function dobolink_lab_articles_url() {
	return home_url( '/lab/articles/' );
}

function dobolink_lab_category_url( $category ) {
	$slug = $category instanceof WP_Term ? $category->slug : (string) $category;
	return home_url( user_trailingslashit( 'lab/articles/category/' . $slug ) );
}

function dobolink_lab_tag_url( $tag ) {
	$slug = $tag instanceof WP_Term ? $tag->slug : (string) $tag;
	return home_url( user_trailingslashit( 'lab/articles/tag/' . $slug ) );
}

function dobolink_topic_taxonomy( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return get_post_type( $post_id ) === 'articles' ? 'lab_category' : 'category';
}

function dobolink_tag_taxonomy( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return get_post_type( $post_id ) === 'articles' ? 'lab_tag' : 'post_tag';
}

/**
 * 公開中の土木ラボ記事に付いているテーマカテゴリー。
 * 振り分け用の「記事」「土木ラボ」と未分類は含めない。
 */
function dobolink_lab_categories() {
	$post_ids = get_posts(
		array(
			'post_type'      => 'articles',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ( ! $post_ids ) {
		return array();
	}

	$terms = wp_get_object_terms(
		$post_ids,
		'lab_category',
		array(
			'orderby' => 'name',
			'order'   => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}

	$skip = array( 'uncategorized', 'articles', 'lab' );
	return array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $skip ) {
				return ! in_array( $term->slug, $skip, true );
			}
		)
	);
}

/**
 * 公開中のドボリンク記事に付いているカテゴリー。
 * 振り分け用の「記事」「土木ラボ」と未分類は含めない。
 * 1件以下のときは一覧を出さないので、空配列を返す。
 */
function dobolink_post_categories() {
	$post_ids = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ( ! $post_ids ) {
		return array();
	}

	$terms = wp_get_object_terms(
		$post_ids,
		'category',
		array(
			'orderby' => 'name',
			'order'   => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}

	$skip = array( 'uncategorized', 'articles', 'lab' );
	$terms = array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $skip ) {
				return ! in_array( $term->slug, $skip, true );
			}
		)
	);
	if ( count( $terms ) < 2 ) {
		return array();
	}
	return $terms;
}

function dobolink_movies_url() {
	return home_url( '/lab/movies/' );
}

function dobolink_publications_url() {
	return home_url( '/publications/' );
}

function dobolink_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * 一覧や詳細の見出しに出すテーマ名。
 * 振り分け用の「記事」「土木ラボ」以外のカテゴリーを優先する。
 */
function dobolink_topic_name( $post_id = null ) {
	$post_id    = $post_id ? (int) $post_id : get_the_ID();
	$categories = get_the_terms( $post_id, dobolink_topic_taxonomy( $post_id ) );
	if ( is_wp_error( $categories ) || ! $categories ) {
		return '';
	}
	$structural = array( 'articles', 'lab', 'uncategorized' );
	foreach ( $categories as $category ) {
		if ( ! in_array( $category->slug, $structural, true ) ) {
			return $category->name;
		}
	}
	foreach ( $categories as $category ) {
		if ( $category->slug !== 'uncategorized' ) {
			return $category->name;
		}
	}
	return '';
}

/**
 * 関連記事に使うテーマカテゴリー ID。
 * 振り分け用の「記事」「土木ラボ」と未分類は含めない。
 */
function dobolink_topic_category_ids( $post_id = null ) {
	$post_id    = $post_id ? (int) $post_id : get_the_ID();
	$categories = get_the_terms( $post_id, dobolink_topic_taxonomy( $post_id ) );
	if ( is_wp_error( $categories ) || ! $categories ) {
		return array();
	}
	$skip = array( 'uncategorized', 'articles', 'lab' );
	$ids  = array();
	foreach ( $categories as $category ) {
		if ( in_array( $category->slug, $skip, true ) ) {
			continue;
		}
		$ids[] = (int) $category->term_id;
	}
	return $ids;
}

/**
 * 同じテーマカテゴリーの関連記事。最大3件。該当がなければ null。
 */
function dobolink_related_posts( $post_type, $post_id = 0 ) {
	$post_id      = $post_id ? (int) $post_id : get_the_ID();
	$taxonomy     = $post_type === 'articles' ? 'lab_category' : 'category';
	$category_ids = dobolink_topic_category_ids( $post_id );
	if ( ! $post_id || ! $category_ids ) {
		return null;
	}
	return new WP_Query(
		array(
			'post_type'           => $post_type,
			'posts_per_page'      => 3,
			'post__not_in'        => array( $post_id ),
			'tax_query'           => array(
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $category_ids,
				),
			),
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);
}

function dobolink_article_tags( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$tags    = get_the_terms( $post_id, dobolink_tag_taxonomy( $post_id ) );
	if ( is_wp_error( $tags ) || ! $tags ) {
		return array();
	}
	return $tags;
}

function dobolink_article_tag_url( $tag ) {
	if ( $tag instanceof WP_Term && $tag->taxonomy === 'lab_tag' ) {
		return dobolink_lab_tag_url( $tag );
	}
	return get_tag_link( $tag );
}

/**
 * 記事詳細に出す執筆者。カスタムフィールド writer が空なら空文字。
 */
function dobolink_article_writer( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	return trim( (string) get_post_meta( $post_id, 'writer', true ) );
}

/**
 * 記事詳細のディスクリプション。カスタムフィールド description が空なら空文字。
 */
function dobolink_article_description( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	return trim( (string) get_post_meta( $post_id, 'description', true ) );
}

/**
 * 記事に紐づく掲載誌。公開中の書籍だけ返す。
 */
function dobolink_article_publication( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( ! $post_id ) {
		return null;
	}

	$publication_id = (int) get_post_meta( $post_id, 'publication_id', true );
	if ( ! $publication_id ) {
		return null;
	}

	$publication = get_post( $publication_id );
	if ( ! $publication || $publication->post_type !== 'publications' || $publication->post_status !== 'publish' ) {
		return null;
	}

	return $publication;
}

/**
 * 書籍の誌種。土木施工か橋。
 */
function dobolink_publication_series_choices() {
	return array(
		'seko'   => '土木施工',
		'bridge' => '橋',
	);
}

function dobolink_sanitize_publication_series( $value ) {
	$value   = is_string( $value ) ? $value : '';
	$choices = dobolink_publication_series_choices();
	return isset( $choices[ $value ] ) ? $value : 'seko';
}

/**
 * 誌種が未設定のとき、書名から土木施工か橋かを見る。
 */
function dobolink_infer_publication_series( $title ) {
	$title = (string) $title;
	if ( preg_match( '/BRIDGES|橋/iu', $title ) ) {
		return 'bridge';
	}
	return 'seko';
}

function dobolink_publication_series( $post_id = 0 ) {
	$post = get_post( $post_id ? $post_id : get_the_ID() );
	if ( ! $post ) {
		return 'seko';
	}

	$stored = (string) get_post_meta( $post->ID, 'publication_series', true );
	if ( 'seko' === $stored || 'bridge' === $stored ) {
		return $stored;
	}

	return dobolink_infer_publication_series( $post->post_title );
}

function dobolink_publication_series_label( $post_id = 0 ) {
	$series  = dobolink_publication_series( $post_id );
	$choices = dobolink_publication_series_choices();
	return isset( $choices[ $series ] ) ? $choices[ $series ] : $choices['seko'];
}

/**
 * 書籍情報に出す書籍ID。新しい順。
 * 土木施工は最新号を含めて12冊。橋は公開日から1年以内。
 */
function dobolink_listed_publication_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$posts = get_posts(
		array(
			'post_type'              => 'publications',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);

	$ids        = array();
	$seko_count = 0;
	$cutoff     = current_datetime()->sub( new DateInterval( 'P1Y' ) );

	foreach ( $posts as $post ) {
		if ( 'bridge' === dobolink_publication_series( $post->ID ) ) {
			$published = get_post_datetime( $post );
			if ( $published && $published >= $cutoff ) {
				$ids[] = (int) $post->ID;
			}
			continue;
		}

		if ( $seko_count < 12 ) {
			$ids[] = (int) $post->ID;
			++$seko_count;
		}
	}

	return $ids;
}

/**
 * 書籍の外部詳細URL。空なら空文字。
 */
function dobolink_publication_detail_url( $post = 0 ) {
	$post = get_post( $post ? $post : get_the_ID() );
	if ( ! $post ) {
		return '';
	}

	$url = trim( (string) get_post_meta( $post->ID, 'detail_url', true ) );
	if ( $url === '' ) {
		return '';
	}

	return esc_url( $url );
}

/**
 * 書名の半角スペースと改行を、掲載誌の黒帯1行ずつに分ける。
 */
function dobolink_publication_name_lines( $title ) {
	$title = trim( (string) $title );
	if ( $title === '' ) {
		return array();
	}

	$parts = preg_split( '/[\r\n]+| +/u', $title );
	$parts = array_values(
		array_filter(
			array_map( 'trim', $parts ),
			static function ( $line ) {
				return $line !== '';
			}
		)
	);

	return $parts ? $parts : array( $title );
}

function dobolink_summary( $words = 40 ) {
	if ( has_excerpt() ) {
		return get_the_excerpt();
	}
	return wp_trim_words( wp_strip_all_tags( get_the_content() ), $words, '…' );
}

function dobolink_youtube_id( $url ) {
	$url = trim( (string) $url );
	if ( $url === '' ) {
		return '';
	}
	if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $url ) ) {
		return $url;
	}

	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return '';
	}

	$host = strtolower( preg_replace( '/^www\./', '', $parts['host'] ) );
	$path = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';

	if ( $host === 'youtu.be' ) {
		$id = strtok( $path, '/' );
		return ( is_string( $id ) && preg_match( '/^[A-Za-z0-9_-]{11}$/', $id ) ) ? $id : '';
	}

	$hosts = array( 'youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtube-nocookie.com' );
	if ( ! in_array( $host, $hosts, true ) ) {
		return '';
	}

	if ( ! empty( $parts['query'] ) ) {
		$query = array();
		parse_str( $parts['query'], $query );
		if ( ! empty( $query['v'] ) && preg_match( '/^[A-Za-z0-9_-]{11}$/', $query['v'] ) ) {
			return $query['v'];
		}
	}

	if ( preg_match( '#^(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})#', $path, $matches ) ) {
		return $matches[1];
	}

	return '';
}

function dobolink_youtube_watch_url( $id ) {
	if ( ! preg_match( '/^[A-Za-z0-9_-]{11}$/', (string) $id ) ) {
		return '';
	}
	return 'https://www.youtube.com/watch?v=' . rawurlencode( $id );
}

function dobolink_youtube_thumb_url( $id ) {
	if ( ! preg_match( '/^[A-Za-z0-9_-]{11}$/', (string) $id ) ) {
		return '';
	}
	return 'https://img.youtube.com/vi/' . rawurlencode( $id ) . '/maxresdefault.jpg';
}

function dobolink_pagination() {
	global $wp_query;
	$total = isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 0;
	if ( $total < 2 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$pages   = array();

	if ( $total <= 6 ) {
		$pages = range( 1, $total );
	} else {
		$start = 2;
		$end   = 5;
		if ( $current >= 5 && $current <= $total - 3 ) {
			$start = $current - 1;
			$end   = $current + 1;
		} elseif ( $current > $total - 3 ) {
			$start = $total - 4;
			$end   = $total - 1;
		}
		$pages[] = 1;
		if ( $start > 2 ) {
			$pages[] = 'ellipsis';
		}
		for ( $i = $start; $i <= $end; $i++ ) {
			$pages[] = $i;
		}
		if ( $end < $total - 1 ) {
			$pages[] = 'ellipsis';
		}
		$pages[] = $total;
	}

	echo '<nav class="pub-pager reveal" aria-label="ページ">';
	foreach ( $pages as $page ) {
		if ( $page === 'ellipsis' ) {
			echo '<span class="pub-pager__ellipsis">・・・</span>';
			continue;
		}
		$class = 'pub-pager__page';
		$attr  = '';
		if ( (int) $page === $current ) {
			$class .= ' pub-pager__page--current';
			$attr   = ' aria-current="page"';
		}
		printf(
			'<a class="%1$s" href="%2$s"%3$s>%4$d</a>',
			esc_attr( $class ),
			esc_url( get_pagenum_link( $page, false ) ),
			$attr,
			(int) $page
		);
	}
	echo '</nav>';
}

/**
 * ピン止めした公開記事のID。公開日の新しい順。
 */
function dobolink_pinned_ids( $post_type ) {
	static $cache = array();

	$post_type = $post_type === 'articles' ? 'articles' : 'post';
	if ( isset( $cache[ $post_type ] ) ) {
		return $cache[ $post_type ];
	}

	$ids = get_posts(
		array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => -1,
			'fields'              => 'ids',
			'orderby'             => 'date',
			'order'               => 'DESC',
			'meta_key'            => 'dobolink_pinned',
			'meta_value'          => '1',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	$cache[ $post_type ] = array_map( 'intval', $ids );
	return $cache[ $post_type ];
}

/**
 * 一覧クエリで、ピン止めした記事を公開日より前に出す。
 */
function dobolink_flag_pinned_query( $query, $post_type ) {
	$ids = dobolink_pinned_ids( $post_type );
	if ( $ids ) {
		$query->set( 'dobolink_pin_ids', $ids );
	}
}

function dobolink_pinned_list_args( $args ) {
	$post_type = isset( $args['post_type'] ) ? $args['post_type'] : 'post';
	if ( is_array( $post_type ) ) {
		$post_type = reset( $post_type );
	}
	$ids = dobolink_pinned_ids( $post_type );
	if ( $ids ) {
		$args['dobolink_pin_ids'] = $ids;
	}
	return $args;
}

function dobolink_posts_clauses_pin( $clauses, $query ) {
	$ids = $query->get( 'dobolink_pin_ids' );
	if ( ! is_array( $ids ) || ! $ids ) {
		return $clauses;
	}

	$ids = array_values( array_filter( array_map( 'intval', $ids ) ) );
	if ( ! $ids ) {
		return $clauses;
	}

	global $wpdb;
	$list = implode( ',', $ids );
	$clauses['orderby'] = "CASE WHEN {$wpdb->posts}.ID IN ({$list}) THEN 0 ELSE 1 END ASC, {$wpdb->posts}.post_date DESC, {$wpdb->posts}.ID DESC";
	return $clauses;
}
add_filter( 'posts_clauses', 'dobolink_posts_clauses_pin', 10, 2 );

function dobolink_article_loop() {
	if ( have_posts() ) {
		echo '<ul class="article-list">';
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/card', 'article' );
		}
		echo '</ul>';
		dobolink_pagination();
		return;
	}
	echo '<p class="archive-empty">記事はまだありません。</p>';
}

/**
 * アイキャッチは、WordPress が作った切り抜きや縮小ではなく、アップロード時のファイルを返す。
 */
function dobolink_featured_image_url( $post = 0 ) {
	if ( $post instanceof WP_Post ) {
		$post_id = (int) $post->ID;
	} else {
		$post_id = $post ? (int) $post : (int) get_the_ID();
	}
	if ( ! $post_id ) {
		return '';
	}

	$attachment_id = (int) get_post_thumbnail_id( $post_id );
	if ( ! $attachment_id ) {
		return '';
	}

	return dobolink_attachment_upload_url( $attachment_id );
}

/**
 * 添付ファイルの、アップロード時点の画像 URL。
 * 大きい画像の自動縮小より前のファイルを優先し、編集画面で切り抜く前の控えがあればそれを使う。
 */
function dobolink_attachment_upload_url( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}

	$meta = wp_get_attachment_metadata( $attachment_id );
	if ( is_array( $meta ) && ! empty( $meta['original_image'] ) ) {
		$url = wp_get_original_image_url( $attachment_id );
		if ( $url ) {
			return $url;
		}
	}

	$backup = get_post_meta( $attachment_id, '_wp_attachment_backup_sizes', true );
	if ( is_array( $backup ) && ! empty( $backup['full-orig']['file'] ) ) {
		$url = dobolink_attachment_sibling_url( $attachment_id, $backup['full-orig']['file'] );
		if ( $url ) {
			return $url;
		}
	}

	$url = wp_get_attachment_url( $attachment_id );
	return $url ? $url : '';
}

/**
 * 添付ファイルの、アップロード時点の画像パス。
 */
function dobolink_attachment_upload_path( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}

	$meta = wp_get_attachment_metadata( $attachment_id );
	if ( is_array( $meta ) && ! empty( $meta['original_image'] ) ) {
		$path = wp_get_original_image_path( $attachment_id );
		if ( $path && file_exists( $path ) ) {
			return $path;
		}
	}

	$backup = get_post_meta( $attachment_id, '_wp_attachment_backup_sizes', true );
	if ( is_array( $backup ) && ! empty( $backup['full-orig']['file'] ) ) {
		$file = get_attached_file( $attachment_id );
		if ( $file ) {
			$sibling = path_join( dirname( $file ), wp_basename( $backup['full-orig']['file'] ) );
			if ( file_exists( $sibling ) ) {
				return $sibling;
			}
		}
	}

	$path = get_attached_file( $attachment_id );
	return ( $path && file_exists( $path ) ) ? $path : '';
}

function dobolink_attachment_sibling_url( $attachment_id, $filename ) {
	$filename = wp_basename( (string) $filename );
	$file     = get_attached_file( $attachment_id );
	if ( $filename === '' || ! $file ) {
		return '';
	}

	$sibling = wp_normalize_path( path_join( dirname( $file ), $filename ) );
	if ( ! file_exists( $sibling ) ) {
		return '';
	}

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) || empty( $uploads['baseurl'] ) ) {
		return '';
	}

	$basedir = wp_normalize_path( untrailingslashit( $uploads['basedir'] ) );
	if ( strpos( $sibling, $basedir . '/' ) !== 0 ) {
		return '';
	}

	$relative = substr( $sibling, strlen( $basedir ) + 1 );
	return $uploads['baseurl'] . '/' . $relative;
}

/**
 * アップロード配下のファイルパスを URL にする。
 */
function dobolink_upload_path_url( $path ) {
	$path = wp_normalize_path( (string) $path );
	if ( $path === '' || ! file_exists( $path ) ) {
		return '';
	}

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) || empty( $uploads['baseurl'] ) ) {
		return '';
	}

	$basedir = wp_normalize_path( untrailingslashit( $uploads['basedir'] ) );
	if ( strpos( $path, $basedir . '/' ) !== 0 ) {
		return '';
	}

	$relative = substr( $path, strlen( $basedir ) + 1 );
	return $uploads['baseurl'] . '/' . $relative;
}

/**
 * トップの記事写真枠。表示はおよそ 464×298。Retina とホバー拡大を見て 1200×772 を覆う解像度にする。
 */
function dobolink_home_article_cover_size() {
	return array( 1200, 772 );
}

/**
 * 画像を、指定枠を覆える大きさまで縦横比を保って縮小する。切り抜きはしない。
 * すでに枠より小さいときは、元ファイルのまま返す。
 */
function dobolink_resize_image_to_cover( $source_path, $cover_width, $cover_height, $dest_path ) {
	$source_path  = (string) $source_path;
	$dest_path    = (string) $dest_path;
	$cover_width  = (int) $cover_width;
	$cover_height = (int) $cover_height;
	if ( $source_path === '' || ! file_exists( $source_path ) || $cover_width < 1 || $cover_height < 1 ) {
		return false;
	}

	$size = wp_getimagesize( $source_path );
	if ( ! is_array( $size ) || empty( $size[0] ) || empty( $size[1] ) ) {
		return false;
	}

	$src_width  = (int) $size[0];
	$src_height = (int) $size[1];
	$scale      = max( $cover_width / $src_width, $cover_height / $src_height );
	if ( $scale >= 1 ) {
		return array(
			'path'   => $source_path,
			'width'  => $src_width,
			'height' => $src_height,
		);
	}

	$dst_width  = max( 1, (int) round( $src_width * $scale ) );
	$dst_height = max( 1, (int) round( $src_height * $scale ) );

	if ( file_exists( $dest_path ) ) {
		$dest_size = wp_getimagesize( $dest_path );
		if ( is_array( $dest_size ) && (int) $dest_size[0] === $dst_width && (int) $dest_size[1] === $dst_height ) {
			return array(
				'path'   => $dest_path,
				'width'  => $dst_width,
				'height' => $dst_height,
			);
		}
	}

	$editor = wp_get_image_editor( $source_path );
	if ( is_wp_error( $editor ) ) {
		return false;
	}
	if ( method_exists( $editor, 'maybe_exif_rotate' ) ) {
		$editor->maybe_exif_rotate();
		$rotated = $editor->get_size();
		if ( is_array( $rotated ) && ! empty( $rotated['width'] ) && ! empty( $rotated['height'] ) ) {
			$src_width  = (int) $rotated['width'];
			$src_height = (int) $rotated['height'];
			$scale      = max( $cover_width / $src_width, $cover_height / $src_height );
			if ( $scale >= 1 ) {
				return array(
					'path'   => $source_path,
					'width'  => $src_width,
					'height' => $src_height,
				);
			}
			$dst_width  = max( 1, (int) round( $src_width * $scale ) );
			$dst_height = max( 1, (int) round( $src_height * $scale ) );
		}
	}

	$editor->set_quality( 82 );
	$resized = $editor->resize( $dst_width, $dst_height, false );
	if ( is_wp_error( $resized ) ) {
		return false;
	}

	$saved = $editor->save( $dest_path );
	if ( is_wp_error( $saved ) || empty( $saved['path'] ) ) {
		return false;
	}

	return array(
		'path'   => $saved['path'],
		'width'  => isset( $saved['width'] ) ? (int) $saved['width'] : $dst_width,
		'height' => isset( $saved['height'] ) ? (int) $saved['height'] : $dst_height,
	);
}

/**
 * トップの記事写真用。アップロード時のアイキャッチを、表示枠に合う解像度へ下げて返す。
 */
function dobolink_home_article_image( $post = 0 ) {
	$fallback = array(
		'url'    => dobolink_uri( 'images/article-hero-home.jpg' ),
		'width'  => 1323,
		'height' => 772,
	);

	if ( $post instanceof WP_Post ) {
		$post_id = (int) $post->ID;
	} else {
		$post_id = $post ? (int) $post : (int) get_the_ID();
	}
	if ( ! $post_id ) {
		return $fallback;
	}

	$attachment_id = (int) get_post_thumbnail_id( $post_id );
	if ( ! $attachment_id ) {
		return $fallback;
	}

	$source_path = dobolink_attachment_upload_path( $attachment_id );
	$source_url  = dobolink_attachment_upload_url( $attachment_id );
	if ( $source_path === '' || $source_url === '' ) {
		return $fallback;
	}

	$mime = (string) get_post_mime_type( $attachment_id );
	if ( $mime === 'image/gif' ) {
		$size = wp_getimagesize( $source_path );
		return array(
			'url'    => $source_url,
			'width'  => ( is_array( $size ) && ! empty( $size[0] ) ) ? (int) $size[0] : 1200,
			'height' => ( is_array( $size ) && ! empty( $size[1] ) ) ? (int) $size[1] : 772,
		);
	}

	list( $cover_width, $cover_height ) = dobolink_home_article_cover_size();
	$info                               = pathinfo( $source_path );
	$extension                          = isset( $info['extension'] ) ? strtolower( $info['extension'] ) : 'jpg';
	$source_mtime                       = (int) filemtime( $source_path );
	$dest_name                          = $info['filename'] . '-home-article-' . $cover_width . 'x' . $cover_height . '-' . $source_mtime . '.' . $extension;
	$dest_path                          = path_join( dirname( $source_path ), $dest_name );

	$resized = dobolink_resize_image_to_cover( $source_path, $cover_width, $cover_height, $dest_path );
	if ( ! is_array( $resized ) ) {
		$size = wp_getimagesize( $source_path );
		return array(
			'url'    => $source_url,
			'width'  => ( is_array( $size ) && ! empty( $size[0] ) ) ? (int) $size[0] : 1200,
			'height' => ( is_array( $size ) && ! empty( $size[1] ) ) ? (int) $size[1] : 772,
		);
	}

	$url = ( wp_normalize_path( $resized['path'] ) === wp_normalize_path( $source_path ) )
		? $source_url
		: dobolink_upload_path_url( $resized['path'] );
	if ( $url === '' ) {
		$url = $source_url;
	}

	return array(
		'url'    => $url,
		'width'  => (int) $resized['width'],
		'height' => (int) $resized['height'],
	);
}

function dobolink_the_featured_image( $post = 0, $attr = array() ) {
	$url = dobolink_featured_image_url( $post );
	if ( $url === '' ) {
		return;
	}

	$class = isset( $attr['class'] ) ? (string) $attr['class'] : '';
	$alt   = isset( $attr['alt'] ) ? (string) $attr['alt'] : '';
	printf(
		'<img src="%1$s" alt="%2$s"%3$s />',
		esc_url( $url ),
		esc_attr( $alt ),
		$class !== '' ? ' class="' . esc_attr( $class ) . '"' : ''
	);
}

function dobolink_pickup_slides() {
	if ( ! is_front_page() ) {
		return array();
	}

	$query  = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 6,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);
	$slides = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$image = dobolink_featured_image_url();
			if ( ! $image ) {
				$image = dobolink_uri( 'images/article-hero.jpg' );
			}
			$slides[] = array(
				'title' => get_the_title(),
				'text'  => dobolink_article_description(),
				'date'  => get_the_date( 'Y.m.d' ),
				'image' => $image,
				'alt'   => get_the_title(),
				'focus' => 'center center',
				'url'   => get_permalink(),
			);
		}
		wp_reset_postdata();
	}

	if ( ! $slides ) {
		$slides[] = array(
			'title' => '土木を、もっとおもしろく。',
			'text'  => '技術、現場、歴史。土木の価値を、選び、編み、届けます。',
			'date'  => '',
			'image' => dobolink_uri( 'images/article-hero.jpg' ),
			'alt'   => '',
			'focus' => 'center center',
		);
	}

	return $slides;
}

/**
 * タイトルの表示幅を、半角1・全角2で数える。
 */
function dobolink_title_halfwidth_length( $title ) {
	$title = (string) $title;
	if ( function_exists( 'mb_strwidth' ) ) {
		return (int) mb_strwidth( $title, 'UTF-8' );
	}

	$length = 0;
	$chars  = preg_split( '//u', $title, -1, PREG_SPLIT_NO_EMPTY );
	if ( ! is_array( $chars ) ) {
		return strlen( $title );
	}

	foreach ( $chars as $char ) {
		$length += ( strlen( $char ) === 1 ) ? 1 : 2;
	}

	return $length;
}

/**
 * 書籍タイトルを、半角換算10文字ごとに半角スペース位置で分ける。
 * 10文字以内に収まる語は同じ行に残す。連続する半角スペースは1つにまとめ、前後の空白は除く。
 */
function dobolink_title_pc_break_lines( $title, $limit = 10 ) {
	$title = trim( (string) $title );
	if ( $title === '' ) {
		return array();
	}

	$paragraphs = preg_split( '/\R/u', $title );
	$lines      = array();

	foreach ( $paragraphs as $paragraph ) {
		$paragraph = trim( preg_replace( '/ +/', ' ', $paragraph ) );
		if ( $paragraph === '' ) {
			continue;
		}

		$words   = explode( ' ', $paragraph );
		$current = '';

		foreach ( $words as $word ) {
			if ( $current === '' ) {
				$current = $word;
				continue;
			}

			$candidate = $current . ' ' . $word;
			if ( dobolink_title_halfwidth_length( $candidate ) <= $limit ) {
				$current = $candidate;
			} else {
				$lines[] = $current;
				$current = $word;
			}
		}

		if ( $current !== '' ) {
			$lines[] = $current;
		}
	}

	return $lines;
}

/**
 * 書籍タイトルを、PC幅だけで半角換算10文字ごとに改行する。
 */
function dobolink_title_pc_breaks( $title ) {
	$lines = dobolink_title_pc_break_lines( $title );
	if ( ! $lines ) {
		return '';
	}

	$html = implode(
		'<br class="br-pc"><span class="br-sp" aria-hidden="true"> </span>',
		array_map( 'esc_html', $lines )
	);

	return wp_kses(
		$html,
		array(
			'br'   => array(
				'class' => true,
			),
			'span' => array(
				'class'       => true,
				'aria-hidden' => true,
			),
		)
	);
}

function dobolink_arrow( $file, $class ) {
	printf(
		'<img class="%1$s" src="%2$s" alt="" width="16" height="18" />',
		esc_attr( $class ),
		esc_url( dobolink_uri( 'images/' . $file ) )
	);
}
