<?php
/**
 * テーマの初期設定、固定ページ、スタイルとスクリプト。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_body_class( $classes ) {
	if ( is_singular( 'articles' ) ) {
		$classes[] = 'is-lab-article';
	} elseif ( is_singular( 'post' ) ) {
		$classes[] = 'is-dobolink-article';
	}
	return $classes;
}
add_filter( 'body_class', 'dobolink_body_class' );

function dobolink_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'dobolink_setup' );

function dobolink_resource_hints( $urls, $relation ) {
	if ( $relation === 'preconnect' ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'dobolink_resource_hints', 10, 2 );

function dobolink_enqueue() {
	wp_enqueue_style(
		'dobolink-fonts',
		'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;700&family=Noto+Sans+JP:wght@400;500;700;900&family=WDXL+Lubrifont+JP+N&family=Zen+Maru+Gothic:wght@700;900&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'dobolink',
		dobolink_uri( 'css/style.css' ),
		array( 'dobolink-fonts' ),
		dobolink_asset_version( 'css/style.css' )
	);
	wp_enqueue_script(
		'dobolink-main',
		dobolink_uri( 'js/main.js' ),
		array(),
		dobolink_asset_version( 'js/main.js' ),
		true
	);
	wp_add_inline_script(
		'dobolink-main',
		'window.DOBOLINK = ' . wp_json_encode(
			array(
				'pickup' => dobolink_pickup_slides(),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'dobolink_enqueue' );

function dobolink_noscript_css() {
	echo "<noscript><style>.reveal{opacity:1 !important;transform:none !important}</style></noscript>\n";
}
add_action( 'wp_head', 'dobolink_noscript_css', 20 );

/**
 * /lab/ 配下だけ、土木ラボ用のファビコンに差し替える。
 * それ以外のページは管理画面のサイトアイコンのまま。
 */
function dobolink_lab_favicon() {
	if ( ! dobolink_is_lab_view() ) {
		return;
	}

	remove_action( 'wp_head', 'wp_site_icon', 99 );

	$url = esc_url( dobolink_uri( 'images/favicon-lab.png' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" />' . "\n", $url );
	printf( '<link rel="icon" href="%s" sizes="192x192" />' . "\n", $url );
	printf( '<link rel="apple-touch-icon" href="%s" />' . "\n", $url );
}
add_action( 'wp_head', 'dobolink_lab_favicon', 1 );

function dobolink_ensure_pages() {
	$pages = array(
		'about'     => array(
			'title'    => 'DOBOLINKとは',
			'template' => 'page-about.php',
		),
		'terms'     => array(
			'title'    => '利用規約',
			'template' => 'page-terms.php',
		),
		'ad'        => array(
			'title'        => 'メディア掲載について',
			'template'     => 'page-ad.php',
			'former_slugs' => array( 'publish' ),
		),
		'lab'       => array(
			'title'        => '教えて！みんなの土木ラボ',
			'template'     => 'page-dobokulab.php',
			'former_slugs' => array( 'dobokulab' ),
		),
	);

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing && ! empty( $page['former_slugs'] ) ) {
			foreach ( $page['former_slugs'] as $former_slug ) {
				$former = get_page_by_path( $former_slug );
				if ( ! $former ) {
					continue;
				}
				$updated = wp_update_post(
					array(
						'ID'        => $former->ID,
						'post_name' => $slug,
					),
					true
				);
				if ( ! is_wp_error( $updated ) ) {
					$existing = get_post( $former->ID );
				}
				break;
			}
		}
		if ( $existing ) {
			$current = get_page_template_slug( $existing->ID );
			if ( $current === '' || ( $slug === 'ad' && $current === 'page-publish.php' ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $page['template'] );
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'  => $page['title'],
				'post_name'   => $slug,
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		}
	}
}

function dobolink_install() {
	dobolink_ensure_pages();
	$default = get_category( (int) get_option( 'default_category' ) );
	if ( $default && $default->slug === 'articles' ) {
		$uncategorized = get_category_by_slug( 'uncategorized' );
		if ( $uncategorized ) {
			update_option( 'default_category', (int) $uncategorized->term_id );
		}
	}
	if ( get_option( 'permalink_structure' ) === '' ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules( false );
	update_option( 'dobolink_rewrite_version', DOBOLINK_REWRITE_VERSION );
}

function dobolink_after_switch() {
	dobolink_register_post_types();
	dobolink_register_rewrites();
	dobolink_install();
}
add_action( 'after_switch_theme', 'dobolink_after_switch' );

function dobolink_maybe_install() {
	if ( get_option( 'dobolink_rewrite_version' ) === DOBOLINK_REWRITE_VERSION ) {
		return;
	}
	dobolink_install();
}
add_action( 'init', 'dobolink_maybe_install', 99 );
