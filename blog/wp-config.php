<?php
/**
 * WordPress の基本設定
 *
 * このファイルは、インストール時に wp-config.php 作成ウィザードが利用します。
 * ウィザードを介さずにこのファイルを "wp-config.php" という名前でコピーして
 * 直接編集して値を入力してもかまいません。
 *
 * このファイルは、以下の設定を含みます。
 *
 * * MySQL 設定
 * * 秘密鍵
 * * データベーステーブル接頭辞
 * * ABSPATH
 *
 * @link http://wpdocs.osdn.jp/wp-config.php_%E3%81%AE%E7%B7%A8%E9%9B%86
 *
 * @package WordPress
 */

// 注意:
// Windows の "メモ帳" でこのファイルを編集しないでください !
// 問題なく使えるテキストエディタ
// (http://wpdocs.osdn.jp/%E7%94%A8%E8%AA%9E%E9%9B%86#.E3.83.86.E3.82.AD.E3.82.B9.E3.83.88.E3.82.A8.E3.83.87.E3.82.A3.E3.82.BF 参照)
// を使用し、必ず UTF-8 の BOM なし (UTF-8N) で保存してください。

// ** MySQL 設定 - この情報はホスティング先から入手してください。 ** //
/** WordPress のためのデータベース名 */
define('DB_NAME', 'seeds_kashiten');

/** MySQL データベースのユーザー名 */
define('DB_USER', 'seeds_kashiten');

/** MySQL データベースのパスワード */
define('DB_PASSWORD', 'Wibjs8003jhx3');

/** MySQL のホスト名 */
define('DB_HOST', 'localhost');

/** データベースのテーブルを作成する際のデータベースの文字セット */
define('DB_CHARSET', 'utf8mb4');

/** データベースの照合順序 (ほとんどの場合変更する必要はありません) */
define('DB_COLLATE', '');

/**#@+
 * 認証用ユニークキー
 *
 * それぞれを異なるユニーク (一意) な文字列に変更してください。
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org の秘密鍵サービス} で自動生成することもできます。
 * 後でいつでも変更して、既存のすべての cookie を無効にできます。これにより、すべてのユーザーを強制的に再ログインさせることになります。
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '>LkcCv=&7Gr.C?SM7tH4-y~X)+]|P/z#HK~|q5w$,{jRs}a:2/z&Ywj/|]=_ON<!');
define('SECURE_AUTH_KEY',  '&<U7faXQqW/lcGnq9d-N62mC|,4f3cTe90BFO$En%bV!TxM5yG]ys8ZsCs6|zB3~');
define('LOGGED_IN_KEY',    'i#b|x|WRv8fEV,x,VRcHhCrHfPq5ZaA++$4Dw2mAIN[rOsP`O]+CuN=R)mzilWj,');
define('NONCE_KEY',        'S,PNB60  AfRpR?a+jo?6dqCg]FZvAt,0?hX+mu.^rdhbw^MU^}LE(tePx=aSJ_N');
define('AUTH_SALT',        'kdqgIq|gP~:SE_F{?+_6QdV0aV6lTw*V(#x d^+LkVA1nBGS=J(jZ7+x9~`]mmC`');
define('SECURE_AUTH_SALT', '9Q[IRcPN0]G@i&eA#,-mXqE/s~!HS+gER/)Ys9Aij Qf#q9T`O/4,rgQ4M4>=G*]');
define('LOGGED_IN_SALT',   'Z2*zu_pip!_zSuQaTP*/sv|Q!iBx,qQ}4T5yE[{<V>q;8#/!qlz]M!M[$;^j}S S');
define('NONCE_SALT',       'r_>p9?>qXfr!-(Ba$wYJ{o[>toD1[/rNI!K!&v2J~-]$C.yOZ|J*yyl>]Zg/pkI<');

/**#@-*/

/**
 * WordPress データベーステーブルの接頭辞
 *
 * それぞれにユニーク (一意) な接頭辞を与えることで一つのデータベースに複数の WordPress を
 * インストールすることができます。半角英数字と下線のみを使用してください。
 */
$table_prefix  = 'zS46EmaQ_';

/**
 * 開発者へ: WordPress デバッグモード
 *
 * この値を true にすると、開発中に注意 (notice) を表示します。
 * テーマおよびプラグインの開発者には、その開発環境においてこの WP_DEBUG を使用することを強く推奨します。
 *
 * その他のデバッグに利用できる定数については Codex をご覧ください。
 *
 * @link http://wpdocs.osdn.jp/WordPress%E3%81%A7%E3%81%AE%E3%83%87%E3%83%90%E3%83%83%E3%82%B0
 */
define('WP_DEBUG', false);

/* 編集が必要なのはここまでです ! WordPress でブログをお楽しみください。 */

//リビジョン最大保存件数指定
//http://on-ze.com/archives/2545
define('WP_POST_REVISIONS', 3);

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

//xmlrpc_methodsフィルタの指定
//http://blog.makotokw.com/2014/05/16/disable-wordpress-xml-rpc-again/
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', 'remove_xmlrpc_pingback_ping');
function remove_xmlrpc_pingback_ping($methods) {
	unset($methods['pingback.ping']);
	return $methods;
}

//WP本体のマイナーアップデート自動化
define('WP_AUTO_UPDATE_CORE', 'minor');

//ファイル編集の無効化
define('DISALLOW_FILE_EDIT', true);
