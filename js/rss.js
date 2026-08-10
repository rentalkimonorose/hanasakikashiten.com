// RSS読み込み
// http://on-ze.com/archives/5062
// http://cly7796.net/wp/javascript/ajax-get-xml/

$(function (){
	news();
});

var news = function() {
	$.ajax({
		url: 'https://www.hanasakikashiten.com/rss.php',
		dataType: 'xml',
		success: function(data) {
			// 取得件数
			var getCount = 3;
			if ($('item', data).length < getCount) {
				getCount = data.length;
			};
			// 表示部分成形
			var insert = '';
			insert += '<ul class="tile--pc" id="news__list">';
			for (var i = 0; i < getCount; i++) {
				var thisItem = $('channel', data).children('item').eq(i);
				var imgsrc = thisItem.children("description").text().match(/src="(.*?)"/img);
				var title = thisItem.children("title").text();
				var link = thisItem.children("link").text();
				// var cat = thisItem.children("category").eq(1).text();
				var date = thisItem.children("pubDate").text();
				date = dateFormat(date);
				insert += '<li>';
				insert += '<a href="' + link + '">';
				if(imgsrc != null){
					insert += '<p class="photo"><amp-img layout="responsive" ' + imgsrc + '" height="372" width="372" alt="' + title + '"></amp-img></p>';
				} else {
					insert += '<p class="photo"><amp-img layout="responsive" src="/img/photo_null.jpg" height="372" width="372" alt="' + title + '"></amp-img></p>';
				}
				insert += '<div class="txts">';
				insert += '<h3>' + title + '</h3>';
				insert += '<p class="date">' + date + '</p>';
				insert += '</div>';
				insert += '</a>';
				insert += '</li>';
			};
			insert += '</ul>';
			// 表示部分ID指定
			$('#feed').append(insert);
		}
	});
	// pubDateの変換
	var dateFormat = function(str){
		var dateStr = new Date(str);
		var year = dateStr.getFullYear();
		var month = dateStr.getMonth() + 1;
		var day = dateStr.getDate();
		var hour = dateStr.getHours();
		var minute = dateStr.getMinutes();
		if (month < 10) {
			month = '0' + month;
		}
		if (day < 10) {
			day = '0' + day;
		}
		formatDate = year + '.' + month + '.' + day;
		return formatDate;
	};
};