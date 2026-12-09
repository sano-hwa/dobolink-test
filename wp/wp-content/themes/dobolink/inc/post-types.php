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
	echo '<p class="description">タイトルが書名、抜粋が一覧カードの補足（号・価格など）、本文が最新号の紹介文、アイキャッチが表紙です。詳細リンクは下の「詳細ページのURL」です。別サイトを新しいタブで開きます。空欄のときは「詳しく見る」などのボタンを出しません。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_publication_editor_hint' );

function dobolink_post_editor_hint( $post ) {
	if ( $post->post_type === 'post' ) {
		echo '<p class="description">ドボリンク記事は /articles/ に出ます。抜粋はトップなどの要約、アイキャッチは一覧と冒頭の画像です。ディスクリプションは詳細ページの枠付きリードです。空欄のときはその枠を出しません。執筆者は下の「執筆者」欄です。空欄のときは詳細に出しません。掲載誌はサイドの「本記事の掲載誌」で書籍から選びます。未選択のときは出しません。</p>';
		return;
	}
	if ( $post->post_type === 'articles' ) {
		echo '<p class="description">この記事は /dobokulab/articles/ に出ます。抜粋はトップなどの要約、アイキャッチは一覧と冒頭の画像です。ディスクリプションは詳細ページの枠付きリードです。空欄のときはその枠を出しません。執筆者は下の「執筆者」欄です。空欄のときは詳細に出しません。本文の「土木凛の吹き出し」ブロックで、キャラクターのセリフを入れられます。</p>';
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
	<p class="description">詳細ページの日付・執筆者の下に、枠付きの文章として表示します。改行はそのまま反映されます。空欄のときはこの枠を出しません。</p>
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
					$date = get_the_date( 'Y年n月j日', $book );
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
		<p class="description">詳細の「本記事の掲載誌」に、選んだ書籍の表紙・書名・抜粋を表示します。書名の半角スペースは黒帯の改行になります。「注文する」は、その書籍の「詳細ページのURL」を新しいタブで開きます。URLが空のときはボタンを出しません。未選択のときは掲載誌の欄を出しません。</p>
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
