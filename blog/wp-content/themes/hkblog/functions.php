<?php

//--------------------------
//基本
//--------------------------

//タイトルタグ、画像設定
function gw_setup_theme() {
	add_theme_support('title-tag');//titleの自動生成有効化 http://bashalog.c-brains.jp/14/12/09-100000.php
	add_theme_support('post-thumbnails');//アイキャッチ有効
}
add_action('after_setup_theme', 'gw_setup_theme');

//無駄なメディア画像生成をさせない
//http://www.nxworld.net/wordpress/wp-remove-image-sizes.html
update_option( 'medium_large_size_w', 0 );

//追加した画像サイズを記事本文に挿入可能に
function add_custom_image_size_select( $img_size_names ) {
	global $img_size;
	$custom_sizes = get_intermediate_image_sizes();
	foreach ( $custom_sizes as $custom_size ) {
		if ( isset( $img_size[$custom_size]['selectable'] ) && $img_size[$custom_size]['selectable'] ) {
			$img_size_names[$custom_size] = $img_size[$custom_size]['name'];
		}
	}
	return $img_size_names;
}
add_filter( 'image_size_names_choose', 'add_custom_image_size_select' );

//レスポンシブイメージの無効化（RSS吐き出しエラー対策）
add_filter( 'wp_calculate_image_srcset', '__return_false' );


//--------------------------
//セキュリティ
//--------------------------

//xmlrpc_enabledフィルタ
//http://blog.makotokw.com/2014/05/16/disable-wordpress-xml-rpc-again/
add_filter('xmlrpc_enabled', '__return_false');

//WordPressのバージョン情報を非表示（head内とRSS）
add_filter('the_generator', '__return_empty_string');

//--------------------------
//コメントフォーム
//--------------------------

//コメントフォームに書かれたウェブサイトの項目を消す
//http://sedoriplan.com/add-wordpress-functions-php/
function gw_remove_comment_fields($fields) {
	unset($fields['url']);
	return $fields;
}
add_filter('comment_form_default_fields','gw_remove_comment_fields',11);


//--------------------------
//投稿関連
//--------------------------

//category_descriptionからpタグを削除
remove_filter('term_description','wpautop');

//アーカイブページで現在のカテゴリー・タグ・タームの名前・スラッグ・説明文・投稿数を取得：投稿なし対応
//http://goo.gl/494LHT
function gw_get_current_term(){
	$id;
	$tax_slug;
	if(is_category()){
		$tax_slug = "category";
		$id = get_query_var('cat');
	}else if(is_tag()){
		$tax_slug = "post_tag";
		$id = get_query_var('tag_id');
	}else if(is_tax()){
		$tax_slug = get_query_var('taxonomy');
		$term_slug = get_query_var('term');
		$term = get_term_by("slug",$term_slug,$tax_slug);
		$id = $term->term_id;
	}
	return get_term($id,$tax_slug);
}


//--------------------------
//ブログ
//--------------------------

//投稿ラベルを変更
//http://wpcj.net/1171
function gw_blog_labels($labels) {
	$labels->name = 'ブログ';//投稿
	$labels->singular_name = 'ブログ';//投稿
	$labels->menu_name = 'ブログ';//投稿
	$labels->add_new = '記事追加';//新規追加
	$labels->add_new_item = '記事を追加';//新規投稿を追加
	$labels->edit_item = '記事の編集';//投稿の編集
	$labels->new_item = '新しい記事';//新規投稿
	$labels->view_item = '記事を表示';//投稿を表示
	$labels->all_items = '記事一覧';//投稿一覧
	$labels->search_items = '記事を検索';//投稿を検索
	$labels->not_found = '記事が見つかりませんでした。';//投稿が見つかりませんでした。
	$labels->not_found_in_trash = 'ゴミ箱内に記事が見つかりませんでした。';//ゴミ箱内に投稿が見つかりませんでした。
	return $labels;
}
add_filter('post_type_labels_post', 'gw_blog_labels');

//wp_get_archivesの投稿数がaタグ外なのをaタグ内に含める
//https://ja.forums.wordpress.org/topic/5020
function gw_get_archives_link($output) {
	$output = preg_replace('/<\/a>\s*(&nbsp;)\((\d+)\)/',' ($2)</a>',$output);
	return $output;
}
add_filter('get_archives_link', 'gw_get_archives_link');

//RSSにアイキャッチを追加
//http://crearc-design.com/2016/05/08/wordpress-feedly/
function rss_post_thumbnail($content) {
	global $post;
	if(has_post_thumbnail($post->ID)) {
		$content = '<p>' . get_the_post_thumbnail($post->ID,'thumbnail') . '</p>' . $content;
	}
return $content;
}
add_filter('the_excerpt_rss', 'rss_post_thumbnail');
add_filter('the_content_feed', 'rss_post_thumbnail');

//RSSに署名を追加
//https://nendeb.com/224
function gw_embed_rssfooter($content) {
	if( is_feed() ) {
		$postlink = '<a href="'.get_permalink().'">'.get_the_title()."</a>";
		$bloglink = '<a href="'.get_bloginfo('url').'">'.get_bloginfo('name').'</a>';
		$blogdesclink = '<a href="'.get_bloginfo('url').'">'.get_bloginfo('name').' - '.get_bloginfo('description').'</a>';
		//追加する署名とリンクを生成
		$rssfootcontent = $postlink . ' is a post from: ' . $bloglink;
		//記事の最後に追加
		$content .= "<p>" . $rssfootcontent . "</p>\n";
	}
	return $content;
}
add_filter( 'the_content', 'gw_embed_rssfooter' );
add_filter( 'the_excerpt_rss', 'gw_embed_rssfooter' );


//--------------------------
//検索
//検索対象はformとWP_Queryで設定
//https://wordpress.org/support/topic/ssshowposts-1
//--------------------------

//検索の全角・半角問題に対応
//http://works.coldsleep.jp/blog/multibyte/
if(isset($_GET['s'])) $_GET['s']=mb_convert_kana($_GET['s'],'s','UTF-8');

//投稿記事だけ検索したい
//http://www.webopixel.net/wordpress/584.html
function custom_search($search, $wp_query) {
	//サーチページ以外だったら終了
	if (!$wp_query->is_search) return;
	//投稿記事のみ検索
	$search .= " AND post_type = 'post'";
	return $search;
}
add_filter('posts_search','custom_search', 10, 2);


//-----------------------------
//管理画面：基本
//User Role Editorで編集者権限をread＆postのみにした上での設定
//-----------------------------

//上部管理バーのメニュー非表示：管理者以外
//http://wpcj.net/260
function gw_remove_bar_menus($wp_admin_bar) {
	if (!current_user_can('administrator')) { //管理者ではない場合
		$wp_admin_bar->remove_menu('wp-logo');//WordPressロゴ
		$wp_admin_bar->remove_menu('dashboard');//サイト名：公開時：ダッシュボード
		$wp_admin_bar->remove_menu('themes');//サイト名：公開時：テーマ
		$wp_admin_bar->remove_menu('customize');//サイト名：公開時：カスタマイズ
		$wp_admin_bar->remove_menu('updates');//更新
		$wp_admin_bar->remove_menu('comments');//コメント
		$wp_admin_bar->remove_menu('new-content');//新規
		$wp_admin_bar->remove_menu('user-info');//マイアカウント内「プロフィール」
		$wp_admin_bar->remove_menu('edit-profile');//マイアカウント内「プロフィールを編集」
		$wp_admin_bar->remove_menu('search');//検索：公開時
		$wp_admin_bar->remove_menu('my-account');//こんにちわ？さん
		$wp_admin_bar->add_menu(array(//ログアウト表示
			'id' => 'mylogout',
			'title' => __( 'Log Out' ),
			'href' => wp_logout_url(),
			'meta' => array(
				'class' => 'ab-top-secondary',//右側に表示
			),
		));
	}
}
add_action('admin_bar_menu', 'gw_remove_bar_menus', 201);

//上部管理バーのヘルプ非表示
//http://chikuzo.hatenablog.com/entry/2015/04/24/100000
function gw_hide_help() {
	echo '<style type="text/css">
#contextual-help-link-wrap { display: none !important; }
</style>' . "\n";
}
add_action('admin_head', 'gw_hide_help');

//左メニュー非表示：管理者以外
//http://creive.me/archives/8023/
function gw_remove_menus () {
	if (!current_user_can('administrator')) { //管理者ではない場合
		remove_menu_page('index.php');//ダッシュボード
		remove_menu_page('edit.php?post_type=page');//固定ページ
		remove_menu_page('edit-comments.php');//コメント
		remove_menu_page('themes.php');//外観
		remove_menu_page('plugins.php');//プラグイン
		remove_menu_page('users.php');//ユーザー
		remove_menu_page('profile.php'); // プロフィール
		remove_menu_page('tools.php');//ツール
		remove_menu_page('options-general.php');//設定
	}
}
add_action('admin_menu', 'gw_remove_menus');

//更新非表示関係：管理者以外
//http://chikuzo.hatenablog.com/entry/2015/04/24/100000
function gw_admin_update() {
	if (! current_user_can('administrator')) {
		remove_filter('update_footer', 'core_update_footer');//管理画面のバージョンを非表示
		add_filter('pre_site_transient_update_core', '__return_null');//WP本体の更新通知を非表示
		add_filter( 'pre_site_transient_update_themes', '__return_null');//テーマの更新通知を非表示
	}
}
add_action('admin_init', 'gw_admin_update');

//「WordPressのご利用ありがとうございます」非表示
add_filter('admin_footer_text', '__return_empty_string');

//-----------------------------
//管理画面：投稿
//-----------------------------

//投稿画面のビジュアルエディタボタン
//http://memocarilog.info/wordpress/6374
function gw_tinymce_buttons($buttons){
	unset($buttons);
	$buttons = array('bold','nep_native_emoji','link','unlink','removeformat');
	return $buttons;
}
add_filter('mce_buttons','gw_tinymce_buttons');

//投稿画面の「メディアを追加」で画像を選択した際にcaptionタグを挿入させない
//http://mt8.biz/wordpress-disable_captions/
define('CAPTIONS_OFF', true);
add_filter('disable_captions', '__return_true');

//投稿画面のカテゴリー選択階層を保つ：クイック編集対応
//http://sole-color-blog.com/blog/php/54/
function gw_wp_terms_checklist_args($args, $post_id){
	if ($args['checked_ontop'] !== false){
		$args['checked_ontop'] = false;
	}
	return $args;
}
add_filter('wp_terms_checklist_args', 'gw_wp_terms_checklist_args', 10, 2);

//投稿画面の「新規カテゴリーを追加」「よく使うもの」非表示、見た目調整、スクロールなし
//http://www.nxworld.net/wordpress/wp-hide-category-tabs-and-adder.html
//https://ja.forums.wordpress.org/topic/13736
function gw_custom_category_tabs() {
	global $pagenow;
	global $post_type;
	if (is_admin() && ($pagenow=='post-new.php' || $pagenow=='post.php')){
echo '<style type="text/css">
ul#category-tabs, ul#photographer-tabs, ul#tag-tabs,
div#category-adder { display:none; }

div#category-pop, #photographer-pop, { padding: 0 !important; background: none; border: none !important; }
div#category-all, div#photographer-all, div#tags-all { max-height:none; }
</style>' . "\n";
	}
}
add_action('admin_head', 'gw_custom_category_tabs');

//投稿一覧にアイキャッチを表示
//http://www.webantena.net/wordpress/add-posts-columns-thumbnail/
function add_posts_columns_thumbnail($columns) {
	$columns['thumbnail'] = 'トップ新着画像';
	return $columns;
}
function add_posts_columns_thumbnail_row($column_name, $post_id) {
	if ( 'thumbnail' == $column_name ) {
	$thumb = get_the_post_thumbnail($post_id, array(100), 'img-s');
	echo ( $thumb ) ? $thumb : '－';
	}
}
add_filter( 'manage_posts_columns', 'add_posts_columns_thumbnail' );
add_action( 'manage_posts_custom_column', 'add_posts_columns_thumbnail_row', 10, 2 );

//投稿画面のアイキャッチ説明文変更・追加
//http://hirashimatakumi.com/blog/1256.html
function translate_my_stuff($translation, $text, $domain) {
	if ($text == 'Featured Image') {
		return 'ブログ新着画像';
	}
	if ($text == 'Use as featured image') {
		return 'ブログ新着画像として使用';
	}
	return $translation;
}
add_filter('gettext', 'translate_my_stuff', null, 3);

function custom_admin_post_thumbnail_html( $content ) {
	$content = str_replace( __('アイキャッチ画像を削除'), __('ブログ新着画像を削除'), $content);
	$content = str_replace( __('アイキャッチ画像を設定'), __('ブログ新着画像を設定'), $content);
	$content .= '<p>トップに新着表示する画像を登録してください。</p>';
	return $content;
}
add_filter('admin_post_thumbnail_html', 'custom_admin_post_thumbnail_html');

//アイキャッチ必須化
//https://www.nxworld.net/wordpress/wp-post-edit-required.html
add_action( 'admin_head-post-new.php', 'post_edit_required' );
add_action( 'admin_head-post.php', 'post_edit_required' );
function post_edit_required() {
?>
<script type="text/javascript">
jQuery(function($) {
	if('post' == $('#post_type').val()){
		$('#post').submit(function(e) {
			// アイキャッチ
			if ( $('#set-post-thumbnail img').length < 1 ) {
				alert('ロケサイトTOP新着画像を設定してください');
				$('.spinner').css('visibility', 'hidden');
				$('#publish').removeClass('button-primary-disabled');
				$('#set-post-thumbnail').focus();
				return false;
			}
		});
	}
});
</script>
<?php
}

//-----------------------------
//管理画面：メディア
//-----------------------------

//画像アップローダのタイトル・キャプション・説明非表示、一覧の切り離す・投稿に添付非表示
//http://www.nxworld.net/wordpress/wp-remove-image-attribute.html
function gw_remove_attachment_field() {
	echo '<style type="text/css">
.attachment-details label[data-setting="title"],
.attachment-details label[data-setting="caption"],
.attachment-details label[data-setting="description"],
.column-parent .hide-if-no-js { display: none; }
</style>' . "\n";
}
add_action('admin_print_styles', 'gw_remove_attachment_field');

//画像アップロード時の画質を変更
//vim /data/www/zibunlog.com/wp-content/themes/＜テーマごとのパス＞/function.php
//https://zibunlog.com/wordpress/picture-quality/
add_filter('jpeg_quality', function($arg){return 100;});

?>