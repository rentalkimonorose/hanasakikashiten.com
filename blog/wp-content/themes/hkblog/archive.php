<?php //ブログアーカイブ ?>
<!DOCTYPE html>
<html dir="ltr" lang="ja">
<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# website: http://ogp.me/ns/website#">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php single_term_title(); ?> | <?php bloginfo('name'); ?><?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?></title>
<meta name="description" content="<?php $term = gw_get_current_term(); echo $term->description;//カテゴリーの説明：function.php ?><?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?>">
<meta name="keywords" content="<?php $term = gw_get_current_term(); echo $term->name;//現在のターム名：function.php ?>,京都,丸太町,京都御所,ケーキ屋,手土産,ブログ<?php if(get_query_var('paged')) echo ',Page ' . get_query_var('paged');//ページ数挿入 ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">

<meta property="og:locale" content="ja_JP">
<meta property="og:type" content="article">
<meta property="og:url" content="<?php echo("https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>">
<meta property="og:image" content="/img/blog/ogp.jpg">
<meta property="og:title" content="<?php single_term_title(); ?> | <?php bloginfo('name'); ?>">
<meta property="og:site_name" content="<?php bloginfo('name'); ?>">
<meta property="og:description" content="<?php $term = gw_get_current_term(); echo $term->description;//カテゴリーの説明：function.php ?><?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?>">
<?php get_header(); ?>
</head>

<body id="blog">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TWJ7Q8L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="header">
	<div class="inner is-1200" id="header__head">
		<h1>京都丸太町・京都御所南 はなさき菓子店のブログ<br><?php $term = gw_get_current_term(); echo $term->name;//現在のターム名：function.php ?>に関する記事<?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?></h1>
<?php get_template_part('content', 'header');//bodyヘッダー ?>
	</div>
<?php get_template_part('content', 'nav');//グローバルナビ ?>
</header>

<main id="main">
<?php get_template_part('content', 'breadcrumbs');//パンくず ?>

	<section id="archive">
		<div class="indent inner is-1200">
<?php if(have_posts())://もし投稿があったら ?>
			<h2 class="center ttl"><?php single_term_title(); ?><span class="fc--red eng">Staff blog</span></h2>
			<div class="tile" id="archive__list">
<?php while(have_posts()): the_post();//ループ ?>
<?php get_template_part('content', 'post');//アーカイブのポストパーツ ?>
<?php endwhile; ?>
<?php //ページャー：wp4.1以降
	the_posts_pagination(array(
		'mid_size' => 2,
		'prev_text' => __('«'),
		'next_text' => __('»'),
		'type' => 'list'
	));
?>
			</div>
<?php else://もし投稿がなかったら ?>
			<h2 class="center ttl">記事がありません<span class="fc--red eng">Staff blog</span></h2>
<?php endif; wp_reset_postdata(); ?>
		</div>
	</section>
</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>
</body>
</html>