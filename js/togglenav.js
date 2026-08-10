// ハンバーガーで開閉
$(function(){
	$("#btn--menu a,#nav--close a").on("click",function(e) {
		e.preventDefault();
		$(this).toggleClass("active");
		$("#nav--global").slideToggle("slow");
	});
});

// マウスオーバーで開閉
// https://qiita.com/TTT00x/items/565278d577bd7653fa4e
var Toggle = function(speed){
	var $trigger = $('#global--nav__sweets');
	var $target = $('#global--nav__sweet');
	$trigger.on('mouseover',function(){
		if(!$(this).hasClass('active')) {
			$(this).addClass('active');
			$(this).find($target).stop(true).slideDown(speed);
		}
	});
	$trigger.on('mouseleave',function(){
		if($(this).hasClass('active')) {
			$(this).removeClass('active');
			$(this).find($target).stop(true).slideUp(speed);
		}
	});
};
$(function(){
	Toggle('slow');
});