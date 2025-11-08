$(document).ready(function () {
	setTimeout(function () {
		location.reload();
	}, 360000);

	$('.carousel').carousel({
		interval: 1000 * 30
	});
});
