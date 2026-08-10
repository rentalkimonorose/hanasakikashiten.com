<?php //フッター ?>
<footer id="footer">
	<div class="bg--red" id="footer__main">
		<div class="tile--pc inner is-1200">
			<p class="logo"><img src="/img/pict_logo02.svg" alt="はなさき菓子店"></p>
			<div class="txts">
				<h3><span class="shoulder">京都御所南・丸太町・京都地裁<span class="hdn--sp"> / </span><br class="hdn--pc">
				ロールケーキ・焼菓子・手土産</span><br class="hdn--sp">
				<em>はなさき菓子店</em><span class="hdn--sp"> - La petite patisserie</span></h3>
				<address>〒604-0803 <br class="hdn--pc">京都府京都市中京区和久屋町112</address>
				<p class="train">地下鉄丸太町駅 5番出口より徒歩4分（350m）<br>
				京都御所・堺町御門より徒歩2分（180m）<br>
				市バス「裁判所前」より徒歩2分（170m）</p>
			</div>
			<div class="tels">
				<div class="tile--pc tel">
					<h4 class="hdn--sp">tel.</h4>
					<p><a href="tel:0752233552" onclick="ga('send', 'event', 'click', 'tel-tap');">075-223-3552</a></p>
				</div>
				<div class="tile--pc open">
					<h4 class="hdn--sp">open.</h4>
					<p>10:00〜19:00 / 不定休</p>
				</div>
				<p class="btn is-sq is-white"><a href="/access.html">アクセス・地図へ <i class="fa fa-angle-right"></i></a></p>
			</div>
		</div>
	</div>
	<div id="footer__copy">
		<div class="tile--pc is-sb indent inner is-1200">
			<nav id="footer__nav">
				<ul class="tile">
					<li><a href="/contact.html">お問い合わせ</a></li>
					<li><a href="/rules.html">ご利用規約</a></li>
				</ul>
			</nav>
			<p id="copyright"><small>© Hanasaki-kashiten.</small><i class="ico--rollcake"></i></p>
		</div>
	</div>
</footer>

<p id="pagetop"><a href="#header"><i class="fa fa-chevron-up"></i></a></p>

<div id="fb-root"></div>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="/js/common.js"></script>
<script src="/js/togglenav.js"></script>
<script src="//use.typekit.net/nmv3nhl.js"></script>
<script>try{Typekit.load({ async: true });}catch(e){}</script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
<script>
$(function(){
	$('img.lazy').lazyload({
		effect : "fadeIn",
	});
});
</script>
