<?php //ブログ検索結果アーカイブ ?>
<!DOCTYPE html>
<html dir="ltr" lang="ja">
<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# website: http://ogp.me/ns/website#">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>検索結果 | <?php bloginfo('name'); ?><?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">

<meta property="og:locale" content="ja_JP">
<meta property="og:type" content="article">
<meta property="og:url" content="<?php echo home_url('/'); ?>">
<meta property="og:image" content="/img/blog/ogp.jpg">
<meta property="og:title" content="<?php bloginfo('name'); ?>">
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
		<h1>京都御所南 はなさき菓子店ブログ<br>検索結果<?php if(get_query_var('paged')) echo ' Page ' . get_query_var('paged');//ページ数挿入 ?></h1>
<?php get_template_part('content', 'header');//bodyヘッダー ?>
	</div>
<?php get_template_part('content', 'nav');//グローバルナビ ?>
</header>

<main id="main">
<?php get_template_part('content', 'breadcrumbs');//パンくず ?>

	<section id="archive">
		<div class="indent inner is-1200">
<?php if(have_posts())://もし投稿があったら ?>
			<h2 class="center ttl">「<?php echo get_search_query(); ?>」の検索結果：<?php global $wp_query; $total_results = $wp_query->found_posts; echo $total_results ?>件<span class="fc--red eng">Staff blog</span></h2>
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