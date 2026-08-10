<?php //ブログパンくず：カテゴリー及び月別はページングしても常に1ページ目にリンクするよう設定

	if(is_single())://ブログシングルの時

?>
	<nav id="breadcrumbs">
<?php //パンくずリスト：複数カテゴリ＆リッチスニペット簡易対応
	$cats = get_the_category();
	foreach($cats as $cat)://ループ
		$catid = $cat->cat_ID;
		$allcats = array($catid);
?>
<?php
	while(!$catid==0):
		$mycat = get_category($catid);
		$catid = $mycat->parent;
		array_push($allcats, $catid);
	endwhile;
		//if(0 == $cat->parent) continue;//親を読み飛ばす
		array_pop($allcats);
		$allcats = array_reverse($allcats);
?>
		<ol class="tile indent inner is-1200" itemscope itemtype="https://schema.org/BreadcrumbList">
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<a itemprop="item" href="/"><span itemprop="name"><i class="fa fa-home"></i><span class="hdn">ホーム</span></span></a>
				<meta itemprop="position" content="1">
			</li>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="/blog/"><span itemprop="name">ブログ</span></a>
				<meta itemprop="position" content="2">
			</li>
<?php foreach($allcats as $catid)://ループ ?>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="<?php echo get_category_link($catid); ?>"><span itemprop="name"><?php $cat = get_category($catid); echo $cat->cat_name;//現在のカテゴリー名 ?></span></a>
			</li>
<?php endforeach; ?>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="<?php echo("https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>"><span itemprop="name"><?php single_post_title(); ?></span></a>
			</li>
		</ol>
<?php endforeach; ?>
	</nav>
<?php else://ブログシングル以外の時 ?>
	<nav id="breadcrumbs">
		<ol class="tile indent inner is-1200" itemscope itemtype="https://schema.org/BreadcrumbList">
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<a itemprop="item" href="/"><span itemprop="name"><i class="fa fa-home"></i><span class="hdn">ホーム</span></span></a>
				<meta itemprop="position" content="1">
			</li>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="/blog/"><span itemprop="name">ブログ</span></a>
				<meta itemprop="position" content="2">
			</li>
<?php if(is_search())://ブログ検索結果の時 ?>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="<?php //現在のページアドレスから/page/?/または&paged=?を削除＝1ページ目
	$page_url = "http://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
	$page_url = preg_replace("/page\/(\d+\.?\d*)\/|&paged=(\d+\.?\d*)/", "", $page_url);
	echo $page_url;
?>"><span itemprop="name">検索結果</span></a>
			</li>
<?php elseif(is_month())://ブログ月別アーカイブの時 ?>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="<?php //現在のページアドレスから/page/?/または&paged=?を削除＝1ページ目
	$page_url = "http://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
	$page_url = preg_replace("/page\/(\d+\.?\d*)\/|&paged=(\d+\.?\d*)/", "", $page_url);
	echo $page_url;
?>"><span itemprop="name"><?php echo get_post_time('Y年n月'); ?></span></a>
			</li>
<?php elseif(is_archive())://アーカイブの時 ?>
			<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
				<i class="fa fa-angle-right"></i><a itemprop="item" href="<?php echo("https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>"><span itemprop="name"><?php $term = gw_get_current_term(); echo $term->name;//現在のターム名：function.php ?></span></a>
				<meta itemprop="position" content="3">
			</li>
<?php endif; ?>
		</ol>
	</nav>
<?php endif; ?>
