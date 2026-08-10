<?php //ブログシングル ?>
<!DOCTYPE html>
<html dir="ltr" lang="ja">
<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# website: http://ogp.me/ns/website#">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php single_post_title(); ?> | <?php bloginfo('name'); ?></title>
<?php //記事本文より100文字抜粋表示
	$content_summary = strip_tags($post->post_content);
	$content_summary = preg_replace("/(?:\n|\r|\r\n)/", "", $content_summary);
	$content_summary = mb_substr($content_summary, 0, 100) . '...';
?>
<meta name="description" content="<?php echo $content_summary; ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">

<meta property="og:locale" content="ja_JP">
<meta property="og:type" content="article">
<meta property="og:url" content="<?php echo("https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>">
<meta property="og:image" content="<?php if(has_post_thumbnail()): $image_id = get_post_thumbnail_id(); $image_url = wp_get_attachment_image_src ($image_id, 'large'); echo $image_url[0]; else: echo 'https://www.rentalkimonorose.com/blog/wp-content/themes/roseblog/img/ogp.jpg'; endif; ?>">
<meta property="og:title" content="<?php single_post_title(); ?> | <?php bloginfo('name'); ?>">
<meta property="og:site_name" content="<?php bloginfo('name'); ?>">
<meta property="og:description" content="<?php echo $content_summary; ?>">
<?php get_header(); ?>
</head>

<body id="blog">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TWJ7Q8L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="header">
	<div class="inner is-1200" id="header__head">
		<h1>京都御所南 はなさき菓子店ブログ<br><?php single_post_title(); ?></h1>
<?php get_template_part('content', 'header');//bodyヘッダー ?>
	</div>
<?php get_template_part('content', 'nav');//グローバルナビ ?>
</header>

<main id="main">
<?php get_template_part('content', 'breadcrumbs');//パンくず ?>

	<section class="indent inner is-1200" id="single">
<?php if(have_posts())://もし投稿があったら ?>
<?php while(have_posts()): the_post();//ループ ?>
		<article class="post" itemscope itemtype="https://schema.org/BlogPosting">
			<h2 class="post__ttl" itemprop="name headline"><?php the_title(); ?></h2>
			<p class="meta"><span class="post__date" itemprop="datePublished" datetime="<?php the_time('Y-n-d'); ?>"><?php the_time('Y-n-d'); ?></span><span class="post__term" itemprop="articleSection"><?php $cats = get_the_category(); foreach($cats as $cat): ?><span><a href="<?php echo get_category_link($cat->cat_ID); ?>"><?php echo $cat->cat_name; ?></a></span><?php endforeach; ?></span></p>
			<div id="entry" itemprop="articleBody">
<?php the_content(); ?>
			</div>
			<ul class="list--tags" itemprop="keywords">
<?php //タグリスト
	$tags = get_the_tags();
	foreach($tags as $tag):
		echo '					<li><a href="'. get_tag_link($tag->term_id) .'">'. $tag->name .'</a></li>' . "\n";
	endforeach;
?>
			</ul>
			<div class="hdn">
				<p itemprop="mainEntityOfPage url"><?php the_permalink(); ?></p>
				<p itemprop="author">はなさき菓子店</p>
				<div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
					<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
						<p itemprop="url">https://hanasakikashiten.com/blog/wp-content/themes/hkblog/img/apple-touch-icon.png</p>
					</div>
					<p itemprop="name">はなさき菓子店</p>
				</div>
				<p itemprop="dateModified"><?php the_modified_date('Y-m-d') ?></p>
				<p itemprop="image"><?php if(has_post_thumbnail()): $image_id = get_post_thumbnail_id(); $image_url = wp_get_attachment_image_src ($image_id, 'large'); echo $image_url[0]; else: echo 'https://hanasakikashiten.com/blog/wp-content/themes/hkblog/img/ogp.jpg'; endif; ?></p>
			</div>
		</article>
		<div id="sns--share">
			<p class="facebook"><a href="https://www.facebook.com/share.php?u=<?php the_permalink(); ?>" target="_blank"><i class="fab fa-facebook-square"></i></a>
			<p class="twitter"><a href="https://twitter.com/share?url=<?php the_permalink(); ?>&amp;text=<?php single_post_title(); ?>｜ブログ｜はなさき菓子店" title="Twitterでツイートする" target="_blank"><i class="fab fa-twitter-square"></i></a></p>
			<p class="line"><a href="https://line.me/R/msg/text/?<?php the_permalink(); ?>" target="_blank"><i class="fab fa-line"></i></a></p>
		</div>
<?php get_template_part('content', 'related'); ?>
<?php endwhile; ?>
<?php else://もし投稿がなかったら ?>
		<article class="post">
			<h2 class="post__ttl">記事がありません</h2>
		</article>
<?php endif; ?>
	</section>
</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>
</body>
</html>