$(document).ready(function () {
	$('.datepicker-autoclose').datepicker({
		autoclose: true,
		todayHighlight: true,
		format: 'yyyy-mm-dd',
		orientation: 'bottom',
	});

	getWaktuSholat();
});

// $('#lokasi').change(function () {
// 	getWaktuSholat();
// })

// $('#date').change(function () {
// 	getWaktuSholat();
// })

function getWaktuSholat() {
	var date = $('#date').val()
	$.ajax({
		url: 'home/ajax_waktu_sholat',
		dataType: 'json',
		type: 'POST',
		data: {
			date: date
		},
		success: function (result) {
			$('#tanggal').text('-')
			$('#imsak').text('-')
			$('#subuh').text('-')
			$('#terbit').text('-')
			$('#dhuha').text('-')
			$('#dzuhur').text('-')
			$('#ashar').text('-')
			$('#maghrib').text('-')
			$('#isya').text('-')
			if (result.status == 'ok') {
				if (result.data.status) {
					var jadwal = result.data.data.jadwal;
					$('#tanggal').text(jadwal.tanggal)
					$('#imsak').text(jadwal.imsak)
					$('#subuh').text(jadwal.subuh)
					$('#terbit').text(jadwal.terbit)
					$('#dhuha').text(jadwal.dhuha)
					$('#dzuhur').text(jadwal.dzuhur)
					$('#ashar').text(jadwal.ashar)
					$('#maghrib').text(jadwal.maghrib)
					$('#isya').text(jadwal.isya)
				}
			}
		}
	});
}
