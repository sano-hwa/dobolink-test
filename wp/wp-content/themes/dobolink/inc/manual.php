<?php
/**
 * 管理画面の運用マニュアル。
 * テーマ独自の投稿と入力欄が、公開ページのどこに出るかをまとめる。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dobolink_manual_url( $anchor = '' ) {
	$url = admin_url( 'admin.php?page=dobolink-manual' );
	if ( $anchor !== '' ) {
		$url .= '#' . rawurlencode( $anchor );
	}
	return $url;
}

function dobolink_manual_menu() {
	add_menu_page(
		'運用マニュアル',
		'運用マニュアル',
		'edit_posts',
		'dobolink-manual',
		'dobolink_manual_page',
		'dashicons-book-alt',
		3
	);
}
add_action( 'admin_menu', 'dobolink_manual_menu' );

function dobolink_manual_assets( $hook ) {
	if ( $hook !== 'toplevel_page_dobolink-manual' ) {
		return;
	}

	wp_enqueue_style(
		'dobolink-manual',
		dobolink_uri( 'css/admin-manual.css' ),
		array(),
		dobolink_asset_version( 'css/admin-manual.css' )
	);
}
add_action( 'admin_enqueue_scripts', 'dobolink_manual_assets' );

function dobolink_manual_admin_bar( $bar ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$bar->add_node(
		array(
			'id'    => 'dobolink-manual',
			'title' => '運用マニュアル',
			'href'  => dobolink_manual_url(),
			'meta'  => array(
				'title' => 'テーマ独自の入力と、公開ページでの出し方',
			),
		)
	);
}
add_action( 'admin_bar_menu', 'dobolink_manual_admin_bar', 80 );

function dobolink_manual_dashboard() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	wp_add_dashboard_widget(
		'dobolink_manual',
		'運用マニュアル',
		'dobolink_manual_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'dobolink_manual_dashboard' );

function dobolink_manual_dashboard_widget() {
	$items = array(
		'posts' => 'ドボリンク記事',
		'lab'   => '土木ラボ記事',
		'books' => '書籍',
		'movies'=> '土木ラボ動画',
	);
	echo '<p>テーマ独自の投稿と入力欄が、公開ページのどこに出るかをまとめています。</p><ul>';
	foreach ( $items as $anchor => $label ) {
		echo '<li><a href="' . esc_url( dobolink_manual_url( $anchor ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul><p><a class="button button-primary" href="' . esc_url( dobolink_manual_url() ) . '">マニュアルを開く</a></p>';
}

function dobolink_manual_editor_pointer( $post ) {
	$anchors = array(
		'post'         => 'posts',
		'articles'     => 'lab',
		'publications' => 'books',
		'movies'       => 'movies',
	);
	if ( ! isset( $anchors[ $post->post_type ] ) ) {
		return;
	}

	echo '<p class="description">入力欄と公開ページでの出し方は、<a href="' . esc_url( dobolink_manual_url( $anchors[ $post->post_type ] ) ) . '">運用マニュアル</a>にまとめています。</p>';
}
add_action( 'edit_form_after_title', 'dobolink_manual_editor_pointer', 20 );

function dobolink_manual_public_link( $path ) {
	return '<a href="' . esc_url( home_url( $path ) ) . '" target="_blank" rel="noopener noreferrer"><code>' . esc_html( $path ) . '</code></a>';
}

function dobolink_manual_admin_button( $path, $label ) {
	return '<a class="button button-secondary" href="' . esc_url( admin_url( $path ) ) . '">' . esc_html( $label ) . '</a>';
}

function dobolink_manual_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html( 'このページを表示する権限がありません。' ) );
	}
	?>
	<div class="wrap dobolink-manual">
		<h1>運用マニュアル</h1>
		<p class="dobolink-manual__lead">テーマが独自に追加している投稿と入力欄について、公開ページのどこに出るかをまとめています。投稿の編集画面では、タイトルの下から該当の項目を開けます。</p>

		<nav class="dobolink-manual__toc" aria-label="目次">
			<a href="#types">コンテンツの種類</a>
			<a href="#posts">ドボリンク記事</a>
			<a href="#lab">土木ラボ記事</a>
			<a href="#taxonomies">カテゴリーとタグ</a>
			<a href="#books">書籍</a>
			<a href="#movies">土木ラボ動画</a>
			<a href="#placement">自動で出る件数</a>
			<a href="#pages">固定ページ</a>
		</nav>

		<section class="dobolink-manual__section" id="types">
			<h2>コンテンツの種類</h2>
			<p>記事は2種類あります。メニューもカテゴリーも別なので、入れる先を先に決めてください。並びは、いずれも公開日の新しい順です。</p>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>管理画面</th>
						<th>公開ページ</th>
						<th>役割</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>ドボリンク記事</td>
						<td><?php echo dobolink_manual_public_link( '/articles/' ); ?></td>
						<td>サイト本体の記事。詳細のURLは <code>/articles/年月日-投稿ID/</code> です。例: <code>/articles/20261209-23/</code>（2026年12月9日、投稿ID 23）。</td>
					</tr>
					<tr>
						<td>土木ラボ記事</td>
						<td><?php echo dobolink_manual_public_link( '/lab/articles/' ); ?></td>
						<td>土木ラボの記事。詳細のURLは <code>/lab/articles/スラッグ/</code> です。</td>
					</tr>
					<tr>
						<td>書籍</td>
						<td><?php echo dobolink_manual_public_link( '/publications/' ); ?></td>
						<td>書籍情報。サイト内のボタンは、入力した外部URLを新しいタブで開きます。</td>
					</tr>
					<tr>
						<td>土木ラボ動画</td>
						<td><?php echo dobolink_manual_public_link( '/lab/movies/' ); ?></td>
						<td>YouTubeへのカード。詳細ページはありません。</td>
					</tr>
				</tbody>
			</table>
		</section>

		<section class="dobolink-manual__section" id="posts">
			<h2>ドボリンク記事</h2>
			<p class="dobolink-manual__actions">
				<?php echo dobolink_manual_admin_button( 'edit.php', '記事一覧' ); ?>
				<?php echo dobolink_manual_admin_button( 'post-new.php', '新規追加' ); ?>
				<a class="button button-secondary" href="<?php echo esc_url( home_url( '/articles/' ) ); ?>" target="_blank" rel="noopener noreferrer">公開ページを見る</a>
			</p>
			<div class="dobolink-manual__note">
				<p>抜粋とディスクリプションは別の欄です。ドボリンク記事の公開ページでは抜粋を使いません。ディスクリプションは詳細ページのリード、トップのピックアップ、トップの記事紹介に使います。記事紹介は40文字で切り、超えた分には…を付けます。ディスクリプションを空にしても、本文からは作りません。</p>
			</div>
			<h3>入れ方</h3>
			<ol class="dobolink-manual__steps">
				<li>「ドボリンク記事」から新規追加します。</li>
				<li>タイトル、本文、アイキャッチを入れます。</li>
				<li>詳細の枠付きリード、トップのピックアップ、トップの記事紹介を「ディスクリプション」に書きます。記事紹介は40文字で切ります。改行は詳細ではそのまま出ます。</li>
				<li>「執筆者」に、表示したい名前を書きます。所属もこの欄に含めます。</li>
				<li>テーマ名になるカテゴリーを付けます。必要ならタグも付けます。</li>
				<li>掲載誌を出すときは、先に書籍を公開してから「本記事の掲載誌」で選びます。</li>
				<li>一覧の先頭に出すときは、サイドの「ピン止め」、または記事一覧のクイック編集にチェックします。</li>
				<li>公開します。URLは公開日と投稿IDで <code>/articles/20261209-23/</code> の形になり、スラッグは使いません。公開日を変えると、年月日の部分も変わります。</li>
			</ol>
			<h3>入力欄</h3>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>入力欄</th>
						<th>公開ページでの出し方</th>
						<th>空のとき</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>タイトル</td>
						<td>一覧、詳細、トップの見出し。</td>
						<td>見出しになるので、公開前に入れます。</td>
					</tr>
					<tr>
						<td>本文</td>
						<td>詳細ページの本文。</td>
						<td>本文の領域を出しません。</td>
					</tr>
					<tr>
						<td>抜粋</td>
						<td>公開ページには出しません。</td>
						<td>影響しません。</td>
					</tr>
					<tr>
						<td>アイキャッチ</td>
						<td>記事一覧のカード、トップの記事写真、ピックアップ。</td>
						<td>テーマに用意した代替画像を出します。詳細ページ自体には出しません。</td>
					</tr>
					<tr>
						<td>ディスクリプション</td>
						<td>詳細の日付・執筆者の下にある、枠付きのリード。トップのピックアップの文章。トップの記事紹介は40文字で切ります。</td>
						<td>枠を出さず、ピックアップと記事紹介の文章も空にします。</td>
					</tr>
					<tr>
						<td>執筆者</td>
						<td>詳細に「執筆者：」として表示。</td>
						<td>執筆者の行を出しません。</td>
					</tr>
					<tr>
						<td>カテゴリー</td>
						<td>一覧カードと詳細のテーマ名。関連記事の判定にも使います。公開中の記事に付いているカテゴリーが2つ以上のとき、トップの Articles の下、記事一覧の下、詳細の掲載誌と関連タグの間に出します。1つ以下のときは、その一覧を出しません。</td>
						<td>詳細のテーマ名は「記事」になります。</td>
					</tr>
					<tr>
						<td>タグ</td>
						<td>詳細の「関連タグ」。各タグの一覧へリンクします。</td>
						<td>関連タグの欄を出しません。</td>
					</tr>
					<tr>
						<td>本記事の掲載誌</td>
						<td>詳細の「本記事の掲載誌」。選んだ書籍の表紙、書名、内容を出します。書名の半角スペースは黒帯の改行です。「注文する」は、その書籍の「詳細ページのURL」を新しいタブで開きます。</td>
						<td>掲載誌の欄を出しません。URLが空の書籍は、注文ボタンだけ出ません。</td>
					</tr>
					<tr>
						<td>ピン止め</td>
						<td>トップの記事紹介（3件）、<code>/articles/</code>、カテゴリー、タグの一覧で先頭に出します。複数のときは、固定した記事どうしは公開日の新しい順です。</td>
						<td>公開日の位置に出します。ピックアップは、ピン止めの有無にかかわらず公開日の新しい順です。</td>
					</tr>
				</tbody>
			</table>
			<p>関連記事は、同じテーマカテゴリーのドボリンク記事を最大3件出します。スラッグが <code>uncategorized</code>、<code>articles</code>、<code>lab</code> のカテゴリーだけでは判定しません。土木ラボ記事とは混ざりません。</p>
			<p>一覧の先頭は、編集画面サイドの「ピン止め」か、記事一覧のクイック編集で指定します。WordPressの「先頭に固定」は、トップと一覧の順番に使いません。古いURL <code>/articles/スラッグ/</code> と <code>/articles/投稿ID/</code> は、公開記事があれば <code>/articles/年月日-投稿ID/</code> へ移します。</p>
		</section>

		<section class="dobolink-manual__section" id="lab">
			<h2>土木ラボ記事</h2>
			<p class="dobolink-manual__actions">
				<?php echo dobolink_manual_admin_button( 'edit.php?post_type=articles', '記事一覧' ); ?>
				<?php echo dobolink_manual_admin_button( 'post-new.php?post_type=articles', '新規追加' ); ?>
				<a class="button button-secondary" href="<?php echo esc_url( home_url( '/lab/articles/' ) ); ?>" target="_blank" rel="noopener noreferrer">公開ページを見る</a>
			</p>
			<p>入力の考え方はドボリンク記事と同じです。違うのは、掲載誌を選べないこと、URLにスラッグを使うこと、本文に「土木凛の吹き出し」を入れられることです。</p>
			<h3>入れ方</h3>
			<ol class="dobolink-manual__steps">
				<li>「土木ラボ記事」から新規追加します。ドボリンク記事の新規追加とは別です。</li>
				<li>タイトル、本文、アイキャッチ、抜粋、ディスクリプション、執筆者を必要に応じて入れます。</li>
				<li>土木ラボ用のカテゴリーとタグを付けます。ドボリンク記事のカテゴリーとは共有しません。</li>
				<li>一覧の先頭に出すときは、サイドの「ピン止め」、または記事一覧のクイック編集にチェックします。</li>
				<li>セリフを入れるときは、本文でブロックを追加し、「土木凛の吹き出し」を選びます。検索語は「吹き出し」「土木凛」です。</li>
				<li>吹き出しの中は段落だけです。画像やキャラクターの差し替えはできません。複数置けます。</li>
				<li>公開します。URLは <code>/lab/articles/スラッグ/</code> です。このブロックは土木ラボ記事の編集画面にだけ出ます。</li>
			</ol>
			<h3>ドボリンク記事との違い</h3>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>項目</th>
						<th>土木ラボ記事</th>
						<th>空のとき</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>公開URL</td>
						<td>詳細は <code>/lab/articles/スラッグ/</code>。カテゴリーは <code>/lab/articles/category/スラッグ/</code>。タグは <code>/lab/articles/tag/スラッグ/</code>。</td>
						<td>スラッグを変えると詳細URLも変わります。</td>
					</tr>
					<tr>
						<td>抜粋</td>
						<td>土木ラボトップ「読んで学ぼう」の要約。詳細には出ません。</td>
						<td>本文から自動で短くします。</td>
					</tr>
					<tr>
						<td>アイキャッチ</td>
						<td>記事一覧のカードと、土木ラボトップの写真。</td>
						<td>一覧カードは画像なし。トップだけ代替画像を出します。</td>
					</tr>
					<tr>
						<td>ディスクリプション</td>
						<td>詳細の枠付きリード。改行はそのままです。</td>
						<td>枠を出しません。</td>
					</tr>
					<tr>
						<td>執筆者</td>
						<td>詳細に「執筆者：」として表示。</td>
						<td>行を出しません。</td>
					</tr>
					<tr>
						<td>カテゴリー</td>
						<td>詳細のテーマ名と関連記事。使われているカテゴリーは、土木ラボトップの「知りたいテーマからさがそう」にも出ます。</td>
						<td>詳細のテーマ名は「土木ラボ」になります。テーマ探しのリンクも出ません。</td>
					</tr>
					<tr>
						<td>吹き出し</td>
						<td>本文中の土木凛のセリフ。</td>
						<td>置かなければ出ません。</td>
					</tr>
				</tbody>
			</table>
			<p>関連記事は、同じテーマカテゴリーの土木ラボ記事を最大3件です。ドボリンク記事とは混ざりません。</p>
			<p>編集画面サイドの「ピン止め」か、記事一覧のクイック編集を入れると、土木ラボトップの「読んで学ぼう」（3件）、<code>/lab/articles/</code>、カテゴリー、タグの一覧で先頭に出ます。複数のときは、固定した記事どうしは公開日の新しい順です。</p>
		</section>

		<section class="dobolink-manual__section" id="taxonomies">
			<h2>カテゴリーとタグ</h2>
			<p>ドボリンク記事と土木ラボ記事で、カテゴリーもタグも別々です。片方で作った項目は、もう片方の編集画面には出ません。</p>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>種類</th>
						<th>管理する場所</th>
						<th>公開URL</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>ドボリンク記事のカテゴリー</td>
						<td><?php echo dobolink_manual_admin_button( 'edit-tags.php?taxonomy=category', 'カテゴリー' ); ?></td>
						<td><code>/category/スラッグ/</code></td>
					</tr>
					<tr>
						<td>ドボリンク記事のタグ</td>
						<td><?php echo dobolink_manual_admin_button( 'edit-tags.php?taxonomy=post_tag', 'タグ' ); ?></td>
						<td><code>/tag/スラッグ/</code></td>
					</tr>
					<tr>
						<td>土木ラボ記事のカテゴリー</td>
						<td><?php echo dobolink_manual_admin_button( 'edit-tags.php?taxonomy=lab_category&post_type=articles', 'カテゴリー' ); ?></td>
						<td><code>/lab/articles/category/スラッグ/</code></td>
					</tr>
					<tr>
						<td>土木ラボ記事のタグ</td>
						<td><?php echo dobolink_manual_admin_button( 'edit-tags.php?taxonomy=lab_tag&post_type=articles', 'タグ' ); ?></td>
						<td><code>/lab/articles/tag/スラッグ/</code></td>
					</tr>
				</tbody>
			</table>
			<div class="dobolink-manual__note">
				<p>スラッグが <code>uncategorized</code>、<code>articles</code>、<code>lab</code> のカテゴリーは、テーマ名にも関連記事にも、カテゴリー一覧にも使いません。見出し用のカテゴリーは、これ以外の名前で作ってください。カテゴリーを複数付けたときは、そのうちの1つがテーマ名になります。カテゴリー一覧は、見出し用のカテゴリーが2つ以上あるときだけ出します。</p>
			</div>
		</section>

		<section class="dobolink-manual__section" id="books">
			<h2>書籍</h2>
			<p class="dobolink-manual__actions">
				<?php echo dobolink_manual_admin_button( 'edit.php?post_type=publications', '書籍一覧' ); ?>
				<?php echo dobolink_manual_admin_button( 'post-new.php?post_type=publications', '新規追加' ); ?>
				<a class="button button-secondary" href="<?php echo esc_url( home_url( '/publications/' ) ); ?>" target="_blank" rel="noopener noreferrer">公開ページを見る</a>
			</p>
			<div class="dobolink-manual__note">
				<p>「内容」と「本文」は別です。内容はカードの補足とトップの紹介文、本文は書籍情報ページの最新号の紹介文です。書籍情報に出ている書籍のうち、いちばん新しい公開日のものが最新号になります。旗やチェックで最新号を指定する欄はありません。</p>
				<p>書籍情報には、土木施工を新しい順に12冊（最新号を含む）、橋を公開日から1年以内だけ出します。それを過ぎた書籍は一覧から外れますが、公開したままなら記事の掲載誌には選べます。サイトトップの書籍は、これまでどおり新しい順です。誌種は編集画面のほか、書籍一覧のクイック編集からも変えられます。</p>
			</div>
			<h3>入れ方</h3>
			<ol class="dobolink-manual__steps">
				<li>「書籍」から新規追加します。</li>
				<li>タイトルに書名を入れます。トップの大きな書名は、半角換算（半角1・全角2）で10文字ごとに、半角スペースの位置でPC幅だけ改行します。10文字以内に収まる語は同じ行に残します。記事の掲載誌では、半角スペースが黒帯の1行ずつになります。</li>
				<li>「内容」に、号や価格などの補足を入れます。通常の「抜粋」が、この画面では「内容」と表示されます。</li>
				<li>「本文」に、最新号として出すときの紹介文を入れます。最新号でない書籍の本文は、書籍一覧には出ません。</li>
				<li>アイキャッチを表紙として設定します。画面上の名前は「表紙画像」です。</li>
				<li>「詳細ページのURL」に、外部サイトのURLを入れます。</li>
				<li>サイドの「誌種」で、土木施工か橋を選びます。書籍一覧のクイック編集でも変えられます。</li>
				<li>公開します。記事から選ぶには、公開済みである必要があります。</li>
			</ol>
			<h3>入力欄</h3>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>入力欄</th>
						<th>公開ページでの出し方</th>
						<th>空のとき</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>タイトル</td>
						<td>書名。トップ、書籍一覧、記事の掲載誌。トップの大きな書名は、半角換算で10文字ごとに半角スペースの位置でPC幅だけ改行します。例: BRIDGES IN JAPAN 2025 は「BRIDGES IN」「JAPAN 2025」。</td>
						<td>書名になるので入れます。</td>
					</tr>
					<tr>
						<td>内容</td>
						<td>一覧カードの補足、トップの大きな紹介文、トップの書籍リストの2行目、記事の掲載誌の補足。改行はそのまま出ます。</td>
						<td>その補足文を出しません。</td>
					</tr>
					<tr>
						<td>本文</td>
						<td>書籍情報の「最新号」の紹介文。管理画面の「表示」で開くページにも出ます。トップの大きな紹介には使いません。</td>
						<td>最新号の紹介文が空になります。</td>
					</tr>
					<tr>
						<td>表紙画像</td>
						<td>トップ、書籍一覧、最新号、記事の掲載誌の表紙。CMYK の JPEG は、アップロード時に書き換えず、WebP にも変換しません。</td>
						<td>テーマに用意した代替画像を出します。</td>
					</tr>
					<tr>
						<td>詳細ページのURL</td>
						<td>トップの「詳しくみる」、書籍情報の「詳しく見る」、一覧の表紙、記事の「注文する」。どれも新しいタブです。</td>
						<td>そのリンクとボタンを出しません。表紙だけのカードはクリックできません。</td>
					</tr>
					<tr>
						<td>誌種</td>
						<td>土木施工か橋。書籍情報の出し分けに使います。土木施工は新しい順に12冊（最新号を含む）、橋は公開日から1年以内です。書籍一覧の列とクイック編集にも出ます。</td>
						<td>書名に「橋」または BRIDGES があれば橋、なければ土木施工として扱います。</td>
					</tr>
					<tr>
						<td>公開日</td>
						<td>新しい順。書籍情報の1ページ目の先頭が「最新号」です。同じ本は下の一覧に繰り返しません。橋は、この日から1年を過ぎると書籍情報から外れます。記事の選択肢にも日付が出ます。</td>
						<td>下書きや非公開の書籍は、サイトにも記事の選択肢にも出ません。</td>
					</tr>
				</tbody>
			</table>
		</section>

		<section class="dobolink-manual__section" id="movies">
			<h2>土木ラボ動画</h2>
			<p class="dobolink-manual__actions">
				<?php echo dobolink_manual_admin_button( 'edit.php?post_type=movies', '動画一覧' ); ?>
				<?php echo dobolink_manual_admin_button( 'post-new.php?post_type=movies', '新規追加' ); ?>
				<a class="button button-secondary" href="<?php echo esc_url( home_url( '/lab/movies/' ) ); ?>" target="_blank" rel="noopener noreferrer">公開ページを見る</a>
			</p>
			<p>本文もアイキャッチもありません。タイトルとYouTubeのURLだけです。詳細ページは作らず、個別のURLを開くと動画一覧へ移します。</p>
			<h3>入れ方</h3>
			<ol class="dobolink-manual__steps">
				<li>「土木ラボ動画」から新規追加します。</li>
				<li>タイトルに、カードへ出す文言を入れます。</li>
				<li>「YouTubeのURL」に、視聴ページのURLを貼ります。</li>
				<li>公開します。サムネイルはYouTubeの画像を自動で使います。</li>
			</ol>
			<h3>使えるURL</h3>
			<ul>
				<li><code>https://www.youtube.com/watch?v=xxxxxxxxxxx</code></li>
				<li><code>https://youtu.be/xxxxxxxxxxx</code></li>
				<li>埋め込みURL、ショート、ライブのURL</li>
			</ul>
			<p>一覧の「YouTubeのURL」列に「URLを確認してください」と出たら、動画IDを読み取れていません。そのカードはリンクにもサムネイルにもなりません。公開ページでは、カードからYouTubeを新しいタブで開きます。</p>
		</section>

		<section class="dobolink-manual__section" id="placement">
			<h2>自動で出る件数</h2>
			<p>トップへ出す本数を、記事ごとに選ぶ欄はありません。公開日が新しいものから、次の件数を自動で出します。</p>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>場所</th>
						<th>内容</th>
						<th>件数</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>サイトトップのピックアップ</td>
						<td>ドボリンク記事。文章はディスクリプション。空欄のときは文章なし。</td>
						<td>6</td>
					</tr>
					<tr>
						<td>サイトトップの記事</td>
						<td>ドボリンク記事。写真、テーマ名、日付、ディスクリプション（40文字）。</td>
						<td>3</td>
					</tr>
					<tr>
						<td>サイトトップの書籍</td>
						<td>先頭を大きく、残りをリスト。大きい紹介文は「内容」です。</td>
						<td>5</td>
					</tr>
					<tr>
						<td>サイトトップのカテゴリー</td>
						<td>Articles の下。公開中のドボリンク記事に付いているカテゴリー。各カテゴリーの一覧へリンクします。1つ以下のときは出しません。</td>
						<td>2件以上のとき、付いている数</td>
					</tr>
					<tr>
						<td>土木ラボトップの動画</td>
						<td>新しい動画。URLが読めるものだけ再生リンクになります。</td>
						<td>3</td>
					</tr>
					<tr>
						<td>土木ラボトップの記事</td>
						<td>新しい土木ラボ記事。要約は抜粋、なければ本文から自動。</td>
						<td>3</td>
					</tr>
					<tr>
						<td>各一覧</td>
						<td>ドボリンク記事、土木ラボ記事、動画、書籍。</td>
						<td>1ページ12件。書籍の1ページ目は最新号を一覧から外して大きく出します。書籍情報に出るのは、土木施工が新しい順に12冊（最新号を含む）、橋が公開日から1年以内です。</td>
					</tr>
				</tbody>
			</table>
		</section>

		<section class="dobolink-manual__section" id="pages">
			<h2>固定ページ</h2>
			<p class="dobolink-manual__actions">
				<?php echo dobolink_manual_admin_button( 'edit.php?post_type=page', '固定ページ一覧' ); ?>
			</p>
			<p>次の4ページは、デザイン済みのテンプレートです。固定ページの本文を書き換えても、公開ページの文章は変わりません。文章の変更はテーマ側の修正になります。</p>
			<table class="dobolink-manual__table">
				<thead>
					<tr>
						<th>ページ</th>
						<th>URL</th>
						<th>自動で入る内容</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>DOBOLINKとは</td>
						<td><?php echo dobolink_manual_public_link( '/about/' ); ?></td>
						<td>なし。ページ内の文章はテンプレートです。</td>
					</tr>
					<tr>
						<td>利用規約</td>
						<td><?php echo dobolink_manual_public_link( '/terms/' ); ?></td>
						<td>なし。ページ内の文章はテンプレートです。</td>
					</tr>
					<tr>
						<td>メディア掲載について</td>
						<td><?php echo dobolink_manual_public_link( '/ad/' ); ?></td>
						<td>なし。ページ内の文章はテンプレートです。</td>
					</tr>
					<tr>
						<td>教えて！みんなの土木ラボ</td>
						<td><?php echo dobolink_manual_public_link( '/lab/' ); ?></td>
						<td>公開中の土木ラボ動画3件と、土木ラボ記事3件。自己紹介の文面もテンプレートです。</td>
					</tr>
				</tbody>
			</table>
			<p>これ以外の固定ページは、タイトルと本文が公開ページに出ます。テーマが無ければ、上の4ページは自動で作ります。</p>
		</section>
	</div>
	<?php
}
