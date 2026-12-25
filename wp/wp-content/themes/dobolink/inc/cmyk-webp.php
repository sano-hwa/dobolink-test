<?php
/**
 * CMYK 画像は Converter for Media の WebP / AVIF 変換から外す。
 * アップロードファイル自体は書き換えない。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * JPEG が CMYK かどうか。Imagick は使わない。
 */
function dobolink_image_is_cmyk( $path ) {
	$path = (string) $path;
	if ( $path === '' || ! is_file( $path ) || ! is_readable( $path ) ) {
		return false;
	}

	$size = wp_getimagesize( $path );
	if ( ! is_array( $size ) || empty( $size['mime'] ) || $size['mime'] !== 'image/jpeg' ) {
		return false;
	}

	return isset( $size['channels'] ) && (int) $size['channels'] === 4;
}

/**
 * Converter for Media の出力ルート。
 */
function dobolink_webp_output_root() {
	$filtered = apply_filters( 'webpc_dir_path', '', 'webp' );
	if ( is_string( $filtered ) && $filtered !== '' ) {
		return wp_normalize_path( untrailingslashit( $filtered ) );
	}

	return wp_normalize_path( untrailingslashit( WP_CONTENT_DIR ) . '/uploads-webpc' );
}

/**
 * 変換済みファイルの想定パス。
 * プラグインは wp-content からの相対パスを uploads-webpc 配下へ写し、
 * 元ファイル名の後ろに .webp / .avif を付ける。
 */
function dobolink_converted_image_paths( $source_path ) {
	$source  = wp_normalize_path( (string) $source_path );
	$content = wp_normalize_path( untrailingslashit( WP_CONTENT_DIR ) );
	if ( $source === '' || strpos( $source, $content . '/' ) !== 0 ) {
		return array();
	}

	$relative  = ltrim( substr( $source, strlen( $content ) ), '/' );
	$converted = dobolink_webp_output_root() . '/' . $relative;

	return array(
		$converted . '.webp',
		$converted . '.avif',
	);
}

/**
 * CMYK 画像に残っている WebP / AVIF を消す。元の JPEG は触らない。
 */
function dobolink_delete_converted_image_copies( $source_path ) {
	foreach ( dobolink_converted_image_paths( $source_path ) as $converted ) {
		if ( is_file( $converted ) ) {
			wp_delete_file( $converted );
		}
	}
}

/**
 * CMYK なら Converter for Media の変換対象から外す。
 */
function dobolink_skip_cmyk_webp_conversion( $status, $file_name, $server_path ) {
	unset( $file_name );

	if ( ! $status ) {
		return false;
	}

	$path = (string) $server_path;
	if ( ! dobolink_image_is_cmyk( $path ) ) {
		return $status;
	}

	dobolink_delete_converted_image_copies( $path );
	return false;
}
add_filter( 'webpc_supported_source_file', 'dobolink_skip_cmyk_webp_conversion', 10, 3 );

/**
 * アップロード直後の変換キューから CMYK を外す。
 */
function dobolink_skip_cmyk_attachment_paths( $paths, $attachment_id ) {
	unset( $attachment_id );

	if ( ! is_array( $paths ) ) {
		return $paths;
	}

	$kept = array();
	foreach ( $paths as $path ) {
		if ( dobolink_image_is_cmyk( $path ) ) {
			dobolink_delete_converted_image_copies( $path );
			continue;
		}
		$kept[] = $path;
	}

	return $kept;
}
add_filter( 'webpc_attachment_paths', 'dobolink_skip_cmyk_attachment_paths', 10, 2 );

/**
 * 変換が走ってしまった場合も、CMYK の変換ファイルは残さない。
 */
function dobolink_delete_cmyk_converted_output( $output_path, $source_path ) {
	if ( ! dobolink_image_is_cmyk( $source_path ) ) {
		return;
	}

	if ( is_string( $output_path ) && is_file( $output_path ) ) {
		wp_delete_file( $output_path );
	}

	dobolink_delete_converted_image_copies( $source_path );
}
add_action( 'webpc_after_conversion', 'dobolink_delete_cmyk_converted_output', 10, 2 );

/**
 * すでに作られた CMYK 用の WebP / AVIF を一度だけ消す。
 * 変換を止めても、残っている変換ファイルがあると配信が切り替わらない。
 */
function dobolink_cleanup_cmyk_converted_images() {
	if ( get_option( 'dobolink_cmyk_webp_skip' ) === '1' ) {
		return;
	}

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) || ! is_dir( $uploads['basedir'] ) ) {
		return;
	}

	$basedir = wp_normalize_path( untrailingslashit( $uploads['basedir'] ) );

	try {
		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $basedir, FilesystemIterator::SKIP_DOTS )
		);
	} catch ( Exception $e ) {
		return;
	}

	foreach ( $iterator as $file ) {
		if ( ! $file->isFile() ) {
			continue;
		}
		$path = $file->getPathname();
		$ext  = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		if ( $ext !== 'jpg' && $ext !== 'jpeg' ) {
			continue;
		}
		if ( dobolink_image_is_cmyk( $path ) ) {
			dobolink_delete_converted_image_copies( $path );
		}
	}

	update_option( 'dobolink_cmyk_webp_skip', '1', false );
}
add_action( 'init', 'dobolink_cleanup_cmyk_converted_images', 20 );
