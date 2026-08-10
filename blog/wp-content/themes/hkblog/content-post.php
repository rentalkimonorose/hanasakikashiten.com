<?php //ブログアーカイブのポストパーツ ?>
				<article class="post" itemscope itemtype="https://schema.org/BlogPosting">
					<a href="<?php the_permalink(); ?>" itemprop="mainEntityOfPage url">
						<p class="post__photo"><img class="lazy" data-original="<?php if(has_post_thumbnail()): $image_id = get_post_thumbnail_id(); $image_url = wp_get_attachment_image_src ($image_id, 'thumbnail'); echo $image_url[0]; else: echo 'https://hanasakikashiten.com/blog/wp-content/themes/hkblog/img/photo_medium.jpg'; endif; ?>" alt="写真：<?php the_title_attribute(); ?>"></p>
						<p class="post__term" itemprop="articleSection"><?php $cat = get_the_category(); $cat = $cat[0]; echo $cat->cat_name; ?></p>
						<h3 class="post__ttl" itemprop="name headline"><?php the_title_attribute(); ?></h3>
						<p class="post__excerpt" itemprop="description"><?php echo mb_substr(strip_tags(apply_filters('the_content', $post->post_content)), 0, 80) . '...' . "\n";//現在の投稿本文：タグ抜き：13文字抜粋 ?></p>
						<p class="post__date" itemprop="datePublished" datetime="<?php the_time('Y-n-d'); ?>"><?php the_time('Y-n-d'); ?></p>
						<div class="hdn">
							<p itemprop="author">はなさき菓子店</p>
							<div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
								<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
									<p itemprop="url">https://hanasakikashiten.com/img/apple-touch-icon.png</p>
								</div>
								<p itemprop="name">はなさき菓子店</p>
							</div>
							<p itemprop="dateModified"><?php the_modified_date('Y-m-d') ?></p>
							<p itemprop="image"><?php if(has_post_thumbnail()): $image_id = get_post_thumbnail_id(); $image_url = wp_get_attachment_image_src ($image_id, 'thumbnail'); echo $image_url[0]; else: echo 'https://hanasakikashiten.com/blog/wp-content/themes/hkblog/img/photo_medium.jpg'; endif; ?></p>
						</div>
					</a>
				</article>
