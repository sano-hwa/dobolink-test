<?php
/**
 * 土木ラボの記事、書籍、動画のカスタム投稿。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_register_post_types() {
	register_post_type(
		'articles',
		array(
			'labels'       => array(
				'name'               => '土木ラボ記事',
				'singular_name'      => '土木ラボ記事',
				'add_new'            => '新規追加',
				'add_new_item'       => '土木ラボ記事を追加',
				'edit_item'          => '土木ラボ記事を編集',
				'new_item'           => '新しい土木ラボ記事',
				'view_item'          => '土木ラボ記事を表示',
				'search_items'       => '土木ラボ記事を検索',
				'not_found'          => '土木ラボ記事はありません',
				'not_found_in_trash' => 'ゴミ箱に土木ラボ記事はありません',
				'all_items'          => '土木ラボ記事一覧',
				'menu_name'          => '土木ラボ記事',
				'name_admin_bar'     => '土木ラボ記事',
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => 'dobokulab/articles',
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'menu_position'=> 7,
			'rewrite'      => array(
				'slug'       => 'dobokulab/articles',
				'with_front' => false,
			),
			'taxonomies'   => array( 'category', 'post_tag' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
		)
	);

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
				'name'               => '土木ラボ動画',
				'singular_name'      => '土木ラボ動画',
				'add_new'            => '新規追加',
				'add_new_item'       => '土木ラボ動画を追加',
				'edit_item'          => '土木ラボ動画を編集',
				'new_item'           => '新しい土木ラボ動画',
				'search_items'       => '土木ラボ動画を検索',
				'not_found'          => '土木ラボ動画はありません',
				'not_found_in_trash' => 'ゴミ箱に土木ラボ動画はありません',
				'all_items'          => '土木ラボ動画一覧',
				'menu_name'          => '土木ラボ動画',
				'name_admin_bar'     => '土木ラボ動画',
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

function dobolink_post_labels( $labels ) {
	$labels->name                  = 'ドボリンク記事';
	$labels->singular_name         = 'ドボリンク記事';
	$labels->menu_name             = 'ドボリンク記事';
	$labels->name_admin_bar        = 'ドボリンク記事';
	$labels->all_items             = 'ドボリンク記事一覧';
	$labels->add_new               = '新規追加';
	$labels->add_new_item          = 'ドボリンク記事を追加';
	$labels->edit_item             = 'ドボリンク記事を編集';
	$labels->new_item              = '新しいドボリンク記事';
	$labels->view_item             = 'ドボリンク記事を表示';
	$labels->view_items            = 'ドボリンク記事を表示';
	$labels->search_items          = 'ドボリンク記事を検索';
	$labels->not_found             = 'ドボリンク記事はありません';
	$labels->not_found_in_trash    = 'ゴミ箱にドボリンク記事はありません';
	$labels->archives              = 'ドボリンク記事';
	$labels->attributes            = 'ドボリンク記事の属性';
	$labels->insert_into_item      = 'ドボリンク記事に挿入';
	$labels->uploaded_to_this_item = 'このドボリンク記事へのアップロード';
	$labels->filter_items_list     = 'ドボリンク記事を絞り込み';
	$labels->items_list_navigation = 'ドボリンク記事リストナビゲーション';
	$labels->items_list            = 'ドボリンク記事リスト';
	$labels->item_published        = 'ドボリンク記事を公開しました。';
	$labels->item_published_privately = 'ドボリンク記事を限定公開しました。';
	$labels->item_reverted_to_draft   = 'ドボリンク記事を下書きに戻しました。';
	$labels->item_scheduled        = 'ドボリンク記事を予約しました。';
	$labels->item_updated          = 'ドボリンク記事を更新しました。';
	return $labels;
}
add_filter( 'post_type_labels_post', 'dobolink_post_labels' );

function dobolink_publication_editor_hint( $post ) {
	if ( $post->post_type !== 'publications' ) {
		return;
	}
	echo '<p class="description">タイトルが書名、抜粋が一覧カードの補足（号・価格など）、本文が最新号の紹介文、アイキャッチが表紙です。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_publication_editor_hint' );

function dobolink_post_editor_hint( $post ) {
	if ( $post->post_type === 'post' ) {
		echo '<p class="description">ドボリンク記事は /articles/ に出ます。抜粋は詳細ページのリード文、アイキャッチは一覧と冒頭の画像です。</p>';
		return;
	}
	if ( $post->post_type === 'articles' ) {
		echo '<p class="description">この記事は /dobokulab/articles/ に出ます。抜粋は詳細ページのリード文、アイキャッチは一覧と冒頭の画像です。</p>';
	}
}
add_action( 'edit_form_after_title', 'dobolink_post_editor_hint' );
