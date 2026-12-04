<?php
/**
 * 書籍と動画のカスタム投稿。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_register_post_types() {
	register_post_type(
		'publications',
		array(
			'labels'       => array(
				'name'               => '書籍',
				'singular_name'      => '書籍',
				'add_new'            => '新規追加',
				'add_new_item'       => '書籍を追加',
				'edit_item'          => '書籍を編集',
				'new_item'           => '新しい書籍',
				'view_item'          => '書籍を表示',
				'search_items'       => '書籍を検索',
				'not_found'          => '書籍はありません',
				'not_found_in_trash' => 'ゴミ箱に書籍はありません',
				'menu_name'          => '書籍',
				'featured_image'     => '表紙画像',
				'set_featured_image' => '表紙画像を設定',
				'remove_featured_image' => '表紙画像を削除',
				'use_featured_image' => '表紙画像として使用',
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => 'publications',
			'menu_icon'    => 'dashicons-book',
			'menu_position'=> 5,
			'rewrite'      => array(
				'slug'       => 'publications',
				'with_front' => false,
			),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	register_post_type(
		'movies',
		array(
			'labels'             => array(
				'name'               => '動画',
				'singular_name'      => '動画',
				'add_new'            => '新規追加',
				'add_new_item'       => '動画を追加',
				'edit_item'          => '動画を編集',
				'new_item'           => '新しい動画',
				'search_items'       => '動画を検索',
				'not_found'          => '動画はありません',
				'not_found_in_trash' => 'ゴミ箱に動画はありません',
				'menu_name'          => '動画',
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => false,
			'publicly_queryable' => true,
			'exclude_from_search'=> true,
			'has_archive'        => 'dobokulab/movies',
			'menu_icon'          => 'dashicons-video-alt3',
			'menu_position'      => 6,
			'rewrite'            => array(
				'slug'       => 'dobokulab/movies',
				'with_front' => false,
			),
			'supports'           => array( 'title' ),
		)
	);
}
add_action( 'init', 'dobolink_register_post_types' );

function dobolink_publication_editor_hint( $post ) {
	if ( $post->post_type !== 'publications' ) {
		return;
	}
	echo '<p class="description">タイトルが書名、抜粋が一覧カードの補足（号・価格など）、本文が最新号の紹介文、アイキャッチが表紙です。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_publication_editor_hint' );

function dobolink_post_editor_hint( $post ) {
	if ( $post->post_type !== 'post' ) {
		return;
	}
	echo '<p class="description">カテゴリー「記事」は /articles/ 、「土木ラボ」は /dobokulab/articles/ に出ます。土木ラボの記事は「土木ラボ」を選んでください。抜粋は詳細ページのリード文、アイキャッチは一覧と冒頭の画像です。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_post_editor_hint' );
