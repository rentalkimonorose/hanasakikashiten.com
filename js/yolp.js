var map;
var stylemaplayer;
var layerset;

window.onload = function() {
	map = new Y.Map("gmap01");
	map.addControl(new Y.ZoomControl());

	stylemaplayer = new Y.StyleMapLayer("brown");
	setParam();
	layerset = new Y.LayerSet("スタイル地図", [stylemaplayer]);
	map.addLayerSet("stylemap",layerset);
	map.removeLayerSet(Y.LayerSetId.NORMAL);

	if(window.matchMedia("(max-width: 1259px)").matches){
		map.drawMap(new Y.LatLng(35.016310,135.763580), 16 , "stylemap");
		map.panTo(new Y.LatLng(35.015010,135.764580), true);
	} else {
		map.drawMap(new Y.LatLng(35.016310,135.763580), 17 , "stylemap");
		map.panTo(new Y.LatLng(35.014010,135.764580), true);
	}

	var icon = new Y.Icon('img/access/pict_gmap.png', {iconAnchor: new Y.Point(0,50)});
	var marker = new Y.Marker(new Y.LatLng(35.016310,135.763580), {icon: icon});
	map.addFeature(marker);

}
function setParam() {
	var style_param = [
		{"label":true},
		{"address":true},
		{"landmark":true},
		{"line_name":true},
		{"station_name":true},
		{"symbol":false},
		{"area_name":true},
		{"gs":false},
		{"store":false},
		{"school":true},
		{"jr_st_name":true},
		{"other_st_name":true},
		{"figure":true},
		{"background":true},
		{"boundary":true},
		{"road":true},
	];
	stylemaplayer.setStyle(style_param);
}