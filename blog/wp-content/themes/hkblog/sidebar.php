<?php //ブログサイドバー ?>
<aside class="bg--beige" id="sidebar">
	<div class="indent inner is-1200" id="search">
		<form id="searchform" method="get" action="<?php echo home_url('/'); ?>">
			<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" title="ブログ検索">
		</form>
	</div>
	<div class="indent inner is-1200 tile is-3 is-sb">
		<div class="item">
			<h3 class="blog__ttl"><i class="fa fa-calendar"></i> Back Number</h3>
			<ul class="list--word is-2">
<?php //functions.php wp_get_archivesの投稿数がaタグ外なのをaタグ内に含める
	wp_get_archives('type=monthly&show_post_count=1');//月：投稿数
?>
			</ul>
		</div>
		<div class="item">
			<h3 class="blog__ttl"><i class="fa fa-star"></i> New Entry</h3>
			<ul class="list--word">
<?php //新着記事取得
	$args = array(
		'post_type' => 'post',
		'posts_per_page' => 5,
		'orderby' => 'date'
	);
	$newlist = new WP_Query($args);
?>
<?php while($newlist->have_posts()): $newlist->the_post();//ループ ?>
				<li>
					<a href="<?php the_permalink(); ?>">
						<h4 class="post__ttl"><?php the_title_attribute(); ?></h4>
						<p class="post__date"><?php the_time('Y.n.d'); ?></p>
					</a>
				</li>
<?php endwhile; wp_reset_postdata(); ?>
			</ul>
		</div>
		<div class="item">
			<h3 class="blog__ttl"><i class="fa fa-tag"></i> Tag</h3>
			<ul class="list--tags">
<?php //タグリスト
	$args = array(
		'orderby' => 'count',
		'order' => 'desc',
	);
	$tags = get_terms('post_tag', $args);
	foreach($tags as $value):
		echo '				<li><a href="'. get_tag_link($value->term_id) .'">'. $value->name .'</a></li>' . "\n";
	endforeach;
?>
			</ul>
		</div>
	</div>
</aside>

<aside id="bnrs">
	<ul class="tile">
		<li id="bnr__home">
			<a href="/">
				<p><i class="fa fa-pen-fancy"></i>Website</p>
			</a>
		</li>
		<li id="bnr__instagram">
			<a href="https://www.instagram.com/hanasakikashiten/" title="はなさき菓子店公式Instagram" target="_blank" onclick="ga('send', 'event', 'click', 'ig-tap');">
				<p><i class="fab fa-instagram"></i>Instagram</p>
			</a>
		</li>
		<li id="bnr__facebook">
			<a href="https://www.facebook.com/hanasakikashiten/" title="はなさき菓子店公式Facebookページ" target="_blank" onclick="ga('send', 'event', 'click', 'fb-tap');">
				<p><i class="fab fa-facebook-f"></i>Facebook</p>
			</a>
		</li>
	</ul>
</aside>
