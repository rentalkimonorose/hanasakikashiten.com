<?php //カテゴリー関連記事リスト：複数対応
//http://nelog.jp/wordpress-customize-related-entries
	$cats = get_the_category($post->ID);
	$cat_ID = array();
	foreach($cats as $cat):
		array_push($cat_ID, $cat->cat_ID);
	endforeach;
	$args = array(
		'post__not_in' => array($post->ID),//除外する投稿：現在の投稿
		'posts_per_page'=> 4,//表示数
		'category__in' => $cat_ID,//子カテゴリー
		'orderby' => 'rand'//ランダム順
	);
	$relatedlistb = new WP_Query($args);
?>
<?php if($relatedlistb->have_posts())://もし投稿があったら ?>
		<div id="related">
			<h3 class="blog__ttl"><i class="fa fa-sync-alt"></i> RELATED POSTS</h3>
			<div class="tile is-sb" id="archive__list">
<?php while ($relatedlistb->have_posts()): $relatedlistb->the_post(); ?>
<?php get_template_part('content', 'post');//アーカイブのポストパーツ ?>
<?php endwhile; ?>
			</div>
		</div>
<?php else://もし投稿がなかったら ?>
<?php endif; wp_reset_postdata(); ?>
