//Hamburger nav
//https://goo.gl/jA4LLP
$(function() {
	var menuopen = false;//開いた状態をリサイズで保持の判定用変数

	function hamburgerOFF(){
		menuopen = false;
		$("#btn--navopen").off(".clickh");
		$("#global--navs").show();
		$("#global--navs").css('display', 'flex');
	}

	function hamburgerON(){
		menuopen = true;
		$("#global--navs").css('display', 'flex');
		$("#global--navs").hide();

		var header = $("#header");
		header.removeClass("active");//クラス削除

		$("#btn--navopen").on("click.clickh", function(e) {
			e.preventDefault();
			if(header.hasClass("active")){//開いていればheaderにクラス付与
				$("#global--navs").fadeOut("slow", function(){header.removeClass("active")});
			}else{
				$("#global--navs").fadeIn("slow", function(){header.addClass("active")});
			}
		});
	}

	$(function() {
		if(window.matchMedia('(min-width:1260px)').matches){//パソコン時
			hamburgerOFF();
		}else{//スマホ時
			hamburgerON();
		}

		$(window).resize(function(){//リサイズ
			if(window.matchMedia('(min-width:1260px)').matches){//パソコン時
				if(!menuopen) return;
				hamburgerOFF();
			}else{//スマホ時
				if(menuopen) return;
				hamburgerON();
			}
		})
	});
});

// スムーズスクロール安定版（ページ内のみ）
// http://www.lavison.net/1108/
$(function() {
	$('a[href*=#]:not([href=#])').click(function() {
		if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') && location.hostname == this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {
				$('html,body').animate({
					scrollTop: target.offset().top
				}, 1000);
				return false;
			}
		}
	});
});

// ページトップ
// http://www.webopixel.net/javascript/538.html
$(function() {
	var showFlag = false;
	var topBtn = $('#pagetop');
	topBtn.css('bottom', '-48px');
	var showFlag = false;
	$(window).scroll(function () {
		if ($(this).scrollTop() > 500) {
			if (showFlag == false) {
				showFlag = true;
				topBtn.stop().animate({'bottom': '0px'}, 500);
			}
		} else {
			if (showFlag) {
				showFlag = false;
				topBtn.stop().animate({'bottom': '-48px'}, 500);
			}
		}
	});
	topBtn.click(function() {
		$('body,html').animate({
			scrollTop: 0
		}, 1000);
		return false;
	});
});

// Facebook（非同期化）
window.fbAsyncInit = function() {
	FB.init({
	appId : '252586742018725',
	xfbml : true,
	version : 'v3.1'
});
	FB.AppEvents.logPageView();
};
(function(d, s, id){
	var js, fjs = d.getElementsByTagName(s)[0];
	if (d.getElementById(id)) {return;}
	js = d.createElement(s); js.id = id;
	js.async = true;
	js.src = "https://connect.facebook.net/ja_JP/sdk.js";
	fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));
