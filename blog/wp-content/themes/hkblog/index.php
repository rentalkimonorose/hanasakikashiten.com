<?php
/*
Template Name: index
*/
?>
<!DOCTYPE html>
<html dir="ltr" lang="ja">
<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# website: http://ogp.me/ns/website#">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php if(!is_front_page()): ?><?php single_post_title(); ?> | <?php endif; ?><?php bloginfo('name'); ?></title>
<meta name="description" content="京都,丸太町,京都御所,ロールケーキ,ケーキ屋,手土産,ブログ">
<meta name="keywords" content="<?php bloginfo('description'); ?>">
<meta name="robots" content="index,follow">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">

<meta property="og:locale" content="ja_JP">
<meta property="og:type" content="article">
<meta property="og:url" content="<?php echo("https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>">
<meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/img/ogp.jpg">
<meta property="og:title" content="<?php if(!is_front_page()): ?><?php single_post_title(); ?> | <?php endif; ?><?php bloginfo('name'); ?>">
<meta property="og:site_name" content="<?php bloginfo('name'); ?>">
<meta property="og:description" content="<?php bloginfo('description'); ?>">
<?php get_header(); ?>
</head>

<body id="blog">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TWJ7Q8L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="header">
	<div class="inner is-1200" id="header__head">
		<h1>京都御所南 はなさき菓子店<br>のスタッフブログ<?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?></h1>
<?php get_template_part('content', 'header');//bodyヘッダー ?>
	</div>
<?php get_template_part('content', 'nav');//グローバルナビ ?>
</header>

<main id="main">
<?php get_template_part('content', 'breadcrumbs');//パンくず ?>

	<section id="archive">
		<div class="indent inner is-1200">
			<h2 class="center ttl">スタッフブログ<span class="fc--red eng">Staff blog</span></h2>
<?php //新着記事取得
	$args = array(
		'post_type' => 'post',
		'posts_per_page' => 6,
		'orderby' => 'date'
	);
	$newlist = new WP_Query($args);
?>
			<div class="tile" id="archive__list">
<?php while($newlist->have_posts()): $newlist->the_post();//ループ ?>
<?php get_template_part('content', 'post');//アーカイブのポストパーツ ?>
<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>
</body>
</html>