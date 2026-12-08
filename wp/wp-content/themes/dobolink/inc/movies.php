<?php
/**
 * 動画は YouTube URL だけを追加項目にする。詳細ページは作らない。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_movies_disable_block_editor( $use, $post_type ) {
	if ( $post_type === 'movies' ) {
		return false;
	}
	return $use;
}
add_filter( 'use_block_editor_for_post_type', 'dobolink_movies_disable_block_editor', 10, 2 );

function dobolink_movies_title_placeholder( $title, $post ) {
	if ( $post->post_type === 'movies' ) {
		return '一覧カードに表示するテキスト';
	}
	return $title;
}
add_filter( 'enter_title_here', 'dobolink_movies_title_placeholder', 10, 2 );

function dobolink_movies_meta_box() {
	add_meta_box(
		'dobolink_youtube',
		'YouTubeのURL',
		'dobolink_movies_meta_box_html',
		'movies',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_movies', 'dobolink_movies_meta_box' );

function dobolink_movies_remove_boxes() {
	remove_meta_box( 'slugdiv', 'movies', 'normal' );
	remove_meta_box( 'commentstatusdiv', 'movies', 'normal' );
	remove_meta_box( 'commentsdiv', 'movies', 'normal' );
	remove_meta_box( 'authordiv', 'movies', 'normal' );
	remove_meta_box( 'revisionsdiv', 'movies', 'normal' );
	remove_meta_box( 'trackbacksdiv', 'movies', 'normal' );
}
add_action( 'add_meta_boxes_movies', 'dobolink_movies_remove_boxes' );

function dobolink_movies_meta_box_html( $post ) {
	$url = get_post_meta( $post->ID, 'youtube_url', true );
	wp_nonce_field( 'dobolink_youtube_save', 'dobolink_youtube_nonce' );
	?>
	<p>
		<label for="dobolink-youtube-url" class="screen-reader-text">YouTubeのURL</label>
		<input id="dobolink-youtube-url" name="dobolink_youtube_url" type="url" class="widefat" value="<?php echo esc_attr( $url ); ?>" placeholder="https://www.youtube.com/watch?v=..." />
	</p>
	<p class="description">共有URL、短縮URL（youtu.be）、埋め込みURLのいずれも使えます。一覧にはサムネイルを表示し、カードから YouTube を新しいタブで開きます。カードの文言は上のタイトルです。</p>
	<?php
}

function dobolink_movies_save( $post_id ) {
	if ( ! isset( $_POST['dobolink_youtube_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_youtube_nonce'] ) ), 'dobolink_youtube_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url = isset( $_POST['dobolink_youtube_url'] ) ? esc_url_raw( wp_unslash( $_POST['dobolink_youtube_url'] ) ) : '';
	if ( $url === '' ) {
		delete_post_meta( $post_id, 'youtube_url' );
		return;
	}
	update_post_meta( $post_id, 'youtube_url', $url );
}
add_action( 'save_post_movies', 'dobolink_movies_save' );

function dobolink_movies_columns( $columns ) {
	$next = array();
	foreach ( $columns as $key => $label ) {
		$next[ $key ] = $label;
		if ( $key === 'title' ) {
			$next['youtube_url'] = 'YouTubeのURL';
		}
	}
	return $next;
}
add_filter( 'manage_movies_posts_columns', 'dobolink_movies_columns' );

function dobolink_movies_column( $column, $post_id ) {
	if ( $column !== 'youtube_url' ) {
		return;
	}
	$url = get_post_meta( $post_id, 'youtube_url', true );
	if ( ! $url ) {
		echo '—';
		return;
	}
	echo esc_html( $url );
	if ( ! dobolink_youtube_id( $url ) ) {
		echo '<br><span style="color:#b32d2e;">URLを確認してください</span>';
	}
}
add_action( 'manage_movies_posts_custom_column', 'dobolink_movies_column', 10, 2 );

function dobolink_movies_redirect_single() {
	if ( is_singular( 'movies' ) ) {
		wp_safe_redirect( dobolink_movies_url(), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'dobolink_movies_redirect_single' );
