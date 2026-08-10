$(function (){
	access();
});

var access = function() {
	if(window.matchMedia("(max-width: 1259px)").matches){
		var mapA = L.map('gmap01',{scrollWheelZoom: false,zoomControl: false}).setView([35.016310,135.763580], 16);
	}else{
		var mapA = L.map('gmap01',{scrollWheelZoom: false,zoomControl: false}).setView([35.016310,135.763580], 17);
	}

	L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
		attribution: '© OpenStreetMap Contributors - Tiles © HOT',
		maxZoom: 18,
	}).addTo(mapA);

	L.control.zoom({ position: 'bottomright'}).addTo(mapA);

	var iconS01 = L.Icon.extend({
		options: {
			iconSize: [120, 100],
			iconAnchor: [0, 50],
			popupAnchor: [0, 0]
		}
	});

	var iconAmain = new iconS01({iconUrl: '/img/access/pict_gmap.png'});

	L.marker([35.016310,135.763580], {icon: iconAmain}).addTo(mapA);
}