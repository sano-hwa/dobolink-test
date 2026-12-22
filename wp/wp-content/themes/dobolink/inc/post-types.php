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
			'has_archive'  => 'lab/articles',
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'menu_position'=> 7,
			'rewrite'      => array(
				'slug'       => 'lab/articles',
				'with_front' => false,
			),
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
				'name'               => '動画一覧',
				'singular_name'      => '動画一覧',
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
			'has_archive'        => 'lab/movies',
			'menu_icon'          => 'dashicons-video-alt3',
			'menu_position'      => 6,
			'rewrite'            => array(
				'slug'       => 'lab/movies',
				'with_front' => false,
			),
			'supports'           => array( 'title' ),
		)
	);

	dobolink_register_article_taxonomies();
}
add_action( 'init', 'dobolink_register_post_types' );

/**
 * 土木ラボ記事だけのカテゴリーとタグ。
 * ドボリンク記事は組み込みの category / post_tag を使う。
 */
function dobolink_register_article_taxonomies() {
	unregister_taxonomy_for_object_type( 'category', 'articles' );
	unregister_taxonomy_for_object_type( 'post_tag', 'articles' );

	register_taxonomy(
		'lab_category',
		array( 'articles' ),
		array(
			'labels'            => array(
				'name'              => 'カテゴリー',
				'singular_name'     => 'カテゴリー',
				'menu_name'         => 'カテゴリー',
				'all_items'         => 'カテゴリー一覧',
				'edit_item'         => 'カテゴリーを編集',
				'view_item'         => 'カテゴリーを表示',
				'update_item'       => 'カテゴリーを更新',
				'add_new_item'      => '新規カテゴリーを追加',
				'new_item_name'     => '新しいカテゴリー名',
				'search_items'      => 'カテゴリーを検索',
				'not_found'         => 'カテゴリーはありません',
				'parent_item'       => '親カテゴリー',
				'parent_item_colon' => '親カテゴリー:',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'lab/articles/category',
				'with_front'   => false,
				'hierarchical' => false,
			),
		)
	);

	register_taxonomy(
		'lab_tag',
		array( 'articles' ),
		array(
			'labels'            => array(
				'name'                       => 'タグ',
				'singular_name'              => 'タグ',
				'menu_name'                  => 'タグ',
				'all_items'                  => 'タグ一覧',
				'edit_item'                  => 'タグを編集',
				'view_item'                  => 'タグを表示',
				'update_item'                => 'タグを更新',
				'add_new_item'               => '新規タグを追加',
				'new_item_name'              => '新しいタグ名',
				'search_items'               => 'タグを検索',
				'not_found'                  => 'タグはありません',
				'separate_items_with_commas' => 'タグはコンマで区切ってください',
				'add_or_remove_items'        => 'タグの追加・削除',
				'choose_from_most_used'      => 'よく使うタグから選択',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'lab/articles/tag',
				'with_front' => false,
			),
		)
	);
}

/**
 * 共有していたカテゴリーとタグを土木ラボ記事側へ移す。未分類だけ残す。
 */
function dobolink_maybe_split_taxonomies() {
	if ( wp_installing() || get_option( 'dobolink_taxonomies_split' ) === '1' ) {
		return;
	}
	if ( ! taxonomy_exists( 'lab_category' ) || ! taxonomy_exists( 'lab_tag' ) ) {
		return;
	}
	if ( get_transient( 'dobolink_taxonomies_splitting' ) ) {
		return;
	}

	set_transient( 'dobolink_taxonomies_splitting', '1', 5 * MINUTE_IN_SECONDS );
	$moved = dobolink_split_taxonomies();
	delete_transient( 'dobolink_taxonomies_splitting' );
	if ( $moved ) {
		update_option( 'dobolink_taxonomies_split', '1' );
	}
}
add_action( 'init', 'dobolink_maybe_split_taxonomies', 20 );

function dobolink_copy_term_to_taxonomy( $term, $taxonomy ) {
	$existing = term_exists( $term->slug, $taxonomy );
	if ( $existing ) {
		return is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
	}

	$created = wp_insert_term(
		$term->name,
		$taxonomy,
		array(
			'slug'        => $term->slug,
			'description' => $term->description,
		)
	);
	if ( is_wp_error( $created ) ) {
		return 0;
	}
	return (int) $created['term_id'];
}

function dobolink_split_taxonomies() {
	$uncategorized = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncategorized && ! is_wp_error( $uncategorized ) ) {
		update_option( 'default_category', (int) $uncategorized->term_id );
	}

	$categories = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
		)
	);
	$tags = get_terms(
		array(
			'taxonomy'   => 'post_tag',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $categories ) || is_wp_error( $tags ) ) {
		return false;
	}

	$category_map = array();
	foreach ( $categories as $category ) {
		if ( $category->slug === 'uncategorized' ) {
			continue;
		}
		$new_id = dobolink_copy_term_to_taxonomy( $category, 'lab_category' );
		if ( ! $new_id ) {
			return false;
		}
		$category_map[ (int) $category->term_id ] = $new_id;
	}
	foreach ( $categories as $category ) {
		$new_id = isset( $category_map[ (int) $category->term_id ] ) ? $category_map[ (int) $category->term_id ] : 0;
		$parent = isset( $category_map[ (int) $category->parent ] ) ? $category_map[ (int) $category->parent ] : 0;
		if ( $new_id && $parent ) {
			wp_update_term(
				$new_id,
				'lab_category',
				array(
					'parent' => $parent,
				)
			);
		}
	}

	$tag_map = array();
	foreach ( $tags as $tag ) {
		$new_id = dobolink_copy_term_to_taxonomy( $tag, 'lab_tag' );
		if ( ! $new_id ) {
			return false;
		}
		$tag_map[ (int) $tag->term_id ] = $new_id;
	}

	global $wpdb;
	$post_ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'articles' ) );
	$post_ids = array_map( 'intval', $post_ids );
	foreach ( $post_ids as $post_id ) {
		$old_categories = wp_get_object_terms( $post_id, 'category', array( 'fields' => 'ids' ) );
		$lab_categories = array();
		if ( ! is_wp_error( $old_categories ) ) {
			foreach ( $old_categories as $old_id ) {
				if ( isset( $category_map[ (int) $old_id ] ) ) {
					$lab_categories[] = $category_map[ (int) $old_id ];
				}
			}
		}
		$kept_categories = wp_get_object_terms( $post_id, 'lab_category', array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $kept_categories ) ) {
			$lab_categories = array_merge( $lab_categories, array_map( 'intval', $kept_categories ) );
		}
		$lab_categories = array_values( array_unique( array_filter( $lab_categories ) ) );
		if ( $lab_categories ) {
			$set = wp_set_object_terms( $post_id, $lab_categories, 'lab_category' );
			if ( is_wp_error( $set ) ) {
				return false;
			}
		}

		$old_tags = wp_get_object_terms( $post_id, 'post_tag', array( 'fields' => 'ids' ) );
		$lab_tags = array();
		if ( ! is_wp_error( $old_tags ) ) {
			foreach ( $old_tags as $old_id ) {
				if ( isset( $tag_map[ (int) $old_id ] ) ) {
					$lab_tags[] = $tag_map[ (int) $old_id ];
				}
			}
		}
		$kept_tags = wp_get_object_terms( $post_id, 'lab_tag', array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $kept_tags ) ) {
			$lab_tags = array_merge( $lab_tags, array_map( 'intval', $kept_tags ) );
		}
		$lab_tags = array_values( array_unique( array_filter( $lab_tags ) ) );
		if ( $lab_tags ) {
			$set = wp_set_object_terms( $post_id, $lab_tags, 'lab_tag' );
			if ( is_wp_error( $set ) ) {
				return false;
			}
		}

		$cleared_categories = wp_set_object_terms( $post_id, array(), 'category' );
		$cleared_tags       = wp_set_object_terms( $post_id, array(), 'post_tag' );
		if ( is_wp_error( $cleared_categories ) || is_wp_error( $cleared_tags ) ) {
			return false;
		}
	}

	$pending = $category_map;
	$guard   = 0;
	while ( $pending && $guard < 30 ) {
		$guard++;
		foreach ( $pending as $old_id => $new_id ) {
			if ( (int) get_option( 'default_category' ) === (int) $old_id ) {
				unset( $pending[ $old_id ] );
				continue;
			}
			$term = get_term( (int) $old_id, 'category' );
			if ( ! $term || is_wp_error( $term ) ) {
				unset( $pending[ $old_id ] );
				continue;
			}
			$children = get_term_children( (int) $old_id, 'category' );
			if ( is_wp_error( $children ) ) {
				return false;
			}
			$children = array_intersect(
				array_map( 'intval', $children ),
				array_map( 'intval', array_keys( $pending ) )
			);
			if ( $children ) {
				continue;
			}
			$result = wp_delete_term( (int) $old_id, 'category' );
			if ( is_wp_error( $result ) ) {
				return false;
			}
			unset( $pending[ $old_id ] );
		}
	}
	if ( $pending ) {
		return false;
	}
	foreach ( $tag_map as $old_id => $new_id ) {
		$result = wp_delete_term( (int) $old_id, 'post_tag' );
		if ( is_wp_error( $result ) ) {
			return false;
		}
	}

	return true;
}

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

/**
 * 書籍の新規・編集画面か。
 * 抜粋ラベルの差し替えを、この画面だけに限る。
 */
function dobolink_is_publication_editor_screen() {
	static $is = null;
	if ( null !== $is ) {
		return $is;
	}

	$is = false;
	if ( ! is_admin() ) {
		return $is;
	}

	global $pagenow;
	if ( 'post-new.php' === $pagenow ) {
		$post_type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : '';
		$is        = ( 'publications' === $post_type );
		return $is;
	}

	if ( 'post.php' !== $pagenow ) {
		return $is;
	}

	$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	if ( ! $post_id ) {
		return $is;
	}

	$is = ( 'publications' === get_post_type( $post_id ) );
	return $is;
}

/**
 * 書籍の抜粋欄だけ「内容」と表示する。
 */
function dobolink_publication_excerpt_label( $translation, $text, $domain ) {
	if ( 'Excerpt' !== $text || ( 'default' !== $domain && '' !== $domain ) ) {
		return $translation;
	}
	if ( ! dobolink_is_publication_editor_screen() ) {
		return $translation;
	}
	return '内容';
}
add_filter( 'gettext', 'dobolink_publication_excerpt_label', 10, 3 );

/**
 * ブロックエディター側の「抜粋」パネルも「内容」にする。
 */
function dobolink_publication_excerpt_script_translations( $translations, $file, $handle, $domain ) {
	unset( $file, $handle );

	if ( ! is_string( $translations ) || 'default' !== $domain || ! dobolink_is_publication_editor_screen() ) {
		return $translations;
	}

	$updated = preg_replace(
		'/"Excerpt"\s*:\s*\[\s*"(?:抜粋|\\\\u629c\\\\u7c8b)"\s*\]/u',
		'"Excerpt":["内容"]',
		$translations
	);

	return is_string( $updated ) ? $updated : $translations;
}
add_filter( 'load_script_translations', 'dobolink_publication_excerpt_script_translations', 10, 4 );

function dobolink_publication_excerpt_editor_label() {
	if ( ! dobolink_is_publication_editor_screen() ) {
		return;
	}

	wp_add_inline_script(
		'wp-edit-post',
		"if ( window.wp && wp.i18n ) { wp.i18n.setLocaleData( { 'Excerpt': [ '内容' ] }, 'default' ); }",
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'dobolink_publication_excerpt_editor_label' );

/**
 * 書籍一覧に「誌種」と「内容」列を足す。
 * クイック編集の欄は、独自の列があるときだけ出る。
 */
function dobolink_publication_excerpt_columns( $columns ) {
	$next = array();
	foreach ( $columns as $key => $label ) {
		$next[ $key ] = $label;
		if ( 'title' === $key ) {
			$next['dobolink_series']  = '誌種';
			$next['dobolink_excerpt'] = '内容';
		}
	}
	return $next;
}
add_filter( 'manage_publications_posts_columns', 'dobolink_publication_excerpt_columns' );

function dobolink_publication_excerpt_column( $column, $post_id ) {
	if ( 'dobolink_series' === $column ) {
		$series = dobolink_publication_series( $post_id );
		echo '<span class="dobolink-series-source hidden" hidden data-series="' . esc_attr( $series ) . '">' . esc_html( dobolink_publication_series_label( $post_id ) ) . '</span>';
		echo esc_html( dobolink_publication_series_label( $post_id ) );
		return;
	}

	if ( 'dobolink_excerpt' !== $column ) {
		return;
	}

	$excerpt = (string) get_post_field( 'post_excerpt', $post_id, 'raw' );
	echo '<textarea class="dobolink-excerpt-source hidden" hidden readonly tabindex="-1" aria-hidden="true">' . esc_textarea( $excerpt ) . '</textarea>';
	if ( '' === $excerpt ) {
		echo '<span aria-hidden="true">—</span>';
		return;
	}
	echo '<span class="dobolink-excerpt-preview">' . wp_kses( nl2br( esc_html( $excerpt ), false ), array( 'br' => array() ) ) . '</span>';
}
add_action( 'manage_publications_posts_custom_column', 'dobolink_publication_excerpt_column', 10, 2 );

/**
 * クイック編集の内容欄。
 * 欄名を excerpt にすると、本体が保存前に今の抜粋で上書きする。
 */
function dobolink_publication_excerpt_quick_edit( $column, $post_type ) {
	if ( 'dobolink_excerpt' !== $column || 'publications' !== $post_type ) {
		return;
	}
	?>
	<fieldset class="dobolink-excerpt-edit">
		<div class="inline-edit-col">
			<label>
				<span class="title">内容</span>
				<span class="input-text-wrap">
					<textarea cols="22" rows="3" name="dobolink_publication_excerpt" autocomplete="off"></textarea>
				</span>
			</label>
			<p class="description">一覧カードの補足（号・価格など）です。この欄では Enter で改行できます。空欄にすると補足を出しません。</p>
		</div>
	</fieldset>
	<?php
}
add_action( 'quick_edit_custom_box', 'dobolink_publication_excerpt_quick_edit', 10, 2 );

/**
 * クイック編集の誌種。
 */
function dobolink_publication_series_quick_edit( $column, $post_type ) {
	if ( 'dobolink_series' !== $column || 'publications' !== $post_type ) {
		return;
	}

	wp_nonce_field( 'dobolink_publication_series_quick_save', 'dobolink_publication_series_quick_nonce' );
	?>
	<fieldset class="inline-edit-col-right">
		<div class="inline-edit-col">
			<label>
				<span class="title">誌種</span>
				<span class="input-text-wrap">
					<select name="dobolink_publication_series">
						<?php foreach ( dobolink_publication_series_choices() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</span>
			</label>
		</div>
	</fieldset>
	<?php
}
add_action( 'quick_edit_custom_box', 'dobolink_publication_series_quick_edit', 10, 2 );

/**
 * クイック編集の内容を抜粋として保存する。
 * 本体が書き込む直前の値を差し替える。
 */
function dobolink_publication_excerpt_quick_save( $data, $postarr ) {
	if ( ! isset( $data['post_type'] ) || 'publications' !== $data['post_type'] ) {
		return $data;
	}
	if ( ! isset( $_POST['dobolink_publication_excerpt'], $_POST['_inline_edit'] ) ) {
		return $data;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_inline_edit'] ) ), 'inlineeditnonce' ) ) {
		return $data;
	}
	$post_id = isset( $postarr['ID'] ) ? (int) $postarr['ID'] : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		return $data;
	}

	$excerpt = wp_slash( (string) wp_unslash( $_POST['dobolink_publication_excerpt'] ) );
	$data['post_excerpt'] = apply_filters( 'excerpt_save_pre', $excerpt );
	return $data;
}
add_filter( 'wp_insert_post_data', 'dobolink_publication_excerpt_quick_save', 10, 2 );

function dobolink_publication_excerpt_admin_assets( $hook ) {
	if ( 'edit.php' !== $hook ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'publications' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script( 'inline-edit-post' );
	wp_add_inline_script(
		'inline-edit-post',
		"(function () {\n"
		. "\tif (!window.inlineEditPost || !inlineEditPost.edit) { return; }\n"
		. "\tvar edit = inlineEditPost.edit;\n"
		. "\tinlineEditPost.edit = function (id) {\n"
		. "\t\tedit.apply(this, arguments);\n"
		. "\t\tvar postId = typeof id === 'object' ? parseInt(this.getId(id), 10) : parseInt(id, 10);\n"
		. "\t\tif (!postId) { return; }\n"
		. "\t\tvar row = document.getElementById('post-' + postId);\n"
		. "\t\tvar editor = document.getElementById('edit-' + postId);\n"
		. "\t\tif (!row || !editor) { return; }\n"
		. "\t\tvar source = row.querySelector('.dobolink-excerpt-source');\n"
		. "\t\tvar input = editor.querySelector('textarea[name=\"dobolink_publication_excerpt\"]');\n"
		. "\t\tif (source && input) { input.value = source.value; }\n"
		. "\t\tvar series = row.querySelector('.dobolink-series-source');\n"
		. "\t\tvar select = editor.querySelector('select[name=\"dobolink_publication_series\"]');\n"
		. "\t\tif (series && select) { select.value = series.getAttribute('data-series') || 'seko'; }\n"
		. "\t};\n"
		. "\tif (window.jQuery) {\n"
		. "\t\twindow.jQuery('#inline-edit textarea[name=\"dobolink_publication_excerpt\"]').on('keydown', function (event) {\n"
		. "\t\t\tif (event.which === 13) { event.stopPropagation(); }\n"
		. "\t\t});\n"
		. "\t}\n"
		. "})();\n"
	);

	wp_add_inline_style(
		'common',
		'.column-dobolink_series{width:8%}'
		. '.column-dobolink_excerpt{width:22%}'
		. '.column-dobolink_excerpt .dobolink-excerpt-preview{white-space:normal}'
		. '.inline-edit-row fieldset.dobolink-excerpt-edit{clear:both;float:none;width:100%}'
		. '.inline-edit-row fieldset.dobolink-excerpt-edit .title{float:none;width:auto}'
		. '.inline-edit-row fieldset.dobolink-excerpt-edit textarea{width:100%;box-sizing:border-box}'
	);
}
add_action( 'admin_enqueue_scripts', 'dobolink_publication_excerpt_admin_assets' );

function dobolink_publication_editor_hint( $post ) {
	if ( $post->post_type !== 'publications' ) {
		return;
	}
	echo '<p class="description">タイトルが書名、内容が一覧カードの補足（号・価格など）、本文が最新号の紹介文、アイキャッチが表紙です。トップの大きな書名は、半角換算（半角1・全角2）で10文字ごとに、半角スペースの位置でPC幅だけ改行します。10文字以内に収まる語は同じ行に残します。誌種はサイドの「誌種」です。詳細リンクは下の「詳細ページのURL」です。別サイトを新しいタブで開きます。空欄のときは「詳しく見る」などのボタンを出しません。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_publication_editor_hint' );

function dobolink_post_editor_hint( $post ) {
	if ( $post->post_type === 'post' ) {
		echo '<p class="description">ドボリンク記事は /articles/ に出ます。抜粋は公開ページに出しません。アイキャッチは一覧と冒頭の画像です。ディスクリプションは詳細ページの枠付きリード、トップのピックアップの文章、トップの記事紹介です。記事紹介は40文字で切ります。空欄のときはその枠と、ピックアップ・記事紹介の文章を出しません。執筆者は下の「執筆者」欄です。空欄のときは詳細に出しません。掲載誌はサイドの「本記事の掲載誌」で書籍から選びます。未選択のときは出しません。先頭に出すときはサイドの「ピン止め」です。カテゴリーとタグはドボリンク記事専用で、土木ラボ記事とは別です。</p>';
		return;
	}
	if ( $post->post_type === 'articles' ) {
		echo '<p class="description">この記事は /lab/articles/ に出ます。抜粋はトップなどの要約、アイキャッチは一覧と冒頭の画像です。ディスクリプションは詳細ページの枠付きリードです。空欄のときはその枠を出しません。執筆者は下の「執筆者」欄です。空欄のときは詳細に出しません。先頭に出すときはサイドの「ピン止め」です。本文の「土木凛の吹き出し」ブロックで、キャラクターのセリフを入れられます。カテゴリーとタグは土木ラボ記事専用で、ドボリンク記事とは別です。</p>';
	}
}
add_action( 'edit_form_after_title', 'dobolink_post_editor_hint' );

function dobolink_register_writer_meta() {
	$args = array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
		'auth_callback'     => static function () {
			return current_user_can( 'edit_posts' );
		},
	);
	foreach ( array( 'post', 'articles' ) as $type ) {
		register_post_meta( $type, 'writer', $args );
	}
}
add_action( 'init', 'dobolink_register_writer_meta' );

function dobolink_writer_meta_box() {
	foreach ( array( 'post', 'articles' ) as $type ) {
		add_meta_box(
			'dobolink_writer',
			'執筆者',
			'dobolink_writer_meta_box_html',
			$type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'dobolink_writer_meta_box' );

function dobolink_writer_meta_box_html( $post ) {
	$writer = get_post_meta( $post->ID, 'writer', true );
	wp_nonce_field( 'dobolink_writer_save', 'dobolink_writer_nonce' );
	?>
	<p>
		<label for="dobolink-writer" class="screen-reader-text">執筆者</label>
		<input id="dobolink-writer" name="dobolink_writer" type="text" class="widefat" value="<?php echo esc_attr( $writer ); ?>" placeholder="山田 太郎（所属など）" />
	</p>
	<p class="description">詳細ページに「執筆者：」として表示します。空欄のときは執筆者の欄を出しません。</p>
	<?php
}

function dobolink_writer_save( $post_id ) {
	if ( ! isset( $_POST['dobolink_writer_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_writer_nonce'] ) ), 'dobolink_writer_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$writer = isset( $_POST['dobolink_writer'] ) ? sanitize_text_field( wp_unslash( $_POST['dobolink_writer'] ) ) : '';
	if ( $writer === '' ) {
		delete_post_meta( $post_id, 'writer' );
		return;
	}
	update_post_meta( $post_id, 'writer', $writer );
}
add_action( 'save_post_post', 'dobolink_writer_save' );
add_action( 'save_post_articles', 'dobolink_writer_save' );

function dobolink_register_description_meta() {
	$args = array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_textarea_field',
		'auth_callback'     => static function () {
			return current_user_can( 'edit_posts' );
		},
	);
	foreach ( array( 'post', 'articles' ) as $type ) {
		register_post_meta( $type, 'description', $args );
	}
}
add_action( 'init', 'dobolink_register_description_meta' );

function dobolink_description_meta_box() {
	foreach ( array( 'post', 'articles' ) as $type ) {
		add_meta_box(
			'dobolink_description',
			'ディスクリプション',
			'dobolink_description_meta_box_html',
			$type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'dobolink_description_meta_box' );

function dobolink_description_meta_box_html( $post ) {
	$description = get_post_meta( $post->ID, 'description', true );
	wp_nonce_field( 'dobolink_description_save', 'dobolink_description_nonce' );
	?>
	<p>
		<label for="dobolink-description" class="screen-reader-text">ディスクリプション</label>
		<textarea id="dobolink-description" name="dobolink_description" class="widefat" rows="4" placeholder="詳細ページの枠内に表示する文章"><?php echo esc_textarea( $description ); ?></textarea>
	</p>
	<p class="description"><?php echo $post->post_type === 'post' ? '詳細ページの日付・執筆者の下に、枠付きの文章として表示します。トップのピックアップの文章と、トップの記事紹介（40文字で切る）にも使います。改行は詳細ではそのまま反映されます。空欄のときは、この枠とピックアップ・記事紹介の文章を出しません。' : '詳細ページの日付・執筆者の下に、枠付きの文章として表示します。改行はそのまま反映されます。空欄のときはこの枠を出しません。'; ?></p>
	<?php
}

function dobolink_description_save( $post_id ) {
	if ( ! isset( $_POST['dobolink_description_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_description_nonce'] ) ), 'dobolink_description_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$description = isset( $_POST['dobolink_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dobolink_description'] ) ) : '';
	$description = trim( $description );
	if ( $description === '' ) {
		delete_post_meta( $post_id, 'description' );
		return;
	}
	update_post_meta( $post_id, 'description', $description );
}
add_action( 'save_post_post', 'dobolink_description_save' );
add_action( 'save_post_articles', 'dobolink_description_save' );

function dobolink_register_pin_meta() {
	$args = array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => static function ( $value ) {
			return ( $value === '1' || $value === 1 || $value === true ) ? '1' : '';
		},
		'auth_callback'     => static function () {
			return current_user_can( 'edit_posts' );
		},
	);
	foreach ( array( 'post', 'articles' ) as $type ) {
		register_post_meta( $type, 'dobolink_pinned', $args );
	}
}
add_action( 'init', 'dobolink_register_pin_meta' );

function dobolink_pin_meta_box() {
	foreach ( array( 'post', 'articles' ) as $type ) {
		add_meta_box(
			'dobolink_pin',
			'ピン止め',
			'dobolink_pin_meta_box_html',
			$type,
			'side',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'dobolink_pin_meta_box' );

function dobolink_pin_meta_box_html( $post ) {
	$pinned = get_post_meta( $post->ID, 'dobolink_pinned', true ) === '1';
	wp_nonce_field( 'dobolink_pin_save', 'dobolink_pin_nonce' );
	if ( $post->post_type === 'articles' ) {
		$where = '土木ラボトップの「読んで学ぼう」（3件）、/lab/articles/、カテゴリー、タグの一覧';
	} else {
		$where = 'トップの記事紹介（3件）、/articles/、カテゴリー、タグの一覧';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="dobolink_pinned" value="1" <?php checked( $pinned ); ?> />
			先頭に固定する
		</label>
	</p>
	<p class="description"><?php echo esc_html( $where ); ?>で、公開日より前に表示します。複数あるときは、固定した記事どうしは公開日の新しい順です。外すと、公開日の位置に戻ります。</p>
	<?php
}

function dobolink_pin_save( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! in_array( get_post_type( $post_id ), array( 'post', 'articles' ), true ) ) {
		return;
	}

	$from_editor = isset( $_POST['dobolink_pin_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_pin_nonce'] ) ), 'dobolink_pin_save' );
	$from_quick  = isset( $_POST['dobolink_pin_quick_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_pin_quick_nonce'] ) ), 'dobolink_pin_quick_save' );
	if ( ! $from_editor && ! $from_quick ) {
		return;
	}

	$pinned = isset( $_POST['dobolink_pinned'] ) && sanitize_text_field( wp_unslash( $_POST['dobolink_pinned'] ) ) === '1';
	if ( $pinned ) {
		update_post_meta( $post_id, 'dobolink_pinned', '1' );
		return;
	}
	delete_post_meta( $post_id, 'dobolink_pinned' );
}
add_action( 'save_post_post', 'dobolink_pin_save' );
add_action( 'save_post_articles', 'dobolink_pin_save' );

function dobolink_pin_quick_edit( $column, $post_type ) {
	if ( $column !== 'dobolink_pinned' || ! in_array( $post_type, array( 'post', 'articles' ), true ) ) {
		return;
	}

	wp_nonce_field( 'dobolink_pin_quick_save', 'dobolink_pin_quick_nonce' );
	?>
	<fieldset class="inline-edit-col-right">
		<div class="inline-edit-col">
			<label class="alignleft">
				<input type="checkbox" name="dobolink_pinned" value="1" />
				<span class="checkbox-title">先頭に固定する</span>
			</label>
		</div>
	</fieldset>
	<?php
}
add_action( 'quick_edit_custom_box', 'dobolink_pin_quick_edit', 10, 2 );

function dobolink_pin_admin_assets( $hook ) {
	if ( $hook !== 'edit.php' ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'post', 'articles' ), true ) ) {
		return;
	}

	wp_enqueue_script( 'inline-edit-post' );
	wp_add_inline_script(
		'inline-edit-post',
		"(function () {\n"
		. "\tif (!window.inlineEditPost || !inlineEditPost.edit) { return; }\n"
		. "\tvar edit = inlineEditPost.edit;\n"
		. "\tinlineEditPost.edit = function (id) {\n"
		. "\t\tedit.apply(this, arguments);\n"
		. "\t\tvar postId = typeof id === 'object' ? parseInt(this.getId(id), 10) : parseInt(id, 10);\n"
		. "\t\tif (!postId) { return; }\n"
		. "\t\tvar row = document.getElementById('post-' + postId);\n"
		. "\t\tvar editor = document.getElementById('edit-' + postId);\n"
		. "\t\tif (!row || !editor) { return; }\n"
		. "\t\tvar marker = row.querySelector('.column-dobolink_pinned [data-pinned]');\n"
		. "\t\tvar input = editor.querySelector('input[name=\"dobolink_pinned\"]');\n"
		. "\t\tif (input) { input.checked = !!(marker && marker.getAttribute('data-pinned') === '1'); }\n"
		. "\t};\n"
		. "})();\n"
	);
}
add_action( 'admin_enqueue_scripts', 'dobolink_pin_admin_assets' );

function dobolink_pin_columns( $columns ) {
	$next = array();
	foreach ( $columns as $key => $label ) {
		$next[ $key ] = $label;
		if ( $key === 'title' ) {
			$next['dobolink_pinned'] = 'ピン止め';
		}
	}
	return $next;
}
add_filter( 'manage_posts_columns', 'dobolink_pin_columns' );
add_filter( 'manage_articles_posts_columns', 'dobolink_pin_columns' );

function dobolink_pin_column( $column, $post_id ) {
	if ( $column !== 'dobolink_pinned' ) {
		return;
	}
	if ( get_post_meta( $post_id, 'dobolink_pinned', true ) === '1' ) {
		echo '<span data-pinned="1">固定</span>';
		return;
	}
	echo '<span data-pinned="0">—</span>';
}
add_action( 'manage_posts_custom_column', 'dobolink_pin_column', 10, 2 );
add_action( 'manage_articles_posts_custom_column', 'dobolink_pin_column', 10, 2 );

function dobolink_register_publication_meta() {
	$args = array(
		'type'              => 'integer',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'absint',
		'auth_callback'     => static function () {
			return current_user_can( 'edit_posts' );
		},
	);
	register_post_meta( 'post', 'publication_id', $args );
}
add_action( 'init', 'dobolink_register_publication_meta' );

function dobolink_publication_meta_box() {
	add_meta_box(
		'dobolink_publication',
		'本記事の掲載誌',
		'dobolink_publication_meta_box_html',
		'post',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'dobolink_publication_meta_box' );

function dobolink_publication_meta_box_html( $post ) {
	$selected = (int) get_post_meta( $post->ID, 'publication_id', true );
	$books    = get_posts(
		array(
			'post_type'      => 'publications',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	wp_nonce_field( 'dobolink_publication_save', 'dobolink_publication_nonce' );
	?>
	<p>
		<label for="dobolink-publication" class="screen-reader-text">本記事の掲載誌</label>
		<select id="dobolink-publication" name="dobolink_publication_id" class="widefat">
			<option value="0" <?php selected( $selected, 0 ); ?>>選択しない</option>
			<?php foreach ( $books as $book ) : ?>
				<option value="<?php echo esc_attr( (string) $book->ID ); ?>" <?php selected( $selected, (int) $book->ID ); ?>>
					<?php
					echo esc_html( get_the_title( $book ) );
					$date = get_the_date( 'Y.m.d', $book );
					if ( $date ) {
						echo esc_html( '（' . $date . '）' );
					}
					?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php if ( ! $books ) : ?>
		<p class="description">公開中の書籍がまだありません。書籍メニューから追加してください。</p>
	<?php else : ?>
		<p class="description">詳細の「本記事の掲載誌」に、選んだ書籍の表紙・書名・内容を表示します。書名の半角スペースは黒帯の改行になります。「注文する」は、その書籍の「詳細ページのURL」を新しいタブで開きます。URLが空のときはボタンを出しません。未選択のときは掲載誌の欄を出しません。</p>
	<?php endif; ?>
	<?php
}

function dobolink_publication_save( $post_id ) {
	if ( ! isset( $_POST['dobolink_publication_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_publication_nonce'] ) ), 'dobolink_publication_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$publication_id = isset( $_POST['dobolink_publication_id'] ) ? absint( wp_unslash( $_POST['dobolink_publication_id'] ) ) : 0;
	if ( ! $publication_id ) {
		delete_post_meta( $post_id, 'publication_id' );
		return;
	}

	$publication = get_post( $publication_id );
	if ( ! $publication || $publication->post_type !== 'publications' || $publication->post_status !== 'publish' ) {
		return;
	}

	update_post_meta( $post_id, 'publication_id', $publication_id );
}
add_action( 'save_post_post', 'dobolink_publication_save' );

function dobolink_register_publication_detail_meta() {
	register_post_meta(
		'publications',
		'detail_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'dobolink_register_publication_detail_meta' );

function dobolink_publication_detail_meta_box() {
	add_meta_box(
		'dobolink_publication_detail',
		'詳細ページのURL',
		'dobolink_publication_detail_meta_box_html',
		'publications',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_publications', 'dobolink_publication_detail_meta_box' );

function dobolink_publication_detail_meta_box_html( $post ) {
	$url = get_post_meta( $post->ID, 'detail_url', true );
	wp_nonce_field( 'dobolink_publication_detail_save', 'dobolink_publication_detail_nonce' );
	?>
	<p>
		<label for="dobolink-publication-detail" class="screen-reader-text">詳細ページのURL</label>
		<input id="dobolink-publication-detail" name="dobolink_publication_detail_url" type="url" class="widefat" value="<?php echo esc_attr( $url ); ?>" placeholder="https://example.com/..." />
	</p>
	<p class="description">トップの「詳しくみる」、書籍情報の「詳しく見る」、記事の「注文する」、一覧の表紙から、このURLを新しいタブで開きます。空欄のときは、そのリンクとボタンを表示しません。</p>
	<?php
}

function dobolink_publication_detail_save( $post_id ) {
	if ( ! isset( $_POST['dobolink_publication_detail_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_publication_detail_nonce'] ) ), 'dobolink_publication_detail_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url = isset( $_POST['dobolink_publication_detail_url'] ) ? esc_url_raw( wp_unslash( $_POST['dobolink_publication_detail_url'] ) ) : '';
	if ( $url === '' ) {
		delete_post_meta( $post_id, 'detail_url' );
		return;
	}
	update_post_meta( $post_id, 'detail_url', $url );
}
add_action( 'save_post_publications', 'dobolink_publication_detail_save' );

function dobolink_register_publication_series_meta() {
	register_post_meta(
		'publications',
		'publication_series',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'dobolink_sanitize_publication_series',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'dobolink_register_publication_series_meta' );

/**
 * 誌種が空の既存書籍へ、書名から土木施工か橋かを入れる。
 */
function dobolink_migrate_publication_series() {
	if ( get_option( 'dobolink_publication_series_ready' ) ) {
		return;
	}

	$ids = get_posts(
		array(
			'post_type'              => 'publications',
			'post_status'            => 'any',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);

	foreach ( $ids as $post_id ) {
		$stored = (string) get_post_meta( $post_id, 'publication_series', true );
		if ( 'seko' === $stored || 'bridge' === $stored ) {
			continue;
		}
		update_post_meta( $post_id, 'publication_series', dobolink_infer_publication_series( get_the_title( $post_id ) ) );
	}

	update_option( 'dobolink_publication_series_ready', '1', false );
}
add_action( 'init', 'dobolink_migrate_publication_series', 20 );

function dobolink_publication_series_meta_box() {
	add_meta_box(
		'dobolink_publication_series',
		'誌種',
		'dobolink_publication_series_meta_box_html',
		'publications',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes_publications', 'dobolink_publication_series_meta_box' );

function dobolink_publication_series_meta_box_html( $post ) {
	$series = dobolink_publication_series( $post->ID );
	wp_nonce_field( 'dobolink_publication_series_save', 'dobolink_publication_series_nonce' );
	?>
	<?php foreach ( dobolink_publication_series_choices() as $value => $label ) : ?>
		<p>
			<label>
				<input type="radio" name="dobolink_publication_series" value="<?php echo esc_attr( $value ); ?>" <?php checked( $series, $value ); ?> />
				<?php echo esc_html( $label ); ?>
			</label>
		</p>
	<?php endforeach; ?>
	<p class="description">書籍情報では、土木施工は新しい順に12冊（最新号を含む）、橋は公開日から1年以内だけ出します。期間を過ぎた書籍も、公開したままなら記事の掲載誌に選べます。一覧のクイック編集からも変えられます。</p>
	<?php
}

function dobolink_publication_series_save( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$from_editor = isset( $_POST['dobolink_publication_series_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_publication_series_nonce'] ) ), 'dobolink_publication_series_save' );
	$from_quick  = isset( $_POST['dobolink_publication_series_quick_nonce'], $_POST['_inline_edit'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dobolink_publication_series_quick_nonce'] ) ), 'dobolink_publication_series_quick_save' )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_inline_edit'] ) ), 'inlineeditnonce' );
	if ( ! $from_editor && ! $from_quick ) {
		return;
	}
	if ( ! isset( $_POST['dobolink_publication_series'] ) ) {
		return;
	}

	$series = dobolink_sanitize_publication_series( sanitize_text_field( wp_unslash( $_POST['dobolink_publication_series'] ) ) );
	update_post_meta( $post_id, 'publication_series', $series );
}
add_action( 'save_post_publications', 'dobolink_publication_series_save' );
