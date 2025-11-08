$(document).ready(function () {
	$('.datepicker-autoclose').datepicker({
		autoclose: true,
		todayHighlight: true,
		format: 'yyyy-mm',
		orientation: 'bottom',
		viewMode: "months",
		minViewMode: "months"
	});

	getJadwalKajian();
});

$('#jadwal-kajian-date').change(function () {
	getJadwalKajian();
})

function getJadwalKajian() {
	var date = $('#jadwal-kajian-date').val()
	$.ajax({
		url: 'home/ajax_jadwal_kajian',
		dataType: 'json',
		type: 'POST',
		data: {
			date: date
		},
		success: function (result) {
			// console.log(result)
			$('#calendar').html(result.data)
		}
	});
}
